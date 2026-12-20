@extends('layouts.app')

@section('title', 'Ubah Reservasi - KlinikQ')

@section('content')
<div class="card" style="max-width: 680px;">
    <h1>Ubah Reservasi ({{ $reservasi->kode_reservasi }})</h1>
    <p class="text-muted">
        {{ $reservasi->jadwalDokter->dokter->poli->nama_poli }} - {{ $reservasi->jadwalDokter->dokter->nama_dokter }}
        ({{ $reservasi->tanggal_kunjungan->format('d/m/Y') }})
    </p>

    <form action="{{ route('pasien.reservasi.update', $reservasi) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')
        <div class="form-group">
            <label for="keluhan">Keluhan</label>
            <textarea id="keluhan" name="keluhan" class="form-control" rows="3" required>{{ old('keluhan', $reservasi->keluhan) }}</textarea>
            @error('keluhan')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="surat_rujukan">Ganti Surat Rujukan (Opsional, PDF/JPG maks. 2 MB)</label>
            <input type="file" id="surat_rujukan" name="surat_rujukan" class="form-control" accept=".pdf,.jpg,.jpeg">
            @if($reservasi->surat_rujukan)
                <div class="text-muted" style="margin-top: 4px;">
                    Berkas saat ini tersedia (<a href="{{ route('reservasi.rujukan.download', $reservasi) }}">Unduh</a>). Mengunggah berkas baru akan menghapus berkas lama.
                </div>
            @endif
            @error('surat_rujukan')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="actions-inline">
            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('pasien.reservasi.show', $reservasi) }}" class="btn btn-secondary">Kembali</a>
        </div>
    </form>
</div>
@endsection
