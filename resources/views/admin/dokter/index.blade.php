@extends('layouts.app')

@section('title', 'Data Dokter - KlinikQ')

@section('content')
<div class="card">
    <div class="card-header">
        <h1>Data Dokter</h1>
        <a href="{{ route('admin.dokter.create') }}" class="btn btn-primary">Tambah Dokter</a>
    </div>

    <form action="{{ route('admin.dokter.index') }}" method="GET" class="search-bar">
        <input type="text" name="cari" class="form-control" placeholder="Cari nama, spesialisasi, atau STR..." value="{{ $cari }}">
        <button type="submit" class="btn btn-secondary">Cari</button>
        @if($cari !== '')
            <a href="{{ route('admin.dokter.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Nama Dokter</th>
                    <th>Poli</th>
                    <th>Spesialisasi</th>
                    <th>No. STR</th>
                    <th>Kuota/Hari</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($dokter as $item)
                    <tr>
                        <td><a href="{{ route('admin.dokter.show', $item) }}">{{ $item->nama_dokter }}</a></td>
                        <td>{{ $item->poli->nama_poli }}</td>
                        <td>{{ $item->spesialisasi }}</td>
                        <td>{{ $item->no_str }}</td>
                        <td>{{ $item->kuota_harian }}</td>
                        <td>
                            <div class="actions-inline">
                                <a href="{{ route('admin.dokter.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a>
                                <a href="{{ route('admin.dokter.edit', $item) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                <form action="{{ route('admin.dokter.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus dokter ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted">Data dokter belum tersedia.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $dokter->links() }}
</div>
@endsection
