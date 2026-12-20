@extends('layouts.app')

@section('title', 'Masuk - KlinikQ')

@section('content')
<div class="card auth-box">
    <img src="{{ asset('images/logo-klinikq.png') }}" alt="KlinikQ" class="auth-logo">
    <h1 style="text-align: center;">Masuk ke KlinikQ</h1>
    <p class="text-muted" style="margin-bottom: 16px; text-align: center;">Sistem Reservasi Poliklinik</p>

    <form action="{{ route('login') }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="email">Email</label>
            <input type="email" id="email" name="email" class="form-control" value="{{ old('email') }}" required autofocus>
            @error('email')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label for="password">Kata Sandi</label>
            <input type="password" id="password" name="password" class="form-control" required>
            @error('password')<div class="error-text">{{ $message }}</div>@enderror
        </div>

        <div class="form-group">
            <label style="font-weight: normal; display: flex; align-items: center; gap: 6px;">
                <input type="checkbox" name="remember" value="1"> Ingat saya
            </label>
        </div>

        <button type="submit" class="btn btn-primary" style="width: 100%;">Masuk</button>
    </form>

    <p class="text-muted" style="margin-top: 14px; text-align: center;">
        Belum punya akun pasien? <a href="{{ route('register') }}">Daftar di sini</a>
    </p>
</div>
@endsection
