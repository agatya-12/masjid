        <!-- ==================== TAB: INVENTARIS (PERSIS FIGMA) ==================== -->
        <section id="tab-inventaris" class="admin-section space-y-5">
            <div class="bg-gradient-to-r from-white via-white to-[#fff9e6] pattern-islami rounded-2xl border border-[#ebebeb] px-5 py-4 flex flex-wrap items-center justify-between gap-4 shadow-2xs">
                <div>
                    <h1 class="text-2xl font-extrabold text-masjid-navy">Inventaris</h1>
                    <p class="text-sm text-[#6e7382]">Kelola perlengkapan dan aset masjid</p>
                </div>
                <button onclick="openInventarisModal()" class="btn-press px-5 py-2.5 rounded-xl bg-masjid-yellow hover:bg-masjid-yellowDark text-masjid-navy font-bold text-sm shadow-xs transition">
                    + Tambah Barang
                </button>
            </div>

            <!-- Filter Bar -->
            <div class="flex flex-wrap items-center gap-3">
                <input type="text" id="inv-search" placeholder="Cari barang..." onkeyup="debounceAdminInventaris()"
                    class="w-full sm:w-64 px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#fec227]">
                <select id="inv-filter-kondisi" onchange="loadAdminInventaris()" class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm font-medium">
                    <option value="">Semua kondisi</option>
                    <option value="baik">Baik</option>
                    <option value="perbaikan">Perlu perbaikan</option>
                </select>
                <select id="inv-filter-pinjam" onchange="loadAdminInventaris()" class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm font-medium">
                    <option value="">Dapat dipinjam</option>
                    <option value="1">Ya, dapat dipinjam</option>
                    <option value="0">Tidak dapat dipinjam</option>
                </select>
            </div>

            <!-- 3 Summary Cards Abu-abu -->
            <div id="admin-inventaris-summary" class="grid grid-cols-1 md:grid-cols-3 gap-4"></div>

            <!-- Grid Bawah: List Barang (Kiri) + Total Seluruh Aset & Permintaan Pinjam (Kanan) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <div id="admin-inventaris-list" class="lg:col-span-8 space-y-3"></div>

                <div class="lg:col-span-4 space-y-5">
                    <!-- Card Ungu Total Seluruh Aset -->
                    <div id="admin-inventaris-aset-card" class="bg-[#4e4b9f] rounded-3xl p-6 text-white space-y-4"></div>

            <!-- Card Permintaan Pinjam -->
                    <div class="bg-white rounded-3xl border border-[#ebebeb] p-5 space-y-4 shadow-2xs">
                        <div class="flex items-center justify-between gap-2">
                            <h3 class="font-extrabold text-masjid-navy text-sm">Permintaan Pinjam</h3>
                            <span id="inv-pinjam-badge" class="px-2.5 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[11px] font-bold">0 Menunggu</span>
                        </div>
                        <div id="inv-pinjam-mini" class="space-y-3 text-xs"></div>
                        <button onclick="switchAdminTab('peminjaman')" class="text-xs font-bold text-[#e6a600] hover:underline">Lihat semua permintaan ›</button>
                    </div>
                </div>
            </div>
        </section>
