<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Dokter;
use App\Models\JadwalDokter;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class JadwalDokterController extends Controller
{
    public function index(Request $request): View
    {
        $cari = $request->string('cari')->trim()->toString();

        $jadwal = JadwalDokter::with('dokter.poli')
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where('hari', 'like', "%{$cari}%")
                    ->orWhereHas('dokter', fn ($d) => $d->where('nama_dokter', 'like', "%{$cari}%"));
            })
            ->orderBy('hari')
            ->orderBy('jam_mulai')
            ->paginate(10)
            ->withQueryString();

        return view('admin.jadwal.index', compact('jadwal', 'cari'));
    }

    public function create(): View
    {
        $dokter = Dokter::with('poli')->orderBy('nama_dokter')->get();

        return view('admin.jadwal.create', compact('dokter'));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'dokter_id' => ['required', 'exists:dokter,id'],
            'hari' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'jam_mulai' => ['required', 'date_format:H:i'],
            'jam_selesai' => ['required', 'date_format:H:i', 'after:jam_mulai'],
            'is_aktif' => ['nullable', 'boolean'],
        ], [
            'dokter_id.required' => 'Dokter wajib dipilih.',
            'hari.required' => 'Hari wajib dipilih.',
            'jam_mulai.required' => 'Jam mulai wajib diisi.',
            'jam_selesai.after' => 'Jam selesai harus setelah jam mulai.',
        ]);

        $data['is_aktif'] = $request->boolean('is_aktif');
        JadwalDokter::create($data);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal dokter berhasil ditambahkan.');
    }

    public function edit(JadwalDokter $jadwal): View
    {
        $dokter = Dokter::with('poli')->orderBy('nama_dokter')->get();

        return view('admin.jadwal.edit', compact('jadwal', 'dokter'));
    }

    public function update(Request $request, JadwalDokter $jadwal): RedirectResponse
    {
        $data = $request->validate([
            'dokter_id' => ['required', 'exists:dokter,id'],
            'hari' => ['required', 'in:Senin,Selasa,Rabu,Kamis,Jumat,Sabtu'],
            'jam_mulai' => ['required'],
            'jam_selesai' => ['required', 'after:jam_mulai'],
            'is_aktif' => ['nullable', 'boolean'],
        ]);

        $data['is_aktif'] = $request->boolean('is_aktif');
        $jadwal->update($data);

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal dokter berhasil diperbarui.');
    }

    public function destroy(JadwalDokter $jadwal): RedirectResponse
    {
        $jadwal->delete();

        return redirect()->route('admin.jadwal.index')->with('success', 'Jadwal dokter berhasil dihapus.');
    }
}
