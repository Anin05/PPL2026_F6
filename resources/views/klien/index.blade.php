@extends('layouts.app')

@section('title', 'Master Klien')
@section('page_title', 'Master Klien')

@section('content')
<nav class="crumb">
    <span>CRM Klien &amp; Kontak</span>
    <span class="cur">Master Klien</span>
</nav>

<div class="page-head">
    <div>
        <h1>Master Klien</h1>
        <p>Kelola data perusahaan klien dan seluruh kontak bisnis Anda.</p>
    </div>
    <a class="btn btn-primary" href="{{ route('klien.create') }}">Tambah Klien</a>
</div>

<div class="cards-3">
    <div class="stat"><div><div class="stat-l">Total Klien</div>
        <div class="stat-v"><b id="st-total">-</b><span>Perusahaan terdaftar</span></div></div></div>
    <div class="stat"><div><div class="stat-l">Aktif</div>
        <div class="stat-v"><b id="st-aktif">-</b></div></div></div>
    <div class="stat"><div><div class="stat-l">Arsip</div>
        <div class="stat-v"><b id="st-arsip">-</b><span>Data tersimpan aman</span></div></div></div>
</div>

<section class="card">
    <div class="card-head">
        <div class="ch-l"><h2>Daftar Klien</h2><span class="chip" id="chip-total">0 klien</span></div>
        <span class="muted sm" id="info-halaman"></span>
    </div>

    <div class="toolbar">
        <label class="srch grow">
            <x-icon name="search" size="16" />
            <input id="q" placeholder="Cari kode atau nama perusahaan..." autocomplete="off">
        </label>
        <div class="sel">
            <select id="status">
                <option value="">Semua status</option>
                <option value="active">Aktif</option>
                <option value="archived">Arsip</option>
            </select>
            <x-icon name="chevD" size="14" />
        </div>
        <button type="button" id="btn-reset" class="btn btn-outline btn-sm" style="display:none;" onclick="resetFilter()">Reset</button>
    </div>

    <div class="tbl-wrap">
        <table class="tbl">
            <thead>
                <tr><th>Kode</th><th>Nama Perusahaan</th><th>Kota</th><th>Telepon</th><th>Email</th><th>Status</th><th>Aksi</th></tr>
            </thead>
            <tbody id="tbody">
                <tr><td colspan="7" class="empty">Memuat data klien...</td></tr>
            </tbody>
        </table>
    </div>

    <div class="pager">
        <span class="muted sm" id="info-baris"></span>
        <div class="pg-r">
            <div class="sel sm">
                <select id="per-page">
                    <option value="8">8 / halaman</option>
                    <option value="16">16 / halaman</option>
                    <option value="32">32 / halaman</option>
                </select>
                <x-icon name="chevD" size="14" />
            </div>
            <button class="pg" id="prev" disabled aria-label="Sebelumnya"><x-icon name="chevL" size="14" /></button>
            <span class="muted sm" id="no-halaman">1 / 1</span>
            <button class="pg" id="next" disabled aria-label="Berikutnya"><x-icon name="chevR" size="14" /></button>
        </div>
    </div>
</section>
@endsection

@push('scripts')
<script>
let limit = 8;
let page = 1;
let lastPage = 1;
let timer = null;

const urlParams = new URLSearchParams(window.location.search);
if (urlParams.get('q')) {
    document.getElementById('q').value = urlParams.get('q');
}
if (urlParams.get('status')) {
    document.getElementById('status').value = urlParams.get('status');
}

async function muatDaftar() {
    const tbody = document.getElementById('tbody');
    const q = document.getElementById('q').value.trim();
    const st = document.getElementById('status').value;

    const btnReset = document.getElementById('btn-reset');
    if (btnReset) {
        btnReset.style.display = (q || st) ? 'inline-flex' : 'none';
    }

    const params = new URLSearchParams({ limit, page });
    if (q) params.set('q', q);
    if (st) params.set('status', st);

    try {
        const res = await api('GET', '/clients?' + params.toString());
        lastPage = res.meta.last_page || 1;

        if (res.meta.stats) {
            document.getElementById('st-total').textContent = res.meta.stats.total ?? 0;
            document.getElementById('st-aktif').textContent = res.meta.stats.active ?? 0;
            document.getElementById('st-arsip').textContent = res.meta.stats.archived ?? 0;
        }

        document.getElementById('chip-total').textContent = (res.meta.total ?? 0) + ' klien';
        document.getElementById('info-halaman').textContent = 'Halaman ' + (res.meta.current_page || 1) + ' dari ' + lastPage;
        document.getElementById('info-baris').textContent = 'Total ' + (res.meta.total ?? 0) + ' klien';
        document.getElementById('no-halaman').textContent = (res.meta.current_page || 1) + ' / ' + lastPage;
        document.getElementById('prev').disabled = page <= 1;
        document.getElementById('next').disabled = page >= lastPage;

        if (!res.data || res.data.length === 0) {
            const kosong = (q || st)
                ? 'Data klien tidak ditemukan.'
                : 'Belum ada klien terdaftar. Tambahkan klien pertama untuk memulai.';
            tbody.innerHTML = '<tr><td colspan="7" class="empty">' + kosong + '</td></tr>';
            return;
        }

        tbody.innerHTML = res.data.map((c) => {
            const aktif = c.status === 'active';
            const toggleLabel = aktif ? 'Arsipkan' : 'Pulihkan';
            return '<tr>'
                + '<td>' + esc(c.code) + '</td>'
                + '<td><b>' + esc(c.name) + '</b></td>'
                + '<td>' + esc(c.city) + '</td>'
                + '<td>' + esc(c.phone || c.mobile) + '</td>'
                + '<td>' + esc(c.email) + '</td>'
                + '<td><span class="badge ' + (aktif ? 'ok' : 'mute') + '"><i></i>' + (aktif ? 'Aktif' : 'Arsip') + '</span></td>'
                + '<td><div class="acts" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">'
                + '<a class="btn btn-outline btn-sm" href="/klien/' + encodeURIComponent(c.code) + '">Lihat</a>'
                + '<a class="btn btn-outline btn-sm" href="/klien/' + encodeURIComponent(c.code) + '/edit">Edit</a>'
                + '<button type="button" class="btn btn-outline btn-sm" onclick="ubahStatus(\'' + esc(c.id) + '\', \'' + (aktif ? 'archived' : 'active') + '\')">' + toggleLabel + '</button>'
                + '</div></td></tr>';
        }).join('');
    } catch (err) {
        if (err.isUnauthorized) return;
        const pesan = formatApiError(err, 'Gagal memuat data klien.');
        tbody.innerHTML = '<tr><td colspan="7" class="empty">' + esc(pesan) + '</td></tr>';
    }
}

async function ubahStatus(id, targetStatus) {
    const pesan = targetStatus === 'archived'
        ? 'Arsipkan klien ini beserta seluruh kontaknya?'
        : 'Pulihkan klien ini dan kembalikan ke daftar aktif?';
    if (!confirm(pesan)) return;
    try {
        const res = await api('PATCH', '/clients/' + encodeURIComponent(id) + '/status', { status: targetStatus });
        if (typeof showFlash === 'function') {
            showFlash(res.message || 'Status klien berhasil diperbarui.', 'ok');
        }
        await muatDaftar();
    } catch (err) {
        if (err.isUnauthorized) return;
        const msg = (err.error && err.error.message) || 'Gagal mengubah status klien.';
        if (typeof showFlash === 'function') showFlash(msg, 'error');
        else alert(msg);
    }
}

function resetFilter() {
    document.getElementById('q').value = '';
    document.getElementById('status').value = '';
    page = 1;
    muatDaftar();
}

document.getElementById('q').addEventListener('input', () => {
    clearTimeout(timer);
    timer = setTimeout(() => { page = 1; muatDaftar(); }, 300);
});
document.getElementById('status').addEventListener('change', () => { page = 1; muatDaftar(); });
document.getElementById('per-page').addEventListener('change', (e) => {
    limit = parseInt(e.target.value, 10);
    page = 1;
    muatDaftar();
});
document.getElementById('prev').addEventListener('click', () => { if (page > 1) { page--; muatDaftar(); } });
document.getElementById('next').addEventListener('click', () => { if (page < lastPage) { page++; muatDaftar(); } });

muatDaftar();
</script>
@endpush