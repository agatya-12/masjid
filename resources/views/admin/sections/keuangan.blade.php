        <!-- ==================== TAB: KEUANGAN (PERSIS FIGMA) ==================== -->
        <section id="tab-keuangan" class="admin-section space-y-5">
            <div class="bg-gradient-to-r from-white via-white to-[#fff9e6] pattern-islami rounded-2xl border border-[#ebebeb] px-5 py-4 flex flex-wrap items-center justify-between gap-4 shadow-2xs">
                <div>
                    <h1 class="text-2xl font-extrabold text-masjid-navy">Keuangan</h1>
                    <p class="text-sm text-[#6e7382]">Pantau arus kas, kategori, dan bukti transaksi masjid.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <button onclick="openKategoriModal()" class="btn-press inline-flex items-center gap-2 px-4 py-2.5 rounded-xl bg-white border border-gray-200 hover:bg-gray-50 text-masjid-navy font-bold text-sm shadow-2xs transition">
                        <svg class="w-4 h-4 text-[#6e7382]" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M20.59 13.41l-7.17 7.17a2 2 0 0 1-2.83 0L2 12V2h10l8.59 8.59a2 2 0 0 1 0 2.82z"/><line x1="7" y1="7" x2="7.01" y2="7"/></svg>
                        <span>Kelola Kategori</span>
                    </button>
                    <button onclick="openTransaksiModal()" class="btn-press px-5 py-2.5 rounded-xl bg-masjid-yellow hover:bg-masjid-yellowDark text-masjid-navy font-bold text-sm shadow-xs transition">
                        + Catat Transaksi
                    </button>
                </div>
            </div>

            <!-- Top Grid: Grafik Kiri + 3 Card Berwarna Vertikal Kanan -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <div class="lg:col-span-8 xl:col-span-9 bg-white rounded-3xl border border-[#ebebeb] p-5 sm:p-6 flex flex-col justify-between space-y-3 shadow-2xs">
                    <div class="flex flex-wrap items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base sm:text-lg font-extrabold text-masjid-navy">Grafik Pemasukan dan Pengeluaran</h2>
                            <p class="text-xs text-[#6e7382]">Perbandingan arus kas berdasarkan periode</p>
                        </div>
                        <select id="keu-chart-bulan" onchange="loadKeuangan()" class="px-3.5 py-1.5 rounded-xl border border-gray-200 text-xs font-semibold text-masjid-navy bg-white">
                            <option value="6">6 Bulan Terakhir</option>
                            <option value="3">3 Bulan Terakhir</option>
                            <option value="12">12 Bulan Terakhir</option>
                        </select>
                    </div>
                    <div class="flex items-center gap-5 text-xs font-semibold text-masjid-muted">
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#1de245] inline-block"></span> Pemasukan</span>
                        <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-[#ff2b2b] inline-block"></span> Pengeluaran</span>
                    </div>
                    <div class="h-60 w-full">
                        <canvas id="chart-keuangan"></canvas>
                    </div>
                </div>

                <!-- 3 Card Berwarna Vertikal: Hijau, Merah, Ungu -->
                <div class="lg:col-span-4 xl:col-span-3 flex flex-col gap-4 justify-between">
                    <div class="card-lift rounded-2xl p-4 sm:p-5 text-white flex-1 flex items-center gap-3.5 shadow-sm" style="background-color: #00dc2a;">
                        <span class="w-10 h-10 rounded-full bg-white/25 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="19" x2="12" y2="5"/><polyline points="5 12 12 5 19 12"/></svg>
                        </span>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-white/95">Total Pemasukan</div>
                            <div id="keu-total-masuk" class="text-lg sm:text-xl font-extrabold mt-0.5 truncate">Rp 0</div>
                        </div>
                    </div>

                    <div class="card-lift rounded-2xl p-4 sm:p-5 text-white flex-1 flex items-center gap-3.5 shadow-sm" style="background-color: #ff2020;">
                        <span class="w-10 h-10 rounded-full bg-white/25 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="12" y1="5" x2="12" y2="19"/><polyline points="19 12 12 19 5 12"/></svg>
                        </span>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-white/95">Total Pengeluaran</div>
                            <div id="keu-total-keluar" class="text-lg sm:text-xl font-extrabold mt-0.5 truncate">Rp 0</div>
                        </div>
                    </div>

                    <div class="card-lift rounded-2xl p-4 sm:p-5 text-white flex-1 flex items-center gap-3.5 shadow-sm" style="background-color: #4b4899;">
                        <span class="w-10 h-10 rounded-full bg-white/20 flex items-center justify-center shrink-0">
                            <svg class="w-5 h-5 text-white" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
                        </span>
                        <div class="min-w-0">
                            <div class="text-xs font-semibold text-white/90">Saldo Total</div>
                            <div id="keu-saldo-total" class="text-lg sm:text-xl font-extrabold text-white mt-0.5 truncate">Rp 0</div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Filter Bar + Tabel Transaksi -->
            <div class="bg-white rounded-3xl border border-[#ebebeb] p-5 sm:p-6 space-y-4 shadow-2xs">
                <div class="flex flex-wrap items-center gap-3">
                    <input type="text" id="keu-search" placeholder="Cari transaksi..." onkeyup="debounceKeuangan()"
                        class="w-full sm:w-64 px-3.5 py-2 rounded-xl border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-masjid-yellow">
                    <select id="keu-filter-jenis" onchange="loadKeuangan()" class="px-3.5 py-2 rounded-xl border border-gray-200 text-sm font-medium bg-white">
                        <option value="">Semua jenis</option>
                        <option value="pemasukan">Pemasukan</option>
                        <option value="pengeluaran">Pengeluaran</option>
                    </select>
                    <select id="keu-filter-kategori" onchange="loadKeuangan()" class="px-3.5 py-2 rounded-xl border border-gray-200 text-sm font-medium bg-white">
                        <option value="">Semua kategori</option>
                    </select>
                    <input type="date" id="keu-filter-dari" onchange="loadKeuangan()" title="Dari Tanggal" class="px-3 py-2 rounded-xl border border-gray-200 text-sm">
                    <input type="date" id="keu-filter-sampai" onchange="loadKeuangan()" title="Sampai Tanggal" class="px-3 py-2 rounded-xl border border-gray-200 text-sm">
                </div>

                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-[#f4f5fb] text-xs font-bold text-[#6e7382]">
                                <th class="py-3 pl-4 pr-3 rounded-l-xl">Tanggal</th>
                                <th class="py-3 px-3">Kategori</th>
                                <th class="py-3 px-3">Jenis</th>
                                <th class="py-3 px-3">Jumlah</th>
                                <th class="py-3 px-3">Kegiatan</th>
                                <th class="py-3 px-3">Bukti</th>
                                <th class="py-3 pl-3 pr-4 rounded-r-xl text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="keuangan-table" class="divide-y divide-gray-100">
                            <tr class="animate-pulse"><td class="py-3.5 pr-3"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td><td class="py-3.5 px-3"><div class="h-3.5 w-28 bg-gray-200 rounded"></div></td><td class="py-3.5 px-3"><div class="h-5 w-16 bg-gray-200 rounded-full"></div></td><td class="py-3.5 px-3"><div class="h-3.5 w-24 bg-gray-200 rounded"></div></td><td class="py-3.5 px-3"><div class="h-3.5 w-16 bg-gray-200 rounded"></div></td><td class="py-3.5 px-3"><div class="h-3.5 w-12 bg-gray-200 rounded"></div></td><td class="py-3.5 pl-3 text-right"><div class="h-3.5 w-14 bg-gray-200 rounded ml-auto"></div></td></tr>
                            <tr class="animate-pulse"><td class="py-3.5 pr-3"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td><td class="py-3.5 px-3"><div class="h-3.5 w-24 bg-gray-200 rounded"></div></td><td class="py-3.5 px-3"><div class="h-5 w-16 bg-gray-200 rounded-full"></div></td><td class="py-3.5 px-3"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td><td class="py-3.5 px-3"><div class="h-3.5 w-16 bg-gray-200 rounded"></div></td><td class="py-3.5 px-3"><div class="h-3.5 w-12 bg-gray-200 rounded"></div></td><td class="py-3.5 pl-3 text-right"><div class="h-3.5 w-14 bg-gray-200 rounded ml-auto"></div></td></tr>
                        </tbody>
                    </table>
                </div>

                <div class="pt-3 flex flex-wrap items-center justify-between gap-3 border-t border-gray-100">
                    <span id="keu-count-label" class="text-xs text-[#6e7382] font-medium">Menampilkan 0 transaksi</span>
                    <button onclick="openLaporanModal()" class="btn-press inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-masjid-yellow hover:bg-masjid-yellowDark text-masjid-navy font-bold text-sm shadow-xs transition">
                        <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                        <span>Terbitkan Laporan Keuangan</span>
                    </button>
                </div>
            </div>
        </section>
