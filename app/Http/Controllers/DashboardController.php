<?php

namespace App\Http\Controllers;

use App\Models\Dokter;
use App\Models\Poli;
use App\Models\Reservasi;
use Illuminate\Http\Request;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function admin(): View
    {
        $stats = [
            'poli' => Poli::count(),
            'dokter' => Dokter::count(),
            'menunggu' => Reservasi::where('status', 'menunggu')->count(),
            'dikonfirmasi' => Reservasi::where('status', 'dikonfirmasi')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    public function pasien(Request $request): View
    {
        $pasien = $request->user()->pasien;

        $reservasiTerbaru = Reservasi::with(['jadwalDokter.dokter.poli'])
            ->where('pasien_id', $pasien->id)
            ->latest()
            ->take(5)
            ->get();

        $ringkasan = [
            'total' => Reservasi::where('pasien_id', $pasien->id)->count(),
            'menunggu' => Reservasi::where('pasien_id', $pasien->id)->where('status', 'menunggu')->count(),
            'dikonfirmasi' => Reservasi::where('pasien_id', $pasien->id)->where('status', 'dikonfirmasi')->count(),
        ];

        return view('pasien.dashboard', compact('pasien', 'reservasiTerbaru', 'ringkasan'));
    }
}
