<?php

namespace App\Http\Controllers;

use App\Http\Requests\Reservasi\StoreReservasiRequest;
use App\Http\Requests\Reservasi\UpdateReservasiRequest;
use App\Http\Requests\Reservasi\UpdateStatusReservasiRequest;
use App\Models\JadwalDokter;
use App\Models\Reservasi;
use App\Services\ReservasiService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReservasiController extends Controller
{
    public function __construct(private ReservasiService $reservasiService)
    {
    }

    public function adminIndex(Request $request): View
    {
        $cari = $request->string('cari')->trim()->toString();
        $status = $request->string('status')->trim()->toString();

        $reservasi = Reservasi::with(['pasien', 'jadwalDokter.dokter.poli'])
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where('kode_reservasi', 'like', "%{$cari}%")
                    ->orWhereHas('pasien', fn ($p) => $p->where('nama_lengkap', 'like', "%{$cari}%"));
            })
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('admin.reservasi.index', compact('reservasi', 'cari', 'status'));
    }

    public function pasienIndex(Request $request): View
    {
        $pasien = $request->user()->pasien;
        $cari = $request->string('cari')->trim()->toString();

        $reservasi = Reservasi::with(['jadwalDokter.dokter.poli'])
            ->where('pasien_id', $pasien->id)
            ->when($cari !== '', fn ($q) => $q->where('kode_reservasi', 'like', "%{$cari}%"))
            ->latest()
            ->paginate(10)
            ->withQueryString();

        return view('pasien.reservasi.index', compact('reservasi', 'cari'));
    }

    public function create(): View
    {
        $jadwal = JadwalDokter::with('dokter.poli')
            ->where('is_aktif', true)
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->get();

        return view('pasien.reservasi.create', compact('jadwal'));
    }

    public function store(StoreReservasiRequest $request): RedirectResponse
    {
        $pasien = $request->user()->pasien;

        $this->reservasiService->buatReservasi(
            $pasien,
            $request->validated(),
            $request->file('surat_rujukan')
        );

        return redirect()->route('pasien.reservasi.index')->with('success', 'Reservasi berhasil dibuat.');
    }

    public function show(Reservasi $reservasi): View
    {
        Gate::authorize('view', $reservasi);
        $reservasi->load(['pasien', 'jadwalDokter.dokter.poli']);

        return view('reservasi.show', compact('reservasi'));
    }

    public function edit(Reservasi $reservasi): View
    {
        Gate::authorize('update', $reservasi);
        $reservasi->load(['jadwalDokter.dokter.poli']);

        return view('pasien.reservasi.edit', compact('reservasi'));
    }

    public function update(UpdateReservasiRequest $request, Reservasi $reservasi): RedirectResponse
    {
        Gate::authorize('update', $reservasi);

        $this->reservasiService->perbaruiReservasi(
            $reservasi,
            $request->validated(),
            $request->file('surat_rujukan')
        );

        return redirect()->route('pasien.reservasi.show', $reservasi)->with('success', 'Reservasi berhasil diperbarui.');
    }

    public function updateStatus(UpdateStatusReservasiRequest $request, Reservasi $reservasi): RedirectResponse
    {
        $this->reservasiService->ubahStatus(
            $reservasi,
            $request->validated('status'),
            $request->validated('catatan_admin')
        );

        return redirect()->back()->with('success', 'Status reservasi berhasil diperbarui.');
    }

    public function batal(Reservasi $reservasi): RedirectResponse
    {
        Gate::authorize('update', $reservasi);

        $this->reservasiService->ubahStatus($reservasi, 'batal');

        return redirect()->route('pasien.reservasi.index')->with('success', 'Reservasi telah dibatalkan.');
    }

    public function destroy(Reservasi $reservasi): RedirectResponse
    {
        Gate::authorize('delete', $reservasi);

        $this->reservasiService->hapusReservasi($reservasi);

        $route = auth()->user()->isAdmin() ? 'admin.reservasi.index' : 'pasien.reservasi.index';

        return redirect()->route($route)->with('success', 'Reservasi berhasil dihapus.');
    }

    public function downloadRujukan(Reservasi $reservasi): StreamedResponse
    {
        Gate::authorize('downloadRujukan', $reservasi);

        if (! $reservasi->surat_rujukan || ! Storage::disk('local')->exists($reservasi->surat_rujukan)) {
            abort(404, 'Berkas surat rujukan tidak ditemukan.');
        }

        return Storage::disk('local')->download($reservasi->surat_rujukan);
    }
}
