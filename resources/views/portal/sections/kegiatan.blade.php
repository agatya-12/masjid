        <!-- SECTION: KEGIATAN (PERSIS FIGMA) -->
        <section id="sec-kegiatan" class="portal-section space-y-6">
            <div class="relative overflow-hidden rounded-3xl px-7 py-7 text-white shadow-md pattern-islami-light bg-masjid-coral">
                <div class="pointer-events-none absolute -right-12 -top-12 w-48 h-48 rounded-full bg-white/10"></div>
                <div class="relative z-10">
                    <h1 class="text-2xl sm:text-[32px] font-extrabold tracking-tight">Kegiatan Masjid</h1>
                    <p class="text-xs sm:text-sm text-white/90 mt-1">Jadwal kegiatan dan acara yang akan datang.</p>

                    <div id="kegiatan-filter-pills" class="flex flex-wrap items-center gap-2 mt-5">
                        <button type="button" onclick="setKegiatanFilter('Semua')" data-filter="Semua" class="keg-filter-btn px-4 py-1.5 rounded-full bg-white text-[#ec3d56] font-bold text-xs shadow-2xs transition">Semua</button>
                        <button type="button" onclick="setKegiatanFilter('Kajian')" data-filter="Kajian" class="keg-filter-btn px-4 py-1.5 rounded-full bg-white/20 hover:bg-white/30 text-white font-semibold text-xs transition">Kajian</button>
                        <button type="button" onclick="setKegiatanFilter('Sosial')" data-filter="Sosial" class="keg-filter-btn px-4 py-1.5 rounded-full bg-white/20 hover:bg-white/30 text-white font-semibold text-xs transition">Sosial</button>
                        <button type="button" onclick="setKegiatanFilter('Pengajian')" data-filter="Pengajian" class="keg-filter-btn px-4 py-1.5 rounded-full bg-white/20 hover:bg-white/30 text-white font-semibold text-xs transition">Pengajian</button>
                        <button type="button" onclick="setKegiatanFilter('Anak')" data-filter="Anak" class="keg-filter-btn px-4 py-1.5 rounded-full bg-white/20 hover:bg-white/30 text-white font-semibold text-xs transition">Anak</button>
                    </div>
                </div>
            </div>

            <div class="flex items-center justify-between gap-4">
                <span id="kegiatan-count-label" class="text-sm font-extrabold text-[#0f0f3d]">Memuat kegiatan...</span>
                <button type="button" onclick="toggleKegiatanSort()" id="kegiatan-sort-btn" class="text-xs font-medium text-[#4a4a7a] hover:text-[#0f0f3d] transition">
                    Urutkan: Terdekat
                </button>
            </div>

            <div id="list-kegiatan" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-4 xl:gap-5"></div>
        </section>
