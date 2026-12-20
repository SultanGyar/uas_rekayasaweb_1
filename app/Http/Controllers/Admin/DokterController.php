<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Dokter\StoreDokterRequest;
use App\Http\Requests\Dokter\UpdateDokterRequest;
use App\Models\Dokter;
use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DokterController extends Controller
{
    public function index(Request $request): View
    {
        $cari = $request->string('cari')->trim()->toString();

        $dokter = Dokter::with('poli')
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where('nama_dokter', 'like', "%{$cari}%")
                    ->orWhere('spesialisasi', 'like', "%{$cari}%")
                    ->orWhere('no_str', 'like', "%{$cari}%");
            })
            ->orderBy('nama_dokter')
            ->paginate(10)
            ->withQueryString();

        return view('admin.dokter.index', compact('dokter', 'cari'));
    }

    public function create(): View
    {
        $poli = Poli::orderBy('nama_poli')->get();

        return view('admin.dokter.create', compact('poli'));
    }

    public function store(StoreDokterRequest $request): RedirectResponse
    {
        Dokter::create($request->validated());

        return redirect()->route('admin.dokter.index')->with('success', 'Data dokter berhasil ditambahkan.');
    }

    public function show(Dokter $dokter): View
    {
        $dokter->load(['poli', 'jadwalDokter']);

        return view('admin.dokter.show', compact('dokter'));
    }

    public function edit(Dokter $dokter): View
    {
        $poli = Poli::orderBy('nama_poli')->get();

        return view('admin.dokter.edit', compact('dokter', 'poli'));
    }

    public function update(UpdateDokterRequest $request, Dokter $dokter): RedirectResponse
    {
        $dokter->update($request->validated());

        return redirect()->route('admin.dokter.index')->with('success', 'Data dokter berhasil diperbarui.');
    }

    public function destroy(Dokter $dokter): RedirectResponse
    {
        $dokter->delete();

        return redirect()->route('admin.dokter.index')->with('success', 'Data dokter berhasil dihapus.');
    }
}
