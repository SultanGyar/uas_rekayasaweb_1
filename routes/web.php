<?php

use App\Http\Controllers\Admin\DokterController;
use App\Http\Controllers\Admin\JadwalDokterController;
use App\Http\Controllers\Admin\PoliController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ReservasiController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    if (auth()->check()) {
        return auth()->user()->isAdmin()
            ? redirect()->route('admin.dashboard')
            : redirect()->route('pasien.dashboard');
    }

    return redirect()->route('login');
});

Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register']);
});

Route::post('/logout', [AuthController::class, 'logout'])->middleware('auth')->name('logout');

Route::middleware('auth')->group(function () {
    Route::get('/reservasi/{reservasi}/rujukan', [ReservasiController::class, 'downloadRujukan'])
        ->name('reservasi.rujukan.download');
});

Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'admin'])->name('dashboard');
    Route::resource('poli', PoliController::class);
    Route::resource('dokter', DokterController::class);
    Route::resource('jadwal', JadwalDokterController::class)->except(['show']);

    Route::get('/reservasi', [ReservasiController::class, 'adminIndex'])->name('reservasi.index');
    Route::get('/reservasi/{reservasi}', [ReservasiController::class, 'show'])->name('reservasi.show');
    Route::patch('/reservasi/{reservasi}/status', [ReservasiController::class, 'updateStatus'])->name('reservasi.status');
    Route::delete('/reservasi/{reservasi}', [ReservasiController::class, 'destroy'])->name('reservasi.destroy');
});

Route::middleware(['auth', 'role:pasien'])->prefix('pasien')->name('pasien.')->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'pasien'])->name('dashboard');
    Route::resource('reservasi', ReservasiController::class)
        ->except(['index'])
        ->names([
            'create' => 'reservasi.create',
            'store' => 'reservasi.store',
            'show' => 'reservasi.show',
            'edit' => 'reservasi.edit',
            'update' => 'reservasi.update',
            'destroy' => 'reservasi.destroy',
        ]);
    Route::get('/reservasi', [ReservasiController::class, 'pasienIndex'])->name('reservasi.index');
    Route::patch('/reservasi/{reservasi}/batal', [ReservasiController::class, 'batal'])->name('reservasi.batal');
});
