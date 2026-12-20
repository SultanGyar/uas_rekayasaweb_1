@extends('layouts.app')

@section('title', 'Detail Dokter - KlinikQ')

@section('content')
<div class="card">
    <div class="card-header">
        <h1>{{ $dokter->nama_dokter }}</h1>
        <a href="{{ route('admin.dokter.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
    <p>
        <strong>Poli:</strong> {{ $dokter->poli->nama_poli }}<br>
        <strong>Spesialisasi:</strong> {{ $dokter->spesialisasi }}<br>
        <strong>No. STR:</strong> {{ $dokter->no_str }}<br>
        <strong>Kuota Harian:</strong> {{ $dokter->kuota_harian }} pasien/hari
    </p>

    <h3 style="margin-top: 20px;">Jadwal Praktik</h3>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Hari</th>
                    <th>Jam Mulai</th>
                    <th>Jam Selesai</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dokter->jadwalDokter as $j)
                    <tr>
                        <td>{{ $j->hari }}</td>
                        <td>{{ substr($j->jam_mulai, 0, 5) }}</td>
                        <td>{{ substr($j->jam_selesai, 0, 5) }}</td>
                        <td>{{ $j->is_aktif ? 'Aktif' : 'Nonaktif' }}</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted">Belum ada jadwal praktik.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
