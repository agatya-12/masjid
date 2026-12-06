@extends('layouts.app')

@section('title', 'Beranda Jamaah — IMPACT Masjid')

@section('content')
<div class="min-h-screen flex flex-col bg-[#f6f7fa]">
    <!-- Top Navbar Coral (Persis Figma Beranda Jamaah) -->
    <header class="bg-[#ec3d56] text-white sticky top-0 z-30 shadow-sm">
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

    <!-- Main Content -->
    <main class="flex-1 max-w-[1440px] w-full mx-auto px-4 sm:px-6 lg:px-8 py-5 sm:py-6 xl:py-7 space-y-6 xl:space-y-7">
        <!-- ==================== SECTION: BERANDA (PERSIS FIGMA) ==================== -->
        <section id="sec-beranda" class="portal-section active-section space-y-6 xl:space-y-7">
            <!-- Hero Card Merah Coral Jadwal Salat Hari Ini -->
            <div class="relative overflow-hidden rounded-[24px] p-5 sm:p-6 xl:p-8 text-white shadow-md" style="background: linear-gradient(135deg, #ee3f58 0%, #e6344d 100%);">
                <div class="pointer-events-none absolute -left-16 -bottom-24 w-64 h-64 rounded-full bg-white/5"></div>
                <div class="pointer-events-none absolute right-10 -top-20 w-56 h-56 rounded-full bg-white/5"></div>

                <div class="relative z-10 grid grid-cols-1 lg:grid-cols-12 gap-5 xl:gap-6 items-center">
                    <!-- Kiri: Tanggal, Judul, dan 5 Kartu Waktu Salat -->
                    <div class="lg:col-span-7 xl:col-span-8 min-w-0 space-y-4 xl:space-y-5">
                        <div>
                            <div class="inline-flex items-center gap-2 bg-white/20 text-white text-xs font-medium px-3.5 py-1.5 rounded-full">
                                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                    <line x1="16" y1="2" x2="16" y2="6"></line>
                                    <line x1="8" y1="2" x2="8" y2="6"></line>
                                    <line x1="3" y1="10" x2="21" y2="10"></line>
                                </svg>
                                <span id="jadwal-tanggal-label">Memuat tanggal...</span>
                            </div>
                            <h1 class="text-2xl sm:text-[26px] xl:text-[32px] font-extrabold tracking-tight leading-tight mt-3">Jadwal Salat Hari Ini</h1>
                            <p id="hero-masjid-alamat" class="text-white/85 text-xs sm:text-sm mt-1">
                                Waktu Sholat sesuai lokasi anda
                            </p>
                        </div>

                        <!-- 5 Kartu Waktu Salat -->
                        <div id="jadwal-salat-pills" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2 sm:gap-2.5 xl:gap-3 pt-1"></div>
                    </div>

                    <!-- Kanan: Glass Card Salat Berikutnya -->
                    <div class="lg:col-span-5 xl:col-span-4 min-w-0">
                        <div id="next-prayer-card" class="bg-white/15 backdrop-blur-xs rounded-2xl p-4 sm:p-5 xl:p-6 border border-white/15 space-y-4">
                            <div class="flex items-start justify-between gap-3">
                                <div class="min-w-0">
                                    <div class="text-xs text-white/85 font-medium">Salat berikutnya</div>
                                    <div id="next-prayer-name" class="text-xl sm:text-2xl xl:text-3xl font-extrabold text-white leading-tight mt-0.5">-</div>
                                    <div id="next-prayer-countdown" class="mt-2.5 inline-block bg-white text-[#ec3d56] text-[11px] font-bold px-3 py-1 rounded-full shadow-2xs">
                                        Memuat...
                                    </div>
                                </div>
                                <div id="next-prayer-time" class="text-3xl sm:text-4xl xl:text-[42px] font-extrabold text-[#fec227] leading-none tracking-tight shrink-0">
                                    --:--
                                </div>
                            </div>

                            <div class="space-y-2 pt-1">
                                <div class="flex items-center justify-between text-[11px] text-white/85 font-medium">
                                    <span id="next-prayer-prev-label">-</span>
                                    <span id="next-prayer-curr-label">-</span>
                                </div>
                                <div class="relative h-1.5 w-full rounded-full bg-white/30">
                                    <div id="next-prayer-progress-fill" class="h-full rounded-full bg-white transition-all duration-500" style="width: 0%;"></div>
                                    <span id="next-prayer-progress-dot" class="absolute top-1/2 -translate-y-1/2 -translate-x-1/2 w-3.5 h-3.5 rounded-full bg-[#fec227] border-2 border-white shadow transition-all duration-500" style="left: 0%;"></span>
                                </div>
                            </div>

                            <div class="flex items-center gap-1.5 text-xs text-white/90 pt-0.5">
                                <svg class="w-3.5 h-3.5 shrink-0 text-white/85" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                    <circle cx="12" cy="10" r="3"></circle>
                                </svg>
                                <span id="next-prayer-location" class="truncate">Lokasi Masjid</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kegiatan Mendatang -->
            <div class="space-y-4">
                <div class="flex items-end justify-between gap-4">
                    <div>
                        <h2 class="text-lg sm:text-xl font-extrabold text-[#0f0f3d] leading-snug">Kegiatan Mendatang</h2>
                        <p class="text-xs text-[#6e7382] mt-0.5">Ikuti dan daftarkan diri pada kegiatan masjid.</p>
                    </div>
                    <button onclick="switchSection('kegiatan')" class="text-xs font-bold text-[#ec3d56] hover:underline shrink-0">Lihat semua</button>
                </div>
                <div id="beranda-kegiatan" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 xl:gap-5"></div>
            </div>

            <!-- Row Bawah: Pengumuman (Kiri) + Transparansi Keuangan Ungu (Kanan) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <div class="lg:col-span-6 bg-white rounded-2xl border border-[#ebebeb] p-5 sm:p-6 flex flex-col shadow-2xs">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-base sm:text-lg font-extrabold text-[#0f0f3d]">Pengumuman</h2>
                        <button onclick="switchSection('pengumuman')" class="text-xs font-bold text-[#ec3d56] hover:underline">Lihat semua</button>
                    </div>
                    <div id="beranda-pengumuman" class="divide-y divide-gray-100 text-sm flex-1"></div>
                </div>

                <div class="relative overflow-hidden lg:col-span-6 rounded-2xl p-5 sm:p-6 text-white flex flex-col justify-between shadow-sm" style="background: linear-gradient(135deg, #3c3883 0%, #343076 55%, #2b2768 100%);">
                    <div class="relative z-10 flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-white">Transparansi Keuangan</h2>
                            <p id="beranda-transparansi-range" class="text-xs text-white/70 mt-0.5">Ringkasan laporan keuangan</p>
                        </div>
                        <button onclick="switchSection('transparansi')" class="text-xs font-bold text-[#fec227] hover:underline shrink-0">Lihat laporan</button>
                    </div>

                    <div id="beranda-transparansi" class="relative z-10 grid grid-cols-3 gap-3 mt-4">
                        <div>
                            <div class="text-[11px] text-white/75">Pemasukan</div>
                            <div class="text-sm sm:text-lg font-extrabold text-[#22e04a] mt-0.5">Rp 0</div>
                        </div>
                        <div>
                            <div class="text-[11px] text-white/75">Pengeluaran</div>
                            <div class="text-sm sm:text-lg font-extrabold text-[#ff2b2b] mt-0.5">Rp 0</div>
                        </div>
                        <div>
                            <div class="text-[11px] text-white/75">Saldo</div>
                            <div class="text-sm sm:text-lg font-extrabold text-white mt-0.5">Rp 0</div>
                        </div>
                    </div>

                    <!-- Mini Bar Chart Pemasukan vs Pengeluaran -->
                    <div id="beranda-transparansi-chart" class="relative z-10 mt-5 pt-2 flex items-end justify-between gap-2 sm:gap-4 h-24"></div>
                </div>
            </div>
        </section>

        <!-- SECTION: KEGIATAN (PERSIS FIGMA) -->
        <section id="sec-kegiatan" class="portal-section space-y-6">
            <div class="relative overflow-hidden rounded-[24px] px-7 py-7 text-white shadow-md" style="background: linear-gradient(135deg, #ee3f58 0%, #e6344d 100%);">
                <div class="pointer-events-none absolute -right-12 -top-12 w-48 h-48 rounded-full bg-white/10"></div>
                <div class="relative z-10">
                    <h1 class="text-2xl sm:text-[32px] font-extrabold tracking-tight">Kegiatan Masjid</h1>
                    <p class="text-xs sm:text-sm text-white/90 mt-1">Jadwal kegiatan dan acara yang akan datang.</p>

                    <div id="kegiatan-filter-pills" class="flex flex-wrap items-center gap-2 mt-5">
                        <button type="button" onclick="setKegiatanFilter('Semua')" data-filter="Semua" class="keg-filter-btn px-4 py-1.5 rounded-full bg-white text-[#ec3d56] font-bold text-xs shadow-2xs transition">Semua</button>
                        <button type="button" onclick="setKegiatanFilter('Kajian')" data-filter="Kajian" class="keg-filter-btn px-4 py-1.5 rounded-full bg-white/20 hover:bg-white/30 text-white font-semibold text-xs transition">Kajian</button>
                        <button type="button" onclick="setKegiatanFilter('Sosial')" data-filter="Sosial" class="keg-filter-btn px-4 py-1.5 rounded-full bg-white/20 hover:bg-white/30 text-white font-semibold text-xs transition">Sosial</button>
                        <button type="button" onclick="setKegiatanFilter('Pengajian')" data-filter="Pengajian" class="keg-filter-btn px-4 py-1.5 rounded-full bg-white/20 hover:bg-white/30 text-white font-semibold text-xs transition">Pengajian</button>
                        <button type="button" onclick="setKegiatanFilter('Anak')" data-filter="Anak" class="keg-filter-btn px-4 py-1.5 rounded-full bg-white/20 hover:bg-white/30 text-white font-semibold text-xs transition">Anak</button>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between gap-4">
                <span id="kegiatan-count-label" class="text-sm font-extrabold text-[#0f0f3d]">Memuat kegiatan...</span>
                <button type="button" onclick="toggleKegiatanSort()" id="kegiatan-sort-btn" class="text-xs font-medium text-[#4a4a7a] hover:text-[#0f0f3d] transition">
                    Urutkan: Terdekat
                </button>
            </div>

            <div id="list-kegiatan" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 xl:gap-5"></div>
        </section>

        <!-- SECTION: PENGUMUMAN -->
        <section id="sec-pengumuman" class="portal-section space-y-5">
            <div class="relative overflow-hidden bg-[#ec3d56] rounded-3xl px-7 py-8 text-white shadow-md">
                <div class="pointer-events-none absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/10"></div>
                <h1 class="relative z-10 text-2xl sm:text-3xl font-extrabold">Pengumuman Masjid</h1>
                <p class="relative z-10 text-xs sm:text-sm text-white/90 mt-1">Informasi resmi dan pengumuman terbaru dari pengurus masjid.</p>
            </div>
            <div id="list-pengumuman" class="grid grid-cols-1 md:grid-cols-2 gap-5"></div>
        </section>

        <!-- SECTION: LAPORAN KEUANGAN / TRANSPARANSI (PERSIS FIGMA) -->
        <section id="sec-transparansi" class="portal-section space-y-6">
            <!-- Hero Banner Merah Coral -->
            <div class="relative overflow-hidden rounded-[24px] px-7 py-7 text-white shadow-md" style="background: linear-gradient(135deg, #ee3f58 0%, #e6344d 100%);">
                <div class="pointer-events-none absolute -right-12 -top-12 w-48 h-48 rounded-full bg-white/10"></div>
                <div class="relative z-10">
                    <h1 class="text-2xl sm:text-[32px] font-extrabold tracking-tight">Laporan Keuangan</h1>
                    <p class="text-xs sm:text-sm text-white/90 mt-1">Transparansi pemasukan dan pengeluaran masjid.</p>

                    <div class="mt-5 flex flex-wrap items-center justify-between gap-3">
                        <span id="trans-year-pill" class="inline-flex items-center bg-white text-[#ec3d56] text-xs font-bold px-4 py-1.5 rounded-full shadow-2xs">
                            Tahun {{ date('Y') }}
                        </span>
                        <button type="button" onclick="downloadAllTransparansiCsv()" class="btn-press inline-flex items-center gap-2 bg-white hover:bg-gray-50 text-[#0f0f3d] text-xs font-bold px-4 py-2 rounded-xl shadow-2xs transition">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="7 10 12 15 17 10"></polyline>
                                <line x1="12" y1="15" x2="12" y2="3"></line>
                            </svg>
                            <span>Unduh Laporan</span>
                        </button>
                    </div>
                </div>
            </div>

            <!-- 3 Summary Cards: Hijau, Merah, Ungu -->
            <div id="transparansi-summary-cards" class="grid grid-cols-1 sm:grid-cols-3 gap-4">
                <div class="relative rounded-2xl p-4 sm:p-5 text-white shadow-sm flex items-center gap-3.5 sm:gap-4 min-w-0" style="background-color: #00dc2a;">
                    <span id="trans-pct-masuk" class="hidden absolute top-3 right-3 bg-white/25 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full"></span>
                    <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white/25 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="12" y1="19" x2="12" y2="5"></line>
                            <polyline points="5 12 12 5 19 12"></polyline>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-medium text-white/90">Total Pemasukan</div>
                        <div id="trans-sum-masuk" class="text-lg sm:text-xl xl:text-2xl font-extrabold mt-0.5 truncate">Rp 0</div>
                    </div>
                </div>

                <div class="relative rounded-2xl p-4 sm:p-5 text-white shadow-sm flex items-center gap-3.5 sm:gap-4 min-w-0" style="background-color: #ff2020;">
                    <span id="trans-pct-keluar" class="hidden absolute top-3 right-3 bg-white/25 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full"></span>
                    <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white/25 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <line x1="12" y1="5" x2="12" y2="19"></line>
                            <polyline points="19 12 12 19 5 12"></polyline>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-medium text-white/90">Total Pengeluaran</div>
                        <div id="trans-sum-keluar" class="text-lg sm:text-xl xl:text-2xl font-extrabold mt-0.5 truncate">Rp 0</div>
                    </div>
                </div>

                <div class="rounded-2xl p-4 sm:p-5 text-white shadow-sm flex items-center gap-3.5 sm:gap-4 min-w-0" style="background-color: #4b4899;">
                    <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-full bg-white/20 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                            <line x1="2" y1="10" x2="22" y2="10"></line>
                        </svg>
                    </div>
                    <div class="min-w-0">
                        <div class="text-xs font-medium text-white/90">Saldo Akhir</div>
                        <div id="trans-sum-saldo" class="text-lg sm:text-xl xl:text-2xl font-extrabold mt-0.5 truncate">Rp 0</div>
                        <div class="text-[11px] text-white/75 mt-0.5 truncate">Pemasukan dikurangi pengeluaran</div>
                    </div>
                </div>
            </div>

            <!-- Middle Row: Arus Kas (Line Chart) + Alokasi Pengeluaran (Donut Chart) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <div class="lg:col-span-7 min-w-0 bg-white rounded-2xl border border-[#ebebeb] p-5 sm:p-6 shadow-2xs flex flex-col justify-between">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 id="trans-arus-title" class="text-base sm:text-lg font-extrabold text-[#0f0f3d]">Arus Kas</h2>
                            <p class="text-xs text-[#6e7382] mt-0.5">Perbandingan pemasukan dan pengeluaran per bulan</p>
                        </div>
                        <div class="flex items-center gap-4 text-xs font-semibold text-[#4a4a7a]">
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#1de245]"></span> Pemasukan
                            </span>
                            <span class="inline-flex items-center gap-1.5">
                                <span class="w-2.5 h-2.5 rounded-full bg-[#ff2b2b]"></span> Pengeluaran
                            </span>
                        </div>
                    </div>
                    <div id="trans-arus-chart" class="mt-4 w-full min-h-[210px] flex items-center justify-center"></div>
                </div>

                <div class="lg:col-span-5 min-w-0 bg-white rounded-2xl border border-[#ebebeb] p-5 sm:p-6 shadow-2xs flex flex-col justify-between">
                    <div>
                        <h2 class="text-base sm:text-lg font-extrabold text-[#0f0f3d]">Alokasi Pengeluaran</h2>
                        <p class="text-xs text-[#6e7382] mt-0.5">Berdasarkan kategori</p>
                    </div>
                    <div class="mt-4 flex flex-col sm:flex-row lg:flex-col xl:flex-row items-center gap-5 flex-1">
                        <div id="trans-donut-wrap" class="relative w-36 h-36 shrink-0 flex items-center justify-center">
                            <svg id="trans-donut-svg" viewBox="0 0 120 120" class="w-full h-full -rotate-90"></svg>
                            <div class="absolute inset-0 flex flex-col items-center justify-center text-center pointer-events-none px-3">
                                <div id="trans-donut-total" class="text-sm font-extrabold text-[#0f0f3d] leading-tight">Rp 0</div>
                                <div class="text-[11px] text-[#6e7382]">total</div>
                            </div>
                        </div>
                        <div id="trans-alokasi-legend" class="w-full flex-1 space-y-2.5 text-xs"></div>
                    </div>
                </div>
            </div>

            <!-- Tabel Laporan per Periode -->
            <div class="bg-white rounded-2xl border border-[#ebebeb] p-5 sm:p-6 shadow-2xs space-y-4">
                <div>
                    <h2 class="text-base sm:text-lg font-extrabold text-[#0f0f3d]">Laporan per Periode</h2>
                    <p class="text-xs text-[#6e7382] mt-0.5">Rekap bulanan yang telah diaudit pengurus</p>
                </div>
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-[#f4f5fb] text-xs font-bold text-[#4a4a7a]">
                                <th class="py-3 pl-4 pr-3 rounded-l-xl">Periode</th>
                                <th class="py-3 px-3">Pemasukan</th>
                                <th class="py-3 px-3">Pengeluaran</th>
                                <th class="py-3 px-3">Saldo Akhir</th>
                                <th class="py-3 pl-3 pr-4 rounded-r-xl">Dokumen</th>
                            </tr>
                        </thead>
                        <tbody id="list-transparansi" class="divide-y divide-gray-100"></tbody>
                    </table>
                </div>
            </div>
        </section>

        <!-- SECTION: BERINFAQ (PERSIS FIGMA) -->
        <section id="sec-infaq" class="portal-section space-y-6">
            <!-- Coral hero banner -->
            <div class="relative overflow-hidden rounded-[24px] px-7 py-7 text-white shadow-md" style="background: linear-gradient(135deg, #ee3f58 0%, #e6344d 100%);">
                <div class="pointer-events-none absolute -right-12 -top-12 w-48 h-48 rounded-full bg-white/10"></div>
                <h1 class="relative z-10 text-2xl sm:text-[32px] font-extrabold tracking-tight">Berinfaq</h1>
                <p class="relative z-10 text-xs sm:text-sm text-white/90 mt-1">Infaq anda tercatat otomatis di laporan keuangan.</p>
            </div>

            <!-- Guest notice -->
            <div id="infaq-guest-notice" class="hidden bg-amber-50 border border-amber-200 rounded-2xl p-5 flex items-center justify-between gap-4">
                <p class="text-sm font-medium text-amber-900">Silakan masuk terlebih dahulu untuk melakukan infaq online.</p>
                <a href="/login" class="btn-press px-4 py-2 rounded-xl bg-[#ec3d56] text-white font-bold text-sm shrink-0">Masuk</a>
            </div>

            <!-- Auth area: 2-column adaptive layout -->
            <div id="infaq-auth-area" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <!-- Kolom Kiri: Nominal, Metode, CTA & Instruksi Pembayaran -->
                <div class="lg:col-span-7 space-y-5 min-w-0">
                    <!-- Card 1: Nominal input -->
                    <div class="bg-white rounded-2xl border border-[#ebebeb] p-5 sm:p-6 space-y-5 shadow-2xs">
                        <div class="text-xs font-semibold text-[#6e7382]">Nominal infaq</div>
                        <div class="flex items-baseline border-b-2 border-[#ec3d56] pb-2.5">
                            <span class="text-xl sm:text-2xl font-bold text-[#6e7382] mr-2">Rp</span>
                            <input type="number" id="infaq-jumlah" min="1000" step="1000" value="0" oninput="updateInfaqButtonState()"
                                class="flex-1 text-3xl sm:text-4xl font-extrabold bg-transparent border-0 focus:outline-none text-[#0f0f3d] placeholder-gray-300 min-w-0"
                                placeholder="0">
                        </div>

                        <div class="space-y-2">
                            <div class="text-xs font-medium text-[#6e7382]">Pilih cepat</div>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" onclick="setInfaqNominal(10000)" class="btn-press px-3.5 py-1.5 rounded-full bg-white border border-gray-200 hover:border-[#ec3d56] hover:text-[#ec3d56] text-xs font-bold text-[#0f0f3d] transition">Rp 10.000</button>
                                <button type="button" onclick="setInfaqNominal(25000)" class="btn-press px-3.5 py-1.5 rounded-full bg-white border border-gray-200 hover:border-[#ec3d56] hover:text-[#ec3d56] text-xs font-bold text-[#0f0f3d] transition">Rp 25.000</button>
                                <button type="button" onclick="setInfaqNominal(50000)" class="btn-press px-3.5 py-1.5 rounded-full bg-white border border-gray-200 hover:border-[#ec3d56] hover:text-[#ec3d56] text-xs font-bold text-[#0f0f3d] transition">Rp 50.000</button>
                                <button type="button" onclick="setInfaqNominal(100000)" class="btn-press px-3.5 py-1.5 rounded-full bg-white border border-gray-200 hover:border-[#ec3d56] hover:text-[#ec3d56] text-xs font-bold text-[#0f0f3d] transition">Rp 100.000</button>
                                <button type="button" onclick="setInfaqNominal(250000)" class="btn-press px-3.5 py-1.5 rounded-full bg-white border border-gray-200 hover:border-[#ec3d56] hover:text-[#ec3d56] text-xs font-bold text-[#0f0f3d] transition">Rp 250.000</button>
                            </div>
                        </div>

                        <button type="button" id="btn-infaq-submit-top" onclick="submitInfaq()"
                            class="btn-press w-full py-3 rounded-xl bg-[#f3f4f6] hover:bg-[#e5e7eb] text-[#0f0f3d] font-bold text-sm transition">
                            Submit
                        </button>
                    </div>

                    <!-- Card 2: Metode pembayaran -->
                    <div class="bg-white rounded-2xl border border-[#ebebeb] p-5 sm:p-6 space-y-3.5 shadow-2xs">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-[#0f0f3d]">Metode pembayaran</h3>
                            <p class="text-xs text-[#6e7382] mt-0.5">Pilih salah satu metode</p>
                        </div>
                        <div id="infaq-metode-list" class="space-y-2.5">
                            <label class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-white hover:bg-gray-50 has-[:checked]:bg-[#fdecee]/60 cursor-pointer border border-gray-200 has-[:checked]:border-[#ec3d56] transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-9 h-9 rounded-xl bg-[#fdecee] text-[#ec3d56] flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3" y="3" width="7" height="7"></rect>
                                            <rect x="14" y="3" width="7" height="7"></rect>
                                            <rect x="3" y="14" width="7" height="7"></rect>
                                            <path d="M14 14h3v3h-3z"></path>
                                            <path d="M20 14v7h-7"></path>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-[#0f0f3d]">QRIS</div>
                                        <div class="text-xs text-[#6e7382] truncate">Scan dengan aplikasi pembayaran apa pun</div>
                                    </div>
                                </div>
                                <input type="radio" name="infaq-metode" value="qris" checked onchange="updateInfaqButtonState()" class="accent-[#ec3d56] w-4 h-4 shrink-0">
                            </label>

                            <label class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-white hover:bg-gray-50 has-[:checked]:bg-[#fdecee]/60 cursor-pointer border border-gray-200 has-[:checked]:border-[#ec3d56] transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-9 h-9 rounded-xl bg-[#f3f4f6] text-[#4a4a7a] flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 21h18"></path>
                                            <path d="M3 10h18"></path>
                                            <path d="M5 6l7-3 7 3"></path>
                                            <path d="M4 10v11"></path>
                                            <path d="M20 10v11"></path>
                                            <path d="M8 14v3"></path>
                                            <path d="M12 14v3"></path>
                                            <path d="M16 14v3"></path>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-[#0f0f3d]">Transfer Bank</div>
                                        <div class="text-xs text-[#6e7382] truncate">BCA, BRI, Mandiri, BNI</div>
                                    </div>
                                </div>
                                <input type="radio" name="infaq-metode" value="va_bca" onchange="updateInfaqButtonState()" class="accent-[#ec3d56] w-4 h-4 shrink-0">
                            </label>

                            <label class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-white hover:bg-gray-50 has-[:checked]:bg-[#fdecee]/60 cursor-pointer border border-gray-200 has-[:checked]:border-[#ec3d56] transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-9 h-9 rounded-xl bg-[#f3f4f6] text-[#4a4a7a] flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="2" y="6" width="20" height="12" rx="2"></rect>
                                            <circle cx="16" cy="12" r="2"></circle>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-[#0f0f3d]">E-Wallet</div>
                                        <div class="text-xs text-[#6e7382] truncate">GoPay, OVO, DANA, ShopeePay</div>
                                    </div>
                                </div>
                                <input type="radio" name="infaq-metode" value="ewallet" onchange="updateInfaqButtonState()" class="accent-[#ec3d56] w-4 h-4 shrink-0">
                            </label>
                        </div>
                    </div>

                    <!-- Large CTA button -->
                    <button id="btn-infaq-cta" type="button" onclick="submitInfaq()"
                        class="btn-press w-full py-3.5 rounded-2xl bg-[#ec3d56] hover:bg-[#d82e46] text-white font-bold text-sm sm:text-base transition shadow-sm">
                        → Lanjut ke Pembayaran
                    </button>

                    <!-- Instruksi Pembayaran QRIS / VA / E-Wallet (tampil setelah submit, status pending) -->
                    <div id="infaq-instruction-box" class="hidden bg-white rounded-2xl border-2 border-[#ec3d56] p-5 sm:p-6 space-y-4 shadow-sm modal-pop">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <span id="infaq-inst-badge" class="inline-block px-3 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">Menunggu Pembayaran</span>
                                <h3 class="text-base font-extrabold text-[#0f0f3d] mt-1">Selesaikan Pembayaran Infaq</h3>
                            </div>
                            <button type="button" onclick="document.getElementById('infaq-instruction-box').classList.add('hidden')" class="text-xs text-[#6e7382] hover:text-[#0f0f3d] font-bold">Tutup</button>
                        </div>
                        <div id="infaq-instruction-detail" class="space-y-3 text-xs text-[#0f0f3d]"></div>
                    </div>
                </div>

                <!-- Kolom Kanan: Ringkasan, Penyaluran Infaq & Riwayat -->
                <div class="lg:col-span-5 space-y-5 min-w-0">
                    <!-- Ringkasan -->
                    <div class="bg-white rounded-2xl border border-[#ebebeb] p-5 sm:p-6 space-y-4 shadow-2xs">
                        <div>
                            <h3 class="text-base font-extrabold text-[#0f0f3d]">Ringkasan</h3>
                            <p class="text-xs text-[#6e7382] mt-0.5">Rincian infaq Anda</p>
                        </div>
                        <div class="space-y-2.5 text-xs sm:text-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-[#6e7382]">Nominal</span>
                                <span id="infaq-sum-nominal" class="font-bold text-[#0f0f3d]">Rp 0</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[#6e7382]">Metode</span>
                                <span id="infaq-sum-metode" class="font-bold text-[#0f0f3d]">QRIS</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[#6e7382]">Biaya admin</span>
                                <span class="font-bold text-[#0f0f3d]">Rp 0</span>
                            </div>
                            <div class="border-t border-gray-100 pt-2.5 flex items-center justify-between">
                                <span class="font-extrabold text-[#0f0f3d]">Total</span>
                                <span id="infaq-sum-total" class="text-base font-extrabold text-[#ec3d56]">Rp 0</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5 p-3 rounded-xl bg-emerald-50 text-emerald-800 text-xs font-semibold">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="16 10 11 15 8 12"></polyline>
                            </svg>
                            <span>Tercatat otomatis di laporan keuangan</span>
                        </div>
                    </div>

                    <!-- Penyaluran Infaq -->
                    <div class="bg-white rounded-2xl border border-[#ebebeb] p-5 sm:p-6 space-y-4 shadow-2xs">
                        <div>
                            <h3 class="text-base font-extrabold text-[#0f0f3d]">Penyaluran Infaq</h3>
                            <p id="infaq-penyaluran-sub" class="text-xs text-[#6e7382] mt-0.5">Alokasi dana masjid</p>
                        </div>
                        <div id="infaq-penyaluran-list" class="space-y-3 text-xs"></div>
                    </div>

                    <!-- Riwayat Infaq -->
                    <div class="bg-white rounded-2xl border border-[#ebebeb] p-5 sm:p-6 space-y-3 shadow-2xs">
                        <h3 class="text-sm font-extrabold text-[#0f0f3d]">Riwayat Infaq Saya</h3>
                        <div id="list-riwayat-infaq" class="space-y-2.5 text-sm"></div>
                    </div>
                </div>
            </div>
        </section>

        <!-- SECTION: PINJAM INVENTARIS (PERSIS FIGMA) -->
        <section id="sec-peminjaman" class="portal-section space-y-6">
            <div class="relative overflow-hidden rounded-[24px] px-7 py-7 text-white shadow-md" style="background: linear-gradient(135deg, #ee3f58 0%, #e6344d 100%);">
                <div class="pointer-events-none absolute -right-12 -top-12 w-48 h-48 rounded-full bg-white/10"></div>
                <h1 class="relative z-10 text-2xl sm:text-[32px] font-extrabold tracking-tight">Pinjam Inventaris</h1>
                <p class="relative z-10 text-xs sm:text-sm text-white/90 mt-1">Ajukan peminjaman perlengkapan masjid.</p>
            </div>

            <div id="pinjam-guest-notice" class="hidden bg-amber-50 border border-amber-200 rounded-2xl p-5 flex items-center justify-between gap-4">
                <p class="text-sm font-medium text-amber-900">Silakan masuk terlebih dahulu untuk mengajukan peminjaman barang masjid.</p>
                <a href="/login" class="px-4 py-2 rounded-xl bg-[#ec3d56] text-white font-bold text-sm shrink-0">Masuk</a>
            </div>

            <div id="pinjam-auth-area" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <!-- Kolom Kiri: Daftar Barang & Pengajuan Anda -->
                <div class="lg:col-span-7 xl:col-span-8 space-y-5 min-w-0">
                    <div class="bg-white rounded-2xl border border-[#ebebeb] p-5 sm:p-6 shadow-2xs space-y-4">
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-[#0f0f3d]">Daftar Barang</h2>
                            <p class="text-xs text-[#6e7382] mt-0.5">Pilih barang dan jumlah yang ingin dipinjam</p>
                        </div>
                        <div class="overflow-x-auto">
                            <table class="w-full text-left text-xs sm:text-sm">
                                <thead>
                                    <tr class="bg-[#f4f5fb] text-xs font-bold text-[#4a4a7a]">
                                        <th class="py-3 pl-4 pr-3 rounded-l-xl">Barang</th>
                                        <th class="py-3 px-3">Kondisi</th>
                                        <th class="py-3 px-3">Tersedia</th>
                                        <th class="py-3 pl-3 pr-4 rounded-r-xl text-right">Jumlah</th>
                                    </tr>
                                </thead>
                                <tbody id="pinjam-barang-table" class="divide-y divide-gray-100"></tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Pengajuan Anda -->
                    <div class="bg-white rounded-2xl border border-[#ebebeb] p-5 sm:p-6 shadow-2xs space-y-4">
                        <div class="flex items-center justify-between">
                            <h3 class="text-base font-extrabold text-[#0f0f3d]">Pengajuan Anda</h3>
                            <span class="text-xs font-bold text-[#ec3d56]">Riwayat terbaru</span>
                        </div>
                        <div id="list-peminjaman-saya" class="space-y-3 text-sm"></div>
                    </div>
                </div>

                <!-- Kolom Kanan: Card Form Pengajuan -->
                <div class="lg:col-span-5 xl:col-span-4 bg-white rounded-2xl border border-[#ebebeb] p-5 sm:p-6 space-y-4 shadow-2xs">
                    <div>
                        <h3 class="text-base sm:text-lg font-extrabold text-[#0f0f3d]">Pengajuan</h3>
                        <p class="text-xs text-[#6e7382] mt-0.5">Lengkapi data peminjaman</p>
                    </div>
                    <form id="form-peminjaman" class="space-y-3.5 text-sm">
                        <div>
                            <label class="block text-xs font-semibold text-[#4a4a7a] mb-1">Tanggal pinjam</label>
                            <input type="date" id="pinjam-tgl-mulai" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#ec3d56]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#4a4a7a] mb-1">Rencana kembali</label>
                            <input type="date" id="pinjam-tgl-kembali" required class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#ec3d56]">
                        </div>
                        <div>
                            <label class="block text-xs font-semibold text-[#4a4a7a] mb-1">Keterangan</label>
                            <textarea id="pinjam-keterangan" rows="3" placeholder="Keperluan peminjaman" class="w-full px-3.5 py-2.5 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#ec3d56]"></textarea>
                        </div>

                        <div class="p-3.5 rounded-xl bg-[#fdecee] border border-[#f8cdd3] space-y-1 text-xs">
                            <div class="font-semibold text-[#ec3d56] flex items-center gap-1.5">
                                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                </svg>
                                <span>Barang dipilih</span>
                            </div>
                            <div id="pinjam-selected-summary" class="font-bold text-[#0f0f3d]">Belum ada barang dipilih</div>
                        </div>

                        <button type="submit" class="btn-press w-full py-3 rounded-xl bg-[#ec3d56] hover:bg-[#d82e46] text-white font-bold text-sm shadow-xs transition">
                            → Ajukan Peminjaman
                        </button>
                        <p class="text-[11px] text-[#6e7382] text-center">Pengajuan diproses pengurus maksimal 1×24 jam.</p>
                    </form>
                </div>
            </div>
        </section>

        <!-- SECTION: PROFIL -->
        <section id="sec-profil" class="portal-section space-y-6">
            <div class="relative overflow-hidden bg-[#ec3d56] rounded-3xl px-7 py-8 text-white shadow-md flex items-center gap-4">
                <div class="pointer-events-none absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/10"></div>
                <div id="prof-avatar-big" class="relative z-10 w-14 h-14 rounded-full bg-white text-[#ec3d56] flex items-center justify-center font-extrabold text-2xl shrink-0 shadow-sm">
                    J
                </div>
                <div class="relative z-10">
                    <h1 class="text-2xl sm:text-3xl font-extrabold">Profil Saya</h1>
                    <p id="prof-email-label" class="text-xs sm:text-sm text-white/90 mt-0.5">Kelola data akun jamaah Anda.</p>
                </div>
            </div>
            <div class="bg-white rounded-3xl border border-[#ebebeb] p-6 sm:p-8 max-w-xl mx-auto space-y-4 shadow-2xs">
                <form id="form-profil" class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-[#0f0f3d]">Nama Lengkap</label>
                        <input type="text" id="prof-name" required class="w-full px-4 py-2.5 rounded-xl border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-[#ec3d56] transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-[#0f0f3d]">No. Telepon</label>
                        <input type="text" id="prof-telp" class="w-full px-4 py-2.5 rounded-xl border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-[#ec3d56] transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-[#0f0f3d]">Alamat</label>
                        <textarea id="prof-alamat" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-[#ec3d56] transition"></textarea>
                    </div>
                    <div class="flex items-center justify-between pt-2">
                        <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-[#ec3d56] hover:bg-[#d82e46] text-white font-bold text-sm transition shadow-xs">
                            Simpan Perubahan
                        </button>
                        <button type="button" onclick="logoutUser()" class="btn-press px-4 py-2 rounded-xl bg-gray-100 hover:bg-rose-50 text-[#ec3d56] font-bold text-xs transition">
                            Keluar Akun
                        </button>
                    </div>
                </form>
            </div>
        </section>
    </main>

    <!-- Portal Footer -->
    <footer class="border-t border-gray-200/70 bg-white/70 mt-10">
        <div class="max-w-[1440px] mx-auto px-4 sm:px-6 lg:px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-[#6e7382]">
            <span>© {{ date('Y') }} <span id="portal-footer-name" class="font-bold text-[#0f0f3d]">IMPACT Masjid</span>. Semua hak dilindungi.</span>
            <span>Transparansi & Layanan Jamaah Masjid</span>
        </div>
    </footer>

    <!-- Modal Detail Elegan (Kegiatan & Laporan Keuangan) -->
    <div id="portal-detail-modal" onclick="if(event.target===this) closePortalModal()" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
        <div class="modal-pop bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl border border-gray-100">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span id="portal-modal-badge" class="inline-block px-3 py-1 rounded-full bg-rose-50 text-[#ec3d56] text-[11px] font-bold mb-1.5">Detail</span>
                    <h3 id="portal-modal-title" class="text-lg font-extrabold text-[#0f0f3d]">Judul</h3>
                </div>
                <button type="button" onclick="closePortalModal()" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-500 font-bold text-sm transition">✕</button>
            </div>
            <div id="portal-modal-body" class="text-sm text-[#4a4a7a] space-y-2.5 leading-relaxed"></div>
            <div class="pt-2 flex justify-end">
                <button type="button" onclick="closePortalModal()" class="btn-press px-5 py-2 rounded-xl bg-[#0f0f3d] text-white text-xs font-bold">Tutup</button>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
    function escapeHtml(str) {
        return String(str ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#39;');
    }

    function toggleUserMenu(force) {
        const menu = document.getElementById('nav-user-dropdown');
        if (!menu) return;
        const show = typeof force === 'boolean' ? force : menu.classList.contains('hidden');
        menu.classList.toggle('hidden', !show);
    }

    document.addEventListener('click', (e) => {
        const container = document.getElementById('auth-nav-actions');
        if (container && !container.contains(e.target)) {
            toggleUserMenu(false);
        }
    });

    function renderAuthNavbar() {
        const user = getAuthUser();
        const container = document.getElementById('auth-nav-actions');
        if (!user) return;

        const roleLabel = user.role === 'admin' ? 'Pengurus' : 'Jamaah';
        const adminLink = user.role === 'admin'
            ? `<a href="/admin" class="block px-4 py-2 text-xs font-bold text-[#0f0f3d] hover:bg-gray-50 transition">Dashboard Pengurus</a>`
            : '';

        container.innerHTML = `
            <button type="button" onclick="toggleUserMenu()" class="flex items-center gap-2.5 text-left hover:opacity-95 transition">
                <div class="w-9 h-9 rounded-full bg-white/90 text-[#ec3d56] flex items-center justify-center font-extrabold text-sm shrink-0 shadow-2xs">
                    ${escapeHtml((user.name || 'J').charAt(0).toUpperCase())}
                </div>
                <div class="hidden sm:block leading-tight">
                    <div class="text-xs sm:text-sm font-bold text-white">${escapeHtml(user.name)}</div>
                    <div class="text-[11px] text-white/85">${roleLabel}</div>
                </div>
                <svg class="w-4 h-4 text-white/90 hidden sm:block" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                    <polyline points="6 9 12 15 18 9"></polyline>
                </svg>
            </button>
            <div id="nav-user-dropdown" class="hidden absolute right-0 top-full mt-2 w-48 bg-white rounded-2xl shadow-lg border border-gray-100 py-1.5 z-50 overflow-hidden">
                <button type="button" onclick="toggleUserMenu(false); switchSection('profil')" class="w-full text-left px-4 py-2 text-xs font-semibold text-[#0f0f3d] hover:bg-gray-50 transition">Profil Saya</button>
                ${adminLink}
                <div class="my-1 border-t border-gray-100"></div>
                <button type="button" onclick="logoutUser()" class="w-full text-left px-4 py-2 text-xs font-bold text-[#ec3d56] hover:bg-rose-50 transition">Keluar Akun</button>
            </div>
        `;
    }

    async function logoutUser() {
        try { await apiFetch('/auth/logout', { method: 'POST' }); } catch {}
        clearAuth();
        window.location.href = '/login';
    }

    function openPortalModal(badge, title, bodyHtml) {
        document.getElementById('portal-modal-badge').textContent = badge;
        document.getElementById('portal-modal-title').textContent = title;
        document.getElementById('portal-modal-body').innerHTML = bodyHtml;
        document.getElementById('portal-detail-modal').classList.remove('hidden');
    }

    function closePortalModal() {
        document.getElementById('portal-detail-modal').classList.add('hidden');
    }

    function setInfaqNominal(val) {
        document.getElementById('infaq-jumlah').value = val;
        updateInfaqButtonState();
    }

    function infaqMethodLabel(val) {
        if (val === 'qris') return 'QRIS';
        if (val === 'ewallet') return 'E-Wallet';
        return 'Transfer Bank';
    }

    function updateInfaqButtonState() {
        const val = Number(document.getElementById('infaq-jumlah')?.value || 0);
        const metodeEl = document.querySelector('input[name="infaq-metode"]:checked');
        const metode = metodeEl ? metodeEl.value : 'qris';

        const sumNom = document.getElementById('infaq-sum-nominal');
        const sumMet = document.getElementById('infaq-sum-metode');
        const sumTot = document.getElementById('infaq-sum-total');
        if (sumNom) sumNom.textContent = formatRupiah(val);
        if (sumMet) sumMet.textContent = infaqMethodLabel(metode);
        if (sumTot) sumTot.textContent = formatRupiah(val);

        const topBtn = document.getElementById('btn-infaq-submit-top');
        const cta = document.getElementById('btn-infaq-cta');
        if (val >= 1000) {
            if (topBtn) topBtn.className = 'btn-press w-full py-3 rounded-xl bg-[#ec3d56] hover:bg-[#d82e46] text-white font-bold text-sm transition';
            if (cta) cta.className = 'btn-press w-full py-3.5 rounded-2xl bg-[#ec3d56] hover:bg-[#d82e46] text-white font-bold text-sm sm:text-base transition shadow-sm';
        } else {
            if (topBtn) topBtn.className = 'btn-press w-full py-3 rounded-xl bg-[#f3f4f6] hover:bg-[#e5e7eb] text-[#0f0f3d] font-bold text-sm transition';
            if (cta) cta.className = 'btn-press w-full py-3.5 rounded-2xl bg-[#e5e7eb] hover:bg-[#d1d5db] text-[#0f0f3d] font-bold text-sm sm:text-base transition';
        }
    }

    function switchSection(name) {
        document.querySelectorAll('.portal-section').forEach(el => {
            el.classList.remove('active-section');
        });
        const target = document.getElementById(`sec-${name}`);
        if (target) target.classList.add('active-section');

        document.querySelectorAll('.nav-btn').forEach(btn => {
            if (btn.dataset.nav === name) {
                btn.className = 'nav-btn shrink-0 whitespace-nowrap px-4 xl:px-5 py-1.5 rounded-full bg-white text-[#ec3d56] font-bold shadow-2xs transition';
            } else {
                btn.className = 'nav-btn shrink-0 whitespace-nowrap px-3.5 xl:px-4 py-1.5 rounded-full text-white/95 hover:bg-white/15 font-semibold transition';
            }
        });

        window.scrollTo({ top: 0, behavior: 'smooth' });

        if (name === 'kegiatan') loadKegiatan();
        if (name === 'pengumuman') loadPengumuman();
        if (name === 'transparansi') loadTransparansi();
        if (name === 'infaq') loadInfaqSection();
        if (name === 'peminjaman') loadPeminjamanSection();
        if (name === 'profil') loadProfil();
    }

    function cleanTimeStr(val) {
        if (!val) return '-';
        const m = String(val).match(/(\d{1,2}:\d{2})/);
        return m ? m[1].padStart(5, '0') : String(val);
    }

    function parseTimeToMinutes(val) {
        const m = String(val || '').match(/(\d{1,2}):(\d{2})/);
        if (!m) return null;
        return Number(m[1]) * 60 + Number(m[2]);
    }

    function formatTanggalLengkap(iso) {
        const dt = iso ? new Date(iso) : new Date();
        if (isNaN(dt.getTime())) return '-';
        return dt.toLocaleDateString('id-ID', {
            weekday: 'long',
            day: 'numeric',
            month: 'long',
            year: 'numeric'
        });
    }

    function formatLokasiSingkat(alamat) {
        if (!alamat) return 'Lokasi Masjid';
        const parts = String(alamat).split(',').map(s => s.trim()).filter(Boolean);
        const cityPart = parts.find(p => !/^(jl|jalan|gg|gang|rt|rw|no)\b/i.test(p) && !/jawa\s/i.test(p))
            || parts[parts.length - 1]
            || alamat;
        return `${cityPart} dan sekitarnya`;
    }

    function prayerIconSvg(key, isNext) {
        const color = isNext ? 'text-[#0f0f3d]' : 'text-[#ec3d56]';
        const icons = {
            subuh: `<svg class="w-4 h-4 ${color} shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 2v4"/><path d="m4.93 10.93 2.83 2.83"/><path d="M2 18h20"/><path d="m19.07 10.93-2.83 2.83"/><path d="M8 18a4 4 0 0 1 8 0"/></svg>`,
            zuhur: `<svg class="w-4 h-4 ${color} shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="4"/><path d="M12 2v2"/><path d="M12 20v2"/><path d="m4.93 4.93 1.41 1.41"/><path d="m17.66 17.66 1.41 1.41"/><path d="M2 12h2"/><path d="M20 12h2"/><path d="m6.34 17.66-1.41 1.41"/><path d="m19.07 4.93-1.41 1.41"/></svg>`,
            asar: `<svg class="w-4 h-4 ${color} shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3v3"/><path d="m5.6 6.6 2.1 2.1"/><path d="M3 13h3"/><path d="m18.4 6.6-2.1 2.1"/><path d="M8 13a4 4 0 0 1 8 0"/><path d="M2 17h20"/><path d="M6 21h12"/></svg>`,
            maghrib: `<svg class="w-4 h-4 ${color} shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 10V2"/><path d="m4.93 10.93 1.41 1.41"/><path d="M2 18h2"/><path d="M20 18h2"/><path d="m19.07 10.93-1.41 1.41"/><path d="M22 22H2"/><path d="m16 6-4 4-4-4"/><path d="M16 18a4 4 0 0 0-8 0"/></svg>`,
            isya: `<svg class="w-4 h-4 ${color} shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 3a6 6 0 0 0 9 9 9 9 0 1 1-9-9Z"/><path d="M19 3v4"/><path d="M21 5h-4"/></svg>`,
        };
        return icons[key] || icons.zuhur;
    }

    window._jadwalCache = null;

    function renderJadwalSalatUI(d) {
        if (!d) return;
        const j = d.waktu_salat?.jadwal || {};
        const items = [
            { key: 'subuh', label: 'Subuh', waktu: cleanTimeStr(j.subuh) },
            { key: 'zuhur', label: 'Zuhur', waktu: cleanTimeStr(j.zuhur) },
            { key: 'asar', label: 'Asar', waktu: cleanTimeStr(j.asar) },
            { key: 'maghrib', label: 'Magrib', waktu: cleanTimeStr(j.maghrib) },
            { key: 'isya', label: 'Isya', waktu: cleanTimeStr(j.isya) },
        ];

        const now = new Date();
        const currentMin = now.getHours() * 60 + now.getMinutes();

        let nextIdx = items.findIndex(it => {
            const m = parseTimeToMinutes(it.waktu);
            return m !== null && m > currentMin;
        });
        const isTomorrowSubuh = nextIdx === -1;
        if (isTomorrowSubuh) nextIdx = 0;

        const prevIdx = (nextIdx - 1 + items.length) % items.length;
        const nextItem = items[nextIdx];
        const prevItem = items[prevIdx];

        document.getElementById('jadwal-salat-pills').innerHTML = items.map((it, idx) => {
            const isNext = idx === nextIdx;
            if (isNext) {
                return `<div class="relative bg-[#fec227] rounded-2xl px-2.5 sm:px-3.5 py-2.5 sm:py-3 text-left shadow-sm min-w-0">
                    <span class="absolute -top-2.5 right-2 bg-[#0f0f3d] text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full shadow-xs">Berikut</span>
                    <div class="flex items-center gap-1.5 text-[11px] font-bold text-[#0f0f3d]">
                        ${prayerIconSvg(it.key, true)}
                        <span class="truncate">${it.label}</span>
                    </div>
                    <div class="text-base sm:text-lg xl:text-xl font-extrabold text-[#0f0f3d] mt-1.5 tracking-tight">${it.waktu}</div>
                </div>`;
            }
            return `<div class="bg-white rounded-2xl px-2.5 sm:px-3.5 py-2.5 sm:py-3 text-left shadow-xs hover:shadow-sm transition min-w-0">
                <div class="flex items-center gap-1.5 text-[11px] font-semibold text-[#6e7382]">
                    ${prayerIconSvg(it.key, false)}
                    <span class="truncate">${it.label}</span>
                </div>
                <div class="text-base sm:text-lg xl:text-xl font-extrabold text-[#0f0f3d] mt-1.5 tracking-tight">${it.waktu}</div>
            </div>`;
        }).join('');

        // Update right glass card
        const nextMin = parseTimeToMinutes(nextItem.waktu);
        const prevMin = parseTimeToMinutes(prevItem.waktu);
        let diffMin = 0;
        let pct = 50;

        if (nextMin !== null && prevMin !== null) {
            if (isTomorrowSubuh) {
                diffMin = (24 * 60 - currentMin) + nextMin;
                const totalSpan = (24 * 60 - prevMin) + nextMin;
                const elapsed = currentMin >= prevMin ? (currentMin - prevMin) : (24 * 60 - prevMin + currentMin);
                pct = totalSpan > 0 ? Math.min(100, Math.max(0, Math.round((elapsed / totalSpan) * 100))) : 0;
            } else {
                diffMin = Math.max(0, nextMin - currentMin);
                const totalSpan = prevMin <= nextMin ? Math.max(1, nextMin - prevMin) : (24 * 60 - prevMin + nextMin);
                const elapsed = prevMin <= currentMin ? (currentMin - prevMin) : (24 * 60 - prevMin + currentMin);
                pct = Math.min(100, Math.max(0, Math.round((elapsed / totalSpan) * 100)));
            }
        }

        const hrs = Math.floor(diffMin / 60);
        const mins = diffMin % 60;
        let countdownText = 'sebentar lagi';
        if (hrs > 0 && mins > 0) countdownText = `dalam ${hrs} jam ${mins} menit`;
        else if (hrs > 0) countdownText = `dalam ${hrs} jam`;
        else if (mins > 0) countdownText = `dalam ${mins} menit`;

        document.getElementById('next-prayer-name').textContent = nextItem.label;
        document.getElementById('next-prayer-time').textContent = nextItem.waktu;
        document.getElementById('next-prayer-countdown').textContent = countdownText;
        document.getElementById('next-prayer-prev-label').textContent = `${prevItem.label} ${prevItem.waktu}`;
        document.getElementById('next-prayer-curr-label').textContent = `${nextItem.label} ${nextItem.waktu}`;
        document.getElementById('next-prayer-progress-fill').style.width = `${pct}%`;
        document.getElementById('next-prayer-progress-dot').style.left = `${pct}%`;
        document.getElementById('next-prayer-location').textContent = formatLokasiSingkat(d.masjid?.alamat);
    }

    async function loadJadwalSalat() {
        try {
            const res = await apiFetch('/jadwal-salat');
            const d = res.data;
            window._jadwalCache = d;
            document.getElementById('nav-masjid-name').textContent = d.masjid.nama_masjid;
            const footerName = document.getElementById('portal-footer-name');
            if (footerName) footerName.textContent = d.masjid.nama_masjid;
            document.getElementById('jadwal-tanggal-label').textContent = formatTanggalLengkap(d.tanggal);
            renderJadwalSalatUI(d);
        } catch (err) {
            showToast(err.message, 'error');
        }
    }

    function inferKegiatanTag(k) {
        const text = `${k.nama_kegiatan || ''} ${k.deskripsi || ''}`.toLowerCase();
        if (/sosial|bakti|santunan|donasi|donor|bersih/.test(text)) return 'Sosial';
        if (/\banak\b|tpa|tpq/.test(text)) return 'Anak';
        if (/pengajian/.test(text)) return 'Pengajian';
        if (/kajian|tahsin|tafsir|muslimah|subuh|kuliah/.test(text)) return 'Kajian';
        return 'Kegiatan';
    }

    function renderKegiatanCardHtml(k, idx, mode = 'beranda') {
        const sched = formatKegiatanSchedule(k.tanggal_mulai);
        const tag = inferKegiatanTag(k);
        const onClickDetail = mode === 'beranda' ? `showBerandaKegiatanDetail(${idx})` : `showKegiatanDetail(${idx})`;
        const ctaHtml = k.tautan_pendaftaran
            ? `<a href="${escapeHtml(k.tautan_pendaftaran)}" target="_blank" rel="noopener noreferrer" class="btn-press inline-flex items-center justify-center px-6 py-2 rounded-xl bg-[#ec3d56] hover:bg-[#d82e46] text-white text-xs font-bold shadow-2xs transition shrink-0">Daftar</a>`
            : `<button type="button" onclick="${onClickDetail}" class="btn-press inline-flex items-center justify-center px-6 py-2 rounded-xl bg-[#ec3d56] hover:bg-[#d82e46] text-white text-xs font-bold shadow-2xs transition shrink-0">Daftar</button>`;

        const leftFooter = mode === 'kegiatan'
            ? `<div class="min-w-0 flex-1 pr-2">
                    <div class="text-xs font-medium text-[#6e7382] truncate">Terbuka untuk jamaah</div>
                    <div class="mt-1.5 h-1.5 w-28 max-w-full rounded-full bg-gray-100 overflow-hidden">
                        <div class="h-full w-2/3 rounded-full bg-[#ec3d56]"></div>
                    </div>
               </div>`
            : `<div class="flex items-center gap-2 min-w-0">
                    <div class="flex -space-x-2 shrink-0">
                        <span class="w-6 h-6 rounded-full bg-gray-100 border-2 border-white flex items-center justify-center text-gray-300">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Zm0 2c-3.33 0-6 1.56-6 3.5V19h12v-1.5c0-1.94-2.67-3.5-6-3.5Z"/></svg>
                        </span>
                        <span class="w-6 h-6 rounded-full bg-gray-100 border-2 border-white flex items-center justify-center text-gray-300">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Zm0 2c-3.33 0-6 1.56-6 3.5V19h12v-1.5c0-1.94-2.67-3.5-6-3.5Z"/></svg>
                        </span>
                        <span class="w-6 h-6 rounded-full bg-gray-100 border-2 border-white flex items-center justify-center text-gray-300">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="currentColor"><path d="M12 12a4 4 0 1 0-4-4 4 4 0 0 0 4 4Zm0 2c-3.33 0-6 1.56-6 3.5V19h12v-1.5c0-1.94-2.67-3.5-6-3.5Z"/></svg>
                        </span>
                    </div>
                    <span class="text-xs text-[#6e7382] truncate">Terbuka untuk jamaah</span>
               </div>`;

        return `
            <div class="card-lift bg-white rounded-2xl border border-[#ebebeb] p-4 flex flex-col justify-between fade-up shadow-2xs" style="animation-delay:${idx * 0.06}s">
                <div>
                    <div class="relative w-full h-36 rounded-xl bg-[#e5e7eb] overflow-hidden mb-3.5">
                        ${k.gambar ? `<img src="/storage/${escapeHtml(k.gambar)}" alt="${escapeHtml(k.nama_kegiatan)}" class="w-full h-full object-cover">` : ''}
                        <span class="absolute top-3 left-3 bg-white text-[#ec3d56] text-[11px] font-bold px-3 py-0.5 rounded-full shadow-2xs">${tag}</span>
                        <div class="absolute top-3 right-3 bg-white rounded-xl w-11 py-1.5 text-center shadow-xs leading-tight">
                            <div class="text-sm font-extrabold text-[#0f0f3d]">${sched.day}</div>
                            <div class="text-[10px] font-medium text-[#6e7382]">${sched.month}</div>
                        </div>
                    </div>
                    <h3 class="font-extrabold text-[15px] text-[#0f0f3d] leading-snug">${escapeHtml(k.nama_kegiatan)}</h3>
                    <div class="mt-2 space-y-1 text-xs text-[#6e7382]">
                        <div class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-[#9ca3af] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                            <span class="truncate">${sched.full}</span>
                        </div>
                        <div class="flex items-center gap-1.5">
                            <svg class="w-3.5 h-3.5 text-[#9ca3af] shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 10c0 7-9 13-9 13s-9-6-9-13a9 9 0 0 1 18 0z"></path>
                                <circle cx="12" cy="10" r="3"></circle>
                            </svg>
                            <span class="truncate">${escapeHtml(k.lokasi)}</span>
                        </div>
                    </div>
                </div>
                <div class="border-t border-gray-100 pt-3 mt-4 flex items-center justify-between gap-2">
                    ${leftFooter}
                    ${ctaHtml}
                </div>
            </div>
        `;
    }

    function formatKegiatanSchedule(iso) {
        if (!iso) return { day: '-', month: '-', full: '-' };
        const dt = new Date(iso);
        if (isNaN(dt.getTime())) return { day: '-', month: '-', full: '-' };
        const day = dt.toLocaleDateString('id-ID', { day: 'numeric' });
        const month = dt.toLocaleDateString('id-ID', { month: 'short' });
        const weekday = dt.toLocaleDateString('id-ID', { weekday: 'long' });
        const hh = String(dt.getHours()).padStart(2, '0');
        const mm = String(dt.getMinutes()).padStart(2, '0');
        return {
            day,
            month,
            full: `${weekday}, ${day} ${month} • ${hh}.${mm} WIB`,
        };
    }

    window._berandaKegiatanCache = [];
    window._berandaPengumumanCache = [];

    function showBerandaKegiatanDetail(idx) {
        const k = window._berandaKegiatanCache[idx];
        if (!k) return;
        const sched = formatKegiatanSchedule(k.tanggal_mulai);
        const body = document.createElement('div');
        const meta = document.createElement('div');
        meta.className = 'text-xs font-semibold text-[#ec3d56]';
        meta.textContent = `${sched.full} • ${k.lokasi}`;
        const desc = document.createElement('p');
        desc.className = 'mt-2 whitespace-pre-line';
        desc.textContent = k.deskripsi || 'Tidak ada deskripsi tambahan.';
        body.appendChild(meta);
        body.appendChild(desc);
        openPortalModal(inferKegiatanTag(k), k.nama_kegiatan, body.innerHTML);
    }

    function showBerandaPengumumanDetail(idx) {
        const p = window._berandaPengumumanCache[idx];
        if (!p) return;
        const body = document.createElement('div');
        const meta = document.createElement('div');
        meta.className = 'text-xs font-semibold text-[#ec3d56]';
        meta.textContent = `Dipublikasikan ${formatTanggal(p.tanggal_publikasi)}`;
        const isi = document.createElement('p');
        isi.className = 'mt-2 whitespace-pre-line';
        isi.textContent = p.isi || '';
        body.appendChild(meta);
        body.appendChild(isi);
        openPortalModal('Pengumuman', p.judul, body.innerHTML);
    }

    async function loadBerandaFeed() {
        document.getElementById('beranda-kegiatan').innerHTML = [1, 2, 3].map(() => `
            <div class="bg-white rounded-2xl border border-[#ebebeb] p-4 space-y-3">
                <div class="skeleton h-36 w-full rounded-xl"></div>
                <div class="skeleton h-4 w-3/4 mt-2"></div>
                <div class="skeleton h-3 w-1/2"></div>
                <div class="skeleton h-3 w-2/3"></div>
            </div>
        `).join('');

        try {
            const [keg, peng, trans] = await Promise.all([
                apiFetch('/kegiatan'),
                apiFetch('/pengumuman'),
                apiFetch('/transparansi-keuangan'),
            ]);
            const kegList = keg.data?.data || [];
            const pengList = peng.data?.data || [];
            const transList = trans.data?.data || [];

            window._berandaKegiatanCache = kegList;
            window._berandaPengumumanCache = pengList;

            document.getElementById('beranda-kegiatan').innerHTML = kegList.length
                ? kegList.slice(0, 3).map((k, i) => renderKegiatanCardHtml(k, i, 'beranda')).join('')
                : '<p class="text-sm text-[#6e7382] col-span-3">Belum ada kegiatan mendatang.</p>';

            document.getElementById('beranda-pengumuman').innerHTML = pengList.length
                ? pengList.slice(0, 3).map((p, i) => `
                    <div onclick="showBerandaPengumumanDetail(${i})" class="py-3 first:pt-1 last:pb-0 flex items-center justify-between gap-3 hover:bg-gray-50/80 rounded-xl px-2 -mx-2 transition cursor-pointer">
                        <div class="flex items-center gap-3 min-w-0">
                            <div class="w-10 h-10 rounded-xl bg-[#fdecee] text-[#ec3d56] flex items-center justify-center shrink-0">
                                <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="m3 11 18-5v12L3 14v-3z"></path>
                                    <path d="M11.6 16.8a3 3 0 1 1-5.8-1.6"></path>
                                </svg>
                            </div>
                            <div class="min-w-0">
                                <div class="font-bold text-sm text-[#0f0f3d] truncate">${escapeHtml(p.judul)}</div>
                                <div class="text-xs text-[#6e7382] mt-0.5">Dipublikasikan ${formatTanggal(p.tanggal_publikasi)}</div>
                            </div>
                        </div>
                        ${i === 0 ? '<span class="shrink-0 bg-[#ec3d56] text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full">Baru</span>' : ''}
                    </div>
                `).join('')
                : '<p class="text-xs text-[#6e7382] py-2">Belum ada pengumuman.</p>';

            const chartEl = document.getElementById('beranda-transparansi-chart');
            const rangeEl = document.getElementById('beranda-transparansi-range');

            if (transList.length) {
                const recentSix = [...transList].slice(0, 6).reverse();
                const totalMasuk = recentSix.reduce((acc, item) => acc + Number(item.total_pemasukan || 0), 0);
                const totalKeluar = recentSix.reduce((acc, item) => acc + Number(item.total_pengeluaran || 0), 0);
                const totalSaldo = totalMasuk - totalKeluar;

                const firstDate = new Date(recentSix[0].periode_mulai || recentSix[0].periode_selesai);
                const lastDate = new Date(recentSix[recentSix.length - 1].periode_selesai || recentSix[recentSix.length - 1].periode_mulai);
                if (!isNaN(firstDate.getTime()) && !isNaN(lastDate.getTime())) {
                    const firstM = firstDate.toLocaleDateString('id-ID', { month: 'short' });
                    const lastM = lastDate.toLocaleDateString('id-ID', { month: 'short' });
                    const yr = lastDate.getFullYear();
                    rangeEl.textContent = recentSix.length > 1
                        ? `Ringkasan ${firstM} - ${lastM} ${yr}`
                        : `Ringkasan ${lastM} ${yr}`;
                }

                document.getElementById('beranda-transparansi').innerHTML = `
                    <div>
                        <div class="text-[11px] text-white/75">Pemasukan</div>
                        <div class="text-sm sm:text-lg font-extrabold text-[#22e04a] mt-0.5">${formatRupiah(totalMasuk)}</div>
                    </div>
                    <div>
                        <div class="text-[11px] text-white/75">Pengeluaran</div>
                        <div class="text-sm sm:text-lg font-extrabold text-[#ff2b2b] mt-0.5">${formatRupiah(totalKeluar)}</div>
                    </div>
                    <div>
                        <div class="text-[11px] text-white/75">Saldo</div>
                        <div class="text-sm sm:text-lg font-extrabold text-white mt-0.5">${formatRupiah(totalSaldo)}</div>
                    </div>
                `;

                const maxVal = Math.max(
                    1,
                    ...recentSix.map(item => Math.max(Number(item.total_pemasukan || 0), Number(item.total_pengeluaran || 0)))
                );

                chartEl.innerHTML = recentSix.map(item => {
                    const masuk = Number(item.total_pemasukan || 0);
                    const keluar = Number(item.total_pengeluaran || 0);
                    const masukH = masuk > 0 ? Math.max(10, Math.round((masuk / maxVal) * 68)) : 4;
                    const keluarH = keluar > 0 ? Math.max(8, Math.round((keluar / maxVal) * 68)) : 4;
                    const dt = new Date(item.periode_selesai || item.periode_mulai);
                    const label = isNaN(dt.getTime()) ? '-' : dt.toLocaleDateString('id-ID', { month: 'short' });

                    return `
                        <div class="flex-1 flex flex-col items-center justify-end h-full" title="${label}: Pemasukan ${formatRupiah(masuk)} | Pengeluaran ${formatRupiah(keluar)}">
                            <div class="flex items-end gap-1 h-[70px]">
                                <div class="w-3 sm:w-3.5 rounded-t-md bg-[#1de245] transition-all duration-500" style="height:${masukH}px"></div>
                                <div class="w-3 sm:w-3.5 rounded-t-md bg-[#ff2b2b] transition-all duration-500" style="height:${keluarH}px"></div>
                            </div>
                            <span class="text-[11px] text-white/75 font-medium mt-1.5">${label}</span>
                        </div>
                    `;
                }).join('');
            } else {
                chartEl.innerHTML = '<div class="w-full text-center text-xs text-white/60 self-center">Belum ada laporan keuangan yang dipublikasikan.</div>';
            }
        } catch {}
    }

    window._kegiatanCache = [];
    window._transCache = [];

    function showKegiatanDetail(idx) {
        const k = window._kegiatanCache[idx];
        if (!k) return;
        const body = document.createElement('div');
        const meta = document.createElement('div');
        meta.className = 'text-xs font-semibold text-[#ec3d56]';
        meta.textContent = `${formatTanggal(k.tanggal_mulai)} • ${k.lokasi}`;
        const desc = document.createElement('p');
        desc.className = 'mt-2 whitespace-pre-line';
        desc.textContent = k.deskripsi || 'Tidak ada deskripsi tambahan.';
        body.appendChild(meta);
        body.appendChild(desc);
        openPortalModal('Kegiatan Masjid', k.nama_kegiatan, body.innerHTML);
    }

    function showTransparansiDetail(idx) {
        const l = window._transCache[idx];
        if (!l) return;
        openPortalModal('Laporan Keuangan', `Periode ${formatTanggal(l.periode_mulai)} - ${formatTanggal(l.periode_selesai)}`, `
            <div class="space-y-2">
                <div class="flex justify-between p-3 rounded-xl bg-emerald-50"><span class="font-semibold">Total Pemasukan</span><span class="font-extrabold text-emerald-700">${formatRupiah(l.total_pemasukan)}</span></div>
                <div class="flex justify-between p-3 rounded-xl bg-rose-50"><span class="font-semibold">Total Pengeluaran</span><span class="font-extrabold text-rose-700">${formatRupiah(l.total_pengeluaran)}</span></div>
                <div class="flex justify-between p-3 rounded-xl bg-indigo-50"><span class="font-semibold">Saldo Akhir</span><span class="font-extrabold text-[#0f0f3d]">${formatRupiah(l.saldo_akhir)}</span></div>
            </div>
        `);
    }

    window._kegiatanRaw = [];
    window._kegiatanFilter = 'Semua';
    window._kegiatanSortAsc = true;

    function setKegiatanFilter(tag) {
        window._kegiatanFilter = tag;
        document.querySelectorAll('.keg-filter-btn').forEach(btn => {
            if (btn.dataset.filter === tag) {
                btn.className = 'keg-filter-btn px-4 py-1.5 rounded-full bg-white text-[#ec3d56] font-bold text-xs shadow-2xs transition';
            } else {
                btn.className = 'keg-filter-btn px-4 py-1.5 rounded-full bg-white/20 hover:bg-white/30 text-white font-semibold text-xs transition';
            }
        });
        renderKegiatanGrid();
    }

    function toggleKegiatanSort() {
        window._kegiatanSortAsc = !window._kegiatanSortAsc;
        const btn = document.getElementById('kegiatan-sort-btn');
        if (btn) btn.textContent = window._kegiatanSortAsc ? 'Urutkan: Terdekat' : 'Urutkan: Terjauh';
        renderKegiatanGrid();
    }

    function renderKegiatanGrid() {
        const filter = window._kegiatanFilter || 'Semua';
        let items = [...(window._kegiatanRaw || [])];
        if (filter !== 'Semua') {
            items = items.filter(k => inferKegiatanTag(k) === filter);
        }
        items.sort((a, b) => {
            const da = new Date(a.tanggal_mulai).getTime() || 0;
            const db = new Date(b.tanggal_mulai).getTime() || 0;
            return window._kegiatanSortAsc ? da - db : db - da;
        });

        window._kegiatanCache = items;
        const countEl = document.getElementById('kegiatan-count-label');
        if (countEl) countEl.textContent = `${items.length} kegiatan mendatang`;

        document.getElementById('list-kegiatan').innerHTML = items.length
            ? items.map((k, i) => renderKegiatanCardHtml(k, i, 'kegiatan')).join('')
            : '<p class="text-sm text-[#6e7382] col-span-3">Belum ada kegiatan pada kategori ini.</p>';
    }

    async function loadKegiatan() {
        const res = await apiFetch('/kegiatan');
        window._kegiatanRaw = res.data?.data || [];
        renderKegiatanGrid();
    }

    async function loadPengumuman() {
        const res = await apiFetch('/pengumuman');
        const list = res.data?.data || [];
        document.getElementById('list-pengumuman').innerHTML = list.length ? list.map((p, i) => `
            <div class="card-lift bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-2 fade-up shadow-2xs" style="animation-delay:${i*0.06}s">
                <div class="text-xs font-semibold text-[#ec3d56]">${formatTanggal(p.tanggal_publikasi)}</div>
                <h3 class="text-lg font-bold text-[#0f0f3d]">${p.judul}</h3>
                <p class="text-sm text-gray-600 whitespace-pre-line leading-relaxed">${p.isi}</p>
            </div>
        `).join('') : '<p class="text-[#6e7382]">Belum ada pengumuman.</p>';
    }

    function formatShortRupiah(num) {
        const val = Number(num || 0);
        if (val >= 1000000) {
            return `Rp ${(val / 1000000).toFixed(2).replace('.', ',').replace(/,00$/, '')} jt`;
        }
        if (val >= 1000) {
            return `Rp ${Math.round(val / 1000)} rb`;
        }
        return formatRupiah(val);
    }

    function formatPeriodeBulan(l) {
        const start = new Date(l.periode_mulai);
        const end = new Date(l.periode_selesai);
        if (!isNaN(start.getTime()) && !isNaN(end.getTime())) {
            if (start.getMonth() === end.getMonth() && start.getFullYear() === end.getFullYear()) {
                return end.toLocaleDateString('id-ID', { month: 'long', year: 'numeric' });
            }
        }
        return `${formatTanggal(l.periode_mulai)} - ${formatTanggal(l.periode_selesai)}`;
    }

    function buildSmoothPath(pts) {
        if (!pts.length) return '';
        if (pts.length === 1) return `M ${pts[0].x} ${pts[0].y}`;
        let d = `M ${pts[0].x.toFixed(1)} ${pts[0].y.toFixed(1)}`;
        for (let i = 0; i < pts.length - 1; i++) {
            const p0 = pts[i];
            const p1 = pts[i + 1];
            const cx = (p0.x + p1.x) / 2;
            d += ` C ${cx.toFixed(1)} ${p0.y.toFixed(1)}, ${cx.toFixed(1)} ${p1.y.toFixed(1)}, ${p1.x.toFixed(1)} ${p1.y.toFixed(1)}`;
        }
        return d;
    }

    function renderArusKasChart(chronologicalList) {
        const container = document.getElementById('trans-arus-chart');
        if (!chronologicalList.length) {
            container.innerHTML = '<p class="text-xs text-[#6e7382]">Belum ada data arus kas yang dipublikasikan.</p>';
            return;
        }

        const items = chronologicalList.slice(-6);
        const firstDt = new Date(items[0].periode_selesai || items[0].periode_mulai);
        const lastDt = new Date(items[items.length - 1].periode_selesai || items[items.length - 1].periode_mulai);
        if (!isNaN(firstDt.getTime()) && !isNaN(lastDt.getTime())) {
            const fM = firstDt.toLocaleDateString('id-ID', { month: 'short' });
            const lM = lastDt.toLocaleDateString('id-ID', { month: 'short' });
            document.getElementById('trans-arus-title').textContent = items.length > 1
                ? `Arus Kas ${fM} - ${lM} ${lastDt.getFullYear()}`
                : `Arus Kas ${lM} ${lastDt.getFullYear()}`;
        }

        const W = 540;
        const H = 205;
        const padL = 46;
        const padR = 26;
        const padT = 30;
        const padB = 30;
        const plotW = W - padL - padR;
        const plotH = H - padT - padB;

        const maxVal = Math.max(
            1000000,
            ...items.map(i => Math.max(Number(i.total_pemasukan || 0), Number(i.total_pengeluaran || 0)))
        );
        const yMax = Math.ceil(maxVal / 1000000) * 1000000;
        const steps = 4;

        let gridSvg = '';
        for (let s = 0; s <= steps; s++) {
            const val = (yMax / steps) * s;
            const y = padT + plotH - (plotH * (s / steps));
            const label = val === 0 ? 'Rp 0' : (val >= 1000000 ? `${(val / 1000000).toFixed(val % 1000000 === 0 ? 0 : 1)} jt` : `${Math.round(val / 1000)} rb`);
            gridSvg += `<line x1="${padL}" y1="${y}" x2="${W - padR}" y2="${y}" stroke="#f1f2f6" stroke-width="1" stroke-dasharray="3 3" />`;
            gridSvg += `<text x="${padL - 8}" y="${y + 3}" text-anchor="end" fill="#9ca3af" font-size="10" font-weight="500">${label}</text>`;
        }

        const xStep = items.length > 1 ? plotW / (items.length - 1) : 0;
        const masukPts = [];
        const keluarPts = [];
        let xLabelsSvg = '';

        items.forEach((item, idx) => {
            const x = items.length > 1 ? padL + idx * xStep : padL + plotW / 2;
            const mVal = Number(item.total_pemasukan || 0);
            const kVal = Number(item.total_pengeluaran || 0);
            const yM = padT + plotH - ((mVal / yMax) * plotH);
            const yK = padT + plotH - ((kVal / yMax) * plotH);
            masukPts.push({ x, y: yM, val: mVal });
            keluarPts.push({ x, y: yK, val: kVal });

            const dt = new Date(item.periode_selesai || item.periode_mulai);
            const mLabel = isNaN(dt.getTime()) ? '-' : dt.toLocaleDateString('id-ID', { month: 'short' });
            xLabelsSvg += `<text x="${x}" y="${H - 8}" text-anchor="middle" fill="#6e7382" font-size="10.5" font-weight="600">${mLabel}</text>`;
        });

        const pathM = buildSmoothPath(masukPts);
        const pathK = buildSmoothPath(keluarPts);

        const dotsM = masukPts.map(p => `<circle cx="${p.x}" cy="${p.y}" r="4.5" fill="#ffffff" stroke="#1de245" stroke-width="2.5" />`).join('');
        const dotsK = keluarPts.map(p => `<circle cx="${p.x}" cy="${p.y}" r="4.5" fill="#ffffff" stroke="#ff2b2b" stroke-width="2.5" />`).join('');

        const lastM = masukPts[masukPts.length - 1];
        const tipText = formatShortRupiah(lastM.val);
        const tipW = Math.max(66, tipText.length * 6.5 + 14);
        const tipX = Math.min(W - padR - tipW / 2, Math.max(padL + tipW / 2, lastM.x));
        const tipY = Math.max(12, lastM.y - 24);
        const tooltipSvg = `
            <g>
                <rect x="${tipX - tipW / 2}" y="${tipY - 9}" width="${tipW}" height="18" rx="9" fill="#4b4899" />
                <text x="${tipX}" y="${tipY + 3.5}" text-anchor="middle" fill="#ffffff" font-size="9.5" font-weight="700">${tipText}</text>
            </g>
        `;

        container.innerHTML = `
            <svg viewBox="0 0 ${W} ${H}" class="w-full h-auto overflow-visible">
                ${gridSvg}
                ${xLabelsSvg}
                <path d="${pathM}" fill="none" stroke="#1de245" stroke-width="2.5" stroke-linecap="round" />
                <path d="${pathK}" fill="none" stroke="#ff2b2b" stroke-width="2.5" stroke-linecap="round" />
                ${dotsM}
                ${dotsK}
                ${tooltipSvg}
            </svg>
        `;
    }

    function renderAlokasiDonut(alokasi) {
        const svg = document.getElementById('trans-donut-svg');
        const legend = document.getElementById('trans-alokasi-legend');
        const totalEl = document.getElementById('trans-donut-total');

        const palette = ['#ff2020', '#fec227', '#4b4899', '#1de245', '#ec3d56', '#06b6d4'];
        const list = (alokasi || []).filter(a => Number(a.total) > 0);
        const grandTotal = list.reduce((acc, a) => acc + Number(a.total), 0);

        totalEl.textContent = formatShortRupiah(grandTotal);

        if (!list.length || grandTotal <= 0) {
            svg.innerHTML = `<circle cx="60" cy="60" r="44" fill="none" stroke="#e5e7eb" stroke-width="14" />`;
            legend.innerHTML = '<p class="text-xs text-[#6e7382]">Belum ada data pengeluaran per kategori.</p>';
            return;
        }

        const r = 44;
        const circumference = 2 * Math.PI * r;
        let offset = 0;

        svg.innerHTML = list.map((item, idx) => {
            const pct = Number(item.total) / grandTotal;
            const dash = Math.max(0, pct * circumference - 2);
            const color = palette[idx % palette.length];
            const seg = `<circle cx="60" cy="60" r="${r}" fill="none" stroke="${color}" stroke-width="14" stroke-dasharray="${dash.toFixed(2)} ${circumference.toFixed(2)}" stroke-dashoffset="${(-offset).toFixed(2)}" />`;
            offset += pct * circumference;
            return seg;
        }).join('');

        legend.innerHTML = list.map((item, idx) => {
            const pct = Math.round((Number(item.total) / grandTotal) * 100);
            const color = palette[idx % palette.length];
            return `
                <div class="flex items-center justify-between gap-2">
                    <div class="flex items-center gap-2 min-w-0">
                        <span class="w-3 h-1.5 rounded-full shrink-0" style="background-color:${color}"></span>
                        <span class="font-medium text-[#4a4a7a] truncate">${escapeHtml(item.nama_kategori)}</span>
                    </div>
                    <span class="font-extrabold text-[#0f0f3d] shrink-0">${pct}%</span>
                </div>
            `;
        }).join('');
    }

    function downloadAllTransparansiCsv() {
        const list = window._transCache || [];
        if (!list.length) {
            showToast('Belum ada laporan keuangan untuk diunduh.', 'warning');
            return;
        }
        const headers = ['Periode Mulai', 'Periode Selesai', 'Total Pemasukan', 'Total Pengeluaran', 'Saldo Akhir'];
        const rows = list.map(l => [
            l.periode_mulai,
            l.periode_selesai,
            l.total_pemasukan,
            l.total_pengeluaran,
            l.saldo_akhir,
        ]);
        const csv = [headers, ...rows].map(r => r.join(',')).join('\n');
        const blob = new Blob([csv], { type: 'text/csv;charset=utf-8;' });
        const url = URL.createObjectURL(blob);
        const a = document.createElement('a');
        a.href = url;
        a.download = `laporan-keuangan-masjid.csv`;
        a.click();
        URL.revokeObjectURL(url);
    }

    function printTransparansiPdf(idx) {
        const l = window._transCache[idx];
        if (!l) return;
        const masjidName = document.getElementById('nav-masjid-name')?.textContent || 'IMPACT Masjid';
        const win = window.open('', '_blank', 'width=800,height=600');
        if (!win) {
            showToast('Izinkan pop-up browser untuk mengunduh PDF laporan.', 'warning');
            return;
        }
        win.document.write(`
            <!DOCTYPE html>
            <html lang="id">
            <head>
                <title>Laporan Keuangan — ${escapeHtml(formatPeriodeBulan(l))}</title>
                <style>
                    body { font-family: Arial, sans-serif; padding: 32px; color: #0f0f3d; }
                    h1 { margin: 0 0 4px; font-size: 20px; }
                    p { margin: 0 0 20px; color: #6e7382; font-size: 13px; }
                    table { width: 100%; border-collapse: collapse; margin-top: 12px; }
                    th, td { padding: 12px; border: 1px solid #e5e7eb; text-align: left; font-size: 14px; }
                    th { background: #f4f5fb; }
                </style>
            </head>
            <body>
                <h1>${escapeHtml(masjidName)}</h1>
                <p>Laporan Keuangan Periode ${escapeHtml(formatPeriodeBulan(l))} (${formatTanggal(l.periode_mulai)} - ${formatTanggal(l.periode_selesai)})</p>
                <table>
                    <tr><th>Total Pemasukan</th><td>${formatRupiah(l.total_pemasukan)}</td></tr>
                    <tr><th>Total Pengeluaran</th><td>${formatRupiah(l.total_pengeluaran)}</td></tr>
                    <tr><th>Saldo Akhir</th><td><strong>${formatRupiah(l.saldo_akhir)}</strong></td></tr>
                </table>
                <script>window.onload = () => { window.print(); };<\/script>
            </body>
            </html>
        `);
        win.document.close();
    }

    async function loadTransparansi() {
        const res = await apiFetch('/transparansi-keuangan');
        const list = res.data?.data || [];
        const alokasi = res.data?.alokasi_pengeluaran || [];
        window._transCache = list;

        const chronological = [...list].reverse();
        const totalMasuk = list.reduce((acc, l) => acc + Number(l.total_pemasukan || 0), 0);
        const totalKeluar = list.reduce((acc, l) => acc + Number(l.total_pengeluaran || 0), 0);
        const totalSaldo = totalMasuk - totalKeluar;

        document.getElementById('trans-sum-masuk').textContent = formatRupiah(totalMasuk);
        document.getElementById('trans-sum-keluar').textContent = formatRupiah(totalKeluar);
        document.getElementById('trans-sum-saldo').textContent = formatRupiah(totalSaldo);

        if (list.length) {
            const latestYr = new Date(list[0].periode_selesai || list[0].periode_mulai).getFullYear();
            if (!isNaN(latestYr)) {
                document.getElementById('trans-year-pill').textContent = `Tahun ${latestYr}`;
            }
        }

        const pctMasukEl = document.getElementById('trans-pct-masuk');
        const pctKeluarEl = document.getElementById('trans-pct-keluar');
        if (list.length >= 2) {
            const currM = Number(list[0].total_pemasukan || 0);
            const prevM = Number(list[1].total_pemasukan || 0);
            if (prevM > 0) {
                const diffM = Math.round(((currM - prevM) / prevM) * 100);
                pctMasukEl.textContent = `${diffM >= 0 ? '+' : ''}${diffM}%`;
                pctMasukEl.classList.remove('hidden');
            }
            const currK = Number(list[0].total_pengeluaran || 0);
            const prevK = Number(list[1].total_pengeluaran || 0);
            if (prevK > 0) {
                const diffK = Math.round(((currK - prevK) / prevK) * 100);
                pctKeluarEl.textContent = `${diffK >= 0 ? '+' : ''}${diffK}%`;
                pctKeluarEl.classList.remove('hidden');
            }
        } else {
            pctMasukEl.classList.add('hidden');
            pctKeluarEl.classList.add('hidden');
        }

        renderArusKasChart(chronological);
        renderAlokasiDonut(alokasi);

        document.getElementById('list-transparansi').innerHTML = list.length ? list.map((l, i) => `
            <tr class="hover:bg-gray-50/70 transition">
                <td class="py-3.5 pl-4 pr-3">
                    <div class="flex items-center gap-3">
                        <span class="w-8 h-8 rounded-lg bg-[#fdecee] text-[#ec3d56] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                                <line x1="16" y1="2" x2="16" y2="6"></line>
                                <line x1="8" y1="2" x2="8" y2="6"></line>
                                <line x1="3" y1="10" x2="21" y2="10"></line>
                            </svg>
                        </span>
                        <span class="font-bold text-[#0f0f3d]">${escapeHtml(formatPeriodeBulan(l))}</span>
                    </div>
                </td>
                <td class="py-3.5 px-3 text-[#16a34a] font-bold">${formatRupiah(l.total_pemasukan)}</td>
                <td class="py-3.5 px-3 text-[#ef4444] font-bold">${formatRupiah(l.total_pengeluaran)}</td>
                <td class="py-3.5 px-3 font-extrabold text-[#0f0f3d]">${formatRupiah(l.saldo_akhir)}</td>
                <td class="py-3.5 pl-3 pr-4">
                    <div class="flex items-center gap-2">
                        <button type="button" onclick="showTransparansiDetail(${i})"
                            class="btn-press inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg bg-[#fdecee] hover:bg-[#fbd5da] text-[#ec3d56] text-xs font-bold transition">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z"></path>
                                <polyline points="14 2 14 8 20 8"></polyline>
                            </svg>
                            <span>Lihat</span>
                        </button>
                        <button type="button" onclick="printTransparansiPdf(${i})"
                            class="btn-press inline-flex items-center gap-1.5 px-3 py-1.5 rounded-lg border border-gray-200 hover:bg-gray-50 text-[#0f0f3d] text-xs font-bold transition">
                            <svg class="w-3.5 h-3.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"></path>
                                <polyline points="7 10 12 15 17 10"></polyline>
                                <line x1="12" y1="15" x2="12" y2="3"></line>
                            </svg>
                            <span>Unduh PDF</span>
                        </button>
                    </div>
                </td>
            </tr>
        `).join('') : '<tr><td colspan="5" class="py-6 text-center text-[#6e7382]">Belum ada laporan keuangan yang dipublikasikan.</td></tr>';
    }

    function generateQrSvg(seed) {
        let hash = 0;
        for (let i = 0; i < seed.length; i++) {
            hash = ((hash << 5) - hash + seed.charCodeAt(i)) | 0;
        }
        const cells = 15;
        let rects = '';
        for (let r = 0; r < cells; r++) {
            for (let c = 0; c < cells; c++) {
                const inTopLeft = r < 4 && c < 4;
                const inTopRight = r < 4 && c >= cells - 4;
                const inBotLeft = r >= cells - 4 && c < 4;
                let fill = false;
                if (inTopLeft || inTopRight || inBotLeft) {
                    const lr = r >= cells - 4 ? r - (cells - 4) : r;
                    const lc = c >= cells - 4 ? c - (cells - 4) : c;
                    fill = lr === 0 || lr === 3 || lc === 0 || lc === 3 || (lr === 1 && lc === 1) || (lr === 2 && lc === 2) || (lr === 1 && lc === 2) || (lr === 2 && lc === 1);
                } else {
                    const bit = Math.abs((hash * (r + 3) * (c + 7) + r * 31 + c * 17)) % 3;
                    fill = bit === 0;
                }
                if (fill) {
                    rects += `<rect x="${c * 10 + 10}" y="${r * 10 + 10}" width="8.5" height="8.5" rx="1.5" fill="#0f0f3d"/>`;
                }
            }
        }
        return `<svg viewBox="0 0 170 170" class="w-40 h-40 mx-auto rounded-xl bg-white p-2 border border-gray-200 shadow-2xs">${rects}</svg>`;
    }

    async function loadInfaqSection() {
        const user = getAuthUser();
        document.getElementById('infaq-guest-notice').classList.toggle('hidden', !!user);
        document.getElementById('infaq-auth-area').classList.toggle('hidden', !user);
        if (!user) return;

        updateInfaqButtonState();

        const [riwayatRes, transRes] = await Promise.all([
            apiFetch('/infaq/riwayat'),
            apiFetch('/transparansi-keuangan').catch(() => ({ data: {} })),
        ]);
        const list = riwayatRes.data?.data || [];
        document.getElementById('list-riwayat-infaq').innerHTML = list.length ? list.map(i => `
            <div class="p-3.5 rounded-2xl bg-[#f6f7fa] flex justify-between items-center gap-3">
                <div class="min-w-0">
                    <div class="font-bold text-[#0f0f3d]">${formatRupiah(i.jumlah)}</div>
                    <div class="text-xs text-[#6e7382] truncate">${escapeHtml(i.kode_pembayaran)} • ${escapeHtml(i.metode_pembayaran.toUpperCase())}</div>
                </div>
                <div class="flex items-center gap-2 shrink-0">
                    ${i.status === 'pending'
                        ? `<button type="button" onclick="konfirmasiInfaq(${i.id})" class="px-2.5 py-1 rounded-lg bg-[#ec3d56] text-white text-[11px] font-bold hover:bg-[#d82e46] transition">Konfirmasi</button>`
                        : ''
                    }
                    <span class="text-xs font-bold px-2.5 py-1 rounded-full capitalize ${i.status === 'berhasil' ? 'bg-emerald-100 text-emerald-700' : (i.status === 'pending' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700')}">
                        ${escapeHtml(i.status)}
                    </span>
                </div>
            </div>
        `).join('') : '<p class="text-xs text-[#6e7382]">Belum ada riwayat infaq.</p>';

        const alokasi = transRes.data?.alokasi_pengeluaran || [];
        const penListEl = document.getElementById('infaq-penyaluran-list');
        if (penListEl) {
            const colors = ['#ff2020', '#fec227', '#4b4899', '#1de245'];
            const totalAlokasi = alokasi.reduce((a, b) => a + Number(b.total || 0), 0);
            penListEl.innerHTML = alokasi.length && totalAlokasi > 0
                ? alokasi.slice(0, 4).map((item, idx) => {
                    const pct = Math.round((Number(item.total) / totalAlokasi) * 100);
                    return `
                        <div class="space-y-1.5">
                            <div class="flex items-center justify-between">
                                <span class="font-semibold text-[#0f0f3d] truncate">${escapeHtml(item.nama_kategori)}</span>
                                <span class="font-extrabold text-[#0f0f3d] shrink-0">${pct}%</span>
                            </div>
                            <div class="h-1.5 w-full rounded-full bg-gray-100 overflow-hidden">
                                <div class="h-full rounded-full" style="width:${pct}%; background-color:${colors[idx % colors.length]}"></div>
                            </div>
                        </div>
                    `;
                }).join('')
                : '<p class="text-xs text-[#6e7382]">Distribusi penyaluran akan tampil setelah ada laporan pengeluaran.</p>';
        }
    }

    async function submitInfaq() {
        const user = getAuthUser();
        if (!user) { showToast('Silakan masuk terlebih dahulu.', 'error'); return; }
        const jumlah = Number(document.getElementById('infaq-jumlah').value);
        if (!jumlah || jumlah < 1000) { showToast('Nominal minimal Rp 1.000', 'error'); return; }
        const metodeEl = document.querySelector('input[name="infaq-metode"]:checked');
        const metode = metodeEl ? metodeEl.value : 'qris';

        try {
            const res = await apiFetch('/infaq', {
                method: 'POST',
                body: JSON.stringify({ jumlah, metode_pembayaran: metode })
            });
            const infaq = res.data.infaq;
            const instWrap = res.data.instruksi_pembayaran || {};
            const inst = instWrap.instruksi || {};
            const box = document.getElementById('infaq-instruction-box');
            const badge = document.getElementById('infaq-inst-badge');
            const detail = document.getElementById('infaq-instruction-detail');

            badge.className = 'inline-block px-3 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold';
            badge.textContent = 'Menunggu Pembayaran';

            let methodHtml = '';
            if (inst.tipe === 'QRIS') {
                methodHtml = `
                    <div class="p-4 rounded-xl bg-[#f8f9fc] border border-gray-100 text-center space-y-2.5">
                        ${generateQrSvg(inst.qr_string || infaq.kode_pembayaran)}
                        <div class="text-[11px] font-mono text-[#4a4a7a] break-all">${escapeHtml(inst.qr_string || '')}</div>
                        <p class="text-xs text-[#6e7382]">${escapeHtml(inst.pesan || 'Scan QR Code menggunakan aplikasi e-wallet atau mobile banking Anda.')}</p>
                    </div>
                `;
            } else if (inst.tipe === 'VIRTUAL_ACCOUNT') {
                methodHtml = `
                    <div class="p-4 rounded-xl bg-[#f8f9fc] border border-gray-100 space-y-2">
                        <div class="text-xs text-[#6e7382]">Nomor Virtual Account</div>
                        <div class="text-lg font-mono font-extrabold text-[#0f0f3d] tracking-wider">${escapeHtml(inst.nomor_va || '-')}</div>
                        <p class="text-xs text-[#6e7382]">${escapeHtml(inst.pesan || 'Transfer sesuai nominal ke nomor Virtual Account sebelum kedaluwarsa.')}</p>
                    </div>
                `;
            } else {
                methodHtml = `
                    <div class="p-4 rounded-xl bg-[#f8f9fc] border border-gray-100 space-y-2">
                        <div class="text-xs font-bold text-[#0f0f3d]">Pembayaran E-Wallet</div>
                        <p class="text-xs text-[#6e7382]">${escapeHtml(inst.pesan || 'Selesaikan pembayaran melalui aplikasi e-wallet pilihan Anda.')}</p>
                    </div>
                `;
            }

            detail.innerHTML = `
                ${methodHtml}
                <div class="grid grid-cols-2 gap-2 p-3 rounded-xl bg-gray-50 text-xs">
                    <div><span class="text-[#6e7382] block">Kode Pembayaran</span><b class="text-[#0f0f3d]">${escapeHtml(infaq.kode_pembayaran)}</b></div>
                    <div><span class="text-[#6e7382] block">Total Bayar</span><b class="text-[#ec3d56]">${formatRupiah(infaq.jumlah)}</b></div>
                </div>
                <button type="button" onclick="konfirmasiInfaq(${infaq.id})"
                    class="btn-press w-full py-3 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs sm:text-sm transition shadow-xs">
                    Saya Sudah Membayar (Konfirmasi)
                </button>
            `;
            box.classList.remove('hidden');
            box.scrollIntoView({ behavior: 'smooth', block: 'nearest' });
            showToast('Instruksi pembayaran dibuat. Silakan selesaikan pembayaran.', 'warning');
            loadInfaqSection();
        } catch (err) {
            showToast(err.message, 'error');
        }
    }

    async function konfirmasiInfaq(id) {
        try {
            const res = await apiFetch(`/infaq/${id}/konfirmasi`, { method: 'POST' });
            const infaq = res.data.infaq;
            const box = document.getElementById('infaq-instruction-box');
            const badge = document.getElementById('infaq-inst-badge');
            const detail = document.getElementById('infaq-instruction-detail');
            if (box && badge && detail) {
                badge.className = 'inline-block px-3 py-0.5 rounded-full bg-emerald-100 text-emerald-800 text-[11px] font-bold';
                badge.textContent = 'Pembayaran Berhasil';
                detail.innerHTML = `
                    <div class="p-4 rounded-xl bg-emerald-50 border border-emerald-200 space-y-1.5 text-xs text-emerald-900">
                        <div class="font-bold text-sm">Alhamdulillah, infaq Anda berhasil dicatat!</div>
                        <div>Kode Infaq: <b>${escapeHtml(infaq.kode_pembayaran)}</b></div>
                        <div>Nominal: <b>${formatRupiah(infaq.jumlah)}</b></div>
                        <div>Metode: <b>${escapeHtml(infaq.metode_pembayaran.toUpperCase())}</b></div>
                    </div>
                `;
                box.classList.remove('hidden');
            }
            document.getElementById('infaq-jumlah').value = '0';
            updateInfaqButtonState();
            showToast('Alhamdulillah, pembayaran infaq Anda berhasil dikonfirmasi!');
            loadInfaqSection();
        } catch (err) {
            showToast(err.message, 'error');
        }
    }

    window._pinjamInvCache = [];
    window._pinjamQuantities = {};

    function updatePinjamSelectedSummary() {
        const selected = (window._pinjamInvCache || [])
            .map(b => ({ nama: b.nama_barang, qty: Number(window._pinjamQuantities[b.id] || 0) }))
            .filter(it => it.qty > 0);
        const summaryEl = document.getElementById('pinjam-selected-summary');
        if (!summaryEl) return;
        summaryEl.textContent = selected.length
            ? selected.map(s => `${s.nama} × ${s.qty}`).join(', ')
            : 'Belum ada barang dipilih';
    }

    function changePinjamQty(invId, delta) {
        const item = (window._pinjamInvCache || []).find(b => b.id === invId);
        if (!item) return;
        const maxQty = Number(item.jumlah_tersedia || 0);
        const curr = Number(window._pinjamQuantities[invId] || 0);
        const next = Math.max(0, Math.min(maxQty, curr + delta));
        window._pinjamQuantities[invId] = next;

        const valEl = document.getElementById(`pinjam-qty-val-${invId}`);
        const rowEl = document.getElementById(`pinjam-row-${invId}`);
        if (valEl) valEl.textContent = next;
        if (rowEl) {
            rowEl.className = next > 0 ? 'bg-[#fdecee]/60 transition' : 'hover:bg-gray-50/70 transition';
        }
        updatePinjamSelectedSummary();
    }

    async function loadPeminjamanSection() {
        const user = getAuthUser();
        document.getElementById('pinjam-guest-notice').classList.toggle('hidden', !!user);
        document.getElementById('pinjam-auth-area').classList.toggle('hidden', !user);
        if (!user) return;

        const [invRes, pinjamRes] = await Promise.all([
            apiFetch('/inventaris?dapat_dipinjam=1'),
            apiFetch('/peminjaman')
        ]);
        const invList = invRes.data?.data?.data || invRes.data?.data || [];
        window._pinjamInvCache = invList;
        window._pinjamQuantities = {};

        document.getElementById('pinjam-barang-table').innerHTML = invList.length ? invList.map(b => {
            const total = Math.max(1, Number(b.jumlah_total || b.jumlah_tersedia || 1));
            const avail = Number(b.jumlah_tersedia || 0);
            const pct = Math.min(100, Math.round((avail / total) * 100));
            const isBad = /rusak|perlu|kurang/i.test(b.kondisi || '');
            const condClass = isBad ? 'bg-rose-50 text-[#ec3d56]' : 'bg-emerald-50 text-emerald-700';

            return `
                <tr id="pinjam-row-${b.id}" class="hover:bg-gray-50/70 transition">
                    <td class="py-3.5 pl-4 pr-3">
                        <div class="flex items-center gap-3">
                            <span class="w-8 h-8 rounded-lg bg-[#f3f4f6] text-[#4a4a7a] flex items-center justify-center shrink-0">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                    <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                                </svg>
                            </span>
                            <span class="font-bold text-[#0f0f3d]">${escapeHtml(b.nama_barang)}</span>
                        </div>
                    </td>
                    <td class="py-3.5 px-3">
                        <span class="inline-block px-2.5 py-0.5 rounded-full text-[11px] font-bold ${condClass}">${escapeHtml(b.kondisi)}</span>
                    </td>
                    <td class="py-3.5 px-3">
                        <div class="text-xs font-bold text-[#0f0f3d]">${avail} unit</div>
                        <div class="mt-1 h-1.5 w-20 rounded-full bg-gray-100 overflow-hidden">
                            <div class="h-full rounded-full bg-[#ec3d56]" style="width:${pct}%"></div>
                        </div>
                    </td>
                    <td class="py-3.5 pl-3 pr-4">
                        <div class="flex items-center justify-end gap-2">
                            <button type="button" onclick="changePinjamQty(${b.id}, -1)"
                                class="w-7 h-7 rounded-full border border-gray-200 bg-white hover:bg-gray-50 text-[#0f0f3d] font-bold text-sm flex items-center justify-center transition">−</button>
                            <span id="pinjam-qty-val-${b.id}" class="w-6 text-center font-extrabold text-sm text-[#0f0f3d]">0</span>
                            <button type="button" onclick="changePinjamQty(${b.id}, 1)"
                                class="w-7 h-7 rounded-full bg-[#ec3d56] hover:bg-[#d82e46] text-white font-bold text-sm flex items-center justify-center shadow-2xs transition">+</button>
                        </div>
                    </td>
                </tr>
            `;
        }).join('') : '<tr><td colspan="4" class="py-6 text-center text-[#6e7382]">Tidak ada barang yang dapat dipinjam.</td></tr>';

        updatePinjamSelectedSummary();

        const statusStyles = {
            menunggu: 'bg-amber-50 text-amber-700',
            disetujui: 'bg-blue-50 text-blue-700',
            dipinjam: 'bg-indigo-50 text-[#4e4b9f]',
            dikembalikan: 'bg-emerald-50 text-emerald-700',
            ditolak: 'bg-rose-50 text-[#ec3d56]',
        };

        const list = pinjamRes.data?.data || [];
        document.getElementById('list-peminjaman-saya').innerHTML = list.length ? list.map(p => {
            const stClass = statusStyles[p.status] || 'bg-gray-100 text-gray-700';
            const itemsText = (p.detail_peminjaman || []).map(d => `${escapeHtml(d.inventaris?.nama_barang || '-')} × ${d.jumlah}`).join(', ');
            return `
                <div class="p-3.5 rounded-2xl border border-gray-100 bg-[#f9fafc] flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3 min-w-0">
                        <span class="w-9 h-9 rounded-xl bg-white border border-gray-100 text-[#4a4a7a] flex items-center justify-center shrink-0">
                            <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                            </svg>
                        </span>
                        <div class="min-w-0">
                            <div class="font-bold text-sm text-[#0f0f3d] truncate">${itemsText || 'Pengajuan Peminjaman'}</div>
                            <div class="text-xs text-[#6e7382]">${formatTanggal(p.tanggal_pinjam)} — ${formatTanggal(p.tanggal_rencana_kembali)}</div>
                        </div>
                    </div>
                    <span class="shrink-0 text-xs font-bold px-3 py-1 rounded-full capitalize ${stClass}">${escapeHtml(p.status)}</span>
                </div>
            `;
        }).join('') : '<p class="text-xs text-[#6e7382]">Belum ada pengajuan peminjaman.</p>';
    }

    document.getElementById('form-peminjaman').addEventListener('submit', async (e) => {
        e.preventDefault();
        const items = Object.entries(window._pinjamQuantities || {})
            .map(([id, qty]) => ({ inventaris_id: Number(id), jumlah: Number(qty || 0) }))
            .filter(it => it.jumlah > 0);

        if (!items.length) {
            showToast('Pilih minimal 1 barang dengan jumlah > 0 pada daftar barang.', 'error');
            return;
        }

        try {
            await apiFetch('/peminjaman', {
                method: 'POST',
                body: JSON.stringify({
                    tanggal_pinjam: document.getElementById('pinjam-tgl-mulai').value,
                    tanggal_rencana_kembali: document.getElementById('pinjam-tgl-kembali').value,
                    keterangan: document.getElementById('pinjam-keterangan').value,
                    items,
                })
            });
            showToast('Pengajuan peminjaman berhasil dikirim!');
            e.target.reset();
            loadPeminjamanSection();
        } catch (err) {
            showToast(err.message, 'error');
        }
    });

    async function loadProfil() {
        try {
            const res = await apiFetch('/profile');
            document.getElementById('prof-name').value = res.data.name || '';
            document.getElementById('prof-telp').value = res.data.no_telepon || '';
            document.getElementById('prof-alamat').value = res.data.alamat || '';
            const av = document.getElementById('prof-avatar-big');
            if (av) av.textContent = (res.data.name || 'J').charAt(0).toUpperCase();
            const em = document.getElementById('prof-email-label');
            if (em) em.textContent = res.data.email || 'Kelola data akun jamaah Anda.';
        } catch {}
    }

    document.getElementById('form-profil').addEventListener('submit', async (e) => {
        e.preventDefault();
        try {
            const res = await apiFetch('/profile', {
                method: 'PUT',
                body: JSON.stringify({
                    name: document.getElementById('prof-name').value,
                    no_telepon: document.getElementById('prof-telp').value,
                    alamat: document.getElementById('prof-alamat').value,
                })
            });
            localStorage.setItem('impact_user', JSON.stringify(res.data));
            renderAuthNavbar();
            showToast('Profil berhasil diperbarui.');
        } catch (err) {
            showToast(err.message, 'error');
        }
    });

    // Init
    renderAuthNavbar();
    loadJadwalSalat();
    loadBerandaFeed();
    setInterval(() => {
        if (window._jadwalCache) renderJadwalSalatUI(window._jadwalCache);
    }, 30000);
</script>
@endpush

