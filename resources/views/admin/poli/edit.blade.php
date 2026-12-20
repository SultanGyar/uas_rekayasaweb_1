@extends('layouts.app')

@section('title', 'Ubah Poli - KlinikQ')

@section('content')
<div class="card" style="max-width: 600px;">
    <h1>Ubah Poliklinik</h1>

    <form action="{{ route('admin.poli.update', $poli) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="kode_poli">Kode Poli</label>
            <input type="text" id="kode_poli" name="kode_poli" class="form-control" value="{{ old('kode_poli', $poli->kode_poli) }}" required>
            @error('kode_poli')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="nama_poli">Nama Poli</label>
            <input type="text" id="nama_poli" name="nama_poli" class="form-control" value="{{ old('nama_poli', $poli->nama_poli) }}" required>
            @error('nama_poli')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="deskripsi">Deskripsi</label>
            <textarea id="deskripsi" name="deskripsi" class="form-control" rows="3">{{ old('deskripsi', $poli->deskripsi) }}</textarea>
            @error('deskripsi')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="actions-inline">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.poli.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
