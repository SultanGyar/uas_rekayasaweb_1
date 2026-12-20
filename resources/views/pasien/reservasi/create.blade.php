@extends('layouts.app')

@section('title', 'Buat Reservasi - KlinikQ')

@section('content')
<div class="card" style="max-width: 680px;">
    <h1>Buat Reservasi Poliklinik</h1>

    <form action="{{ route('pasien.reservasi.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        <div class="form-group">
            <label for="jadwal_dokter_id">Pilih Jadwal Dokter</label>
            <select id="jadwal_dokter_id" name="jadwal_dokter_id" class="form-control" required>
                <option value="">-- Pilih Poli & Dokter --</option>
                @foreach($jadwal as $j)
                    <option value="{{ $j->id }}" {{ old('jadwal_dokter_id') == $j->id ? 'selected' : '' }}>
                        {{ $j->dokter->poli->nama_poli }} - {{ $j->dokter->nama_dokter }} ({{ $j->hari }}, {{ substr($j->jam_mulai, 0, 5) }}-{{ substr($j->jam_selesai, 0, 5) }} | Kuota: {{ $j->dokter->kuota_harian }}/hari)
                    </option>
                @endforeach
            </select>
            @error('jadwal_dokter_id')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="tanggal_kunjungan">Tanggal Kunjungan</label>
            <input type="date" id="tanggal_kunjungan" name="tanggal_kunjungan" class="form-control" value="{{ old('tanggal_kunjungan', now()->addDay()->toDateString()) }}" min="{{ now()->toDateString() }}" required>
            @error('tanggal_kunjungan')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="keluhan">Keluhan</label>
            <textarea id="keluhan" name="keluhan" class="form-control" rows="3" required>{{ old('keluhan') }}</textarea>
            @error('keluhan')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="surat_rujukan">Surat Rujukan (Opsional, PDF/JPG maks. 2 MB)</label>
            <input type="file" id="surat_rujukan" name="surat_rujukan" class="form-control" accept=".pdf,.jpg,.jpeg">
            @error('surat_rujukan')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="actions-inline">
            <button type="submit" class="btn btn-primary">Kirim Reservasi</button>
            <a href="{{ route('pasien.reservasi.index') }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
