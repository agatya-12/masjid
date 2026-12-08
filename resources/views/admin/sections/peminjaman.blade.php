        <!-- ==================== TAB: PEMINJAMAN (PERSIS FIGMA) ==================== -->
        <section id="tab-peminjaman" class="admin-section space-y-5">
            <div class="bg-gradient-to-r from-white via-white to-[#fff9e6] pattern-islami rounded-2xl border border-[#ebebeb] px-5 py-4 flex flex-wrap items-center justify-between gap-4 shadow-2xs">
                <div>
                    <h1 class="text-2xl font-extrabold text-masjid-navy">Peminjaman</h1>
                    <p class="text-sm text-[#6e7382]">Pantau permintaan, penyerahan, dan pengembalian barang.</p>
                </div>
                <button type="button" onclick="setPeminjamanTab('')" class="text-xs font-bold text-masjid-muted hover:text-masjid-navy underline">Tampilkan Semua</button>
            </div>

            <!-- 5 Status Summary Filter Cards -->
            <div id="peminjaman-status-tabs" class="grid grid-cols-2 sm:grid-cols-3 lg:grid-cols-5 gap-3"></div>

            <!-- Tabel Peminjaman -->
            <div class="bg-white rounded-3xl border border-[#ebebeb] p-5 sm:p-6 shadow-2xs">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-[#f4f5fb] text-xs font-bold text-[#6e7382]">
                                <th class="py-3 pl-4 pr-3 rounded-l-xl">Pemohon</th>
                                <th class="py-3 px-3">Barang</th>
                                <th class="py-3 px-3">Tgl Pinjam</th>
                                <th class="py-3 px-3">Rencana Kembali</th>
                                <th class="py-3 px-3">Status</th>
                                <th class="py-3 pl-3 pr-4 rounded-r-xl text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="admin-peminjaman-list" class="divide-y divide-gray-100">
                            <tr class="animate-pulse"><td class="py-3 pr-3"><div class="h-3.5 w-24 bg-gray-200 rounded"></div></td><td class="py-3 px-3"><div class="h-3.5 w-32 bg-gray-200 rounded"></div></td><td class="py-3 px-3"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td><td class="py-3 px-3"><div class="h-3.5 w-20 bg-gray-200 rounded"></div></td><td class="py-3 px-3"><div class="h-5 w-16 bg-gray-200 rounded-full"></div></td><td class="py-3 pl-3"><div class="h-3.5 w-14 bg-gray-200 rounded"></div></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Bottom Row: Barang Paling Sering Dipinjam + Jatuh Tempo Terdekat -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5">
                <div class="lg:col-span-7 bg-white rounded-3xl border border-[#ebebeb] p-5 sm:p-6 space-y-4 shadow-2xs">
                    <div>
                        <h3 class="text-base font-extrabold text-masjid-navy">Barang paling sering dipinjam</h3>
                        <p class="text-xs text-[#6e7382]">Rekap frekuensi peminjaman barang</p>
                    </div>
                    <div id="peminjaman-top-items" class="space-y-3 text-xs"></div>
                </div>
                <div class="lg:col-span-5 bg-white rounded-3xl border border-[#ebebeb] p-5 sm:p-6 space-y-4 shadow-2xs">
                    <div>
                        <h3 class="text-base font-extrabold text-masjid-navy">Jatuh tempo terdekat</h3>
                        <p class="text-xs text-[#6e7382]">Barang yang sedang dipinjam</p>
                    </div>
                    <div id="peminjaman-due-list" class="space-y-3 text-xs"></div>
                </div>
            </div>
        </section>
