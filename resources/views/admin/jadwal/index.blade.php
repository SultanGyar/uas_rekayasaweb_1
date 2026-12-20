@extends('layouts.app')

@section('title', 'Jadwal Dokter - KlinikQ')

@section('content')
<div class="card">
    <div class="card-header">
        <h1>Jadwal Praktik Dokter</h1>
        <a href="{{ route('admin.jadwal.create') }}" class="btn btn-primary">Tambah Jadwal</a>
    </div>

    <form action="{{ route('admin.jadwal.index') }}" method="GET" class="search-bar">
        <input type="text" name="cari" class="form-control" placeholder="Cari hari atau nama dokter..." value="{{ $cari }}">
        <button type="submit" class="btn btn-secondary">Cari</button>
        @if($cari !== '')
            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">Reset</a>
        @endif
    </form>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Dokter</th>
                    <th>Poli</th>
                    <th>Hari</th>
                    <th>Jam</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse($jadwal as $item)
                    <tr>
                        <td>{{ $item->dokter->nama_dokter }}</td>
                        <td>{{ $item->dokter->poli->nama_poli }}</td>
                        <td>{{ $item->hari }}</td>
                        <td>{{ substr($item->jam_mulai, 0, 5) }} - {{ substr($item->jam_selesai, 0, 5) }}</td>
                        <td>{{ $item->is_aktif ? 'Aktif' : 'Nonaktif' }}</td>
                        <td>
                            <div class="actions-inline">
                                <a href="{{ route('admin.jadwal.edit', $item) }}" class="btn btn-secondary btn-sm">Ubah</a>
                                <form action="{{ route('admin.jadwal.destroy', $item) }}" method="POST" onsubmit="return confirm('Hapus jadwal ini?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="text-muted">Belum ada jadwal dokter.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    {{ $jadwal->links() }}
</div>
@endsection
