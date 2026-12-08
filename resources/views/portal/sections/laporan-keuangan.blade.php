        <!-- SECTION: LAPORAN KEUANGAN / TRANSPARANSI (PERSIS FIGMA) -->
        <section id="sec-transparansi" class="portal-section space-y-6">
            <!-- Hero Banner Merah Coral -->
            <div class="relative overflow-hidden rounded-3xl px-7 py-7 text-white shadow-md bg-masjid-coral pattern-islami-light">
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
