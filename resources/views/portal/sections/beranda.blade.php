        <!-- ==================== SECTION: BERANDA (PERSIS FIGMA) ==================== -->
        <section id="sec-beranda" class="portal-section active-section space-y-6 xl:space-y-7">
            <!-- Hero Card Merah Coral Jadwal Salat Hari Ini -->
            <div class="relative overflow-hidden rounded-3xl p-5 sm:p-6 xl:p-8 text-white shadow-md pattern-islami-light" style="background-color: #ec3d56; background-image: linear-gradient(135deg, rgba(238,63,88,0.94) 0%, rgba(230,52,77,0.96) 100%), url(&quot;data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 64 64' fill='none'%3E%3Cg stroke='%23ffffff' stroke-opacity='0.08' stroke-width='1'%3E%3Crect x='18' y='18' width='28' height='28' rx='2'/%3E%3Crect x='18' y='18' width='28' height='28' rx='2' transform='rotate(45 32 32)'/%3E%3Ccircle cx='32' cy='32' r='6'/%3E%3C/g%3E%3C/svg%3E&quot;);">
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
                <div class="lg:col-span-6 glass rounded-3xl p-5 sm:p-6 flex flex-col">
                    <div class="flex items-center justify-between mb-3">
                        <h2 class="text-base sm:text-lg font-extrabold text-masjid-navy">Pengumuman</h2>
                        <button onclick="switchSection('pengumuman')" class="text-xs font-bold text-[#d82e46] hover:underline">Lihat semua</button>
                    </div>
                    <div id="beranda-pengumuman" class="divide-y divide-gray-100 text-sm flex-1"></div>
                </div>

                <div class="relative overflow-hidden lg:col-span-6 rounded-3xl p-5 sm:p-6 text-white flex flex-col justify-between shadow-sm pattern-islami-light" style="background: linear-gradient(135deg, #4e4b9f 0%, #343076 55%, #2b2768 100%);">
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
