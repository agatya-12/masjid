        <!-- ==================== TAB: PENGUMUMAN (PERSIS FIGMA) ==================== -->
        <section id="tab-pengumuman" class="admin-section space-y-5">
            <div class="bg-gradient-to-r from-white via-white to-[#fff9e6] pattern-islami rounded-2xl border border-[#ebebeb] px-5 py-4 flex flex-wrap items-center justify-between gap-4 shadow-2xs">
                <div>
                    <h1 class="text-2xl font-extrabold text-masjid-navy">Pengumuman</h1>
                    <p class="text-sm text-[#6e7382]">Buat dan atur informasi untuk jamaah.</p>
                </div>
                <button onclick="resetFormPengumuman(true)" class="btn-press px-5 py-2.5 rounded-xl bg-masjid-yellow hover:bg-masjid-yellowDark text-masjid-navy font-bold text-sm shadow-xs transition">
                    + Buat Pengumuman
                </button>
            </div>

            <!-- Filter Bar -->
            <div class="flex flex-wrap items-center gap-3">
                <input type="text" id="peng-search" placeholder="Cari pengumuman..." onkeyup="debounceAdminPengumuman()"
                    class="w-full sm:w-72 px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm focus:outline-none focus:ring-2 focus:ring-masjid-yellow">
                <select id="peng-filter-status" onchange="loadAdminPengumuman()" class="px-4 py-2 rounded-xl bg-white border border-gray-200 text-sm font-medium">
                    <option value="">Semua status</option>
                    <option value="publikasi">Publikasi</option>
                    <option value="draft">Draft</option>
                </select>
            </div>

            <!-- Tabel Pengumuman -->
            <div class="bg-white rounded-3xl border border-[#ebebeb] p-5 sm:p-6 shadow-2xs">
                <div class="overflow-x-auto">
                    <table class="w-full text-left text-xs sm:text-sm">
                        <thead>
                            <tr class="bg-[#f4f5fb] text-xs font-bold text-[#6e7382]">
                                <th class="py-3 pl-4 pr-3 rounded-l-xl">Judul</th>
                                <th class="py-3 px-3">Tanggal Publikasi</th>
                                <th class="py-3 px-3">Status</th>
                                <th class="py-3 pl-3 pr-4 rounded-r-xl text-right">Aksi</th>
                            </tr>
                        </thead>
                        <tbody id="admin-pengumuman-list" class="divide-y divide-gray-100">
                            <tr class="animate-pulse"><td class="py-3 pr-3"><div class="h-3.5 w-40 bg-gray-200 rounded"></div></td><td class="py-3 px-3"><div class="h-3.5 w-24 bg-gray-200 rounded"></div></td><td class="py-3 px-3"><div class="h-5 w-16 bg-gray-200 rounded-full"></div></td><td class="py-3 pl-3"><div class="h-3.5 w-14 bg-gray-200 rounded"></div></td></tr>
                        </tbody>
                    </table>
                </div>
            </div>

            <!-- Bottom Row: Form Pengumuman (Kiri) + Pratinjau Ponsel (Kanan) -->
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <div id="pengumuman-form-card" class="lg:col-span-8 bg-white rounded-3xl border border-[#ebebeb] p-5 sm:p-6 space-y-4 shadow-2xs">
                    <div class="flex items-start justify-between gap-2">
                        <div>
                            <h2 id="peng-form-title" class="text-base font-extrabold text-masjid-navy">Form Pengumuman</h2>
                            <p class="text-xs text-[#6e7382] mt-0.5">Tulis dan simpan sebagai draft atau langsung publikasikan.</p>
                        </div>
                        <button type="button" id="peng-cancel-edit" onclick="resetFormPengumuman(false)" class="hidden text-xs font-bold text-[#6e7382] hover:underline">Batal Ubah</button>
                    </div>
                    <form id="form-pengumuman" class="space-y-4 text-sm">
                        <input type="hidden" id="peng-id">
                        <div>
                            <label class="block text-xs font-semibold text-masjid-muted mb-1">Judul</label>
                            <input type="text" id="peng-judul" oninput="updatePengumumanPreview()" placeholder="Judul pengumuman" required class="w-full px-3.5 py-2.5 rounded-xl border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-masjid-yellow">
                        </div>
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-xs font-semibold text-masjid-muted mb-1">Gambar (opsional)</label>
                                <label for="peng-gambar" class="flex flex-col items-center justify-center p-4 rounded-xl border-2 border-dashed border-gray-200 hover:border-masjid-yellow bg-[#f9fafc] cursor-pointer text-center transition min-h-[104px]">
                                    <svg class="w-5 h-5 text-masjid-indigo mb-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/></svg>
                                    <span class="text-xs font-bold text-masjid-navy">Unggah gambar</span>
                                    <span id="peng-gambar-name" class="text-[11px] text-[#6e7382] mt-0.5 truncate max-w-full">JPG / PNG maks. 2 MB</span>
                                    <input type="file" id="peng-gambar" accept="image/*" onchange="previewPengumumanImage(this)" class="hidden">
                                </label>
                            </div>
                            <div>
                                <label class="block text-xs font-semibold text-masjid-muted mb-1">Isi Pengumuman</label>
                                <textarea id="peng-isi" rows="4" oninput="updatePengumumanPreview()" placeholder="Tulis isi pengumuman di sini..." required class="w-full px-3.5 py-2.5 rounded-xl border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-masjid-yellow"></textarea>
                            </div>
                        </div>
                        <div class="flex flex-wrap gap-3">
                            <button type="button" onclick="submitPengumuman('draft')" class="btn-press px-5 py-2.5 rounded-xl bg-[#e5e7eb] hover:bg-gray-300 text-masjid-navy font-bold text-xs transition">
                                Simpan Draft
                            </button>
                            <button type="button" onclick="submitPengumuman('publikasi')" class="btn-press inline-flex items-center gap-1.5 px-5 py-2.5 rounded-xl bg-masjid-yellow hover:bg-masjid-yellowDark text-masjid-navy font-bold text-xs shadow-xs transition">
                                Publikasikan
                            </button>
                        </div>
                    </form>
                </div>

                <!-- Pratinjau Mobile Frame -->
                <div class="lg:col-span-4 bg-white rounded-3xl border border-[#ebebeb] p-5 sm:p-6 space-y-3 shadow-2xs">
                    <div>
                        <h3 class="text-base font-extrabold text-masjid-navy">Pratinjau</h3>
                        <p class="text-xs text-[#6e7382]">Tampilan di halaman jamaah</p>
                    </div>
                    <div class="mx-auto max-w-[220px] rounded-[24px] border-4 border-masjid-navy bg-[#f9fafc] overflow-hidden shadow-sm">
                        <div class="bg-masjid-yellow px-3 py-2 text-[10px] font-extrabold text-masjid-navy text-center truncate">
                            Portal Jamaah
                        </div>
                        <div class="p-3 space-y-2.5">
                            <div class="h-20 rounded-xl bg-[#e5e7eb] overflow-hidden relative flex items-center justify-center">
                                <img id="peng-preview-img" src="" alt="Preview gambar pengumuman" class="hidden w-full h-full object-cover">
                                <span id="peng-preview-img-placeholder" class="text-[10px] font-semibold text-slate-400">Tanpa gambar</span>
                            </div>
                            <span class="inline-block px-2 py-0.5 rounded-full bg-amber-50 text-amber-700 text-[9px] font-bold">Pengumuman</span>
                            <div id="peng-preview-title" class="text-xs font-extrabold text-masjid-navy leading-snug">Judul pengumuman...</div>
                            <div id="peng-preview-body" class="text-[10px] text-[#6e7382] line-clamp-3">Isi pengumuman akan muncul di sini saat Anda mengetik.</div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
