@extends('layouts.app')

@section('title', 'Detail Reservasi - KlinikQ')

@section('content')
<div class="card" style="max-width: 760px;">
    <div class="card-header">
        <div>
            <h1>Detail Reservasi: {{ $reservasi->kode_reservasi }}</h1>
            <span class="badge badge-{{ $reservasi->status }}">{{ $reservasi->status }}</span>
        </div>
        <a href="{{ auth()->user()->isAdmin() ? route('admin.reservasi.index') : route('pasien.reservasi.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <table>
        <tbody>
            <tr>
                <th style="width: 200px;">Pasien</th>
                <td>{{ $reservasi->pasien->nama_lengkap }} - NIK {{ $reservasi->pasien->nik }}</td>
            </tr>
            <tr>
                <th>Poli</th>
                <td>{{ $reservasi->jadwalDokter->dokter->poli->nama_poli }}</td>
            </tr>
            <tr>
                <th>Dokter</th>
                <td>{{ $reservasi->jadwalDokter->dokter->nama_dokter }}</td>
            </tr>
            <tr>
                <th>Tanggal Kunjungan</th>
                <td>{{ $reservasi->tanggal_kunjungan->format('d/m/Y') }} &middot; {{ $reservasi->jadwalDokter->hari }}, {{ substr($reservasi->jadwalDokter->jam_mulai, 0, 5) }} - {{ substr($reservasi->jadwalDokter->jam_selesai, 0, 5) }}</td>
            </tr>
            <tr>
                <th>Keluhan</th>
                <td>{{ $reservasi->keluhan }}</td>
            </tr>
            <tr>
                <th>Surat Rujukan</th>
                <td>
                    @if($reservasi->surat_rujukan)
                        <a href="{{ route('reservasi.rujukan.download', $reservasi) }}" class="btn btn-secondary btn-sm">Unduh Surat Rujukan</a>
                    @else
                        <span class="text-muted">Tidak ada lampiran</span>
                    @endif
                </td>
            </tr>
            <tr>
                <th>Catatan Admin</th>
                <td>{{ $reservasi->catatan_admin ?: '-' }}</td>
            </tr>
        </tbody>
    </table>

    @if(auth()->user()->isAdmin() && in_array($reservasi->status, ['menunggu', 'dikonfirmasi']))
        <div style="margin-top: 20px; padding-top: 16px; border-top: 1px solid #e2e8f0;">
            <h3>Proses Status Reservasi</h3>
            <form action="{{ route('admin.reservasi.status', $reservasi) }}" method="POST">
                @csrf
                @method('PATCH')
                <div class="form-row">
                    <div class="form-group">
                        <label for="status">Ubah Status Menjadi</label>
                        <select id="status" name="status" class="form-control" required>
                            @if($reservasi->status === 'menunggu')
                                <option value="dikonfirmasi">Dikonfirmasi</option>
                                <option value="batal">Batal</option>
                            @elseif($reservasi->status === 'dikonfirmasi')
                                <option value="selesai">Selesai</option>
                                <option value="batal">Batal</option>
                            @endif
                        </select>
                    </div>
                    <div class="form-group">
                        <label for="catatan_admin">Catatan Admin, opsional</label>
                        <input type="text" id="catatan_admin" name="catatan_admin" class="form-control" value="{{ old('catatan_admin', $reservasi->catatan_admin) }}">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary">Simpan Status</button>
            </form>
        </div>
    @endif

    @if(!auth()->user()->isAdmin() && $reservasi->status === 'menunggu')
        <div class="actions-inline" style="margin-top: 20px;">
            <a href="{{ route('pasien.reservasi.edit', $reservasi) }}" class="btn btn-secondary">Ubah Keluhan / Rujukan</a>
            <form action="{{ route('pasien.reservasi.batal', $reservasi) }}" method="POST" onsubmit="return confirm('Batalkan reservasi ini?')">
                @csrf
                @method('PATCH')
                <button type="submit" class="btn btn-danger">Batalkan Reservasi</button>
            </form>
        </div>
    @endif
</div>
@endsection
