@extends('layouts.app')

@section('title', 'Dashboard Pasien - KlinikQ')

@section('content')
<div class="card">
    <div class="card-header">
        <div>
            <h1>Halo, {{ $pasien->nama_lengkap }}</h1>
            <p class="text-muted" style="margin:0;">NIK: {{ $pasien->nik }} | No. HP: {{ $pasien->no_hp }}</p>
        </div>
        <a href="{{ route('pasien.reservasi.create') }}" class="btn btn-primary">Buat Reservasi Baru</a>
    </div>
</div>

<div class="stats-grid">
    <div class="stat-box">
        <div class="stat-label">Total Reservasi</div>
        <div class="stat-value">{{ $ringkasan['total'] }}</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Menunggu Konfirmasi</div>
        <div class="stat-value">{{ $ringkasan['menunggu'] }}</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Dikonfirmasi</div>
        <div class="stat-value">{{ $ringkasan['dikonfirmasi'] }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Reservasi Terbaru</h2>
        <a href="{{ route('pasien.reservasi.index') }}" class="btn btn-secondary btn-sm">Lihat Semua</a>
    </div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Tanggal</th>
                    <th>Poli & Dokter</th>
                    <th>Jadwal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasiTerbaru as $r)
                    <tr>
                        <td><a href="{{ route('pasien.reservasi.show', $r) }}">{{ $r->kode_reservasi }}</a></td>
                        <td>{{ $r->tanggal_kunjungan->format('d/m/Y') }}</td>
                        <td>
                            {{ $r->jadwalDokter->dokter->poli->nama_poli }}<br>
                            <span class="text-muted">{{ $r->jadwalDokter->dokter->nama_dokter }}</span>
                        </td>
                        <td>{{ $r->jadwalDokter->hari }}, {{ substr($r->jadwalDokter->jam_mulai, 0, 5) }} - {{ substr($r->jadwalDokter->jam_selesai, 0, 5) }}</td>
                        <td><span class="badge badge-{{ $r->status }}">{{ $r->status }}</span></td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-muted">Belum ada reservasi.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
