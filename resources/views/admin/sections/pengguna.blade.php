        <!-- ==================== TAB: PENGGUNA (PERSIS FIGMA) ==================== -->
        <section id="tab-pengguna" class="admin-section space-y-5">
            <!-- Header -->
            <div class="flex flex-wrap items-center justify-between gap-4">
                <div>
                    <h1 class="text-2xl font-extrabold text-[#0f0f3d]">Pengguna</h1>
                    <p class="text-sm text-[#6e7382]">Kelola akun admin dan jamaah masjid.</p>
                </div>
                <button onclick="openPenggunaModal()" class="btn-press inline-flex items-center gap-2 px-5 py-2.5 rounded-xl bg-[#fec227] hover:bg-[#eab308] text-[#0f0f3d] font-bold text-sm shadow-xs transition">
                    <span>+ Tambah Pengguna</span>
                </button>
            </div>

            <!-- 4 Summary Cards -->
            <div id="pengguna-stats" class="grid grid-cols-2 lg:grid-cols-4 gap-4">
                <div class="rounded-2xl bg-[#eef2ff] border border-[#c7d2fe] p-4 animate-pulse h-24"></div>
                <div class="rounded-2xl bg-[#fef9c3]/70 border border-[#fde047] p-4 animate-pulse h-24"></div>
                <div class="rounded-2xl bg-[#ffe4e6]/80 border border-[#fda4af] p-4 animate-pulse h-24"></div>
                <div class="rounded-2xl bg-[#f1f5f9] border border-[#cbd5e1] p-4 animate-pulse h-24"></div>
            </div>

            <!-- Search & Role Pills -->
            <div class="flex flex-wrap items-center gap-3">
                <div class="relative w-full sm:w-64">
                    <svg class="w-4 h-4 text-[#6e7382] absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-4.35-4.35M17 11a6 6 0 11-12 0 6 6 0 0112 0z"/></svg>
                    <input type="text" id="usr-search" placeholder="Cari nama atau email..." onkeyup="debounceAdminPengguna()"
                        class="w-full pl-10 pr-4 py-2.5 rounded-xl bg-white border border-slate-200 text-sm focus:outline-none focus:ring-2 focus:ring-[#fec227]">
                </div>
                <div id="usr-role-pills" class="flex flex-wrap items-center gap-2"></div>
            </div>

            <!-- Grid 3 Kolom Card Pengguna -->
            <div id="admin-pengguna-list" class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-5"></div>

            <!-- Pagination Footer -->
            <div class="flex flex-wrap items-center justify-between gap-3 pt-2 text-xs">
                <span id="usr-pagination-label" class="text-[#6e7382] font-medium">Menampilkan 0 pengguna</span>
                <div class="flex items-center gap-2">
                    <button type="button" id="usr-btn-prev" onclick="changePenggunaPage(-1)" class="px-4 py-2 rounded-xl bg-white border border-slate-200 font-semibold text-[#0f0f3d] hover:bg-slate-50 disabled:opacity-40 transition">Sebelumnya</button>
                    <button type="button" id="usr-btn-next" onclick="changePenggunaPage(1)" class="px-4 py-2 rounded-xl bg-[#0f0f3d] text-white font-semibold hover:bg-[#1e1e5a] disabled:opacity-40 transition">Berikutnya</button>
                </div>
            </div>
        </section>
