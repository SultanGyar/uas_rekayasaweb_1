@extends('layouts.app')

@section('title', 'Ubah Jadwal - KlinikQ')

@section('content')
<div class="card" style="max-width: 600px;">
    <h1>Ubah Jadwal Dokter</h1>

    <form action="{{ route('admin.jadwal.update', $jadwal) }}" method="POST">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="dokter_id">Dokter</label>
            <select id="dokter_id" name="dokter_id" class="form-control" required>
                @foreach($dokter as $d)
                    <option value="{{ $d->id }}" {{ old('dokter_id', $jadwal->dokter_id) == $d->id ? 'selected' : '' }}>
                        {{ $d->nama_dokter }} ({{ $d->poli->nama_poli }})
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="hari">Hari</label>
            <select id="hari" name="hari" class="form-control" required>
                @foreach(['Senin', 'Selasa', 'Rabu', 'Kamis', 'Jumat', 'Sabtu'] as $hari)
                    <option value="{{ $hari }}" {{ old('hari', $jadwal->hari) === $hari ? 'selected' : '' }}>{{ $hari }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="jam_mulai">Jam Mulai</label>
                <input type="time" id="jam_mulai" name="jam_mulai" class="form-control" value="{{ old('jam_mulai', substr($jadwal->jam_mulai, 0, 5)) }}" required>
            </div>
            <div class="form-group">
                <label for="jam_selesai">Jam Selesai</label>
                <input type="time" id="jam_selesai" name="jam_selesai" class="form-control" value="{{ old('jam_selesai', substr($jadwal->jam_selesai, 0, 5)) }}" required>
            </div>
        </div>

        <div class="form-group">
            <label style="font-weight: normal; display: flex; align-items: center; gap: 6px;">
                <input type="checkbox" name="is_aktif" value="1" {{ old('is_aktif', $jadwal->is_aktif) ? 'checked' : '' }}> Jadwal Aktif
            </label>
        </div>

        <div class="actions-inline">
            <button type="submit" class="btn btn-primary">Perbarui</button>
            <a href="{{ route('admin.jadwal.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
