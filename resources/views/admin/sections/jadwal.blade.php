        <!-- ==================== TAB: JADWAL PETUGAS (PERSIS FIGMA) ==================== -->
        <section id="tab-jadwal" class="admin-section space-y-5">
            <div class="bg-gradient-to-r from-white via-white to-[#fff9e6] pattern-islami rounded-2xl border border-[#ebebeb] px-5 py-4 flex flex-wrap items-center justify-between gap-4 shadow-2xs">
                <div>
                    <h1 class="text-2xl font-extrabold text-masjid-navy">Jadwal Petugas</h1>
                    <p class="text-sm text-[#6e7382]">Atur imam dan muazin untuk lima waktu salat setiap hari.</p>
                </div>
                <div class="flex flex-wrap items-center gap-3">
                    <button onclick="openPetugasModal()" class="btn-press px-4 py-2.5 rounded-xl bg-white border border-gray-200 hover:bg-gray-50 text-masjid-navy font-bold text-sm shadow-2xs transition">
                        Kelola Petugas
                    </button>
                    <button onclick="openJadwalModal()" class="btn-press px-5 py-2.5 rounded-xl bg-masjid-yellow hover:bg-masjid-yellowDark text-masjid-navy font-bold text-sm shadow-xs transition">
                        + Tambah Jadwal
                    </button>
                </div>
            </div>

            <!-- Top Summary Row: Next Prayer Indigo + 3 Stat Cards -->
            <div id="jadwal-summary-row" class="grid grid-cols-1 lg:grid-cols-12 gap-4 items-stretch">
                <div class="lg:col-span-5 rounded-2xl p-5 text-white flex items-center justify-between gap-4 shadow-sm" style="background-color: #4b4899;">
                    <div class="min-w-0">
                        <div class="text-xs text-white/80 font-medium">Salat berikutnya</div>
                        <div class="flex items-baseline gap-2.5 mt-0.5">
                            <span id="jp-next-name" class="text-2xl font-extrabold text-white">-</span>
                            <span id="jp-next-time" class="text-xl font-extrabold text-masjid-yellow">--:--</span>
                        </div>
                        <span id="jp-next-countdown" class="mt-2 inline-block px-3 py-0.5 rounded-full bg-white text-masjid-indigo text-[11px] font-bold">Memuat...</span>
                    </div>
                    <div id="jp-next-officers" class="space-y-1.5 text-xs text-right shrink-0"></div>
                </div>

                <div class="lg:col-span-2 bg-white rounded-2xl border border-[#ebebeb] p-4 flex flex-col justify-between shadow-2xs">
                    <div class="text-xs font-semibold text-masjid-muted">Petugas aktif</div>
                    <div id="jp-stat-petugas" class="text-2xl font-extrabold text-masjid-navy mt-1">0</div>
                    <div class="text-[11px] text-[#6e7382]">terdaftar</div>
                </div>

                <div class="lg:col-span-3 bg-white rounded-2xl border border-[#ebebeb] p-4 flex items-center justify-between gap-3 shadow-2xs">
                    <div class="min-w-0">
                        <div class="text-xs font-semibold text-masjid-muted">Jadwal pekan ini</div>
                        <div id="jp-stat-filled" class="text-xl font-extrabold text-masjid-navy mt-1">0 / 35</div>
                        <div class="text-[11px] text-[#6e7382]">slot terisi</div>
                    </div>
                    <div id="jp-stat-ring" class="shrink-0"></div>
                </div>

                <div class="lg:col-span-2 bg-white rounded-2xl border border-[#ebebeb] p-4 flex flex-col justify-between shadow-2xs">
                    <div class="text-xs font-semibold text-masjid-muted">Slot belum</div>
                    <div id="jp-stat-empty" class="text-2xl font-extrabold text-[#d82e46] mt-1">0</div>
                    <div class="text-[11px] text-[#d82e46]">Butuh diisi kosong</div>
                </div>
            </div>

            <!-- Filter Pekan & Legend -->
            <div class="flex flex-wrap items-center justify-between gap-3">
                <div class="flex flex-wrap items-center gap-3">
                    <input type="date" id="jadwal-pekan-date" onchange="loadAdminJadwal()"
                        class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm font-medium">
                    <span id="jadwal-pekan-label" class="px-4 py-2 rounded-xl bg-masjid-navy text-white text-xs font-bold shadow-2xs">Pekan ...</span>
                </div>
                <div class="flex items-center gap-4 text-xs font-semibold text-masjid-muted">
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-masjid-indigo inline-block"></span> Imam</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-masjid-yellow inline-block"></span> Muazin</span>
                    <span class="flex items-center gap-1.5"><span class="w-2.5 h-2.5 rounded-full bg-emerald-500 inline-block"></span> Khatib</span>
                </div>
            </div>

            <!-- Tabel Matriks Jadwal (Tanggal | Subuh | Zuhur | Asar | Magrib | Isya) -->
            <div class="bg-white rounded-3xl border border-[#ebebeb] p-5 sm:p-6 shadow-2xs">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm min-w-[760px]">
                        <thead>
                            <tr class="bg-[#f4f5fb] text-xs font-bold text-masjid-navy">
                                <th class="py-3 pl-4 pr-3 rounded-l-xl">Tanggal</th>
                                <th class="py-3 px-3">Subuh</th>
                                <th class="py-3 px-3">Zuhur</th>
                                <th class="py-3 px-3">Asar</th>
                                <th class="py-3 px-3">Magrib</th>
                                <th class="py-3 pl-3 pr-4 rounded-r-xl">Isya</th>
                            </tr>
                        </thead>
                        <tbody id="admin-jadwal-matrix" class="divide-y divide-gray-100">
                            <tr class="animate-pulse"><td class="py-3 pr-3"><div class="h-3.5 w-24 bg-gray-200 rounded"></div></td><td class="py-3 px-3"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td><td class="py-3 px-3"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td><td class="py-3 px-3"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td><td class="py-3 px-3"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td><td class="py-3 pl-3"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Bottom Row: Daftar Petugas & Beban Tugas Pekan Ini -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <div class="lg:col-span-7 bg-white rounded-3xl border border-[#ebebeb] p-5 sm:p-6 space-y-4 shadow-2xs">
                    <div class="flex items-center justify-between">
                        <h2 class="text-base font-extrabold text-masjid-navy">Daftar Petugas</h2>
                        <button type="button" onclick="openPetugasModal()" class="text-xs font-bold text-[#e6a600] hover:underline">Kelola</button>
                    </div>
                    <div id="admin-petugas-inline" class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-3 text-xs"></div>
                </div>

                <div class="lg:col-span-5 bg-white rounded-3xl border border-[#ebebeb] p-5 sm:p-6 space-y-4 shadow-2xs">
                    <div>
                        <h2 class="text-base font-extrabold text-masjid-navy">Beban tugas pekan ini</h2>
                        <p class="text-xs text-[#6e7382]">Jumlah slot yang ditugaskan tiap petugas</p>
                    </div>
                    <div id="jadwal-beban-tugas" class="space-y-2.5 text-xs"></div>
                </div>
            </div>
        </section>
