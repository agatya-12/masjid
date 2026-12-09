@extends('layouts.app')

@section('title', 'Dashboard Pengurus — IMPACT Masjid')

@section('content')
<div class="min-h-screen flex flex-col lg:flex-row bg-masjid-bg">
    @include('admin.partials.sidebar')

    <!-- Main Content -->
    <main class="flex-1 p-4 sm:p-6 lg:p-8 overflow-y-auto space-y-6 min-w-0">
        @include('admin.sections.dashboard')
        @include('admin.sections.keuangan')
        @include('admin.sections.infaq')
        @include('admin.sections.kegiatan')
        @include('admin.sections.inventaris')
        @include('admin.sections.peminjaman')
        @include('admin.sections.jadwal')
        @include('admin.sections.pengumuman')
        @include('admin.sections.pengguna')
    </main>
</div>

@include('admin.partials.modals')
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script src="/assets/passkey.js"></script>
<script>
    const currentUser = getAuthUser();
    if (!currentUser || currentUser.role !== 'admin') {
        window.location.href = '/login';
    } else {
        const admName = document.getElementById('sidebar-admin-name');
        const admAv = document.getElementById('sidebar-admin-avatar');
        if (admName) admName.textContent = currentUser.name || 'Admin';
        if (admAv) admAv.textContent = (currentUser.name || 'A').charAt(0).toUpperCase();
    }

    let dashboardChart = null;
    let keuanganChart = null;
    let keuSearchTimer = null;

    function openModal(id) { document.getElementById(id).classList.remove('hidden'); }
    function localDateStr(dt = new Date()) {
        const y = dt.getFullYear();
        const m = String(dt.getMonth() + 1).padStart(2, '0');
        const d = String(dt.getDate()).padStart(2, '0');
        return `${y}-${m}-${d}`;
    }

    function closeModal(id) { document.getElementById(id).classList.add('hidden'); }

    function renderLineChart(canvasId, existingChart, labels, pemasukanData, pengeluaranData) {
        const ctx = document.getElementById(canvasId).getContext('2d');
        if (existingChart) existingChart.destroy();
        return new Chart(ctx, {
            type: 'line',
            data: {
                labels,
                datasets: [
                    {
                        label: 'Pemasukan',
                        data: pemasukanData,
                        borderColor: '#1de245',
                        backgroundColor: '#ffffff',
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointBorderWidth: 2.5,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#1de245',
                        tension: 0.35,
                    },
                    {
                        label: 'Pengeluaran',
                        data: pengeluaranData,
                        borderColor: '#ff2b2b',
                        backgroundColor: '#ffffff',
                        borderWidth: 2.5,
                        pointRadius: 4,
                        pointBorderWidth: 2.5,
                        pointBackgroundColor: '#ffffff',
                        pointBorderColor: '#ff2b2b',
                        tension: 0.35,
                    }
                ]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#6e7382', font: { size: 11, weight: '600' } } },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' },
                        ticks: {
                            color: '#6e7382',
                            font: { size: 10 },
                            callback: (v) => v === 0 ? '0' : (v >= 1000000 ? (v / 1000000) + 'jt' : (v / 1000) + 'rb')
                        }
                    }
                }
            }
        });
    }

    async function logoutAdmin() {
        try { await apiFetch('/auth/logout', { method: 'POST' }); } catch {}
        clearAuth();
        window.location.href = '/login';
    }

    function toggleAdminSidebar(force) {
        const sb = document.getElementById('admin-sidebar');
        const bd = document.getElementById('admin-sidebar-backdrop');
        const open = typeof force === 'boolean' ? force : sb.classList.contains('-translate-x-full');
        sb.classList.toggle('-translate-x-full', !open);
        bd.classList.toggle('hidden', !open);
    }

    function switchAdminTab(tab) {
        toggleAdminSidebar(false);
        document.querySelectorAll('.admin-section').forEach(s => {
            s.classList.remove('active-section');
        });
        const target = document.getElementById(`tab-${tab}`);
        if (target) target.classList.add('active-section');

        document.querySelectorAll('.admin-tab').forEach(b => {
            b.className = b.dataset.tab === tab
                ? 'admin-tab w-full flex items-center gap-2.5 text-left px-3.5 py-2.5 rounded-xl bg-white text-[#e6a600] font-bold shadow-sm transition'
                : 'admin-tab w-full flex items-center gap-2.5 text-left px-3.5 py-2.5 rounded-xl text-masjid-navy/85 hover:bg-white/25 font-semibold transition';
        });

        if (tab === 'dashboard') loadDashboard();
        if (tab === 'keuangan') loadKeuangan();
        if (tab === 'infaq') loadAdminInfaq();
        if (tab === 'kegiatan') loadAdminKegiatan();
        if (tab === 'inventaris') loadAdminInventaris();
        if (tab === 'peminjaman') loadAdminPeminjaman();
        if (tab === 'jadwal') loadAdminJadwal();
        if (tab === 'pengumuman') loadAdminPengumuman();
        if (tab === 'pengguna') loadAdminPengguna();
    }

    function getActivePrayerKey(jadwal) {
        const now = new Date();
        const currentMin = now.getHours() * 60 + now.getMinutes();
        const keys = ['subuh', 'zuhur', 'asar', 'maghrib', 'isya'];
        for (const k of keys) {
            const val = jadwal?.[k];
            if (!val) continue;
            const [h, m] = val.split(':').map(Number);
            if (!isNaN(h) && (h * 60 + m) >= currentMin) return k;
        }
        return 'subuh';
    }

    async function loadDashboard() {
        const res = await apiFetch('/admin/dashboard');
        const d = res.data;
        if (d.masjid) {
            document.getElementById('sidebar-masjid-name').textContent = d.masjid.nama_masjid;
            const mobName = document.getElementById('mobile-masjid-name');
            if (mobName) mobName.textContent = d.masjid.nama_masjid;
            document.getElementById('dash-lokasi').textContent = d.masjid.alamat;
        }
        document.getElementById('dash-tanggal').textContent = d.jadwal_salat?.tanggal || new Date().toLocaleDateString('id-ID', { weekday: 'long', day: 'numeric', month: 'long', year: 'numeric' });
        const j = d.jadwal_salat?.jadwal || {};
        const activeKey = getActivePrayerKey(j);

        const prayers = [
            ['subuh', 'Subuh', j.subuh || '-'],
            ['zuhur', 'Zuhur', j.zuhur || '-'],
            ['asar', 'Asar', j.asar || '-'],
            ['maghrib', 'Magrib', j.maghrib || '-'],
            ['isya', 'Isya', j.isya || '-'],
        ];
        const prayerIcon = (key, isActive) => {
            const cls = isActive ? 'text-[#e6a600]' : 'text-masjid-navy/75';
            if (key === 'isya') return `<svg class="w-3.5 h-3.5 ${cls} shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/></svg>`;
            return `<svg class="w-3.5 h-3.5 ${cls} shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="M2 12h2"/><path d="M20 12h2"/></svg>`;
        };
        document.getElementById('dash-jadwal-pills').innerHTML = prayers.map(([key, label, waktu]) => {
            const isActive = key === activeKey;
            const timeClean = String(waktu).match(/(\d{1,2}:\d{2})/)?.[1] || waktu;
            return isActive
                ? `<div class="relative bg-white text-masjid-navy rounded-2xl py-3 px-3.5 shadow-sm">
                    <span class="absolute -top-2.5 right-2 bg-masjid-navy text-white text-[9px] font-bold px-2 py-0.5 rounded-full shadow-2xs">Berikutnya</span>
                    <div class="flex items-center gap-1.5 text-[11px] font-bold text-[#e6a600]">
                        ${prayerIcon(key, true)}
                        <span>${label}</span>
                    </div>
                    <div class="text-lg sm:text-xl font-extrabold mt-1">${timeClean}</div>
                   </div>`
                : `<div class="bg-white/25 hover:bg-white/35 text-masjid-navy rounded-2xl py-3 px-3.5 transition duration-200">
                    <div class="flex items-center gap-1.5 text-[11px] font-semibold text-masjid-navy/80">
                        ${prayerIcon(key, false)}
                        <span>${label}</span>
                    </div>
                    <div class="text-lg sm:text-xl font-extrabold mt-1">${timeClean}</div>
                   </div>`;
        }).join('');

        // Grafik Dashboard 6 Bulan
        const tren = d.tren_keuangan_6_bulan || [];
        dashboardChart = renderLineChart(
            'chart-dashboard',
            dashboardChart,
            tren.map(t => t.label),
            tren.map(t => t.pemasukan),
            tren.map(t => t.pengeluaran)
        );

        const totMasuk = Number(d.ringkasan_keuangan.total_pemasukan || 0);
        const totKeluar = Number(d.ringkasan_keuangan.total_pengeluaran || 0);
        const totSaldo = Number(d.ringkasan_keuangan.saldo_akhir ?? (totMasuk - totKeluar));
        document.getElementById('dash-pemasukan').textContent = formatRupiah(totMasuk);
        document.getElementById('dash-pengeluaran').textContent = formatRupiah(totKeluar);
        const saldoEl = document.getElementById('dash-saldo');
        if (saldoEl) saldoEl.textContent = formatRupiah(totSaldo);

        document.getElementById('dash-kegiatan').innerHTML = (d.kegiatan_terdekat || []).length
            ? d.kegiatan_terdekat.slice(0, 4).map(k => {
                const dt = new Date(k.tanggal_mulai);
                const day = isNaN(dt.getTime()) ? '-' : dt.toLocaleDateString('id-ID', { day: 'numeric' });
                const mon = isNaN(dt.getTime()) ? '-' : dt.toLocaleDateString('id-ID', { month: 'short' });
                const weekday = isNaN(dt.getTime()) ? '-' : dt.toLocaleDateString('id-ID', { weekday: 'long' });
                const hh = isNaN(dt.getTime()) ? '--' : String(dt.getHours()).padStart(2, '0');
                const mm = isNaN(dt.getTime()) ? '--' : String(dt.getMinutes()).padStart(2, '0');
                return `
                    <div class="py-3 first:pt-0 flex items-start gap-3">
                        <div class="w-11 py-1.5 rounded-xl bg-[#f4f5fb] text-center shrink-0 leading-tight">
                            <div class="text-sm font-extrabold text-masjid-navy">${day}</div>
                            <div class="text-[10px] font-semibold text-[#6e7382]">${mon}</div>
                        </div>
                        <div class="min-w-0">
                            <div class="font-bold text-masjid-navy truncate">${k.nama_kegiatan}</div>
                            <div class="text-[11px] text-[#6e7382] mt-0.5">${weekday} • ${hh}.${mm} WIB</div>
                            <div class="text-[11px] text-[#6e7382] truncate">${k.lokasi}</div>
                        </div>
                    </div>
                `;
            }).join('')
            : '<div class="py-4 text-xs text-[#6e7382]">Belum ada kegiatan mendatang.</div>';

        const statusBadge = (st) => {
            if (st === 'berhasil') return '<span class="px-2.5 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">Berhasil</span>';
            if (st === 'pending') return '<span class="px-2.5 py-1 rounded-full bg-amber-50 text-amber-700 text-[11px] font-bold">Pending</span>';
            return `<span class="px-2.5 py-1 rounded-full bg-rose-50 text-[#d82e46] text-[11px] font-bold capitalize">${st}</span>`;
        };
        document.getElementById('dash-infaq').innerHTML = (d.riwayat_infaq_terbaru || []).length
            ? d.riwayat_infaq_terbaru.map(i => `
                <tr>
                    <td class="py-3 pl-3 pr-2">
                        <div class="flex items-center gap-2.5">
                            <span class="w-7 h-7 rounded-full bg-[#f4f5fb] text-masjid-muted flex items-center justify-center text-[11px] font-bold shrink-0">${(i.user?.name || 'J').charAt(0).toUpperCase()}</span>
                            <span class="font-bold text-masjid-navy">${i.user?.name || '-'}</span>
                        </div>
                    </td>
                    <td class="py-3 px-2 text-[#6e7382]">${formatTanggal(i.tanggal_infaq)}</td>
                    <td class="py-3 px-2 font-extrabold text-masjid-navy">${formatRupiah(i.jumlah)}</td>
                    <td class="py-3 pl-2 pr-3 text-right">${statusBadge(i.status)}</td>
                </tr>
            `).join('')
            : '<tr><td colspan="4" class="py-4 text-center text-[#6e7382]">Belum ada riwayat infaq.</td></tr>';

        document.getElementById('dash-pinjam').innerHTML = (d.permintaan_peminjaman || []).length
            ? d.permintaan_peminjaman.map(p => {
                const barang = (p.detail_peminjaman || []).map(x => `${x.inventaris?.nama_barang} × ${x.jumlah}`).join(', ');
                return `
                    <div class="py-3 first:pt-0 flex items-center justify-between gap-3">
                        <div class="flex items-center gap-2.5 min-w-0">
                            <span class="w-8 h-8 rounded-full bg-[#f4f5fb] text-masjid-muted flex items-center justify-center text-xs font-bold shrink-0">${(p.peminjam?.name || 'P').charAt(0).toUpperCase()}</span>
                            <div class="min-w-0">
                                <div class="font-bold text-sm text-masjid-navy truncate">${p.peminjam?.name || '-'}</div>
                                <div class="text-xs text-[#6e7382] truncate">${barang}</div>
                            </div>
                        </div>
                        <button onclick="switchAdminTab('peminjaman')" class="shrink-0 px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-[11px] font-bold hover:bg-amber-100 transition">Menunggu</button>
                    </div>
                `;
            }).join('')
            : '<div class="py-4 text-xs text-[#6e7382]">Tidak ada pengajuan menunggu.</div>';
    }

    // ==================== KEUANGAN ====================
    function debounceKeuangan() {
        clearTimeout(keuSearchTimer);
        keuSearchTimer = setTimeout(loadKeuangan, 300);
    }

    async function populateTransaksiSelects() {
        const [katRes, kegRes] = await Promise.all([apiFetch('/admin/kategori-keuangan'), apiFetch('/admin/kegiatan')]);
        const katList = katRes.data || [];
        document.getElementById('trx-kategori').innerHTML = katList.map(k =>
            `<option value="${k.id}">[${k.jenis.toUpperCase()}] ${k.nama_kategori}</option>`
        ).join('');

        const filterKat = document.getElementById('keu-filter-kategori');
        const prevVal = filterKat.value;
        filterKat.innerHTML = `<option value="">Semua Kategori</option>` + katList.map(k =>
            `<option value="${k.id}">${k.nama_kategori}</option>`
        ).join('');
        filterKat.value = prevVal;

        const kegList = kegRes.data?.data || [];
        document.getElementById('trx-kegiatan').innerHTML = `<option value="">— Tidak ada —</option>` + kegList.map(k =>
            `<option value="${k.id}">${k.nama_kegiatan}</option>`
        ).join('');
    }

    async function loadKeuangan() {
        await populateTransaksiSelects();

        const params = new URLSearchParams({
            bulan: document.getElementById('keu-chart-bulan').value || 6,
            search: document.getElementById('keu-search').value || '',
            jenis: document.getElementById('keu-filter-jenis').value || '',
            kategori_id: document.getElementById('keu-filter-kategori').value || '',
            dari_tanggal: document.getElementById('keu-filter-dari').value || '',
            sampai_tanggal: document.getElementById('keu-filter-sampai').value || '',
        });

        const res = await apiFetch(`/admin/keuangan?${params.toString()}`);
        const d = res.data;

        document.getElementById('keu-total-masuk').textContent = formatRupiah(d.saldo.total_pemasukan);
        document.getElementById('keu-total-keluar').textContent = formatRupiah(d.saldo.total_pengeluaran);
        document.getElementById('keu-saldo-total').textContent = formatRupiah(d.saldo.saldo_akhir);

        const tren = d.tren || [];
        keuanganChart = renderLineChart(
            'chart-keuangan',
            keuanganChart,
            tren.map(t => t.label),
            tren.map(t => t.pemasukan),
            tren.map(t => t.pengeluaran)
        );

        const pag = d.transaksi;
        const list = pag?.data || [];
        document.getElementById('keu-count-label').textContent = `Menampilkan ${list.length} dari ${pag?.total || 0} transaksi`;

        document.getElementById('keuangan-table').innerHTML = list.length ? list.map(t => {
            const isMasuk = t.kategori?.jenis === 'pemasukan';
            const badge = isMasuk
                ? '<span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">Pemasukan</span>'
                : '<span class="px-3 py-1 rounded-full bg-rose-50 text-[#d82e46] text-xs font-bold">Pengeluaran</span>';
            const amtClass = isMasuk ? 'text-[#16a34a]' : 'text-[#ef4444]';
            const amtPrefix = isMasuk ? '+' : '-';
            const bukti = t.bukti_transaksi
                ? `<a href="/storage/${t.bukti_transaksi}" target="_blank" class="inline-flex items-center gap-1 px-2.5 py-1 rounded-lg bg-[#f4f5fb] text-masjid-indigo text-xs font-bold hover:bg-indigo-100 transition">Lihat</a>`
                : '<span class="text-gray-400">—</span>';
            return `
                <tr class="hover:bg-gray-50/70">
                    <td class="py-3.5 pl-4 pr-3 text-[#6e7382] whitespace-nowrap">${formatTanggal(t.tanggal)}</td>
                    <td class="py-3.5 px-3 font-bold text-masjid-navy">${t.kategori?.nama_kategori || '-'}</td>
                    <td class="py-3.5 px-3">${badge}</td>
                    <td class="py-3.5 px-3 font-extrabold ${amtClass} whitespace-nowrap">${amtPrefix}${formatRupiah(t.jumlah)}</td>
                    <td class="py-3.5 px-3 text-[#6e7382]">${t.kegiatan?.nama_kegiatan || '—'}</td>
                    <td class="py-3.5 px-3">${bukti}</td>
                    <td class="py-3.5 pl-3 pr-4 text-right">
                        <button onclick='openTransaksiModal(${JSON.stringify(t)})' class="px-3 py-1 rounded-lg border border-gray-200 hover:bg-gray-50 text-xs font-bold text-masjid-navy transition">Ubah</button>
                    </td>
                </tr>
            `;
        }).join('') : '<tr><td colspan="7" class="py-6 text-center text-[#6e7382]">Belum ada transaksi keuangan.</td></tr>';
    }

    async function openTransaksiModal(trx = null) {
        await populateTransaksiSelects();
        document.getElementById('modal-trx-title').textContent = trx ? 'Ubah Transaksi' : 'Catat Transaksi';
        document.getElementById('trx-id').value = trx?.id || '';
        if (trx) {
            document.getElementById('trx-kategori').value = trx.kategori_id;
            document.getElementById('trx-jumlah').value = trx.jumlah;
            document.getElementById('trx-tanggal').value = (trx.tanggal || '').slice(0, 10);
            document.getElementById('trx-kegiatan').value = trx.kegiatan_id || '';
            document.getElementById('trx-keterangan').value = trx.keterangan || '';
        } else {
            document.getElementById('form-transaksi').reset();
            document.getElementById('trx-tanggal').value = localDateStr();
        }
        openModal('modal-transaksi');
    }

    document.getElementById('form-transaksi').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('trx-id').value;
        const fd = new FormData();
        fd.append('kategori_id', document.getElementById('trx-kategori').value);
        fd.append('jumlah', document.getElementById('trx-jumlah').value);
        fd.append('tanggal', document.getElementById('trx-tanggal').value);
        const kegId = document.getElementById('trx-kegiatan').value;
        if (kegId) fd.append('kegiatan_id', kegId);
        fd.append('keterangan', document.getElementById('trx-keterangan').value || '');
        const file = document.getElementById('trx-bukti').files[0];
        if (file) fd.append('bukti_transaksi', file);

        try {
            await apiFetch(id ? `/admin/keuangan/${id}` : '/admin/keuangan', {
                method: 'POST',
                body: fd,
            });
            showToast(id ? 'Transaksi diperbarui!' : 'Transaksi dicatat!');
            closeModal('modal-transaksi');
            loadDashboard();
            if (!document.getElementById('tab-keuangan').classList.contains('hidden')) {
                loadKeuangan();
            }
        } catch (err) { showToast(err.message, 'error'); }
    });

    async function openKategoriModal() {
        const res = await apiFetch('/admin/kategori-keuangan');
        document.getElementById('list-kategori-modal').innerHTML = (res.data || []).map(k => `
            <div class="py-2.5 flex justify-between items-center">
                <div><b>${k.nama_kategori}</b> <span class="text-xs px-2 py-0.5 rounded-full ${k.jenis === 'pemasukan' ? 'bg-emerald-100 text-emerald-700' : 'bg-red-100 text-red-700'}">${k.jenis}</span></div>
                <button onclick="hapusKategori(${k.id})" class="text-xs font-bold text-[#ec3d56]">Hapus</button>
            </div>
        `).join('');
        openModal('modal-kategori');
    }

    document.getElementById('form-kategori').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            await apiFetch('/admin/kategori-keuangan', {
                method: 'POST',
                body: JSON.stringify({
                    nama_kategori: document.getElementById('kat-nama').value,
                    jenis: document.getElementById('kat-jenis').value,
                })
            });
            e.target.reset();
            showToast('Kategori ditambahkan!');
            openKategoriModal();
            populateTransaksiSelects();
        } catch (err) { showToast(err.message, 'error'); }
    });

    async function hapusKategori(id) {
        try {
            await apiFetch(`/admin/kategori-keuangan/${id}`, { method: 'DELETE' });
            showToast('Kategori dihapus.');
            openKategoriModal();
        } catch (err) { showToast(err.message, 'error'); }
    }

    function openLaporanModal() {
        const now = new Date();
        const firstDay = localDateStr(new Date(now.getFullYear(), now.getMonth(), 1));
        const lastDay = localDateStr(new Date(now.getFullYear(), now.getMonth() + 1, 0));
        document.getElementById('lap-mulai').value = firstDay;
        document.getElementById('lap-selesai').value = lastDay;
        document.getElementById('lap-preview-box').classList.add('hidden');
        openModal('modal-laporan');
    }

    async function previewLaporan() {
        const m = document.getElementById('lap-mulai').value;
        const s = document.getElementById('lap-selesai').value;
        try {
            const res = await apiFetch(`/admin/laporan-keuangan/preview?periode_mulai=${m}&periode_selesai=${s}`);
            const r = res.data.ringkasan;
            const box = document.getElementById('lap-preview-box');
            box.classList.remove('hidden');
            box.innerHTML = `
                <div class="flex justify-between"><span>Pemasukan:</span><b class="text-emerald-600">${formatRupiah(r.total_pemasukan)}</b></div>
                <div class="flex justify-between"><span>Pengeluaran:</span><b class="text-[#ec3d56]">${formatRupiah(r.total_pengeluaran)}</b></div>
                <div class="flex justify-between border-t pt-1 font-bold"><span>Saldo Akhir:</span><span>${formatRupiah(r.saldo_akhir)}</span></div>
            `;
        } catch (err) { showToast(err.message, 'error'); }
    }

    document.getElementById('form-laporan').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            await apiFetch('/admin/laporan-keuangan', {
                method: 'POST',
                body: JSON.stringify({
                    periode_mulai: document.getElementById('lap-mulai').value,
                    periode_selesai: document.getElementById('lap-selesai').value,
                    status: document.getElementById('lap-status').value,
                })
            });
            showToast('Snapshot laporan berhasil diterbitkan!');
            closeModal('modal-laporan');
        } catch (err) { showToast(err.message, 'error'); }
    });

    // ==================== INFAQ ADMIN (PERSIS FIGMA) ====================
    let infaqBarChart = null;
    let infaqDonutChart = null;
    let activeInfaqStatus = '';
    let infaqSearchTimer = null;
    let kegiatanSearchTimer = null;
    let lastInfaqItems = [];

    function debounceAdminInfaq() {
        clearTimeout(infaqSearchTimer);
        infaqSearchTimer = setTimeout(loadAdminInfaq, 300);
    }

    function setInfaqStatusFilter(status) {
        activeInfaqStatus = status;
        loadAdminInfaq();
    }

    async function loadAdminInfaq() {
        const params = new URLSearchParams({
            hari: document.getElementById('infaq-chart-hari').value || 7,
            status: activeInfaqStatus,
            search: document.getElementById('infaq-search').value || '',
            metode_pembayaran: document.getElementById('infaq-filter-metode').value || '',
            periode: document.getElementById('infaq-filter-periode').value || '',
        });

        const res = await apiFetch(`/admin/infaq?${params.toString()}`);
        const d = res.data;
        const r = d.ringkasan;
        const p = d.persentase_status;

        // 3 Summary Cards (Indigo, Putih Jam, Putih Alert)
        document.getElementById('admin-infaq-summary').innerHTML = `
            <div class="card-lift rounded-2xl p-5 text-white flex items-center gap-4 shadow-sm" style="background-color: #4b4899;">
                <span class="w-11 h-11 rounded-2xl bg-white/20 flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                </span>
                <div class="min-w-0">
                    <div class="text-xs font-semibold text-white/85">Total Infaq Berhasil</div>
                    <div class="text-xl sm:text-2xl font-extrabold mt-0.5 truncate">${formatRupiah(r.total_infaq_berhasil)}</div>
                    <div class="text-[11px] text-white/75 mt-0.5">${r.jumlah_berhasil} transaksi berhasil</div>
                </div>
            </div>
            <div class="card-lift bg-white border border-[#ebebeb] rounded-2xl p-5 flex items-center gap-4 shadow-2xs">
                <span class="w-11 h-11 rounded-full bg-amber-50 text-[#e6a600] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                </span>
                <div class="min-w-0">
                    <div class="text-xs font-semibold text-masjid-muted">Menunggu Pembayaran</div>
                    <div class="text-2xl font-extrabold text-masjid-navy mt-0.5">${r.jumlah_pending}</div>
                    <div class="text-[11px] text-[#6e7382] mt-0.5">transaksi pending</div>
                </div>
            </div>
            <div class="card-lift bg-white border border-[#ebebeb] rounded-2xl p-5 flex items-center gap-4 shadow-2xs">
                <span class="w-11 h-11 rounded-full bg-rose-50 text-[#d82e46] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                </span>
                <div class="min-w-0">
                    <div class="text-xs font-semibold text-masjid-muted">Gagal / Kedaluwarsa</div>
                    <div class="text-2xl font-extrabold text-masjid-navy mt-0.5">${r.jumlah_gagal_kedaluwarsa}</div>
                    <div class="text-[11px] text-[#6e7382] mt-0.5">perlu ditinjau</div>
                </div>
            </div>
        `;

        // Bar Chart Infaq 7 Hari Terakhir (batang kuning + batang terakhir navy gelap)
        const tren = d.tren_7_hari || [];
        const barCtx = document.getElementById('chart-infaq-bar').getContext('2d');
        if (infaqBarChart) infaqBarChart.destroy();
        infaqBarChart = new Chart(barCtx, {
            type: 'bar',
            data: {
                labels: tren.map(x => x.hari),
                datasets: [{
                    data: tren.map(x => x.total),
                    backgroundColor: tren.map((_, idx) => idx === tren.length - 1 ? '#0f0f3d' : '#fec227'),
                    borderRadius: 8,
                    barPercentage: 0.45,
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: { legend: { display: false } },
                scales: {
                    x: { grid: { display: false }, ticks: { color: '#6e7382', font: { size: 11 } } },
                    y: {
                        beginAtZero: true,
                        grid: { color: '#f1f5f9' },
                        ticks: {
                            color: '#6e7382',
                            font: { size: 10 },
                            callback: (v) => v === 0 ? 'Rp 0' : (v >= 1000000 ? 'Rp ' + (v / 1000000) + 'jt' : 'Rp ' + (v / 1000) + 'rb')
                        }
                    }
                }
            }
        });

        // Doughnut Status Infaq
        document.getElementById('infaq-donut-total').textContent = r.total_semua ?? 0;
        const donutCtx = document.getElementById('chart-infaq-donut').getContext('2d');
        if (infaqDonutChart) infaqDonutChart.destroy();
        const counts = [r.jumlah_berhasil, r.jumlah_pending, r.jumlah_gagal, r.jumlah_kedaluwarsa];
        const hasAny = counts.some(c => c > 0);
        infaqDonutChart = new Chart(donutCtx, {
            type: 'doughnut',
            data: {
                labels: ['Berhasil', 'Pending', 'Gagal', 'Kedaluwarsa'],
                datasets: [{
                    data: hasAny ? counts : [1, 0, 0, 0],
                    backgroundColor: hasAny ? ['#1de245', '#fec227', '#ff2020', '#94a3b8'] : ['#e5e7eb', '#e5e7eb', '#e5e7eb', '#e5e7eb'],
                    borderWidth: 2,
                    borderColor: '#ffffff',
                }]
            },
            options: {
                responsive: true,
                maintainAspectRatio: false,
                cutout: '68%',
                plugins: { legend: { display: false }, tooltip: { enabled: hasAny } }
            }
        });

        document.getElementById('infaq-donut-legend').innerHTML = [
            ['Berhasil', '#1de245', p.berhasil],
            ['Pending', '#fec227', p.pending],
            ['Gagal', '#ff2020', p.gagal],
            ['Kedaluwarsa', '#94a3b8', p.kedaluwarsa],
        ].map(([label, color, pct]) => `
            <div class="flex items-center justify-between gap-2">
                <span class="flex items-center gap-1.5 text-masjid-muted font-medium">
                    <span class="w-2.5 h-2.5 rounded-full inline-block" style="background:${color}"></span>${label}
                </span>
                <span class="font-bold text-masjid-navy">${pct}%</span>
            </div>
        `).join('');

        // Status Filter Pills
        const pills = [
            ['', `Semua ${r.total_semua ?? 0}`, null],
            ['berhasil', `Berhasil ${r.jumlah_berhasil}`, '#1de245'],
            ['pending', `Pending ${r.jumlah_pending}`, '#fec227'],
            ['gagal', `Gagal ${r.jumlah_gagal}`, '#ff2020'],
            ['kedaluwarsa', `Kedaluwarsa ${r.jumlah_kedaluwarsa}`, '#94a3b8'],
        ];
        document.getElementById('infaq-status-pills').innerHTML = pills.map(([val, lbl, dot]) => `
            <button type="button" onclick="setInfaqStatusFilter('${val}')"
                class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full text-xs font-bold border transition ${activeInfaqStatus === val ? 'bg-masjid-navy text-white border-masjid-navy' : 'bg-white text-masjid-muted border-gray-200 hover:bg-gray-50'}">
                ${dot ? `<span class="w-2 h-2 rounded-full inline-block" style="background:${dot}"></span>` : ''}
                <span>${lbl}</span>
            </button>
        `).join('');

        // Tabel Infaq
        lastInfaqItems = d.infaq?.data || [];
        const badgeHtml = (st) => {
            if (st === 'berhasil') return '<span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-[11px] font-bold">Berhasil</span>';
            if (st === 'pending') return '<span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-[11px] font-bold">Pending</span>';
            if (st === 'gagal') return '<span class="px-3 py-1 rounded-full bg-rose-50 text-[#d82e46] text-[11px] font-bold">Gagal</span>';
            return '<span class="px-3 py-1 rounded-full bg-gray-100 text-gray-600 text-[11px] font-bold">Kedaluwarsa</span>';
        };

        document.getElementById('admin-infaq-list').innerHTML = lastInfaqItems.length ? lastInfaqItems.map(i => `
            <tr class="hover:bg-gray-50/70">
                <td class="py-3 pl-4 pr-3">
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-[#f4f5fb] text-masjid-muted flex items-center justify-center font-bold text-xs shrink-0">
                            ${(i.user?.name || 'J').charAt(0).toUpperCase()}
                        </div>
                        <div>
                            <div class="font-bold text-masjid-navy">${i.user?.name || '-'}</div>
                            <div class="text-[11px] text-[#6e7382]">${i.kode_pembayaran}</div>
                        </div>
                    </div>
                </td>
                <td class="py-3 px-3 font-extrabold text-masjid-navy">${formatRupiah(i.jumlah)}</td>
                <td class="py-3 px-3 uppercase text-xs font-semibold text-masjid-muted">${i.metode_pembayaran}</td>
                <td class="py-3 px-3">${badgeHtml(i.status)}</td>
                <td class="py-3 px-3 text-[#6e7382]">${formatTanggal(i.tanggal_infaq)}</td>
                <td class="py-3 pl-3 text-right">
                    <button onclick='openInfaqDetail(${JSON.stringify(i)})' class="text-xs font-bold text-[#4e4b9f] hover:underline">Detail</button>
                </td>
            </tr>
        `).join('') : '<tr><td colspan="6" class="py-6 text-center text-[#6e7382]">Belum ada data infaq.</td></tr>';
    }

    function openInfaqDetail(item) {
        document.getElementById('infaq-detail-body').innerHTML = `
            <div class="flex justify-between py-1.5 border-b"><span class="text-[#6e7382]">Jamaah</span><b>${item.user?.name || '-'}</b></div>
            <div class="flex justify-between py-1.5 border-b"><span class="text-[#6e7382]">Kode Pembayaran</span><b>${item.kode_pembayaran}</b></div>
            <div class="flex justify-between py-1.5 border-b"><span class="text-[#6e7382]">Nominal</span><b>${formatRupiah(item.jumlah)}</b></div>
            <div class="flex justify-between py-1.5 border-b"><span class="text-[#6e7382]">Metode</span><b class="uppercase">${item.metode_pembayaran}</b></div>
            <div class="flex justify-between py-1.5 border-b"><span class="text-[#6e7382]">Status</span><b class="capitalize">${item.status}</b></div>
            <div class="flex justify-between py-1.5"><span class="text-[#6e7382]">Tanggal</span><b>${formatTanggal(item.tanggal_infaq)}</b></div>
        `;
        openModal('modal-infaq-detail');
    }

    function exportInfaqCsv() {
        if (!lastInfaqItems.length) {
            showToast('Tidak ada data infaq untuk diunduh.', 'warning');
            return;
        }
        const rows = [['Kode Pembayaran', 'Jamaah', 'Nominal', 'Metode', 'Status', 'Tanggal']];
        lastInfaqItems.forEach(i => rows.push([i.kode_pembayaran, i.user?.name || '-', i.jumlah, i.metode_pembayaran, i.status, i.tanggal_infaq]));
        const csv = rows.map(r => r.map(v => `"${String(v).replace(/"/g, '""')}"`).join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const a = document.createElement('a');
        a.href = URL.createObjectURL(blob);
        a.download = `rekap-infaq-${localDateStr()}.csv`;
        a.click();
    }

    // ==================== KEGIATAN (PERSIS FIGMA) ====================
    function debounceAdminKegiatan() {
        clearTimeout(kegiatanSearchTimer);
        kegiatanSearchTimer = setTimeout(loadAdminKegiatan, 300);
    }

    async function loadAdminKegiatan() {
        const params = new URLSearchParams({
            search: document.getElementById('keg-search').value || '',
            status: document.getElementById('keg-filter-status').value || '',
        });
        const res = await apiFetch(`/admin/kegiatan?${params.toString()}`);
        const list = res.data?.data || [];

        const badgeColor = (st) => {
            if (st === 'publikasi') return 'bg-[#1de245] text-white';
            if (st === 'selesai') return 'bg-blue-600 text-white';
            return 'bg-white text-masjid-muted border border-gray-200';
        };

        const pubCount = list.filter(k => k.status === 'publikasi').length;
        const draftCount = list.filter(k => k.status === 'draft').length;
        const totalCount = list.length;
        const pubPct = totalCount > 0 ? Math.round((pubCount / totalCount) * 100) : 0;
        const rDonut = 36;
        const cDonut = 2 * Math.PI * rDonut;
        const pubDash = (pubPct / 100) * cDonut;
        const nearest = list.find(k => k.status === 'publikasi') || list[0];

        const cardsHtml = list.map(k => {
            const dt = new Date(k.tanggal_mulai);
            const day = isNaN(dt.getTime()) ? '-' : dt.toLocaleDateString('id-ID', { day: 'numeric' });
            const mon = isNaN(dt.getTime()) ? '-' : dt.toLocaleDateString('id-ID', { month: 'short' });
            const weekday = isNaN(dt.getTime()) ? '-' : dt.toLocaleDateString('id-ID', { weekday: 'long' });
            const hh = isNaN(dt.getTime()) ? '--' : String(dt.getHours()).padStart(2, '0');
            const mm = isNaN(dt.getTime()) ? '--' : String(dt.getMinutes()).padStart(2, '0');
            const authorInitial = (k.user?.name || 'P').charAt(0).toUpperCase();

            return `
                <div class="card-lift bg-white rounded-3xl border border-[#ebebeb] p-4 flex flex-col justify-between gap-3 shadow-2xs">
                    <div>
                        <div class="relative w-full h-36 rounded-2xl bg-[#e5e5e5] overflow-hidden mb-3">
                            ${k.gambar ? `<img src="/storage/${k.gambar}" alt="Foto kegiatan ${k.nama_kegiatan}" class="w-full h-full object-cover">` : ''}
                            <span class="absolute top-3 left-3 px-3 py-0.5 rounded-full text-[11px] font-bold capitalize shadow-2xs ${badgeColor(k.status)}">
                                ${k.status}
                            </span>
                            <div class="absolute top-3 right-3 bg-white rounded-xl w-11 py-1.5 text-center shadow-xs leading-tight">
                                <div class="text-sm font-extrabold text-masjid-navy">${day}</div>
                                <div class="text-[10px] font-medium text-[#6e7382]">${mon}</div>
                            </div>
                        </div>
                        <h3 class="text-base font-extrabold text-masjid-navy leading-snug">${k.nama_kegiatan}</h3>
                        <div class="mt-1.5 space-y-1 text-xs text-[#6e7382]">
                            <div>${weekday}, ${day} ${mon} • ${hh}.${mm} WIB</div>
                            <div class="truncate">${k.lokasi}</div>
                        </div>
                    </div>
                    <div class="pt-3 border-t border-gray-100 flex items-center justify-between gap-2">
                        <div class="flex items-center gap-1.5">
                            <button onclick='openKegiatanModal(${JSON.stringify(k)})' class="px-2.5 py-1.5 rounded-lg bg-[#f4f5fb] hover:bg-gray-200 text-xs font-bold text-masjid-navy transition">Ubah</button>
                            <button onclick='openKegiatanPendaftarModal(${k.id}, ${JSON.stringify(k.nama_kegiatan)})' class="px-2.5 py-1.5 rounded-lg bg-indigo-50 hover:bg-indigo-100 text-xs font-bold text-[#4e4b9f] transition">Pendaftar (${k.pendaftaran_count ?? 0})</button>
                            <button onclick="hapusKegiatan(${k.id})" class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-xs font-bold text-[#d82e46] transition">Hapus</button>
                        </div>
                        <div class="flex items-center gap-2">
                            <span class="text-[11px] text-[#6e7382] hidden sm:inline truncate max-w-[80px]">${k.user?.name || 'Pengurus'}</span>
                            ${k.tautan_pendaftaran
                                ? `<a href="${k.tautan_pendaftaran}" target="_blank" title="Tautan Pendaftaran" class="w-7 h-7 rounded-full bg-masjid-indigo text-white flex items-center justify-center text-xs font-bold transition">↗</a>`
                                : `<span class="w-7 h-7 rounded-full bg-masjid-indigo text-white flex items-center justify-center text-[11px] font-bold">${authorInitial}</span>`
                            }
                        </div>
                    </div>
                </div>
            `;
        }).join('');

        const summaryCardHtml = `
            <div class="bg-white rounded-3xl border border-[#ebebeb] p-5 flex flex-col justify-between gap-4 shadow-2xs">
                <div>
                    <h3 class="text-base font-extrabold text-masjid-navy">Ringkasan bulan ini</h3>
                    <p class="text-xs text-[#6e7382]">Semua publikasi kegiatan</p>
                </div>
                <div class="flex items-center gap-4 my-auto">
                    <div class="relative w-24 h-24 shrink-0 flex items-center justify-center">
                        <svg viewBox="0 0 90 90" class="w-full h-full -rotate-90">
                            <circle cx="45" cy="45" r="${rDonut}" fill="none" stroke="#e5e7eb" stroke-width="10"/>
                            <circle cx="45" cy="45" r="${rDonut}" fill="none" stroke="#1de245" stroke-width="10" stroke-dasharray="${pubDash.toFixed(1)} ${cDonut.toFixed(1)}"/>
                        </svg>
                        <div class="absolute inset-0 flex flex-col items-center justify-center leading-tight">
                            <span class="text-lg font-extrabold text-masjid-navy">${totalCount}</span>
                            <span class="text-[10px] text-[#6e7382]">kegiatan</span>
                        </div>
                    </div>
                    <div class="flex-1 space-y-2 text-xs">
                        <div class="flex items-center justify-between"><span class="flex items-center gap-1.5 text-masjid-muted font-medium"><span class="w-2 h-2 rounded-full bg-[#1de245]"></span>Publikasi</span><span class="font-extrabold text-masjid-navy">${pubCount}</span></div>
                        <div class="flex items-center justify-between"><span class="flex items-center gap-1.5 text-masjid-muted font-medium"><span class="w-2 h-2 rounded-full bg-gray-400"></span>Draft</span><span class="font-extrabold text-masjid-navy">${draftCount}</span></div>
                    </div>
                </div>
                ${nearest ? `
                    <div class="p-3 rounded-xl bg-[#fff8e1] border border-[#fde68a] text-xs">
                        <div class="text-[10px] font-bold text-[#b45309] uppercase">Terdekat</div>
                        <div class="font-bold text-masjid-navy truncate mt-0.5">${nearest.nama_kegiatan} • ${formatTanggal(nearest.tanggal_mulai)}</div>
                    </div>
                ` : ''}
            </div>
        `;

        document.getElementById('admin-kegiatan-list').innerHTML = list.length
            ? cardsHtml + summaryCardHtml
            : '<div class="col-span-full bg-white rounded-3xl border border-[#ebebeb] p-8 text-center text-sm text-[#6e7382]">Belum ada kegiatan. Klik tombol + di kanan bawah untuk menambah.</div>';
    }

    function openKegiatanModal(k = null) {
        document.getElementById('modal-keg-title').textContent = k ? 'Ubah Kegiatan' : 'Tambah Kegiatan';
        document.getElementById('keg-id').value = k?.id || '';
        if (k) {
            document.getElementById('keg-nama').value = k.nama_kegiatan || '';
            document.getElementById('keg-lokasi').value = k.lokasi || '';
            document.getElementById('keg-mulai').value = (k.tanggal_mulai || '').slice(0, 16);
            document.getElementById('keg-selesai').value = (k.tanggal_selesai || '').slice(0, 16);
            document.getElementById('keg-tautan').value = k.tautan_pendaftaran || '';
            document.getElementById('keg-status').value = k.status || 'publikasi';
            document.getElementById('keg-deskripsi').value = k.deskripsi || '';
        } else {
            document.getElementById('form-kegiatan').reset();
        }
        openModal('modal-kegiatan');
    }

    async function hapusKegiatan(id) {
        if (!confirm('Hapus kegiatan ini?')) return;
        await apiFetch(`/admin/kegiatan/${id}`, { method: 'DELETE' });
        showToast('Kegiatan dihapus.');
        loadAdminKegiatan();
    }

    document.getElementById('form-kegiatan').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('keg-id').value;
        const fd = new FormData();
        if (id) fd.append('_method', 'PUT');
        fd.append('nama_kegiatan', document.getElementById('keg-nama').value);
        fd.append('lokasi', document.getElementById('keg-lokasi').value);
        fd.append('tanggal_mulai', document.getElementById('keg-mulai').value);
        fd.append('tanggal_selesai', document.getElementById('keg-selesai').value);
        const tautan = document.getElementById('keg-tautan').value;
        if (tautan) fd.append('tautan_pendaftaran', tautan);
        fd.append('status', document.getElementById('keg-status').value);
        fd.append('deskripsi', document.getElementById('keg-deskripsi').value);
        const file = document.getElementById('keg-gambar').files[0];
        if (file) fd.append('gambar', file);

        try {
            await apiFetch(id ? `/admin/kegiatan/${id}` : '/admin/kegiatan', {
                method: 'POST',
                body: fd,
            });
            showToast(id ? 'Kegiatan diperbarui!' : 'Kegiatan ditambahkan!');
            closeModal('modal-kegiatan');
            loadAdminKegiatan();
        } catch (err) { showToast(err.message, 'error'); }
    });

    // ==================== INVENTARIS (PERSIS FIGMA) ====================
    let invSearchTimer = null;
    let activePeminjamanStatus = 'menunggu';

    function debounceAdminInventaris() {
        clearTimeout(invSearchTimer);
        invSearchTimer = setTimeout(loadAdminInventaris, 300);
    }

    async function loadAdminInventaris() {
        const params = new URLSearchParams({
            search: document.getElementById('inv-search').value || '',
            kondisi: document.getElementById('inv-filter-kondisi').value || '',
            dapat_dipinjam: document.getElementById('inv-filter-pinjam').value || '',
        });

        const [res, pinjamRes] = await Promise.all([
            apiFetch(`/admin/inventaris?${params.toString()}`),
            apiFetch('/admin/peminjaman?status=menunggu'),
        ]);

        const st = res.data.statistik || { total_aset: 0, kondisi_baik: 0, perlu_perbaikan: 0, sedang_dipinjam: 0 };
        const list = res.data.data?.data || [];

        // 3 Summary Cards dengan Ring Persentase
        const totalUnits = Math.max(1, Number(st.kondisi_baik || 0) + Number(st.perlu_perbaikan || 0) + Number(st.sedang_dipinjam || 0));
        const pctBaik = Math.round((Number(st.kondisi_baik || 0) / totalUnits) * 100);
        const pctRusak = Math.round((Number(st.perlu_perbaikan || 0) / totalUnits) * 100);
        const pctPinjam = Math.max(0, 100 - pctBaik - pctRusak);
        const ringSvg = (pct, color) => {
            const r = 20;
            const c = 2 * Math.PI * r;
            const d = (pct / 100) * c;
            return `<div class="relative w-14 h-14 shrink-0 flex items-center justify-center">
                <svg viewBox="0 0 50 50" class="w-full h-full -rotate-90">
                    <circle cx="25" cy="25" r="${r}" fill="none" stroke="#f1f5f9" stroke-width="5"/>
                    <circle cx="25" cy="25" r="${r}" fill="none" stroke="${color}" stroke-width="5" stroke-linecap="round" stroke-dasharray="${d.toFixed(1)} ${c.toFixed(1)}"/>
                </svg>
                <span class="absolute text-[11px] font-extrabold text-masjid-navy">${pct}%</span>
            </div>`;
        };

        document.getElementById('admin-inventaris-summary').innerHTML = `
            <div class="card-lift bg-white border border-[#ebebeb] rounded-2xl p-4 sm:p-5 flex items-center justify-between gap-3 shadow-2xs">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-10 h-10 rounded-full bg-emerald-50 text-emerald-600 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>
                    </span>
                    <div class="min-w-0">
                        <div class="text-xs font-semibold text-masjid-muted">Kondisi Baik</div>
                        <div class="text-2xl font-extrabold text-masjid-navy leading-tight">${st.kondisi_baik}</div>
                        <div class="text-[11px] text-[#6e7382] truncate">Barang siap dipakai</div>
                    </div>
                </div>
                ${ringSvg(pctBaik, '#1de245')}
            </div>
            <div class="card-lift bg-white border border-[#ebebeb] rounded-2xl p-4 sm:p-5 flex items-center justify-between gap-3 shadow-2xs">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-10 h-10 rounded-full bg-rose-50 text-[#d82e46] flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/></svg>
                    </span>
                    <div class="min-w-0">
                        <div class="text-xs font-semibold text-masjid-muted">Perlu Perbaikan</div>
                        <div class="text-2xl font-extrabold text-masjid-navy leading-tight">${st.perlu_perbaikan}</div>
                        <div class="text-[11px] text-[#6e7382] truncate">Barang rusak ringan</div>
                    </div>
                </div>
                ${ringSvg(pctRusak, '#ff2020')}
            </div>
            <div class="card-lift bg-white border border-[#ebebeb] rounded-2xl p-4 sm:p-5 flex items-center justify-between gap-3 shadow-2xs">
                <div class="flex items-center gap-3 min-w-0">
                    <span class="w-10 h-10 rounded-full bg-indigo-50 text-masjid-indigo flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M16 3h5v5"/><path d="M8 3H3v5"/><path d="M12 22v-8.3a4 4 0 0 0-1.172-2.872L3 3"/><path d="m15 9 6-6"/></svg>
                    </span>
                    <div class="min-w-0">
                        <div class="text-xs font-semibold text-masjid-muted">Sedang Dipinjam</div>
                        <div class="text-2xl font-extrabold text-masjid-navy leading-tight">${st.sedang_dipinjam}</div>
                        <div class="text-[11px] text-[#6e7382] truncate">Barang dipegang jamaah</div>
                    </div>
                </div>
                ${ringSvg(pctPinjam, '#4b4899')}
            </div>
        `;

        // List Item Card Kiri
        document.getElementById('admin-inventaris-list').innerHTML = list.length ? list.map(b => {
            const pct = b.jumlah_total > 0 ? Math.round((b.jumlah_tersedia / b.jumlah_total) * 100) : 0;
            const isBaik = (b.kondisi || '').toLowerCase().includes('baik');
            const sedangPinjam = b.jumlah_tersedia < b.jumlah_total;
            return `
                <div class="card-lift bg-white rounded-2xl border border-[#ebebeb] p-4 flex flex-wrap sm:flex-nowrap items-center justify-between gap-4 shadow-2xs">
                    <div class="flex items-center gap-3.5 min-w-0 flex-1">
                        <div class="w-14 h-14 rounded-2xl bg-[#f4f5fb] text-masjid-muted flex items-center justify-center shrink-0">
                            <svg class="w-6 h-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                        </div>
                        <div class="min-w-0">
                            <div class="font-extrabold text-sm text-masjid-navy truncate">${b.nama_barang}</div>
                            <div class="text-xs text-[#6e7382] truncate">${b.deskripsi || '-'}</div>
                            <div class="flex flex-wrap items-center gap-1.5 mt-2">
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold ${isBaik ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-[#d82e46]'}">${b.kondisi}</span>
                                <span class="px-2.5 py-0.5 rounded-full text-[11px] font-bold ${b.dapat_dipinjam ? (sedangPinjam ? 'bg-amber-50 text-amber-700' : 'bg-indigo-50 text-masjid-indigo') : 'bg-rose-50 text-[#d82e46]'}">
                                    ${b.dapat_dipinjam ? (sedangPinjam ? 'Sedang dipinjam' : 'Dapat dipinjam') : 'Tidak dapat dipinjam'}
                                </span>
                            </div>
                        </div>
                    </div>

                    <div class="w-36 shrink-0">
                        <div class="text-[11px] text-[#6e7382]">Tersedia</div>
                        <div class="text-xs font-extrabold text-masjid-navy mb-1.5">${b.jumlah_tersedia} <span class="font-normal text-[#6e7382]">dari ${b.jumlah_total}</span></div>
                        <div class="w-full h-2 rounded-full bg-gray-100 overflow-hidden">
                            <div class="h-full rounded-full bg-masjid-yellow" style="width:${pct}%"></div>
                        </div>
                    </div>

                    <div class="flex items-center gap-2 shrink-0">
                        <button onclick='openInventarisModal(${JSON.stringify(b)})' aria-label="Ubah ${b.nama_barang}" title="Ubah" class="w-8 h-8 rounded-full border border-gray-200 hover:bg-gray-50 text-masjid-muted flex items-center justify-center transition">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
                        </button>
                        <button onclick="hapusInventaris(${b.id})" aria-label="Hapus ${b.nama_barang}" title="Hapus" class="w-8 h-8 rounded-full border border-rose-200 bg-rose-50 hover:bg-rose-100 text-[#d82e46] flex items-center justify-center transition">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="3 6 5 6 21 6"/><path d="M19 6v14a2 2 0 0 1-2 2H7a2 2 0 0 1-2-2V6m3 0V4a2 2 0 0 1 2-2h4a2 2 0 0 1 2 2v2"/></svg>
                        </button>
                    </div>
                </div>
            `;
        }).join('') : '<div class="bg-white rounded-2xl border p-6 text-center text-sm text-[#6e7382]">Belum ada barang inventaris.</div>';

        // Card Ungu Total Seluruh Aset
        const totalSum = Math.max(1, st.kondisi_baik + st.perlu_perbaikan + st.sedang_dipinjam);
        const wBaik = Math.round((st.kondisi_baik / totalSum) * 100);
        const wRusak = Math.round((st.perlu_perbaikan / totalSum) * 100);
        const wPinjam = Math.max(0, 100 - wBaik - wRusak);
        document.getElementById('admin-inventaris-aset-card').innerHTML = `
            <div>
                <div class="text-xs font-semibold text-white/85">Total Seluruh Aset</div>
                <div class="text-4xl font-extrabold mt-1">${st.total_aset}</div>
                <div class="text-xs text-white/75 mt-1">item terdaftar</div>
            </div>
            <div class="w-full h-2.5 rounded-full bg-white/20 overflow-hidden flex">
                <div class="bg-[#16a34a] h-full" style="width:${wBaik}%"></div>
                <div class="bg-[#ef4444] h-full" style="width:${wRusak}%"></div>
                <div class="bg-[#2563eb] h-full" style="width:${wPinjam}%"></div>
            </div>
            <div class="space-y-2 text-xs">
                <div class="flex justify-between"><span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-[#16a34a]"></span>Kondisi baik</span><b>${st.kondisi_baik}</b></div>
                <div class="flex justify-between"><span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-[#ef4444]"></span>Perlu perbaikan</span><b>${st.perlu_perbaikan}</b></div>
                <div class="flex justify-between"><span class="flex items-center gap-2"><span class="w-2.5 h-2.5 rounded-full bg-[#2563eb]"></span>Sedang dipinjam</span><b>${st.sedang_dipinjam}</b></div>
            </div>
        `;

        // Mini Card Permintaan Pinjam
        const pendingList = pinjamRes.data?.data || [];
        document.getElementById('inv-pinjam-badge').textContent = `${pendingList.length} Menunggu`;
        document.getElementById('inv-pinjam-mini').innerHTML = pendingList.slice(0, 3).map(p => {
            const brg = (p.detail_peminjaman || []).map(d => `${d.inventaris?.nama_barang} (${d.jumlah})`).join(', ');
            return `
                <div class="flex items-center justify-between gap-2 pb-2 border-b border-gray-100 last:border-0">
                    <div class="flex items-center gap-2 min-w-0">
                        <div class="w-7 h-7 rounded-full bg-[#e5e7eb] flex items-center justify-center font-bold text-[#4a4a7a] shrink-0">${(p.peminjam?.name || 'J').charAt(0)}</div>
                        <div class="min-w-0">
                            <div class="font-bold text-[#0f0f3d] truncate">${p.peminjam?.name || '-'}</div>
                            <div class="text-[11px] text-[#6e7382] truncate">${brg}</div>
                        </div>
                    </div>
                    <div class="flex gap-1 shrink-0">
                        <button onclick="setujuiPinjam(${p.id}, true)" class="px-2.5 py-1 rounded-lg bg-[#16a34a] text-white text-[10px] font-bold">Setujui</button>
                        <button onclick="tolakPinjam(${p.id}, true)" class="px-2.5 py-1 rounded-lg bg-[#ef4444] text-white text-[10px] font-bold">Tolak</button>
                    </div>
                </div>
            `;
        }).join('') || '<div class="text-[#6e7382]">Tidak ada permintaan menunggu.</div>';
    }

    function openInventarisModal(b = null) {
        document.getElementById('modal-inv-title').textContent = b ? 'Ubah Barang Inventaris' : 'Tambah Barang Inventaris';
        document.getElementById('inv-id').value = b?.id || '';
        if (b) {
            document.getElementById('inv-nama').value = b.nama_barang || '';
            document.getElementById('inv-total').value = b.jumlah_total ?? 0;
            document.getElementById('inv-tersedia').value = b.jumlah_tersedia ?? 0;
            document.getElementById('inv-kondisi').value = b.kondisi || 'Baik';
            document.getElementById('inv-deskripsi').value = b.deskripsi || '';
            document.getElementById('inv-pinjam').checked = !!b.dapat_dipinjam;
        } else {
            document.getElementById('form-inventaris').reset();
            document.getElementById('inv-kondisi').value = 'Baik';
            document.getElementById('inv-pinjam').checked = true;
        }
        openModal('modal-inventaris');
    }

    async function hapusInventaris(id) {
        if (!confirm('Hapus barang inventaris ini?')) return;
        try {
            await apiFetch(`/admin/inventaris/${id}`, { method: 'DELETE' });
            showToast('Barang dihapus.');
            loadAdminInventaris();
        } catch (err) { showToast(err.message, 'error'); }
    }

    document.getElementById('form-inventaris').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('inv-id').value;
        const payload = {
            nama_barang: document.getElementById('inv-nama').value,
            jumlah_total: Number(document.getElementById('inv-total').value),
            jumlah_tersedia: Number(document.getElementById('inv-tersedia').value),
            kondisi: document.getElementById('inv-kondisi').value,
            deskripsi: document.getElementById('inv-deskripsi').value,
            dapat_dipinjam: document.getElementById('inv-pinjam').checked,
        };
        try {
            await apiFetch(id ? `/admin/inventaris/${id}` : '/admin/inventaris', {
                method: id ? 'PUT' : 'POST',
                body: JSON.stringify(payload),
            });
            showToast(id ? 'Barang diperbarui!' : 'Barang ditambahkan!');
            closeModal('modal-inventaris');
            loadAdminInventaris();
        } catch (err) { showToast(err.message, 'error'); }
    });

    // ==================== PEMINJAMAN (PERSIS FIGMA) ====================
    function setPeminjamanTab(status) {
        activePeminjamanStatus = status;
        loadAdminPeminjaman();
    }

    window._pinjamAllCache = [];

    async function loadAdminPeminjaman() {
        const [allRes, filteredRes] = await Promise.all([
            apiFetch('/admin/peminjaman?per_page=100'),
            activePeminjamanStatus ? apiFetch(`/admin/peminjaman?status=${activePeminjamanStatus}`) : Promise.resolve(null),
        ]);
        const allList = allRes.data?.data || [];
        window._pinjamAllCache = allList;
        const list = filteredRes ? (filteredRes.data?.data || []) : allList;

        const countOf = (st) => allList.filter(p => p.status === st).length;
        const tabs = [
            ['menunggu', 'Menunggu', 'bg-[#fff8e1] border-[#fde68a] text-[#b45309]', countOf('menunggu')],
            ['disetujui', 'Disetujui', 'bg-[#eef2ff] border-[#c7d2fe] text-masjid-indigo', countOf('disetujui')],
            ['dipinjam', 'Dipinjam', 'bg-[#f8fafc] border-[#e2e8f0] text-masjid-navy', countOf('dipinjam')],
            ['dikembalikan', 'Dikembalikan', 'bg-[#ecfdf5] border-[#a7f3d0] text-emerald-700', countOf('dikembalikan')],
            ['ditolak', 'Ditolak', 'bg-[#fff1f2] border-[#fecdd3] text-[#d82e46]', countOf('ditolak')],
        ];
        document.getElementById('peminjaman-status-tabs').innerHTML = tabs.map(([val, lbl, style, cnt]) => {
            const isAct = activePeminjamanStatus === val;
            return `
                <button type="button" onclick="setPeminjamanTab('${isAct ? '' : val}')"
                    class="card-lift text-left rounded-2xl border p-4 transition ${style} ${isAct ? 'ring-2 ring-masjid-navy shadow-sm' : 'opacity-90 hover:opacity-100'}">
                    <div class="text-xs font-bold">${lbl}</div>
                    <div class="text-2xl font-extrabold text-masjid-navy mt-1">${cnt}</div>
                </button>
            `;
        }).join('');

        const badgeStatus = (st) => {
            if (st === 'menunggu') return '<span class="px-3 py-1 rounded-full bg-amber-50 text-amber-700 text-xs font-bold">Menunggu</span>';
            if (st === 'disetujui') return '<span class="px-3 py-1 rounded-full bg-indigo-50 text-masjid-indigo text-xs font-bold">Disetujui</span>';
            if (st === 'dipinjam') return '<span class="px-3 py-1 rounded-full bg-gray-100 text-masjid-navy text-xs font-bold">Dipinjam</span>';
            if (st === 'dikembalikan') return '<span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 text-xs font-bold">Dikembalikan</span>';
            return '<span class="px-3 py-1 rounded-full bg-rose-50 text-[#d82e46] text-xs font-bold">Ditolak</span>';
        };

        document.getElementById('admin-peminjaman-list').innerHTML = list.length ? list.map(p => {
            const items = (p.detail_peminjaman || []).map(d => `${d.inventaris?.nama_barang} × ${d.jumlah}`).join(', ');
            let actions = `<span class="text-xs font-semibold text-[#6e7382]">Selesai</span>`;
            if (p.status === 'menunggu') {
                actions = `<div class="flex justify-end gap-2">
                    <button onclick="setujuiPinjam(${p.id})" class="px-3 py-1.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold transition">Setujui</button>
                    <button onclick="tolakPinjam(${p.id})" class="px-3 py-1.5 rounded-xl bg-rose-50 hover:bg-rose-100 text-[#d82e46] text-xs font-bold transition">Tolak</button>
                </div>`;
            } else if (p.status === 'disetujui') {
                actions = `<button onclick="serahkanPinjam(${p.id})" class="px-3.5 py-1.5 rounded-xl bg-masjid-indigo hover:opacity-90 text-white text-xs font-bold transition">Serahkan</button>`;
            } else if (p.status === 'dipinjam') {
                actions = `<button onclick='openPengembalianModal(${p.id}, ${JSON.stringify(p.detail_peminjaman)})' class="px-3.5 py-1.5 rounded-xl bg-masjid-yellow hover:bg-masjid-yellowDark text-masjid-navy text-xs font-bold transition">Catat Pengembalian</button>`;
            }
            return `
                <tr class="hover:bg-gray-50/70">
                    <td class="py-3.5 pl-4 pr-3">
                        <div class="flex items-center gap-2.5">
                            <span class="w-8 h-8 rounded-full bg-[#f4f5fb] text-masjid-indigo flex items-center justify-center font-bold text-xs shrink-0">${(p.peminjam?.name || 'P').charAt(0).toUpperCase()}</span>
                            <span class="font-bold text-masjid-navy">${p.peminjam?.name || '-'}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-3 text-masjid-muted font-medium">${items}</td>
                    <td class="py-3.5 px-3 text-[#6e7382] whitespace-nowrap">${formatTanggal(p.tanggal_pinjam)}</td>
                    <td class="py-3.5 px-3 text-[#6e7382] whitespace-nowrap">${formatTanggal(p.tanggal_rencana_kembali)}</td>
                    <td class="py-3.5 px-3">${badgeStatus(p.status)}</td>
                    <td class="py-3.5 pl-3 pr-4 text-right">${actions}</td>
                </tr>
            `;
        }).join('') : '<tr><td colspan="6" class="py-6 text-center text-[#6e7382]">Tidak ada data peminjaman pada status ini.</td></tr>';

        // Bottom Left: Barang paling sering dipinjam
        const freq = {};
        allList.forEach(p => {
            (p.detail_peminjaman || []).forEach(d => {
                const name = d.inventaris?.nama_barang;
                if (name) freq[name] = (freq[name] || 0) + 1;
            });
        });
        const topItems = Object.entries(freq).sort((a, b) => b[1] - a[1]).slice(0, 4);
        const maxFreq = Math.max(1, ...topItems.map(x => x[1]));
        document.getElementById('peminjaman-top-items').innerHTML = topItems.length ? topItems.map(([name, cnt], idx) => `
            <div class="flex items-center gap-3">
                <span class="w-36 font-semibold text-masjid-navy truncate">${name}</span>
                <div class="flex-1 h-2.5 rounded-full bg-gray-100 overflow-hidden">
                    <div class="h-full rounded-full ${idx === 0 ? 'bg-masjid-navy' : 'bg-masjid-yellow'}" style="width:${Math.round((cnt / maxFreq) * 100)}%"></div>
                </div>
                <span class="w-8 text-right font-extrabold text-masjid-navy">${cnt}×</span>
            </div>
        `).join('') : '<p class="text-[#6e7382]">Belum ada data frekuensi peminjaman.</p>';

        // Bottom Right: Jatuh tempo terdekat
        const dueItems = allList
            .filter(p => p.status === 'dipinjam')
            .sort((a, b) => new Date(a.tanggal_rencana_kembali) - new Date(b.tanggal_rencana_kembali))
            .slice(0, 3);
        const today = new Date();
        today.setHours(0, 0, 0, 0);
        document.getElementById('peminjaman-due-list').innerHTML = dueItems.length ? dueItems.map(p => {
            const due = new Date(p.tanggal_rencana_kembali);
            due.setHours(0, 0, 0, 0);
            const diffDays = Math.round((due - today) / 86400000);
            let dueLabel = formatTanggal(p.tanggal_rencana_kembali);
            let dueCls = 'bg-indigo-50 text-masjid-indigo';
            if (diffDays < 0) { dueLabel = 'Terlambat'; dueCls = 'bg-rose-50 text-[#d82e46]'; }
            else if (diffDays === 0) { dueLabel = 'Hari ini'; dueCls = 'bg-rose-50 text-[#d82e46]'; }
            else if (diffDays === 1) { dueLabel = 'Besok'; dueCls = 'bg-amber-50 text-amber-700'; }
            else { dueLabel = `${diffDays} hari lagi`; }
            const brg = (p.detail_peminjaman || []).map(d => `${d.inventaris?.nama_barang} × ${d.jumlah}`).join(', ');
            return `
                <div class="flex items-center justify-between gap-3 p-2.5 rounded-xl bg-[#f9fafc]">
                    <div class="flex items-center gap-2.5 min-w-0">
                        <span class="w-8 h-8 rounded-full bg-amber-100 text-amber-800 flex items-center justify-center font-bold text-xs shrink-0">${(p.peminjam?.name || 'P').charAt(0).toUpperCase()}</span>
                        <div class="min-w-0">
                            <div class="font-bold text-masjid-navy truncate">${brg || '-'}</div>
                            <div class="text-[11px] text-[#6e7382] truncate">${p.peminjam?.name || '-'}</div>
                        </div>
                    </div>
                    <span class="shrink-0 px-2.5 py-1 rounded-full text-[11px] font-bold ${dueCls}">${dueLabel}</span>
                </div>
            `;
        }).join('') : '<p class="text-[#6e7382]">Tidak ada barang yang sedang dipinjam.</p>';
    }

    async function setujuiPinjam(id, fromInv = false) {
        try {
            await apiFetch(`/admin/peminjaman/${id}/setujui`, { method: 'POST' });
            showToast('Pengajuan disetujui & stok dialokasikan!');
            fromInv ? loadAdminInventaris() : loadAdminPeminjaman();
        } catch (err) { showToast(err.message, 'error'); }
    }

    async function tolakPinjam(id, fromInv = false) {
        const alasan = prompt('Masukkan alasan penolakan:');
        if (!alasan) return;
        try {
            await apiFetch(`/admin/peminjaman/${id}/tolak`, { method: 'POST', body: JSON.stringify({ alasan_penolakan: alasan }) });
            showToast('Pengajuan ditolak.');
            fromInv ? loadAdminInventaris() : loadAdminPeminjaman();
        } catch (err) { showToast(err.message, 'error'); }
    }

    async function serahkanPinjam(id) {
        try {
            await apiFetch(`/admin/peminjaman/${id}/serahkan`, { method: 'POST' });
            showToast('Barang berhasil diserahkan!');
            loadAdminPeminjaman();
        } catch (err) { showToast(err.message, 'error'); }
    }

    function openPengembalianModal(id, details) {
        document.getElementById('kembali-pinjam-id').value = id;
        document.getElementById('kembali-items-container').innerHTML = (details || []).map(d => `
            <div class="p-3 rounded-2xl bg-[#f6f7fa] space-y-2 kembali-row" data-inv-id="${d.inventaris_id}">
                <div class="font-bold text-[#0f0f3d]">${d.inventaris?.nama_barang} (Dipinjam: ${d.jumlah})</div>
                <div class="grid grid-cols-2 gap-2">
                    <div>
                        <label class="block text-[11px] font-semibold">Jumlah Layak Kembali</label>
                        <input type="number" min="0" max="${d.jumlah}" value="${d.jumlah}" class="kembali-qty w-full px-2.5 py-1.5 rounded-xl border border-[#c9ccef] text-xs" required>
                    </div>
                    <div>
                        <label class="block text-[11px] font-semibold">Kondisi Kembali</label>
                        <input type="text" value="Baik" class="kembali-kondisi w-full px-2.5 py-1.5 rounded-xl border border-[#c9ccef] text-xs" required>
                    </div>
                </div>
            </div>
        `).join('');
        openModal('modal-pengembalian');
    }

    document.getElementById('form-pengembalian').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('kembali-pinjam-id').value;
        const items = Array.from(document.querySelectorAll('.kembali-row')).map(row => ({
            inventaris_id: Number(row.dataset.invId),
            jumlah_layak_kembali: Number(row.querySelector('.kembali-qty').value),
            kondisi_kembali: row.querySelector('.kembali-kondisi').value,
        }));
        try {
            await apiFetch(`/admin/peminjaman/${id}/kembalikan`, {
                method: 'POST',
                body: JSON.stringify({ items }),
            });
            showToast('Pengembalian selesai & stok diperbarui!');
            closeModal('modal-pengembalian');
            loadAdminPeminjaman();
        } catch (err) { showToast(err.message, 'error'); }
    });

    // ==================== JADWAL PETUGAS (PERSIS FIGMA) ====================
    function getWeekRange(baseDateStr) {
        const d = baseDateStr ? new Date(baseDateStr + 'T00:00:00') : new Date();
        const day = d.getDay();
        const diffToMon = (day === 0 ? -6 : 1 - day);
        const start = new Date(d);
        start.setDate(d.getDate() + diffToMon);
        const end = new Date(start);
        end.setDate(start.getDate() + 6);
        const fmt = (dt) => localDateStr(dt);
        return { start: fmt(start), end: fmt(end), startObj: start, endObj: end };
    }

    async function loadAdminJadwal() {
        const dateInput = document.getElementById('jadwal-pekan-date');
        if (!dateInput.value) dateInput.value = localDateStr();

        const week = getWeekRange(dateInput.value);
        document.getElementById('jadwal-pekan-label').textContent = `Pekan ${formatTanggal(week.start)} - ${formatTanggal(week.end)}`;

        const [pengRes, petRes, jadRes, salatRes] = await Promise.all([
            apiFetch('/admin/pengaturan-masjid'),
            apiFetch('/admin/petugas'),
            apiFetch(`/admin/jadwal-petugas?dari_tanggal=${week.start}&sampai_tanggal=${week.end}&per_page=100`),
            apiFetch('/jadwal-salat'),
        ]);

        const lok = pengRes.data;
        if (lok) {
            document.getElementById('lok-nama').value = lok.nama_masjid;
            document.getElementById('lok-alamat').value = lok.alamat;
            document.getElementById('lok-lat').value = lok.latitude;
            document.getElementById('lok-lng').value = lok.longitude;
            document.getElementById('lok-tz').value = lok.zona_waktu;
        }

        const petugasList = petRes.data || [];
        document.getElementById('jp-petugas').innerHTML = petugasList.map(p => `<option value="${p.id}">${p.nama_petugas}</option>`).join('');

        const avatarColors = ['bg-[#4e4b9f]', 'bg-emerald-500', 'bg-amber-500', 'bg-rose-500', 'bg-sky-500', 'bg-violet-500'];
        document.getElementById('admin-petugas-inline').innerHTML = petugasList.length
            ? petugasList.slice(0, 6).map((p, idx) => {
                const initials = (p.nama_petugas || 'P').split(' ').map(w => w[0]).join('').slice(0, 2).toUpperCase();
                const bg = avatarColors[idx % avatarColors.length];
                return `
                    <div class="flex items-center gap-3 p-3 rounded-2xl border border-slate-100 bg-slate-50/50 hover:bg-white transition">
                        <div class="w-9 h-9 rounded-full ${bg} text-white flex items-center justify-center text-xs font-extrabold shrink-0">${initials}</div>
                        <div class="min-w-0">
                            <p class="text-xs font-bold text-[#0f0f3d] truncate">${p.nama_petugas}</p>
                            <p class="text-[11px] text-[#6e7382] truncate">${p.no_telepon || p.keterangan || 'Petugas'}</p>
                        </div>
                    </div>
                `;
            }).join('')
            : '<div class="col-span-full text-xs text-[#6e7382]">Belum ada data petugas.</div>';

        document.getElementById('list-petugas-modal').innerHTML = petugasList.map(p => `
            <div class="py-2 flex justify-between items-center">
                <div><b>${p.nama_petugas}</b> <span class="text-[#6e7382]">(${p.no_telepon || '-'})</span></div>
                <button onclick="hapusPetugas(${p.id})" class="text-[#ec3d56] font-bold">Hapus</button>
            </div>
        `).join('') || '<div class="text-[#6e7382]">Kosong</div>';

        const jadList = jadRes.data?.data || [];
        const byDate = {};
        const countByPetugas = {};
        jadList.forEach(j => {
            const tgl = (j.tanggal || '').slice(0, 10);
            if (!byDate[tgl]) byDate[tgl] = {};
            if (!byDate[tgl][j.waktu_salat]) byDate[tgl][j.waktu_salat] = [];
            byDate[tgl][j.waktu_salat].push(j);
            const pName = j.petugas?.nama_petugas;
            if (pName) countByPetugas[pName] = (countByPetugas[pName] || 0) + 1;
        });

        // Next prayer summary card
        const jadwalSalat = salatRes.data?.waktu_salat?.jadwal || {};
        const slotNames = [
            { key: 'subuh', label: 'Subuh' },
            { key: 'zuhur', label: 'Zuhur' },
            { key: 'asar', label: 'Asar' },
            { key: 'maghrib', label: 'Magrib' },
            { key: 'isya', label: 'Isya' },
        ];
        const now = new Date();
        const nowMins = now.getHours() * 60 + now.getMinutes();
        let nextSlot = slotNames[0];
        let nextTime = jadwalSalat.subuh || '04:30';
        let diffMins = 0;
        let foundNext = false;
        for (const s of slotNames) {
            const t = jadwalSalat[s.key];
            if (!t) continue;
            const [hh, mm] = t.split(':').map(Number);
            const sMins = hh * 60 + mm;
            if (sMins > nowMins) {
                nextSlot = s;
                nextTime = t;
                diffMins = sMins - nowMins;
                foundNext = true;
                break;
            }
        }
        if (!foundNext && jadwalSalat.subuh) {
            const [hh, mm] = jadwalSalat.subuh.split(':').map(Number);
            diffMins = (24 * 60 - nowMins) + (hh * 60 + mm);
        }
        const diffH = Math.floor(diffMins / 60);
        const diffM = diffMins % 60;
        document.getElementById('jp-next-name').textContent = nextSlot.label;
        document.getElementById('jp-next-time').textContent = nextTime;
        document.getElementById('jp-next-countdown').textContent = diffH > 0 ? `dalam ${diffH}j ${diffM}m` : `dalam ${diffM}m`;

        const todayStr = localDateStr();
        const todayOfficers = (byDate[todayStr]?.[nextSlot.key]) || (salatRes.data?.jadwal_petugas || []).filter(j => j.waktu_salat === nextSlot.key);
        const officerItems = todayOfficers.length ? todayOfficers.slice(0, 2) : [];
        document.getElementById('jp-next-officers').innerHTML = officerItems.length
            ? officerItems.map(o => `
                <div class="flex items-center gap-2">
                    <span class="w-6 h-6 rounded-full bg-white/20 flex items-center justify-center text-[10px] font-bold uppercase">${(o.jenis_tugas || 'P')[0]}</span>
                    <div>
                        <p class="text-[10px] text-white/70 capitalize leading-none">${o.jenis_tugas || 'Petugas'}</p>
                        <p class="text-xs font-bold leading-tight">${o.petugas?.nama_petugas || '-'}</p>
                    </div>
                </div>
            `).join('')
            : '<p class="text-xs text-white/70">Belum ada petugas ditugaskan</p>';

        // Build 7 days of week
        const weekDates = [];
        const startDt = new Date(week.start + 'T00:00:00');
        for (let i = 0; i < 7; i++) {
            const d = new Date(startDt);
            d.setDate(startDt.getDate() + i);
            const y = d.getFullYear();
            const m = String(d.getMonth() + 1).padStart(2, '0');
            const day = String(d.getDate()).padStart(2, '0');
            weekDates.push(`${y}-${m}-${day}`);
        }
        const slots = ['subuh', 'zuhur', 'asar', 'maghrib', 'isya'];
        let filledSlots = 0;
        const totalSlots = weekDates.length * slots.length;
        weekDates.forEach(tgl => {
            slots.forEach(w => {
                if ((byDate[tgl]?.[w] || []).length > 0) filledSlots++;
            });
        });
        const pct = totalSlots ? Math.round((filledSlots / totalSlots) * 100) : 0;
        const circ = 150.8;
        document.getElementById('jp-stat-petugas').textContent = petugasList.length;
        document.getElementById('jp-stat-filled').textContent = `${filledSlots} / ${totalSlots}`;
        document.getElementById('jp-stat-empty').textContent = totalSlots - filledSlots;
        document.getElementById('jp-stat-ring').setAttribute('stroke-dashoffset', (circ * (1 - pct / 100)).toFixed(1));

        const dayNames = ['Min', 'Sen', 'Sel', 'Rab', 'Kam', 'Jum', 'Sab'];
        const monthNames = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Ags', 'Sep', 'Okt', 'Nov', 'Des'];
        const roleStyle = {
            imam: 'bg-indigo-50 text-[#4e4b9f] border-indigo-100',
            muazin: 'bg-amber-50 text-amber-700 border-amber-100',
            khatib: 'bg-emerald-50 text-emerald-700 border-emerald-100',
        };
        const roleDot = {
            imam: 'bg-[#4e4b9f]',
            muazin: 'bg-[#fec227]',
            khatib: 'bg-emerald-500',
        };

        document.getElementById('admin-jadwal-matrix').innerHTML = weekDates.map(tgl => {
            const dt = new Date(tgl + 'T00:00:00');
            const isToday = tgl === todayStr;
            const cols = slots.map(w => {
                const items = byDate[tgl]?.[w] || [];
                if (!items.length) {
                    return `<td class="py-3 px-2 align-middle text-center"><span class="text-xs text-slate-300">-</span></td>`;
                }
                return `<td class="py-3 px-2 align-top space-y-1.5">${items.map(it => {
                    const r = (it.jenis_tugas || 'imam').toLowerCase();
                    const pillCls = roleStyle[r] || roleStyle.imam;
                    const dotCls = roleDot[r] || roleDot.imam;
                    return `
                        <div class="group flex items-center justify-between gap-1 px-2 py-1 rounded-lg border text-[11px] ${pillCls}">
                            <span class="inline-flex items-center gap-1.5 truncate">
                                <span class="w-1.5 h-1.5 rounded-full shrink-0 ${dotCls}"></span>
                                <span class="font-bold truncate">${it.petugas?.nama_petugas || '-'}</span>
                            </span>
                            <button onclick="hapusJadwal(${it.id})" title="Hapus" class="opacity-0 group-hover:opacity-100 text-[#ec3d56] font-bold shrink-0">&times;</button>
                        </div>
                    `;
                }).join('')}</td>`;
            }).join('');

            return `
                <tr class="${isToday ? 'bg-amber-50/70' : 'hover:bg-slate-50/70'} transition">
                    <td class="py-3 px-4 whitespace-nowrap align-top ${isToday ? 'border-l-4 border-[#fec227]' : ''}">
                        <div class="flex items-center gap-2.5">
                            <div class="w-9 h-9 rounded-xl ${isToday ? 'bg-[#fec227] text-[#0f0f3d]' : 'bg-slate-100 text-[#0f0f3d]'} flex flex-col items-center justify-center shrink-0">
                                <span class="text-xs font-extrabold leading-none">${dt.getDate()}</span>
                                <span class="text-[9px] font-bold uppercase leading-none mt-0.5">${monthNames[dt.getMonth()]}</span>
                            </div>
                            <div>
                                <p class="text-xs font-bold text-[#0f0f3d]">${dayNames[dt.getDay()]}</p>
                                ${isToday ? '<span class="inline-block px-1.5 py-0.5 rounded bg-[#0f0f3d] text-white text-[9px] font-bold">Hari ini</span>' : `<span class="text-[10px] text-[#6e7382]">${tgl}</span>`}
                            </div>
                        </div>
                    </td>
                    ${cols}
                </tr>
            `;
        }).join('');

        // Beban tugas pekan ini
        const bebanEntries = petugasList.map(p => ({
            nama: p.nama_petugas,
            count: countByPetugas[p.nama_petugas] || 0,
        })).sort((a, b) => b.count - a.count).slice(0, 6);
        const maxBeban = Math.max(...bebanEntries.map(b => b.count), 1);
        document.getElementById('jadwal-beban-tugas').innerHTML = bebanEntries.length
            ? bebanEntries.map((b, idx) => {
                const wPct = Math.round((b.count / maxBeban) * 100);
                const barCls = idx % 2 === 0 ? 'bg-[#4e4b9f]' : 'bg-[#fec227]';
                return `
                    <div class="flex items-center gap-3 text-xs">
                        <span class="w-24 font-semibold text-[#0f0f3d] truncate">${b.nama}</span>
                        <div class="flex-1 h-2.5 bg-slate-100 rounded-full overflow-hidden">
                            <div class="h-full ${barCls} rounded-full transition-all" style="width:${wPct}%"></div>
                        </div>
                        <span class="w-6 text-right font-extrabold text-[#0f0f3d]">${b.count}</span>
                    </div>
                `;
            }).join('')
            : '<p class="text-xs text-[#6e7382]">Belum ada pembagian tugas pekan ini.</p>';
    }

    function openPetugasModal() { openModal('modal-petugas'); }
    function openJadwalModal() {
        document.getElementById('jp-tanggal').value = document.getElementById('jadwal-pekan-date').value || localDateStr();
        openModal('modal-jadwal');
    }

    document.getElementById('form-petugas').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            await apiFetch('/admin/petugas', {
                method: 'POST',
                body: JSON.stringify({
                    nama_petugas: document.getElementById('pet-nama').value,
                    no_telepon: document.getElementById('pet-telp').value,
                    keterangan: document.getElementById('pet-ket').value,
                })
            });
            e.target.reset();
            showToast('Petugas ditambahkan!');
            loadAdminJadwal();
        } catch (err) { showToast(err.message, 'error'); }
    });

    async function hapusPetugas(id) {
        if (!confirm('Hapus petugas ini?')) return;
        await apiFetch(`/admin/petugas/${id}`, { method: 'DELETE' });
        showToast('Petugas dihapus.');
        loadAdminJadwal();
    }

    async function hapusJadwal(id) {
        await apiFetch(`/admin/jadwal-petugas/${id}`, { method: 'DELETE' });
        showToast('Jadwal dihapus.');
        loadAdminJadwal();
    }

    document.getElementById('form-lokasi').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            await apiFetch('/admin/pengaturan-masjid', {
                method: 'PUT',
                body: JSON.stringify({
                    nama_masjid: document.getElementById('lok-nama').value,
                    alamat: document.getElementById('lok-alamat').value,
                    latitude: Number(document.getElementById('lok-lat').value),
                    longitude: Number(document.getElementById('lok-lng').value),
                    zona_waktu: document.getElementById('lok-tz').value,
                })
            });
            showToast('Lokasi & waktu salat berhasil disinkronkan!');
        } catch (err) { showToast(err.message, 'error'); }
    });

    document.getElementById('form-jadwal-petugas').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            await apiFetch('/admin/jadwal-petugas', {
                method: 'POST',
                body: JSON.stringify({
                    petugas_id: Number(document.getElementById('jp-petugas').value),
                    tanggal: document.getElementById('jp-tanggal').value,
                    waktu_salat: document.getElementById('jp-waktu').value,
                    jenis_tugas: document.getElementById('jp-tugas').value,
                })
            });
            showToast('Jadwal petugas ditambahkan!');
            closeModal('modal-jadwal');
            loadAdminJadwal();
        } catch (err) { showToast(err.message, 'error'); }
    });

    // ==================== PENGUMUMAN (PERSIS FIGMA) ====================
    let pengSearchTimer = null;
    function debounceAdminPengumuman() {
        clearTimeout(pengSearchTimer);
        pengSearchTimer = setTimeout(loadAdminPengumuman, 300);
    }

    async function loadAdminPengumuman() {
        const params = new URLSearchParams({
            search: document.getElementById('peng-search').value || '',
            status: document.getElementById('peng-filter-status').value || '',
        });
        const res = await apiFetch(`/admin/pengumuman?${params.toString()}`);
        const list = res.data?.data || [];

        const iconBoxes = [
            'bg-amber-50 text-amber-600 border-amber-100',
            'bg-emerald-50 text-emerald-600 border-emerald-100',
            'bg-indigo-50 text-[#4e4b9f] border-indigo-100',
            'bg-sky-50 text-sky-600 border-sky-100',
        ];

        document.getElementById('admin-pengumuman-list').innerHTML = list.length ? list.map((p, idx) => {
            const badge = p.status === 'publikasi'
                ? '<span class="px-3 py-1 rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold">Publikasi</span>'
                : '<span class="px-3 py-1 rounded-full bg-slate-100 text-slate-600 border border-slate-200 text-xs font-bold">Draft</span>';
            const boxCls = iconBoxes[idx % iconBoxes.length];
            const excerpt = (p.isi || '').slice(0, 60) + ((p.isi || '').length > 60 ? '...' : '');
            return `
                <tr class="hover:bg-slate-50/70 transition">
                    <td class="py-3.5 px-5">
                        <div class="flex items-center gap-3">
                            <div class="w-9 h-9 rounded-xl border ${boxCls} flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 5.882V19.24a1.76 1.76 0 01-3.417.592l-2.147-6.15M18 13a3 3 0 100-6M5.436 13.683A4.001 4.001 0 017 6h1.832c4.1 0 7.625-1.234 9.168-3v14c-1.543-1.766-5.067-3-9.168-3H7a3.988 3.988 0 01-1.564-.317z"/></svg>
                            </div>
                            <div class="min-w-0">
                                <p class="font-bold text-[#0f0f3d] truncate">${p.judul}</p>
                                <p class="text-[11px] text-[#6e7382] truncate">${excerpt || 'Informasi masjid'}</p>
                            </div>
                        </div>
                    </td>
                    <td class="py-3.5 px-4 text-xs font-medium text-[#6e7382] whitespace-nowrap">${p.tanggal_publikasi ? formatTanggal(p.tanggal_publikasi) : '-'}</td>
                    <td class="py-3.5 px-4 whitespace-nowrap">${badge}</td>
                    <td class="py-3.5 px-5 text-right whitespace-nowrap space-x-2">
                        <button onclick='editPengumuman(${JSON.stringify(p)})' class="px-3 py-1.5 rounded-lg border border-slate-200 text-[#0f0f3d] hover:bg-slate-50 text-xs font-bold">Ubah</button>
                        <button onclick="hapusPengumuman(${p.id})" class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold">Hapus</button>
                    </td>
                </tr>
            `;
        }).join('') : '<tr><td colspan="4" class="py-8 text-center text-[#6e7382]">Belum ada pengumuman.</td></tr>';
    }

    function setPengumumanPreviewImageSrc(src) {
        const img = document.getElementById('peng-preview-img');
        const ph = document.getElementById('peng-preview-img-placeholder');
        if (!img || !ph) return;
        if (src) {
            img.src = src;
            img.classList.remove('hidden');
            ph.classList.add('hidden');
        } else {
            img.src = '';
            img.classList.add('hidden');
            ph.classList.remove('hidden');
        }
    }

    function previewPengumumanImage(input) {
        const file = input.files?.[0];
        const label = document.getElementById('peng-gambar-name');
        if (label) label.textContent = file ? file.name : 'JPG / PNG maks. 2 MB';
        if (file) {
            const reader = new FileReader();
            reader.onload = (ev) => setPengumumanPreviewImageSrc(ev.target.result);
            reader.readAsDataURL(file);
        } else {
            setPengumumanPreviewImageSrc('');
        }
    }

    function updatePengumumanPreview() {
        const judul = document.getElementById('peng-judul')?.value?.trim() || 'Judul Pengumuman';
        const isi = document.getElementById('peng-isi')?.value?.trim() || 'Isi pengumuman akan muncul di sini saat Anda mengetik...';
        const titleEl = document.getElementById('peng-preview-title');
        const bodyEl = document.getElementById('peng-preview-body');
        if (titleEl) titleEl.textContent = judul;
        if (bodyEl) bodyEl.textContent = isi;
    }

    function resetFormPengumuman(scroll = false) {
        document.getElementById('form-pengumuman').reset();
        document.getElementById('peng-id').value = '';
        document.getElementById('peng-form-title').textContent = 'Form Pengumuman';
        document.getElementById('peng-cancel-edit').classList.add('hidden');
        const imgLabel = document.getElementById('peng-gambar-name');
        if (imgLabel) imgLabel.textContent = 'JPG / PNG maks. 2 MB';
        setPengumumanPreviewImageSrc('');
        updatePengumumanPreview();
        if (scroll) {
            document.getElementById('pengumuman-form-card').scrollIntoView({ behavior: 'smooth' });
            document.getElementById('peng-judul').focus();
        }
    }

    function editPengumuman(p) {
        document.getElementById('peng-id').value = p.id;
        document.getElementById('peng-judul').value = p.judul || '';
        document.getElementById('peng-isi').value = p.isi || '';
        document.getElementById('peng-form-title').textContent = 'Ubah Pengumuman';
        document.getElementById('peng-cancel-edit').classList.remove('hidden');
        const imgLabel = document.getElementById('peng-gambar-name');
        if (imgLabel) imgLabel.textContent = p.gambar ? 'Gambar tersimpan (opsional ganti)' : 'JPG / PNG maks. 2 MB';
        setPengumumanPreviewImageSrc(p.gambar || '');
        updatePengumumanPreview();
        document.getElementById('pengumuman-form-card').scrollIntoView({ behavior: 'smooth' });
    }

    async function hapusPengumuman(id) {
        if (!confirm('Hapus pengumuman ini?')) return;
        await apiFetch(`/admin/pengumuman/${id}`, { method: 'DELETE' });
        showToast('Pengumuman dihapus.');
        loadAdminPengumuman();
    }

    async function submitPengumuman(status) {
        const judul = document.getElementById('peng-judul').value.trim();
        const isi = document.getElementById('peng-isi').value.trim();
        if (!judul || !isi) {
            showToast('Judul dan isi pengumuman wajib diisi.', 'error');
            return;
        }
        const id = document.getElementById('peng-id').value;
        const fd = new FormData();
        if (id) fd.append('_method', 'PUT');
        fd.append('judul', judul);
        fd.append('isi', isi);
        fd.append('status', status);
        const file = document.getElementById('peng-gambar').files[0];
        if (file) fd.append('gambar', file);

        try {
            await apiFetch(id ? `/admin/pengumuman/${id}` : '/admin/pengumuman', {
                method: 'POST',
                body: fd,
            });
            showToast(status === 'publikasi' ? 'Pengumuman dipublikasikan!' : 'Pengumuman disimpan sebagai draft!');
            resetFormPengumuman(false);
            loadAdminPengumuman();
        } catch (err) { showToast(err.message, 'error'); }
    }

    // ==================== PENGGUNA (PERSIS FIGMA) ====================
    let usrActiveRole = '';
    let usrCurrentPage = 1;
    let usrLastPage = 1;
    let usrSearchTimer = null;

    function debounceAdminPengguna() {
        clearTimeout(usrSearchTimer);
        usrSearchTimer = setTimeout(() => { usrCurrentPage = 1; loadAdminPengguna(); }, 300);
    }

    function setPenggunaRoleFilter(role) {
        usrActiveRole = role;
        usrCurrentPage = 1;
        loadAdminPengguna();
    }

    function changePenggunaPage(delta) {
        const next = usrCurrentPage + delta;
        if (next < 1 || next > usrLastPage) return;
        usrCurrentPage = next;
        loadAdminPengguna();
    }

    async function loadAdminPengguna() {
        const params = new URLSearchParams({
            role: usrActiveRole,
            search: document.getElementById('usr-search').value || '',
            page: usrCurrentPage,
            per_page: 9,
        });
        const res = await apiFetch(`/admin/pengguna?${params.toString()}`);
        const st = res.data.statistik;
        const pag = res.data.pengguna;
        const list = pag?.data || [];
        usrCurrentPage = pag?.current_page || 1;
        usrLastPage = pag?.last_page || 1;

        document.getElementById('pengguna-stats').innerHTML = `
            <div class="bg-[#eef2ff] border border-[#c7d2fe] rounded-2xl p-4 flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-full bg-white/80 text-[#4e4b9f] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0z"/></svg>
                </div>
                <div>
                    <div class="text-xs font-semibold text-[#4e4b9f]">Total Pengguna</div>
                    <div class="flex items-baseline gap-2 mt-0.5">
                        <span class="text-2xl font-extrabold text-[#4e4b9f]">${st.total_pengguna}</span>
                        <span class="text-[11px] text-[#6e7382]">akun terdaftar</span>
                    </div>
                </div>
            </div>
            <div class="bg-[#fef9c3]/70 border border-[#fde047] rounded-2xl p-4 flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-full bg-white/80 text-[#b45309] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/></svg>
                </div>
                <div>
                    <div class="text-xs font-semibold text-[#b45309]">Admin</div>
                    <div class="flex items-baseline gap-2 mt-0.5">
                        <span class="text-2xl font-extrabold text-[#b45309]">${st.total_admin}</span>
                        <span class="text-[11px] text-[#6e7382]">pengurus masjid</span>
                    </div>
                </div>
            </div>
            <div class="bg-[#ffe4e6]/80 border border-[#fda4af] rounded-2xl p-4 flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-full bg-white/80 text-[#e11d48] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"/></svg>
                </div>
                <div>
                    <div class="text-xs font-semibold text-[#e11d48]">Jamaah</div>
                    <div class="flex items-baseline gap-2 mt-0.5">
                        <span class="text-2xl font-extrabold text-[#e11d48]">${st.total_jamaah}</span>
                        <span class="text-[11px] text-[#6e7382]">akun jamaah</span>
                    </div>
                </div>
            </div>
            <div class="bg-[#f1f5f9] border border-[#cbd5e1] rounded-2xl p-4 flex items-center gap-3.5">
                <div class="w-11 h-11 rounded-full bg-white text-[#0f0f3d] flex items-center justify-center shrink-0">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 4v16m8-8H4"/></svg>
                </div>
                <div>
                    <div class="text-xs font-semibold text-[#0f0f3d]">Pengguna Baru</div>
                    <div class="flex items-baseline gap-2 mt-0.5">
                        <span class="text-2xl font-extrabold text-[#0f0f3d]">${st.pengguna_baru_bulan_ini}</span>
                        <span class="text-[11px] text-[#6e7382]">bulan ini</span>
                    </div>
                </div>
            </div>
        `;

        const pills = [
            ['', `Semua ${st.total_pengguna}`],
            ['admin', `Admin ${st.total_admin}`],
            ['jamaah', `Jamaah ${st.total_jamaah}`],
        ];
        document.getElementById('usr-role-pills').innerHTML = pills.map(([val, lbl]) => `
            <button type="button" onclick="setPenggunaRoleFilter('${val}')"
                class="px-4 py-2 rounded-full text-xs font-bold transition ${usrActiveRole === val ? 'bg-[#0f0f3d] text-white shadow-xs' : 'bg-white border border-slate-200 text-[#0f0f3d] hover:bg-slate-50'}">
                ${lbl}
            </button>
        `).join('');

        const usrAvatarPalette = ['bg-[#4e4b9f]', 'bg-rose-500', 'bg-emerald-600', 'bg-teal-600', 'bg-orange-500', 'bg-sky-600'];
        document.getElementById('admin-pengguna-list').innerHTML = list.length ? list.map((u, idx) => {
            const isAdmin = u.role === 'admin';
            const topBar = isAdmin ? 'bg-[#fec227]' : 'bg-[#ec3d56]';
            const badgeCls = isAdmin
                ? 'bg-amber-50 text-amber-700 border border-amber-200'
                : 'bg-rose-50 text-rose-600 border border-rose-200';
            const avatarBg = usrAvatarPalette[idx % usrAvatarPalette.length];
            const initials = (u.name || 'U').split(' ').map(w => w[0]).join('').slice(0, 2).toUpperCase();
            return `
                <div class="bg-white rounded-2xl border border-slate-100 shadow-xs overflow-hidden card-lift flex flex-col justify-between">
                    <div class="h-1.5 w-full ${topBar}"></div>
                    <div class="p-5 flex-1 flex flex-col justify-between gap-4">
                        <div class="flex items-start justify-between gap-2">
                            <div class="flex items-center gap-3 min-w-0">
                                <div class="w-11 h-11 rounded-full ${avatarBg} text-white flex items-center justify-center font-extrabold text-sm shrink-0">
                                    ${initials}
                                </div>
                                <div class="min-w-0">
                                    <div class="font-bold text-sm text-[#0f0f3d] truncate">${u.name}</div>
                                    <div class="text-xs text-[#6e7382] truncate">${u.email}</div>
                                </div>
                            </div>
                            <span class="px-2.5 py-0.5 rounded-full ${badgeCls} text-[11px] font-bold capitalize shrink-0">
                                ${u.role}
                            </span>
                        </div>

                        <div class="pt-3 border-t border-slate-100 grid grid-cols-2 gap-3 text-xs">
                            <div>
                                <div class="text-[#6e7382] text-[11px] flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/></svg>
                                    No. Telepon
                                </div>
                                <div class="font-bold text-[#0f0f3d] mt-0.5 truncate">${u.no_telepon || '-'}</div>
                            </div>
                            <div>
                                <div class="text-[#6e7382] text-[11px] flex items-center gap-1">
                                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/></svg>
                                    Bergabung
                                </div>
                                <div class="font-bold text-[#0f0f3d] mt-0.5 truncate">${formatTanggal(u.created_at)}</div>
                            </div>
                        </div>

                        <div class="grid grid-cols-2 gap-2.5 pt-1">
                            <button onclick='openPenggunaModal(${JSON.stringify(u)})' class="inline-flex items-center justify-center gap-1.5 py-2 rounded-xl bg-slate-100 hover:bg-slate-200 text-[#0f0f3d] text-xs font-bold transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M15.232 5.232l3.536 3.536M9 11l6.232-6.232a2.5 2.5 0 113.536 3.536L12.536 14.536 9 15l.464-3.464z"/></svg>
                                Ubah
                            </button>
                            <button onclick="hapusPengguna(${u.id})" class="inline-flex items-center justify-center gap-1.5 py-2 rounded-xl bg-rose-50 hover:bg-rose-100 text-rose-600 text-xs font-bold transition">
                                <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16"/></svg>
                                Hapus
                            </button>
                        </div>
                    </div>
                </div>
            `;
        }).join('') : '<div class="col-span-full bg-white rounded-2xl border border-slate-100 p-8 text-center text-sm text-[#6e7382]">Tidak ada pengguna ditemukan.</div>';

        document.getElementById('usr-pagination-label').textContent = `Menampilkan ${list.length} dari ${pag?.total || 0} pengguna`;
        document.getElementById('usr-btn-prev').disabled = usrCurrentPage <= 1;
        document.getElementById('usr-btn-next').disabled = usrCurrentPage >= usrLastPage;
    }

    function openPenggunaModal(u = null) {
        document.getElementById('modal-usr-title').textContent = u ? 'Ubah Pengguna' : 'Tambah Pengguna';
        document.getElementById('usr-id').value = u?.id || '';
        const passInput = document.getElementById('usr-pass');
        const passHint = document.getElementById('usr-pass-hint');
        if (u) {
            document.getElementById('usr-name').value = u.name || '';
            document.getElementById('usr-email').value = u.email || '';
            document.getElementById('usr-role').value = u.role || 'jamaah';
            document.getElementById('usr-telp').value = u.no_telepon || '';
            document.getElementById('usr-alamat').value = u.alamat || '';
            passInput.value = '';
            passInput.required = false;
            passHint.textContent = '(kosongkan jika tidak ubah)';
        } else {
            document.getElementById('form-pengguna').reset();
            passInput.required = true;
            passHint.textContent = '(min 8)';
        }
        openModal('modal-pengguna');
    }

    async function hapusPengguna(id) {
        if (!confirm('Hapus pengguna ini?')) return;
        try { await apiFetch(`/admin/pengguna/${id}`, { method: 'DELETE' }); showToast('Pengguna dihapus.'); loadAdminPengguna(); }
        catch (err) { showToast(err.message, 'error'); }
    }

    document.getElementById('form-pengguna').addEventListener('submit', async (e) => {
        e.preventDefault();
        const id = document.getElementById('usr-id').value;
        const pass = document.getElementById('usr-pass').value;
        const payload = {
            name: document.getElementById('usr-name').value,
            email: document.getElementById('usr-email').value,
            role: document.getElementById('usr-role').value,
            no_telepon: document.getElementById('usr-telp').value || null,
            alamat: document.getElementById('usr-alamat').value || null,
        };
        if (pass) {
            payload.password = pass;
            payload.password_confirmation = pass;
        }
        try {
            await apiFetch(id ? `/admin/pengguna/${id}` : '/admin/pengguna', {
                method: id ? 'PUT' : 'POST',
                body: JSON.stringify(payload),
            });
            showToast(id ? 'Pengguna diperbarui!' : 'Pengguna ditambahkan!');
            closeModal('modal-pengguna');
            loadAdminPengguna();
        } catch (err) { showToast(err.message, 'error'); }
    });

    async function openKegiatanPendaftarModal(id, nama) {
        document.getElementById('modal-keg-pendaftar-title').textContent = `Peserta: ${nama}`;
        const container = document.getElementById('kegiatan-pendaftar-list');
        container.innerHTML = '<div class="py-8 text-center text-[#6e7382]">Memuat daftar peserta...</div>';
        openModal('modal-kegiatan-pendaftar');
        try {
            const res = await apiFetch(`/admin/kegiatan/${id}/pendaftar`);
            const list = res.data?.pendaftar || [];
            container.innerHTML = list.length ? list.map((p, idx) => `
                <div class="py-3 flex items-start justify-between gap-3">
                    <div class="flex items-start gap-3 min-w-0">
                        <span class="w-7 h-7 rounded-full bg-indigo-50 text-[#4e4b9f] font-extrabold text-[11px] flex items-center justify-center shrink-0">${idx + 1}</span>
                        <div class="min-w-0">
                            <p class="font-bold text-[#0f0f3d] text-sm truncate">${p.nama_peserta}</p>
                            <p class="text-[11px] text-[#6e7382]">${p.no_telepon || '-'}${p.email ? ` • ${p.email}` : ''}</p>
                            ${p.catatan ? `<p class="text-[11px] text-[#4a4a7a] mt-1 bg-slate-50 px-2.5 py-1 rounded-lg">${p.catatan}</p>` : ''}
                        </div>
                    </div>
                    <div class="flex flex-col items-end gap-1.5 shrink-0">
                        <span class="text-[10px] text-[#6e7382]">${p.created_at ? formatTanggal(p.created_at) : '-'}</span>
                        <button onclick="hapusPendaftarKegiatan(${p.id}, ${id}, ${JSON.stringify(nama)})" class="text-[11px] font-bold text-[#d82e46] hover:underline">Hapus</button>
                    </div>
                </div>
            `).join('') : '<div class="py-8 text-center text-[#6e7382]">Belum ada jamaah yang mendaftar pada kegiatan ini.</div>';
        } catch (err) {
            container.innerHTML = `<div class="py-8 text-center text-rose-500">${err.message}</div>`;
        }
    }

    async function hapusPendaftarKegiatan(pendaftarId, kegiatanId, nama) {
        if (!confirm('Hapus peserta ini dari daftar kegiatan?')) return;
        try {
            await apiFetch(`/admin/pendaftaran-kegiatan/${pendaftarId}`, { method: 'DELETE' });
            showToast('Peserta dihapus.');
            openKegiatanPendaftarModal(kegiatanId, nama);
            loadAdminKegiatan();
        } catch (err) {
            showToast(err.message, 'error');
        }
    }

    // ==================== PROFIL ADMIN & LOG AKTIVITAS ====================
    async function openAdminProfileModal() {
        openModal('modal-admin-profile');
        try {
            const res = await apiFetch('/profile');
            const u = res.data || {};
            document.getElementById('prof-adm-name').value = u.name || '';
            document.getElementById('prof-adm-email').value = u.email || '';
            document.getElementById('prof-adm-telp').value = u.no_telepon || '';
            document.getElementById('prof-adm-alamat').value = u.alamat || '';
            document.getElementById('prof-adm-pass').value = '';
            const pkAdminContainer = document.getElementById('admin-passkey-manager');
            if (pkAdminContainer && window.ImpactPasskey) {
                window.ImpactPasskey.mountManager(pkAdminContainer, apiFetch, showToast);
            }
        } catch (err) {
            showToast(err.message, 'error');
        }
    }

    document.getElementById('form-admin-profile').addEventListener('submit', async (e) => {
        e.preventDefault();
        const pass = document.getElementById('prof-adm-pass').value;
        const payload = {
            name: document.getElementById('prof-adm-name').value,
            email: document.getElementById('prof-adm-email').value,
            no_telepon: document.getElementById('prof-adm-telp').value || null,
            alamat: document.getElementById('prof-adm-alamat').value || null,
        };
        if (pass) {
            payload.password = pass;
            payload.password_confirmation = pass;
        }
        try {
            const res = await apiFetch('/profile', { method: 'PUT', body: JSON.stringify(payload) });
            const updated = res.data || payload;
            localStorage.setItem('masjid_user', JSON.stringify(updated));
            const nameEl = document.getElementById('sidebar-admin-name');
            const avatarEl = document.getElementById('sidebar-admin-avatar');
            if (nameEl) nameEl.textContent = updated.name || 'Admin';
            if (avatarEl) avatarEl.textContent = (updated.name || 'A').charAt(0).toUpperCase();
            showToast('Profil pengurus berhasil diperbarui!');
            closeModal('modal-admin-profile');
        } catch (err) {
            showToast(err.message, 'error');
        }
    });

    async function openLogAktivitasModal() {
        openModal('modal-log-aktivitas');
        const container = document.getElementById('log-aktivitas-list');
        container.innerHTML = '<div class="py-8 text-center text-[#6e7382]">Memuat riwayat aktivitas...</div>';
        try {
            const res = await apiFetch('/admin/log-aktivitas?per_page=25');
            const list = res.data?.data || res.data || [];
            container.innerHTML = list.length ? list.map(l => `
                <div class="py-3 flex items-start justify-between gap-3">
                    <div class="min-w-0">
                        <p class="font-bold text-[#0f0f3d]">${l.aktivitas || l.aksi || 'Aktivitas sistem'}</p>
                        <p class="text-[11px] text-[#6e7382] mt-0.5">${l.user?.name || 'Sistem'} • ${l.modul || l.tabel || '-'}</p>
                    </div>
                    <span class="text-[11px] font-medium text-[#6e7382] whitespace-nowrap">${l.created_at ? formatTanggal(l.created_at) : '-'}</span>
                </div>
            `).join('') : '<div class="py-8 text-center text-[#6e7382]">Belum ada catatan aktivitas.</div>';
        } catch (err) {
            container.innerHTML = `<div class="py-8 text-center text-rose-500">${err.message}</div>`;
        }
    }

    // Init Dashboard
    loadDashboard();
</script>
@endpush

