    <!-- Mobile Top Bar -->
    <header class="lg:hidden bg-masjid-yellow text-masjid-navy px-4 py-3 flex items-center justify-between sticky top-0 z-30 shadow-xs">
        <span id="mobile-masjid-name" class="text-lg font-extrabold tracking-tight truncate">IMPACT Masjid</span>
        <button type="button" onclick="toggleAdminSidebar()" aria-label="Buka menu navigasi" class="btn-press px-3 py-1.5 rounded-xl bg-white/80 text-masjid-navy text-xs font-bold shadow-2xs">
            ☰ Menu
        </button>
    </header>

    <!-- Mobile Backdrop -->
    <div id="admin-sidebar-backdrop" onclick="toggleAdminSidebar(false)" class="hidden fixed inset-0 bg-black/40 backdrop-blur-xs z-30 lg:hidden"></div>

    <!-- Sidebar Kuning Emas (Persis Figma Admin) -->
    <aside id="admin-sidebar" class="fixed lg:sticky top-0 left-0 z-40 w-64 lg:w-60 bg-masjid-yellow text-masjid-navy flex flex-col justify-between p-4 shrink-0 h-screen overflow-y-auto -translate-x-full lg:translate-x-0 transition-transform duration-300 shadow-lg lg:shadow-none">
        <div class="space-y-4">
            <!-- Brand Header -->
            <div class="px-1.5 pt-1 pb-2 flex items-center justify-between gap-2">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span class="w-9 h-9 rounded-full bg-white text-[#e6a600] flex items-center justify-center shrink-0 shadow-2xs">
                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 2c-.4 0-.75.23-.9.59C10.55 3.9 9.2 4.78 8.2 5.78 6.8 7.18 6 8.85 6 10.75V12H4.5a.75.75 0 0 0-.75.75V20a1 1 0 0 0 1 1h14.5a1 1 0 0 0 1-1v-7.25a.75.75 0 0 0-.75-.75H18v-1.25c0-1.9-.8-3.57-2.2-4.97-1-1-2.35-1.88-2.9-3.19A.98.98 0 0 0 12 2Zm-3 17v-3.25a3 3 0 0 1 6 0V19H9Z"/>
                        </svg>
                    </span>
                    <div class="min-w-0 leading-tight">
                        <div id="sidebar-masjid-name" class="text-sm font-extrabold text-masjid-navy truncate">IMPACT Masjid</div>
                        <div class="text-[11px] font-medium text-masjid-navy/75">Panel Pengurus</div>
                    </div>
                </div>
                <button type="button" onclick="toggleAdminSidebar(false)" aria-label="Tutup menu navigasi" class="lg:hidden text-masjid-navy/80 hover:text-masjid-navy text-lg font-bold px-1">✕</button>
            </div>

            <nav class="space-y-1 text-sm">
                <button onclick="switchAdminTab('dashboard')" data-tab="dashboard" class="admin-tab w-full flex items-center gap-2.5 text-left px-3.5 py-2.5 rounded-xl bg-white text-[#e6a600] font-bold shadow-sm transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="3" width="7" height="7"/><rect x="14" y="3" width="7" height="7"/><rect x="14" y="14" width="7" height="7"/><rect x="3" y="14" width="7" height="7"/></svg>
                    <span>Dashboard</span>
                </button>
                <button onclick="switchAdminTab('keuangan')" data-tab="keuangan" class="admin-tab w-full flex items-center gap-2.5 text-left px-3.5 py-2.5 rounded-xl text-masjid-navy/85 hover:bg-white/25 font-semibold transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                    <span>Keuangan</span>
                </button>
                <button onclick="switchAdminTab('infaq')" data-tab="infaq" class="admin-tab w-full flex items-center gap-2.5 text-left px-3.5 py-2.5 rounded-xl text-masjid-navy/85 hover:bg-white/25 font-semibold transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.84 4.61a5.5 5.5 0 0 0-7.78 0L12 5.67l-1.06-1.06a5.5 5.5 0 0 0-7.78 7.78l1.06 1.06L12 21.23l7.78-7.78 1.06-1.06a5.5 5.5 0 0 0 0-7.78z"/></svg>
                    <span>Infaq</span>
                </button>
                <button onclick="switchAdminTab('kegiatan')" data-tab="kegiatan" class="admin-tab w-full flex items-center gap-2.5 text-left px-3.5 py-2.5 rounded-xl text-masjid-navy/85 hover:bg-white/25 font-semibold transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>
                    <span>Kegiatan</span>
                </button>
                <button onclick="switchAdminTab('inventaris')" data-tab="inventaris" class="admin-tab w-full flex items-center gap-2.5 text-left px-3.5 py-2.5 rounded-xl text-masjid-navy/85 hover:bg-white/25 font-semibold transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/></svg>
                    <span>Inventaris</span>
                </button>
                <button onclick="switchAdminTab('peminjaman')" data-tab="peminjaman" class="admin-tab w-full flex items-center gap-2.5 text-left px-3.5 py-2.5 rounded-xl text-masjid-navy/85 hover:bg-white/25 font-semibold transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 3h5v5"/><path d="M8 3H3v5"/><path d="M12 22v-8.3a4 4 0 0 0-1.172-2.872L3 3"/><path d="m15 9 6-6"/></svg>
                    <span>Peminjaman</span>
                </button>
                <button onclick="switchAdminTab('jadwal')" data-tab="jadwal" class="admin-tab w-full flex items-center gap-2.5 text-left px-3.5 py-2.5 rounded-xl text-masjid-navy/85 hover:bg-white/25 font-semibold transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
                    <span>Jadwal Petugas</span>
                </button>
                <button onclick="switchAdminTab('pengumuman')" data-tab="pengumuman" class="admin-tab w-full flex items-center gap-2.5 text-left px-3.5 py-2.5 rounded-xl text-masjid-navy/85 hover:bg-white/25 font-semibold transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 11 18-5v12L3 14v-3z"/><path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"/></svg>
                    <span>Pengumuman</span>
                </button>
                <button onclick="switchAdminTab('pengguna')" data-tab="pengguna" class="admin-tab w-full flex items-center gap-2.5 text-left px-3.5 py-2.5 rounded-xl text-masjid-navy/85 hover:bg-white/25 font-semibold transition">
                    <svg class="w-4 h-4 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M23 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>
                    <span>Pengguna</span>
                </button>
            </nav>
        </div>

        <div class="pt-4 border-t border-black/10 space-y-2.5">
            <button type="button" onclick="openAdminProfileModal()" title="Ubah profil pengurus" class="w-full flex items-center justify-between gap-2.5 px-2.5 py-2 rounded-xl bg-white/35 hover:bg-white/55 text-left transition group">
                <div class="flex items-center gap-2.5 min-w-0">
                    <span id="sidebar-admin-avatar" class="w-8 h-8 rounded-full bg-white text-[#e6a600] flex items-center justify-center font-extrabold text-xs shrink-0 shadow-2xs">A</span>
                    <div class="min-w-0 leading-tight">
                        <div id="sidebar-admin-name" class="text-xs font-bold text-masjid-navy truncate">Admin</div>
                        <div class="text-[10px] font-medium text-masjid-navy/75">Pengurus • Edit Profil</div>
                    </div>
                </div>
                <svg class="w-3.5 h-3.5 text-masjid-navy/60 group-hover:text-masjid-navy shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.121 2.121 0 0 1 3 3L7 19l-4 1 1-4L16.5 3.5z"/></svg>
            </button>
            <div class="grid grid-cols-2 gap-2">
                <a href="/portal" class="btn-press inline-flex items-center justify-center gap-1 py-2 rounded-xl bg-white/80 hover:bg-white text-masjid-navy text-xs font-bold transition shadow-2xs">
                    <span>Portal</span>
                    <svg class="w-3 h-3" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"/><polyline points="15 3 21 3 21 9"/><line x1="10" y1="14" x2="21" y2="3"/></svg>
                </a>
                <button onclick="logoutAdmin()" class="btn-press w-full py-2 rounded-xl bg-[#d82e46] hover:bg-[#c42840] text-white text-xs font-bold transition shadow-2xs">Keluar</button>
            </div>
        </div>
    </aside>
