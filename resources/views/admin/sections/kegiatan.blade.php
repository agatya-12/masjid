        <!-- ==================== TAB: KEGIATAN (PERSIS FIGMA) ==================== -->
        <section id="tab-kegiatan" class="admin-section space-y-5 relative pb-16">
            <div class="bg-gradient-to-r from-white via-white to-[#fff9e6] pattern-islami rounded-2xl border border-[#ebebeb] px-5 py-4 shadow-2xs">
                <h1 class="text-2xl font-extrabold text-masjid-navy">Kegiatan</h1>
                <p class="text-sm text-[#6e7382]">Kelola jadwal dan publikasi kegiatan masjid.</p>
            </div>

            <!-- Search & Status Bar -->
            <div class="flex flex-wrap items-center gap-3">
                <input type="text" id="keg-search" placeholder="Cari kegiatan..." onkeyup="debounceAdminKegiatan()"
                    class="flex-1 min-w-[220px] px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-masjid-yellow">
                <select id="keg-filter-status" onchange="loadAdminKegiatan()" class="px-4 py-2.5 rounded-xl bg-white border border-gray-200 text-sm font-medium text-masjid-navy">
                    <option value="">Semua status</option>
                    <option value="publikasi">Publikasi</option>
                    <option value="draft">Draft</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>

            <!-- Grid 3 Kolom Card Kegiatan -->
            <div id="admin-kegiatan-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-6">
                <div class="bg-white rounded-2xl border border-[#ebebeb] p-5 animate-pulse space-y-3"><div class="h-32 bg-gray-200 rounded-xl"></div><div class="h-4 w-3/4 bg-gray-200 rounded"></div><div class="h-3 w-1/2 bg-gray-200 rounded"></div></div>
                <div class="bg-white rounded-2xl border border-[#ebebeb] p-5 animate-pulse space-y-3"><div class="h-32 bg-gray-200 rounded-xl"></div><div class="h-4 w-3/4 bg-gray-200 rounded"></div><div class="h-3 w-1/2 bg-gray-200 rounded"></div></div>
                <div class="bg-white rounded-2xl border border-[#ebebeb] p-5 animate-pulse space-y-3"><div class="h-32 bg-gray-200 rounded-xl"></div><div class="h-4 w-3/4 bg-gray-200 rounded"></div><div class="h-3 w-1/2 bg-gray-200 rounded"></div></div>
            </div>

            <!-- Floating + Button Pojok Kanan Bawah -->
            <button onclick="openKegiatanModal()" title="Tambah Kegiatan" aria-label="Tambah kegiatan baru"
                class="fixed bottom-8 right-8 w-14 h-14 rounded-full bg-masjid-yellow hover:bg-masjid-yellowDark text-masjid-navy text-3xl font-bold shadow-lg flex items-center justify-center transition z-30">
                +
            </button>
        </section>
