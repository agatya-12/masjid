    <!-- Top Navbar Coral (Persis Figma Beranda Jamaah) -->
    <header class="bg-masjid-coral text-white sticky top-0 z-30 shadow-sm">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-3 xl:gap-4">
            <a href="/portal" class="flex items-center gap-2.5 sm:gap-3 font-extrabold text-sm sm:text-base tracking-wide min-w-0 shrink-0 group">
                <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-white text-[#ec3d56] flex items-center justify-center shadow-2xs shrink-0 transition-transform group-hover:scale-105">
                    <svg class="w-4 h-4 sm:w-5 sm:h-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 2c-.4 0-.75.23-.9.59C10.55 3.9 9.2 4.78 8.2 5.78 6.8 7.18 6 8.85 6 10.75V12H4.5a.75.75 0 0 0-.75.75V20a1 1 0 0 0 1 1h14.5a1 1 0 0 0 1-1v-7.25a.75.75 0 0 0-.75-.75H18v-1.25c0-1.9-.8-3.57-2.2-4.97-1-1-2.35-1.88-2.9-3.19A.98.98 0 0 0 12 2Zm-3 17v-3.25a3 3 0 0 1 6 0V19H9Z"/>
                    </svg>
                </span>
                <span id="nav-masjid-name" class="uppercase tracking-wide truncate max-w-[140px] sm:max-w-[200px] lg:max-w-[210px] xl:max-w-xs">IMPACT MASJID</span>
            </a>

            <nav class="hidden lg:flex items-center gap-1 xl:gap-2 text-xs xl:text-sm font-semibold whitespace-nowrap">
                <button onclick="switchSection('beranda')" data-nav="beranda" class="nav-btn shrink-0 whitespace-nowrap px-4 xl:px-5 py-1.5 rounded-full bg-white text-[#ec3d56] font-bold shadow-2xs transition">Beranda</button>
                <button onclick="switchSection('kegiatan')" data-nav="kegiatan" class="nav-btn shrink-0 whitespace-nowrap px-3.5 xl:px-4 py-1.5 rounded-full text-white/95 hover:bg-white/15 transition">Kegiatan</button>
                <button onclick="switchSection('transparansi')" data-nav="transparansi" class="nav-btn shrink-0 whitespace-nowrap px-3.5 xl:px-4 py-1.5 rounded-full text-white/95 hover:bg-white/15 transition">Laporan Keuangan</button>
                <button onclick="switchSection('peminjaman')" data-nav="peminjaman" class="nav-btn shrink-0 whitespace-nowrap px-3.5 xl:px-4 py-1.5 rounded-full text-white/95 hover:bg-white/15 transition">Pinjam Inventaris</button>
                <button onclick="switchSection('infaq')" data-nav="infaq" class="nav-btn shrink-0 whitespace-nowrap px-3.5 xl:px-4 py-1.5 rounded-full text-white/95 hover:bg-white/15 transition">Berinfaq</button>
            </nav>

            <div class="relative flex items-center gap-3 shrink-0" id="auth-nav-actions">
                <a href="/login" class="btn-press px-4 py-1.5 rounded-full bg-white text-[#ec3d56] font-bold text-xs sm:text-sm hover:bg-gray-50 transition shadow-2xs">
                    Masuk / Daftar
                </a>
            </div>
        </div>

        <!-- Mobile & Tablet Scrollable Nav -->
        <nav class="lg:hidden border-t border-white/15 px-4 py-2 flex items-center gap-1.5 overflow-x-auto no-scrollbar text-xs font-semibold whitespace-nowrap">
            <button onclick="switchSection('beranda')" data-nav="beranda" class="nav-btn shrink-0 whitespace-nowrap px-4 py-1.5 rounded-full bg-white text-[#ec3d56] font-bold transition">Beranda</button>
            <button onclick="switchSection('kegiatan')" data-nav="kegiatan" class="nav-btn shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-white/95 hover:bg-white/15 transition">Kegiatan</button>
            <button onclick="switchSection('transparansi')" data-nav="transparansi" class="nav-btn shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-white/95 hover:bg-white/15 transition">Laporan Keuangan</button>
            <button onclick="switchSection('peminjaman')" data-nav="peminjaman" class="nav-btn shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-white/95 hover:bg-white/15 transition">Pinjam Inventaris</button>
            <button onclick="switchSection('infaq')" data-nav="infaq" class="nav-btn shrink-0 whitespace-nowrap px-3.5 py-1.5 rounded-full text-white/95 hover:bg-white/15 transition">Berinfaq</button>
        </nav>
    </header>
