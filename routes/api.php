<?php

use App\Http\Controllers\Api\V1\AuthController;
use App\Http\Controllers\Api\V1\PoliController;
use App\Http\Controllers\Api\V1\ReservasiController;
use Illuminate\Support\Facades\Route;

Route::prefix('v1')->group(function () {
    Route::post('/login', [AuthController::class, 'login'])->middleware('throttle:5,1');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/logout', [AuthController::class, 'logout']);
        Route::get('/poli', [PoliController::class, 'index']);

        Route::apiResource('reservasi', ReservasiController::class);
        Route::patch('/reservasi/{reservasi}/status', [ReservasiController::class, 'ubahStatus'])
            ->middleware('role:admin');
    });
});
