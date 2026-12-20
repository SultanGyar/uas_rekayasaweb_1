@extends('layouts.app')

@section('title', 'Data Poli - KlinikQ')

@section('content')
<div class="card">
    <div class="card-header">
        <h1>Data Poliklinik</h1>
        <a href="{{ route('admin.poli.create') }}" class="btn btn-primary">Tambah Poli</a>
    </div>

    <form action="{{ route('admin.poli.index') }}" method="GET" class="search-bar">
        <input type="text" name="cari" class="form-control" placeholder="Cari kode atau nama poli..." value="{{ $cari }}">
        <button type="submit" class="btn btn-secondary">Cari</button>
        @if($cari !== '')
            <a href="{{ route('admin.poli.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Nama Poli</th>
                    <th>Deskripsi</th>
                    <th>Jumlah Dokter</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($poli as $item)
                    <tr>
                        <td>{{ $item->kode_poli }}</td>
                        <td><a href="{{ route('admin.poli.show', $item) }}">{{ $item->nama_poli }}</a></td>
                        <td>{{ $item->deskripsi ?: '-' }}</td>
                        <td>{{ $item->dokter_count }}</td>
                        <td>
                            <div class="actions-inline">
                                <a href="{{ route('admin.poli.show', $item) }}" class="btn btn-secondary btn-sm">Detail</a>
                                <a href="{{ route('admin.poli.edit', $item) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                <form action="{{ route('admin.poli.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus poli ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-muted">Data poli belum tersedia.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $poli->links() }}
</div>
@endsection
