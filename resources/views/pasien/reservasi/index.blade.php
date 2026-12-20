@extends('layouts.app')

@section('title', 'Reservasi Saya - KlinikQ')

@section('content')
<div class="card">
    <div class="card-header">
        <h1>Riwayat Reservasi Saya</h1>
        <a href="{{ route('pasien.reservasi.create') }}" class="btn btn-primary">Buat Reservasi</a>
    </div>

    <form action="{{ route('pasien.reservasi.index') }}" method="GET" class="search-bar">
        <input type="text" name="cari" class="form-control" placeholder="Cari kode reservasi..." value="{{ $cari }}">
        <button type="submit" class="btn btn-secondary">Cari</button>
        @if($cari !== '')
            <a href="{{ route('pasien.reservasi.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Poli & Dokter</th>
                    <th>Tanggal & Jadwal</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasi as $r)
                    <tr>
                        <td><a href="{{ route('pasien.reservasi.show', $r) }}">{{ $r->kode_reservasi }}</a></td>
                        <td>
                            {{ $r->jadwalDokter->dokter->poli->nama_poli }}<br>
                            <span class="text-muted">{{ $r->jadwalDokter->dokter->nama_dokter }}</span>
                        </td>
                        <td>
                            {{ $r->tanggal_kunjungan->format('d/m/Y') }}<br>
                            <span class="text-muted">{{ $r->jadwalDokter->hari }}, {{ substr($r->jadwalDokter->jam_mulai, 0, 5) }} - {{ substr($r->jadwalDokter->jam_selesai, 0, 5) }}</span>
                        </td>
                        <td><span class="badge badge-{{ $r->status }}">{{ $r->status }}</span></td>
                        <td>
                            <div class="actions-inline">
                                <a href="{{ route('pasien.reservasi.show', $r) }}" class="btn btn-secondary btn-sm">Detail</a>
                                @if($r->status === 'menunggu')
                                    <a href="{{ route('pasien.reservasi.edit', $r) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                @endif
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="text-muted">Belum ada reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $reservasi->links() }}
</div>
@endsection
