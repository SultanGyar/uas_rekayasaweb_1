<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Resources\PoliResource;
use App\Models\Poli;
use Illuminate\Http\JsonResponse;

class PoliController extends Controller
{
    public function index(): JsonResponse
    {
        $poli = Poli::with('dokter')->orderBy('nama_poli')->get();

        return response()->json([
            'success' => true,
            'message' => 'Daftar poli berhasil diambil.',
            'data' => PoliResource::collection($poli),
        ], 200);
    }
}
