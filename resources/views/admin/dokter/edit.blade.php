@extends('layouts.app')

@section('title', 'Ubah Dokter - KlinikQ')

@section('content')
<div class="card" style="max-width: 600px;">
    <h1>Ubah Data Dokter</h1>

    <form action="{{ route('admin.dokter.update', $dokter) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="poli_id">Poli</label>
            <select id="poli_id" name="poli_id" class="form-control" required>
                @foreach($poli as $p)
                    <option value="{{ $p->id }}" {{ old('poli_id', $dokter->poli_id) == $p->id ? 'selected' : '' }}>{{ $p->nama_poli }}</option>
                @endforeach
            </select>
            @error('poli_id')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="nama_dokter">Nama Dokter</label>
            <input type="text" id="nama_dokter" name="nama_dokter" class="form-control" value="{{ old('nama_dokter', $dokter->nama_dokter) }}" required>
            @error('nama_dokter')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="spesialisasi">Spesialisasi</label>
            <input type="text" id="spesialisasi" name="spesialisasi" class="form-control" value="{{ old('spesialisasi', $dokter->spesialisasi) }}" required>
            @error('spesialisasi')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="no_str">Nomor STR</label>
                <input type="text" id="no_str" name="no_str" class="form-control" value="{{ old('no_str', $dokter->no_str) }}" required>
                @error('no_str')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="kuota_harian">Kuota Harian</label>
                <input type="number" id="kuota_harian" name="kuota_harian" class="form-control" value="{{ old('kuota_harian', $dokter->kuota_harian) }}" min="1" required>
                @error('kuota_harian')<div class="error-text">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="actions-inline">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.dokter.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
