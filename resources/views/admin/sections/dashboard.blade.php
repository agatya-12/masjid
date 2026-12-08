        <!-- ==================== TAB: DASHBOARD (PERSIS FIGMA) ==================== -->
        <section id="tab-dashboard" class="admin-section active-section space-y-5">
            <div class="bg-gradient-to-r from-white via-white to-[#fff9e6] pattern-islami rounded-2xl border border-[#ebebeb] px-5 py-4 flex flex-wrap items-center justify-between gap-4 shadow-2xs">
                <div>
                    <h1 class="text-2xl font-extrabold text-masjid-navy">Dashboard Pengurus</h1>
                    <p class="text-sm text-[#6e7382]">Ringkasan aktivitas dan kondisi keuangan masjid</p>
                </div>
                <div class="flex flex-wrap items-center gap-2.5">
                    <button onclick="openLogAktivitasModal()" class="btn-press inline-flex items-center gap-1.5 px-4 py-2.5 rounded-xl bg-white border border-slate-200 hover:bg-slate-50 text-masjid-navy font-bold text-xs sm:text-sm shadow-2xs transition">
                        <svg class="w-4 h-4 text-[#4e4b9f]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M12 8v4l3 3"/><circle cx="12" cy="12" r="9"/></svg>
                        <span>Log Aktivitas</span>
                    </button>
                    <button onclick="openTransaksiModal()" class="btn-press px-5 py-2.5 rounded-xl bg-masjid-yellow hover:bg-masjid-yellowDark text-masjid-navy font-bold text-sm shadow-xs transition">
                        + Catat Transaksi
                    </button>
                </div>
            </div>

            <!-- Jadwal Salat Banner Kuning Emas -->
            <div class="bg-masjid-yellow pattern-islami-light rounded-3xl px-5 sm:px-6 py-5 flex flex-col xl:flex-row items-start xl:items-center justify-between gap-4 shadow-sm">
                <div class="shrink-0">
                    <h2 class="text-xl sm:text-2xl font-extrabold text-white leading-tight">Jadwal Salat</h2>
                    <p id="dash-lokasi" class="text-xs sm:text-sm font-semibold text-masjid-navy/85 mt-0.5">Surakarta dan Sekitarnya</p>
                    <p id="dash-tanggal" class="text-[11px] font-medium text-masjid-navy/75 mt-0.5">-</p>
                </div>
                <div id="dash-jadwal-pills" class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-5 gap-2.5 sm:gap-3 w-full xl:flex-1 xl:max-w-3xl"></div>
            </div>

            <!-- Grid Tengah: Grafik Tren (Kiri) + Kegiatan Terdekat (Kanan) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <div class="lg:col-span-8 bg-white rounded-3xl border border-[#ebebeb] p-5 sm:p-6 flex flex-col justify-between space-y-3 shadow-2xs">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h3 class="text-base sm:text-lg font-extrabold text-masjid-navy">Tren Pemasukan &amp; Pengeluaran</h3>
                            <p id="dash-chart-range" class="text-xs text-[#6e7382]">Ringkasan per bulan</p>
                        </div>
                        <div class="flex items-center gap-4 text-xs font-semibold text-masjid-muted">
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#1de245] inline-block"></span> Pemasukan</span>
                            <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#ff2b2b] inline-block"></span> Pengeluaran</span>
                        </div>
                    </div>
                    <div class="h-56 w-full">
                        <canvas id="chart-dashboard"></canvas>
                    </div>
                </div>

                <!-- Kegiatan Terdekat -->
                <div class="lg:col-span-4 bg-white rounded-3xl border border-[#ebebeb] p-5 sm:p-6 flex flex-col shadow-2xs">
                    <div class="flex items-center justify-between mb-3">
                        <h3 class="text-base sm:text-lg font-extrabold text-masjid-navy">Kegiatan Terdekat</h3>
                        <button onclick="switchAdminTab('kegiatan')" class="text-xs font-bold text-[#e6a600] hover:underline">Lihat semua</button>
                    </div>
                    <div id="dash-kegiatan" class="divide-y divide-gray-100 flex-1 space-y-1 text-sm"></div>
                </div>
            </div>

            <!-- 3 Summary Cards: Hijau, Merah, Ungu -->
            <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                <div class="card-lift relative rounded-2xl p-5 text-white shadow-sm flex flex-col justify-between min-h-[118px]" style="background-color: #00dc2a;">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-white/95">Total Pemasukan</span>
                        <span id="dash-pct-masuk" class="hidden bg-white/25 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full"></span>
                    </div>
                    <div id="dash-pemasukan" class="text-2xl sm:text-3xl font-extrabold mt-2 truncate">Rp 0</div>
                    <div class="text-[11px] text-white/85 mt-1">Ringkasan seluruh pemasukan</div>
                </div>

                <div class="card-lift relative rounded-2xl p-5 text-white shadow-sm flex flex-col justify-between min-h-[118px]" style="background-color: #ff2020;">
                    <div class="flex items-center justify-between gap-2">
                        <span class="text-xs font-semibold text-white/95">Total Pengeluaran</span>
                        <span id="dash-pct-keluar" class="hidden bg-white/25 text-white text-[10px] font-bold px-2.5 py-0.5 rounded-full"></span>
                    </div>
                    <div id="dash-pengeluaran" class="text-2xl sm:text-3xl font-extrabold mt-2 truncate">Rp 0</div>
                    <div class="text-[11px] text-white/85 mt-1">Ringkasan seluruh pengeluaran</div>
                </div>

                <div class="card-lift rounded-2xl p-5 text-white shadow-sm flex items-center justify-between gap-3 min-h-[118px]" style="background-color: #4b4899;">
                    <div class="min-w-0">
                        <div class="text-xs font-semibold text-white/90">Saldo Total</div>
                        <div id="dash-saldo" class="text-2xl sm:text-3xl font-extrabold mt-1.5 truncate">Rp 0</div>
                        <div class="text-[11px] text-white/75 mt-1">Pemasukan dikurangi pengeluaran</div>
                    </div>
                    <span class="w-11 h-11 rounded-2xl bg-white/20 flex items-center justify-center shrink-0">
                        <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                            <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                            <line x1="2" y1="10" x2="22" y2="10"></line>
                        </svg>
                    </span>
                </div>
            </div>

            <!-- Grid Bawah: Riwayat Infaq Terbaru & Permintaan Peminjaman -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <div class="lg:col-span-7 bg-white rounded-3xl border border-[#ebebeb] p-5 sm:p-6 space-y-4 shadow-2xs">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-base sm:text-lg font-extrabold text-masjid-navy">Riwayat Infaq Terbaru</h3>
                            <p class="text-xs text-[#6e7382]">Pembayaran jamaah terbaru</p>
                        </div>
                        <button onclick="switchAdminTab('infaq')" class="text-xs font-bold text-[#e6a600] hover:underline shrink-0">Lihat semua</button>
                    </div>
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs sm:text-sm">
                            <thead>
                                <tr class="bg-[#f4f5fb] text-[11px] font-bold text-[#6e7382]">
                                    <th class="py-2.5 pl-3 pr-2 rounded-l-xl">Jamaah</th>
                                    <th class="py-2.5 px-2">Tanggal</th>
                                    <th class="py-2.5 px-2">Nominal</th>
                                    <th class="py-2.5 pl-2 pr-3 rounded-r-xl text-right">Status</th>
                                </tr>
                            </thead>
                            <tbody id="dash-infaq" class="divide-y divide-gray-100">
                                <tr class="animate-pulse"><td class="py-3"><div class="h-3.5 w-28 bg-gray-200 rounded"></div></td><td class="py-3"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td><td class="py-3"><div class="h-3.5 w-24 bg-gray-200 rounded"></div></td><td class="py-3 text-right"><div class="h-5 w-16 bg-gray-200 rounded-full ml-auto"></div></td></tr>
                                <tr class="animate-pulse"><td class="py-3"><div class="h-3.5 w-32 bg-gray-200 rounded"></div></td><td class="py-3"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td><td class="py-3"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td><td class="py-3 text-right"><div class="h-5 w-16 bg-gray-200 rounded-full ml-auto"></div></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="lg:col-span-5 bg-white rounded-3xl border border-[#ebebeb] p-5 sm:p-6 space-y-4 shadow-2xs">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h3 class="text-base sm:text-lg font-extrabold text-masjid-navy">Permintaan Peminjaman</h3>
                            <p class="text-xs text-[#6e7382]">Perlu ditinjau pengurus</p>
                        </div>
                        <button onclick="switchAdminTab('peminjaman')" class="text-xs font-bold text-[#e6a600] hover:underline shrink-0">Lihat semua</button>
                    </div>
                    <div id="dash-pinjam" class="divide-y divide-gray-100"></div>
                </div>
            </div>
        </section>
