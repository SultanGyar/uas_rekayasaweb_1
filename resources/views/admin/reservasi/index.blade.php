@extends('layouts.app')

@section('title', 'Kelola Reservasi - KlinikQ')

@section('content')
<div class="card">
    <div class="card-header">
        <h1>Daftar Reservasi Pasien</h1>
    </div>

    <form action="{{ route('admin.reservasi.index') }}" method="GET" class="search-bar">
        <input type="text" name="cari" class="form-control" placeholder="Cari kode atau nama pasien..." value="{{ $cari }}">
        <select name="status" class="form-control" style="max-width: 180px;">
            <option value="">Semua Status</option>
            @foreach(['menunggu', 'dikonfirmasi', 'selesai', 'batal'] as $st)
                <option value="{{ $st }}" {{ $status === $st ? 'selected' : '' }}>{{ ucfirst($st) }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-secondary">Filter</button>
        @if($cari !== '' || $status !== '')
            <a href="{{ route('admin.reservasi.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pasien</th>
                    <th>Poli & Dokter</th>
                    <th>Tanggal Kunjungan</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($reservasi as $r)
                    <tr>
                        <td><a href="{{ route('admin.reservasi.show', $r) }}">{{ $r->kode_reservasi }}</a></td>
                        <td>
                            {{ $r->pasien->nama_lengkap }}<br>
                            <span class="text-muted">{{ $r->pasien->no_hp }}</span>
                        </td>
                        <td>
                            {{ $r->jadwalDokter->dokter->poli->nama_poli }}<br>
                            <span class="text-muted">{{ $r->jadwalDokter->dokter->nama_dokter }}</span>
                        </td>
                        <td>
                            {{ $r->tanggal_kunjungan->format('d/m/Y') }}<br>
                            <span class="text-muted">{{ $r->jadwalDokter->hari }}, {{ substr($r->jadwalDokter->jam_mulai, 0, 5) }}</span>
                        </td>
                        <td><span class="badge badge-{{ $r->status }}">{{ $r->status }}</span></td>
                        <td>
                            <div class="actions-inline">
                                <a href="{{ route('admin.reservasi.show', $r) }}" class="btn btn-secondary btn-sm">Detail</a>
                                <form action="{{ route('admin.reservasi.destroy', $r) }}" method="POST" onsubmit="return confirm('Hapus data reservasi ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted">Belum ada data reservasi.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $reservasi->links() }}
</div>
@endsection
