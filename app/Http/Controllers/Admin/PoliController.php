<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Poli\StorePoliRequest;
use App\Http\Requests\Poli\UpdatePoliRequest;
use App\Models\Poli;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class PoliController extends Controller
{
    public function index(Request $request): View
    {
        $cari = $request->string('cari')->trim()->toString();

        $poli = Poli::withCount('dokter')
            ->when($cari !== '', function ($q) use ($cari) {
                $q->where('nama_poli', 'like', "%{$cari}%")
                    ->orWhere('kode_poli', 'like', "%{$cari}%");
            })
            ->orderBy('nama_poli')
            ->paginate(10)
            ->withQueryString();

        return view('admin.poli.index', compact('poli', 'cari'));
    }

    public function create(): View
    {
        return view('admin.poli.create');
    }

    public function store(StorePoliRequest $request): RedirectResponse
    {
        Poli::create($request->validated());

        return redirect()->route('admin.poli.index')->with('success', 'Data poli berhasil ditambahkan.');
    }

    public function show(Poli $poli): View
    {
        $poli->load(['dokter.jadwalDokter']);

        return view('admin.poli.show', compact('poli'));
    }

    public function edit(Poli $poli): View
    {
        return view('admin.poli.edit', compact('poli'));
    }

    public function update(UpdatePoliRequest $request, Poli $poli): RedirectResponse
    {
        $poli->update($request->validated());

        return redirect()->route('admin.poli.index')->with('success', 'Data poli berhasil diperbarui.');
    }

    public function destroy(Poli $poli): RedirectResponse
    {
        $poli->delete();

        return redirect()->route('admin.poli.index')->with('success', 'Data poli berhasil dihapus.');
    }
}
