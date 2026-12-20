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
        <h2>Reservasi Terbaru (via REST API)</h2>
        <div class="actions-inline">
            <select id="filterStatus" class="form-control" style="width: auto;">
                <option value="">Semua Status</option>
                <option value="menunggu">Menunggu</option>
                <option value="dikonfirmasi">Dikonfirmasi</option>
                <option value="selesai">Selesai</option>
                <option value="batal">Batal</option>
            </select>
            <button type="button" id="btnMuatUlang" class="btn btn-secondary">Muat Ulang</button>
        </div>
    </div>

    <div id="apiLoading" class="text-muted" style="padding: 10px 0;">Memuat data dari API...</div>
    <div id="apiError" class="alert alert-danger" style="display: none;"></div>

    <div class="table-wrap">
        <table>
            <thead>
                <tr>
                    <th>Kode</th>
                    <th>Pasien</th>
                    <th>Poli & Dokter</th>
                    <th>Tanggal</th>
                    <th>Status</th>
                </tr>
            </thead>
            <tbody id="apiTableBody"></tbody>
        </table>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const loadingEl = document.getElementById('apiLoading');
    const errorEl = document.getElementById('apiError');
    const tbodyEl = document.getElementById('apiTableBody');
    const filterEl = document.getElementById('filterStatus');
    const btnMuatUlang = document.getElementById('btnMuatUlang');

    async function muatReservasi() {
        loadingEl.style.display = 'block';
        errorEl.style.display = 'none';
        tbodyEl.innerHTML = '';

        const status = filterEl.value;
        const url = status ? `/api/v1/reservasi?status=${encodeURIComponent(status)}&per_page=8` : '/api/v1/reservasi?per_page=8';

        try {
            const response = await fetch(url, {
                headers: {
                    'Accept': 'application/json',
                    'X-Requested-With': 'XMLHttpRequest'
                },
                credentials: 'same-origin'
            });

            const json = await response.json();

            if (!response.ok || !json.success) {
                throw new Error(json.message || 'Gagal memuat data dari server.');
            }

            const items = json.data.items || [];
            if (items.length === 0) {
                tbodyEl.innerHTML = '<tr><td colspan="5" class="text-muted">Tidak ada data reservasi.</td></tr>';
                return;
            }

            items.forEach(function (item) {
                const tr = document.createElement('tr');
                const dokterNama = item.jadwal && item.jadwal.dokter ? item.jadwal.dokter.nama_dokter : '-';
                const poliNama = item.jadwal && item.jadwal.dokter ? item.jadwal.dokter.poli : '-';
                const pasienNama = item.pasien ? item.pasien.nama_lengkap : '-';

                tr.innerHTML = `
                    <td><a href="/admin/reservasi/${item.id}">${escapeHtml(item.kode_reservasi)}</a></td>
                    <td>${escapeHtml(pasienNama)}</td>
                    <td>${escapeHtml(poliNama)}<br><span class="text-muted">${escapeHtml(dokterNama)}</span></td>
                    <td>${escapeHtml(item.tanggal_kunjungan)}</td>
                    <td><span class="badge badge-${escapeHtml(item.status)}">${escapeHtml(item.status)}</span></td>
                `;
                tbodyEl.appendChild(tr);
            });
        } catch (err) {
            errorEl.textContent = err.message || 'Terjadi kesalahan jaringan saat memanggil API.';
            errorEl.style.display = 'block';
        } finally {
            loadingEl.style.display = 'none';
        }
    }

    function escapeHtml(text) {
        const div = document.createElement('div');
        div.textContent = text ?? '';
        return div.innerHTML;
    }

    filterEl.addEventListener('change', muatReservasi);
    btnMuatUlang.addEventListener('click', muatReservasi);
    muatReservasi();
});
</script>
@endsection
