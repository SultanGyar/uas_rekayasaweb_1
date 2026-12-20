<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Http\Requests\Reservasi\StoreReservasiRequest;
use App\Http\Requests\Reservasi\UpdateReservasiRequest;
use App\Http\Requests\Reservasi\UpdateStatusReservasiRequest;
use App\Http\Resources\ReservasiResource;
use App\Models\Reservasi;
use App\Services\ReservasiService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;

class ReservasiController extends Controller
{
    public function __construct(private ReservasiService $reservasiService)
    {
    }

    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        $status = $request->string('status')->trim()->toString();
        $tanggal = $request->string('tanggal')->trim()->toString();
        $cari = $request->string('cari')->trim()->toString();

        $query = Reservasi::with(['pasien', 'jadwalDokter.dokter.poli'])
            ->when(! $user->isAdmin(), fn ($q) => $q->where('pasien_id', $user->pasien?->id))
            ->when($status !== '', fn ($q) => $q->where('status', $status))
            ->when($tanggal !== '', fn ($q) => $q->whereDate('tanggal_kunjungan', $tanggal))
            ->when($cari !== '', fn ($q) => $q->where('kode_reservasi', 'like', "%{$cari}%"))
            ->latest();

        $paginated = $query->paginate((int) $request->input('per_page', 10));

        return response()->json([
            'success' => true,
            'message' => 'Daftar reservasi berhasil diambil.',
            'data' => [
                'items' => ReservasiResource::collection($paginated->items()),
                'meta' => [
                    'current_page' => $paginated->currentPage(),
                    'last_page' => $paginated->lastPage(),
                    'per_page' => $paginated->perPage(),
                    'total' => $paginated->total(),
                ],
            ],
        ], 200);
    }

    public function show(Reservasi $reservasi): JsonResponse
    {
        Gate::authorize('view', $reservasi);
        $reservasi->load(['pasien', 'jadwalDokter.dokter.poli']);

        return response()->json([
            'success' => true,
            'message' => 'Detail reservasi berhasil diambil.',
            'data' => new ReservasiResource($reservasi),
        ], 200);
    }

    public function store(StoreReservasiRequest $request): JsonResponse
    {
        $pasien = $request->user()->pasien;
        if (! $pasien) {
            return response()->json([
                'success' => false,
                'message' => 'Hanya akun pasien yang dapat membuat reservasi.',
                'data' => null,
            ], 403);
        }

        $reservasi = $this->reservasiService->buatReservasi(
            $pasien,
            $request->validated(),
            $request->file('surat_rujukan')
        );

        $reservasi->load(['pasien', 'jadwalDokter.dokter.poli']);

        return response()->json([
            'success' => true,
            'message' => 'Reservasi berhasil dibuat.',
            'data' => new ReservasiResource($reservasi),
        ], 201);
    }

    public function update(UpdateReservasiRequest $request, Reservasi $reservasi): JsonResponse
    {
        Gate::authorize('update', $reservasi);

        $updated = $this->reservasiService->perbaruiReservasi(
            $reservasi,
            $request->validated(),
            $request->file('surat_rujukan')
        );

        return response()->json([
            'success' => true,
            'message' => 'Reservasi berhasil diperbarui.',
            'data' => new ReservasiResource($updated),
        ], 200);
    }

    public function destroy(Reservasi $reservasi): JsonResponse
    {
        Gate::authorize('delete', $reservasi);

        $this->reservasiService->hapusReservasi($reservasi);

        return response()->json([
            'success' => true,
            'message' => 'Reservasi berhasil dihapus.',
            'data' => null,
        ], 200);
    }

    public function ubahStatus(UpdateStatusReservasiRequest $request, Reservasi $reservasi): JsonResponse
    {
        $updated = $this->reservasiService->ubahStatus(
            $reservasi,
            $request->validated('status'),
            $request->validated('catatan_admin')
        );

        return response()->json([
            'success' => true,
            'message' => 'Status reservasi berhasil diperbarui.',
            'data' => new ReservasiResource($updated),
        ], 200);
    }
}
