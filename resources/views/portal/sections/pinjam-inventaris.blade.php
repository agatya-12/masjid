        <!-- SECTION: PINJAM INVENTARIS (PERSIS FIGMA) -->
        <section id="sec-peminjaman" class="portal-section space-y-6">
            <div class="relative overflow-hidden rounded-3xl px-7 py-7 text-white shadow-md bg-masjid-coral pattern-islami-light">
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

                        <button type="submit" class="btn-press w-full py-3 rounded-xl bg-[#d82e46] hover:bg-[#c42840] text-white font-bold text-sm shadow-xs transition">
                            → Ajukan Peminjaman
                        </button>
                        <p class="text-[11px] text-[#6e7382] text-center">Pengajuan diproses pengurus maksimal 1×24 jam.</p>
                    </form>
                </div>
            </div>
        </section>
