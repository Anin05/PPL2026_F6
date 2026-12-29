@extends('layouts.app')

@section('title', 'Arsip Klien')
@section('page_title', 'Arsip')

@section('content')
<nav class="crumb">
    <span>CRM Klien &amp; Kontak</span>
    <x-icon name="chevR" size="12" />
    <span class="cur">Arsip</span>
</nav>

<div class="page-head">
    <div>
        <h1>Arsip</h1>
        <p>Tinjau klien yang diarsipkan dan pulihkan saat kerja sama berlanjut.</p>
    </div>
</div>

<div class="cards-3">
    <div class="stat">
        <div>
            <div class="stat-l">Total Klien</div>
            <div class="stat-v">
                <b id="st-total">-</b>
                <span>Perusahaan terdaftar</span>
            </div>
        </div>
        <div class="stat-ic"><x-icon name="building" size="18" /></div>
    </div>
    <div class="stat">
        <div>
            <div class="stat-l">Aktif</div>
            <div class="stat-v">
                <b id="st-aktif">-</b>
                <span>Di direktori aktif</span>
            </div>
        </div>
        <div class="stat-ic"><x-icon name="check" size="18" /></div>
    </div>
    <div class="stat">
        <div>
            <div class="stat-l">Arsip</div>
            <div class="stat-v">
                <b id="st-arsip">-</b>
                <span>Data tetap tersimpan</span>
            </div>
        </div>
        <div class="stat-ic"><x-icon name="archive" size="18" /></div>
    </div>
</div>

<div class="banner">
    <x-icon name="info" size="18" />
    <div>
        <b>Arsip bukan penghapusan permanen</b>
        Pulihkan untuk mengembalikan klien ke direktori aktif. Kontak dan riwayat interaksi tetap tersimpan aman bersama klien.
    </div>
</div>

<section class="card">
    <div class="tabs" style="padding: 0 16px; border-bottom: 1px solid var(--border);">
        <button type="button" class="tab on" id="tab-btn-klien" onclick="switchArchiveTab('klien')">
            Klien Diarsipkan <span class="chip" id="chip-tab-klien">0</span>
        </button>
        <button type="button" class="tab" id="tab-btn-kontak" onclick="switchArchiveTab('kontak')">
            Kontak Diarsipkan <span class="chip" id="chip-tab-kontak">0</span>
        </button>
    </div>

    <div class="card-head">
        <div class="ch-l">
            <h2 id="archive-heading">Klien Diarsipkan</h2>
            <span class="chip" id="chip-total">0 data</span>
        </div>
        <span class="muted sm" id="info-halaman"></span>
    </div>

    <!-- Toolbar Filters -->
    <div class="toolbar">
        <label class="srch grow">
            <x-icon name="search" size="16" />
            <input id="q" placeholder="Cari kode atau nama perusahaan..." autocomplete="off">
        </label>

        <div class="sel" id="wrap-kota">
            <select id="kota">
                <option value="">Semua kota</option>
            </select>
            <x-icon name="chevD" size="14" />
        </div>

        <button type="button" id="btn-reset" class="btn btn-outline btn-sm" style="display:none;" onclick="resetFilter()">Reset</button>
    </div>

    <!-- Table -->
    <div class="tbl-wrap">
        <table class="tbl">
            <thead id="thead">
                <tr>
                    <th>Kode / Perusahaan</th>
                    <th>Kota</th>
                    <th>Telepon</th>
                    <th>Email</th>
                    <th>Kontak Terkait</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody id="tbody">
                <tr><td colspan="7" class="empty">Memuat data arsip klien...</td></tr>
            </tbody>
        </table>
    </div>

    <!-- Pager -->
    <div class="pager">
        <span class="muted sm" id="info-baris"></span>
        <div class="pg-r">
            <div class="sel sm">
                <select id="per-page">
                    <option value="6">6 / halaman</option>
                    <option value="12">12 / halaman</option>
                    <option value="24">24 / halaman</option>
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
let currentTab = 'klien';
let limit = 6;
let page = 1;
let lastPage = 1;
let searchTimer = null;

function switchArchiveTab(tab) {
    currentTab = tab;
    page = 1;
    document.getElementById('tab-btn-klien').classList.toggle('on', tab === 'klien');
    document.getElementById('tab-btn-kontak').classList.toggle('on', tab === 'kontak');
    document.getElementById('wrap-kota').style.display = tab === 'klien' ? 'block' : 'none';
    document.getElementById('archive-heading').textContent = tab === 'klien' ? 'Klien Diarsipkan' : 'Kontak Diarsipkan';
    document.getElementById('q').placeholder = tab === 'klien'
        ? 'Cari kode atau nama perusahaan...'
        : 'Cari nama kontak, jabatan, atau perusahaan...';

    if (tab === 'klien') {
        document.getElementById('thead').innerHTML = '<tr><th>Kode / Perusahaan</th><th>Kota</th><th>Telepon</th><th>Email</th><th>Kontak Terkait</th><th>Status</th><th>Aksi</th></tr>';
        muatKotaFilter();
    } else {
        document.getElementById('thead').innerHTML = '<tr><th>Nama Kontak</th><th>Perusahaan</th><th>Tipe</th><th>Jabatan</th><th>No. HP / WA</th><th>Status</th><th>Aksi</th></tr>';
    }

    muatArsip();
}

async function muatKotaFilter() {
    try {
        const res = await api('GET', '/clients?limit=100&status=archived');
        const cities = new Set();
        (res.data || []).forEach(c => { if (c.city) cities.add(c.city); });
        const sel = document.getElementById('kota');
        const prevVal = sel.value;
        sel.innerHTML = '<option value="">Semua kota</option>';
        cities.forEach(city => {
            const opt = document.createElement('option');
            opt.value = city;
            opt.textContent = city;
            if (city === prevVal) opt.selected = true;
            sel.appendChild(opt);
        });
    } catch (e) {
        if (!e.isUnauthorized) console.error(e);
    }
}

async function muatJumlahKontakArsip() {
    try {
        const res = await api('GET', '/contacts?limit=1&status=archived');
        document.getElementById('chip-tab-kontak').textContent = res.meta?.total ?? 0;
    } catch (e) {
        if (!e.isUnauthorized) console.error(e);
    }
}

async function muatArsip() {
    const tbody = document.getElementById('tbody');
    const q = document.getElementById('q').value.trim();
    const kota = document.getElementById('kota').value;

    const btnReset = document.getElementById('btn-reset');
    if (btnReset) {
        btnReset.style.display = (q || (currentTab === 'klien' && kota)) ? 'inline-flex' : 'none';
    }

    if (currentTab === 'kontak') {
        await muatArsipKontak(q);
        return;
    }

    const params = new URLSearchParams({ limit, page, status: 'archived' });
    if (q) params.set('q', q);
    if (kota) params.set('city', kota);

    try {
        const res = await api('GET', '/clients?' + params.toString());
        lastPage = res.meta.last_page || 1;

        if (res.meta.stats) {
            document.getElementById('st-total').textContent = res.meta.stats.total ?? 0;
            document.getElementById('st-aktif').textContent = res.meta.stats.active ?? 0;
            document.getElementById('st-arsip').textContent = res.meta.stats.archived ?? 0;
            document.getElementById('chip-tab-klien').textContent = res.meta.stats.archived ?? 0;
        }

        document.getElementById('chip-total').textContent = (res.meta.total ?? 0) + ' klien arsip';
        document.getElementById('info-halaman').textContent = 'Halaman ' + (res.meta.current_page || 1) + ' dari ' + lastPage;
        document.getElementById('info-baris').textContent = 'Menampilkan total ' + (res.meta.total ?? 0) + ' klien arsip';
        document.getElementById('no-halaman').textContent = (res.meta.current_page || 1) + ' / ' + lastPage;

        document.getElementById('prev').disabled = page <= 1;
        document.getElementById('next').disabled = page >= lastPage;

        if (!res.data || res.data.length === 0) {
            const pesan = (q || kota)
                ? 'Tidak ada klien arsip yang cocok dengan filter pencarian.'
                : 'Belum ada klien di arsip. Klien yang diarsipkan dari Master Klien akan muncul di sini.';
            tbody.innerHTML = '<tr><td colspan="7" class="empty">' + pesan + '</td></tr>';
            return;
        }

        tbody.innerHTML = res.data.map(c => {
            const contactsCount = c.contacts_count ?? 0;

            return '<tr>'
                + '<td><div class="two"><span><b>' + esc(c.name) + '</b></span><small>' + esc(c.code) + '</small></div></td>'
                + '<td>' + esc(c.city) + '</td>'
                + '<td>' + esc(c.phone || c.mobile) + '</td>'
                + '<td>' + esc(c.email) + '</td>'
                + '<td><span class="cnt" style="display:inline-flex; align-items:center; gap:4px; font-size:12px; font-weight:600;"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg> ' + contactsCount + ' kontak</span></td>'
                + '<td><span class="badge mute"><i></i>Arsip</span></td>'
                + '<td>'
                + '<div class="acts" style="display:flex; align-items:center; gap:8px; flex-wrap:wrap;">'
                + '<a href="/klien/' + encodeURIComponent(c.code) + '" class="btn btn-outline btn-sm"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg> Detail</a>'
                + '<button type="button" class="btn btn-outline btn-sm" onclick="pulihkan(\'' + esc(c.id) + '\')"><svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 1 0 2.13-9.36L1 10"/></svg> Pulihkan</button>'
                + '</div>'
                + '</td>'
                + '</tr>';
        }).join('');
    } catch (err) {
        if (err.isUnauthorized) return;
        console.error(err);
        const pesan = formatApiError(err, 'Gagal memuat arsip klien.');
        tbody.innerHTML = '<tr><td colspan="7" class="empty">' + esc(pesan) + '</td></tr>';
    }
}

async function muatArsipKontak(q) {
    const tbody = document.getElementById('tbody');
    const params = new URLSearchParams({ limit, page, status: 'archived' });
    if (q) params.set('q', q);

    try {
        const res = await api('GET', '/contacts?' + params.toString());
        lastPage = res.meta.last_page || 1;
        document.getElementById('chip-tab-kontak').textContent = res.meta.total ?? 0;
        document.getElementById('chip-total').textContent = (res.meta.total ?? 0) + ' kontak arsip';
        document.getElementById('info-halaman').textContent = 'Halaman ' + (res.meta.current_page || 1) + ' dari ' + lastPage;
        document.getElementById('info-baris').textContent = 'Menampilkan total ' + (res.meta.total ?? 0) + ' kontak arsip';
        document.getElementById('no-halaman').textContent = (res.meta.current_page || 1) + ' / ' + lastPage;
        document.getElementById('prev').disabled = page <= 1;
        document.getElementById('next').disabled = page >= lastPage;

        if (!res.data || res.data.length === 0) {
            const pesan = q
                ? 'Tidak ada kontak arsip yang cocok dengan filter pencarian.'
                : 'Belum ada kontak yang diarsipkan.';
            tbody.innerHTML = '<tr><td colspan="7" class="empty">' + pesan + '</td></tr>';
            return;
        }

        tbody.innerHTML = res.data.map(k => {
            const clientName = k.client ? esc(k.client.name) : '-';
            const clientCode = k.client ? esc(k.client.code) : '';
            return '<tr>'
                + '<td><b>' + esc(k.name) + '</b></td>'
                + '<td><div class="two"><span>' + clientName + '</span><small>' + clientCode + '</small></div></td>'
                + '<td><span class="tag">' + esc(k.type) + '</span></td>'
                + '<td>' + esc(k.position) + '</td>'
                + '<td>' + esc(k.phone || k.email) + '</td>'
                + '<td><span class="badge mute"><i></i>Arsip</span></td>'
                + '<td><div class="acts" style="display:flex; gap:6px;">'
                + '<a href="/kontak/' + encodeURIComponent(k.id) + '/edit" class="btn btn-outline btn-sm">Edit</a>'
                + '<button type="button" class="btn btn-outline btn-sm" onclick="pulihkanKontak(\'' + esc(k.id) + '\')">Pulihkan</button>'
                + '</div></td>'
                + '</tr>';
        }).join('');
    } catch (err) {
        if (err.isUnauthorized) return;
        console.error(err);
        const pesan = formatApiError(err, 'Gagal memuat arsip kontak.');
        tbody.innerHTML = '<tr><td colspan="7" class="empty">' + esc(pesan) + '</td></tr>';
    }
}

async function pulihkan(id) {
    if (!confirm('Pulihkan klien ini dan kembalikan ke daftar aktif?')) return;
    try {
        const res = await api('PATCH', '/clients/' + encodeURIComponent(id) + '/status', { status: 'active' });
        if (typeof showFlash === 'function') showFlash(res.message || 'Klien berhasil dipulihkan.', 'ok');
        await Promise.all([muatKotaFilter(), muatJumlahKontakArsip(), muatArsip()]);
    } catch (err) {
        if (err.isUnauthorized) return;
        const msg = (err.error && err.error.message) || 'Gagal memulihkan klien.';
        if (typeof showFlash === 'function') showFlash(msg, 'error');
        else alert(msg);
    }
}

async function pulihkanKontak(id) {
    if (!confirm('Pulihkan kontak ini ke daftar aktif?')) return;
    try {
        const res = await api('PATCH', '/contacts/' + encodeURIComponent(id) + '/status', { status: 'active' });
        if (typeof showFlash === 'function') showFlash(res.message || 'Kontak berhasil dipulihkan.', 'ok');
        await Promise.all([muatJumlahKontakArsip(), muatArsip()]);
    } catch (err) {
        if (err.isUnauthorized) return;
        const msg = (err.error && err.error.message) || 'Gagal memulihkan kontak.';
        if (typeof showFlash === 'function') showFlash(msg, 'error');
        else alert(msg);
    }
}

function resetFilter() {
    document.getElementById('q').value = '';
    document.getElementById('kota').value = '';
    page = 1;
    muatArsip();
}

document.getElementById('q').addEventListener('input', () => {
    clearTimeout(searchTimer);
    searchTimer = setTimeout(() => { page = 1; muatArsip(); }, 300);
});
document.getElementById('kota').addEventListener('change', () => { page = 1; muatArsip(); });
document.getElementById('per-page').addEventListener('change', (e) => {
    limit = parseInt(e.target.value, 10);
    page = 1;
    muatArsip();
});
document.getElementById('prev').addEventListener('click', () => { if (page > 1) { page--; muatArsip(); } });
document.getElementById('next').addEventListener('click', () => { if (page < lastPage) { page++; muatArsip(); } });

muatKotaFilter();
muatJumlahKontakArsip();
muatArsip();
</script>
@endpush
