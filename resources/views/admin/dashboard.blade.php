@extends('layouts.app')

@section('title', 'Dashboard Admin - KlinikQ')

@section('content')
<div class="card">
    <h1>Dashboard Admin</h1>
    <p class="text-muted">Ringkasan operasional poliklinik KlinikQ.</p>
</div>

<div class="stats-grid">
    <div class="stat-box">
        <div class="stat-label">Total Poli</div>
        <div class="stat-value">{{ $stats['poli'] }}</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Total Dokter</div>
        <div class="stat-value">{{ $stats['dokter'] }}</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Reservasi Menunggu</div>
        <div class="stat-value">{{ $stats['menunggu'] }}</div>
    </div>
    <div class="stat-box">
        <div class="stat-label">Reservasi Dikonfirmasi</div>
        <div class="stat-value">{{ $stats['dikonfirmasi'] }}</div>
    </div>
</div>

<div class="card">
    <div class="card-header">
        <h2>Daftar Reservasi Terbaru</h2>
    </div>
    <p class="text-muted">Gunakan menu di atas untuk mengelola data poli, dokter, jadwal, dan reservasi pasien.</p>
</div>
@endsection
