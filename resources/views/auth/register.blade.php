@extends('layouts.app')

@section('title', 'Daftar Pasien - KlinikQ')

@section('content')
<div class="card auth-box-wide">
    <img src="{{ asset('images/logo-klinikq.png') }}" alt="KlinikQ" class="auth-logo">
    <h1 style="text-align: center;">Pendaftaran Akun Pasien</h1>
    <p class="text-muted" style="margin-bottom: 16px; text-align: center;">Lengkapi data diri untuk melakukan reservasi poliklinik.</p>

    <form action="{{ route('register') }}" method="POST">
        @csrf
        <div class="form-row">
            <div class="form-group">
                <label for="name">Nama Lengkap</label>
                <input type="text" id="name" name="name" class="form-control" value="{{ old('name') }}" required>
                @error('name')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="nik">NIK (16 Digit)</label>
                <input type="text" id="nik" name="nik" class="form-control" value="{{ old('nik') }}" maxlength="16" required>
                @error('nik')<div class="error-text">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="email">Email</label>
                <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required>
                @error('email')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="no_hp">Nomor HP</label>
                <input type="text" id="no_hp" name="no_hp" class="form-control" value="{{ old('no_hp') }}" required>
                @error('no_hp')<div class="error-text">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="tanggal_lahir">Tanggal Lahir</label>
                <input type="date" id="tanggal_lahir" name="tanggal_lahir" class="form-control" value="{{ old('tanggal_lahir') }}" required>
                @error('tanggal_lahir')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="jenis_kelamin">Jenis Kelamin</label>
                <select id="jenis_kelamin" name="jenis_kelamin" class="form-control" required>
                    <option value="">-- Pilih --</option>
                    <option value="L" {{ old('jenis_kelamin') === 'L' ? 'selected' : '' }}>Laki-laki</option>
                    <option value="P" {{ old('jenis_kelamin') === 'P' ? 'selected' : '' }}>Perempuan</option>
                </select>
                @error('jenis_kelamin')<div class="error-text">{{ $message }}</div>@enderror
            </div>
        </div>

        <div class="form-group">
            <label for="alamat">Alamat</label>
            <textarea id="alamat" name="alamat" class="form-control" rows="2" required>{{ old('alamat') }}</textarea>
            @error('alamat')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-row">
            <div class="form-group">
                <label for="password">Kata Sandi</label>
                <input type="password" id="password" name="password" class="form-control" required>
                @error('password')<div class="error-text">{{ $message }}</div>@enderror
            </div>
            <div class="form-group">
                <label for="password_confirmation">Konfirmasi Kata Sandi</label>
                <input type="password" id="password_confirmation" name="password_confirmation" class="form-control" required>
            </div>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Daftar</button>
    </form>

    <p class="text-muted" style="margin-top: 14px; text-align: center;">
        Sudah punya akun? <a href="{{ route('login') }}">Masuk di sini</a>
    </p>
</div>
@endsection
