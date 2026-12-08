        <!-- ==================== TAB: INFAQ ADMIN (PERSIS FIGMA) ==================== -->
        <section id="tab-infaq" class="admin-section space-y-5">
            <div class="bg-gradient-to-r from-white via-white to-[#fff9e6] pattern-islami rounded-2xl border border-[#ebebeb] px-5 py-4 flex flex-wrap items-center justify-between gap-4 shadow-2xs">
                <div>
                    <h1 class="text-2xl font-extrabold text-masjid-navy">Infaq</h1>
                    <p class="text-sm text-[#6e7382]">Pantau infaq jamaah dan status pembayarannya</p>
                </div>
                <button onclick="exportInfaqCsv()" class="btn-press inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-masjid-yellow hover:bg-masjid-yellowDark text-masjid-navy font-bold text-sm shadow-xs transition">
                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/></svg>
                    <span>Unduh Rekap</span>
                </button>
            </div>

            <!-- 3 Summary Cards Abu-abu -->
            <div id="admin-infaq-summary" class="grid grid-cols-1 md:grid-cols-3 gap-4">
                <div class="rounded-2xl bg-white border border-[#ebebeb] p-5 animate-pulse space-y-2"><div class="h-3 w-24 bg-gray-200 rounded"></div><div class="h-6 w-32 bg-gray-200 rounded"></div></div>
                <div class="rounded-2xl bg-white border border-[#ebebeb] p-5 animate-pulse space-y-2"><div class="h-3 w-24 bg-gray-200 rounded"></div><div class="h-6 w-28 bg-gray-200 rounded"></div></div>
                <div class="rounded-2xl bg-white border border-[#ebebeb] p-5 animate-pulse space-y-2"><div class="h-3 w-24 bg-gray-200 rounded"></div><div class="h-6 w-20 bg-gray-200 rounded"></div></div>
            </div>

            <!-- Row Grafik: Bar Chart 7 Hari + Doughnut Status Infaq -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-stretch">
                <div class="lg:col-span-8 bg-white rounded-3xl border border-[#ebebeb] p-6 space-y-4">
                    <div class="flex items-start justify-between gap-3">
                        <div>
                            <h2 class="text-base font-bold text-[#0f0f3d]">Infaq 7 Hari Terakhir</h2>
                            <p class="text-xs text-[#6e7382]">Total infaq berhasil per hari</p>
                        </div>
                        <select id="infaq-chart-hari" onchange="loadAdminInfaq()" class="px-3 py-1.5 rounded-xl border border-gray-200 text-xs font-semibold text-[#0f0f3d]">
                            <option value="7">7 hari</option>
                            <option value="14">14 hari</option>
                            <option value="30">30 hari</option>
                        </select>
                    </div>
                    <div class="h-52 w-full">
                        <canvas id="chart-infaq-bar"></canvas>
                    </div>
                </div>

                <div class="lg:col-span-4 bg-white rounded-3xl border border-[#ebebeb] p-6 flex flex-col justify-between space-y-3">
                    <div>
                        <h2 class="text-base font-bold text-[#0f0f3d]">Status Infaq</h2>
                        <p class="text-xs text-[#6e7382]">Persentase per status</p>
                    </div>
                    <div class="flex items-center gap-4 my-auto">
                        <div class="relative w-36 h-36 shrink-0">
                            <canvas id="chart-infaq-donut"></canvas>
                            <div class="absolute inset-0 flex flex-col items-center justify-center pointer-events-none">
                                <span id="infaq-donut-total" class="text-lg font-extrabold text-[#0f0f3d]">0</span>
                                <span class="text-[11px] text-[#6e7382]">transaksi</span>
                            </div>
                        </div>
                        <div id="infaq-donut-legend" class="flex-1 space-y-2 text-xs"></div>
                    </div>
                </div>
            </div>

            <!-- Filter Bar -->
            <div class="space-y-3">
                <div class="flex flex-wrap items-center gap-2.5">
                    <input type="text" id="infaq-search" placeholder="Cari kode atau jamaah..." onkeyup="debounceAdminInfaq()"
                        class="w-full sm:w-52 px-3.5 py-2 rounded-xl bg-white border border-gray-200 text-xs focus:outline-none focus:ring-2 focus:ring-[#fec227]">
                    <div id="infaq-status-pills" class="flex flex-wrap items-center gap-1.5"></div>
                    <select id="infaq-filter-metode" onchange="loadAdminInfaq()" class="px-3 py-2 rounded-xl bg-white border border-gray-200 text-xs font-medium">
                        <option value="">Metode pembayaran</option>
                        <option value="qris">QRIS</option>
                        <option value="va_bca">VA BCA</option>
                        <option value="va_bri">VA BRI</option>
                        <option value="ewallet">E-Wallet</option>
                    </select>
                    <select id="infaq-filter-periode" onchange="loadAdminInfaq()" class="px-3 py-2 rounded-xl bg-white border border-gray-200 text-xs font-medium">
                        <option value="">Periode</option>
                        <option value="hari_ini">Hari Ini</option>
                        <option value="7_hari">7 Hari Terakhir</option>
                        <option value="30_hari">30 Hari Terakhir</option>
                    </select>
                </div>

                <!-- Tabel Infaq -->
                <div class="bg-white rounded-3xl border border-[#ebebeb] p-5">
                    <div class="overflow-x-auto">
                        <table class="w-full text-left text-xs sm:text-sm">
                            <thead>
                                <tr class="bg-[#f4f5fb] text-xs font-bold text-[#6e7382]">
                                    <th class="py-3 pl-4 pr-3 rounded-l-xl">Jamaah</th>
                                    <th class="py-3 px-3">Jumlah</th>
                                    <th class="py-3 px-3">Metode</th>
                                    <th class="py-3 px-3">Status</th>
                                    <th class="py-3 px-3">Tanggal</th>
                                    <th class="py-3 pl-3 pr-4 rounded-r-xl text-right">Aksi</th>
                                </tr>
                            </thead>
                            <tbody id="admin-infaq-list" class="divide-y divide-gray-100">
                                <tr class="animate-pulse"><td class="py-3 pr-3"><div class="h-3.5 w-28 bg-gray-200 rounded"></div></td><td class="py-3 px-3"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td><td class="py-3 px-3"><div class="h-3.5 w-16 bg-gray-200 rounded"></div></td><td class="py-3 px-3"><div class="h-5 w-16 bg-gray-200 rounded-full"></div></td><td class="py-3 px-3"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td><td class="py-3 pl-3 text-right"><div class="h-3.5 w-12 bg-gray-200 rounded ml-auto"></div></td></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </section>
