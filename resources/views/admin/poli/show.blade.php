@extends('layouts.app')

@section('title', 'Detail Poli - KlinikQ')

@section('content')
<div class="card">
    <div class="card-header">
        <h1>{{ $poli->nama_poli }} ({{ $poli->kode_poli }})</h1>
        <a href="{{ route('admin.poli.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
    <p>{{ $poli->deskripsi ?: 'Tidak ada deskripsi.' }}</p>

    <h3 style="margin-top: 20px;">Daftar Dokter</h3>
    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama Dokter</th>
                    <th>Spesialisasi</th>
                    <th>No. STR</th>
                    <th>Kuota Harian</th>
                </tr>
            </thead>
            <tbody>
                @forelse($poli->dokter as $d)
                    <tr>
                        <td>{{ $d->nama_dokter }}</td>
                        <td>{{ $d->spesialisasi }}</td>
                        <td>{{ $d->no_str }}</td>
                        <td>{{ $d->kuota_harian }} pasien/hari</td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-muted">Belum ada dokter di poli ini.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>
@endsection
