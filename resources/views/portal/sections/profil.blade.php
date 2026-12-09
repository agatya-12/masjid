        <!-- SECTION: PROFIL -->
        <section id="sec-profil" class="portal-section space-y-6">
            <div class="relative overflow-hidden bg-masjid-coral pattern-islami-light rounded-3xl px-7 py-8 text-white shadow-md flex items-center gap-4">
                <div class="pointer-events-none absolute -right-10 -top-10 w-44 h-44 rounded-full bg-white/10"></div>
                <div id="prof-avatar-big" class="relative z-10 w-14 h-14 rounded-full bg-white text-masjid-coral flex items-center justify-center font-extrabold text-2xl shrink-0 shadow-sm">
                    J
                </div>
                <div class="relative z-10">
                    <h1 class="text-2xl sm:text-3xl font-extrabold">Profil Saya</h1>
                    <p id="prof-email-label" class="text-xs sm:text-sm text-white/90 mt-0.5">Kelola data akun jamaah Anda.</p>
                </div>
            </div>
            <div class="glass rounded-3xl p-6 sm:p-8 max-w-xl mx-auto space-y-4">
                <form id="form-profil" class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-masjid-navy">Nama Lengkap</label>
                        <input type="text" id="prof-name" required class="w-full px-4 py-2.5 rounded-xl border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-masjid-indigo transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-masjid-navy">No. Telepon</label>
                        <input type="text" id="prof-telp" class="w-full px-4 py-2.5 rounded-xl border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-masjid-indigo transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold mb-1 text-masjid-navy">Alamat</label>
                        <textarea id="prof-alamat" rows="2" class="w-full px-4 py-2.5 rounded-xl border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-masjid-indigo transition"></textarea>
                    </div>
                    <div class="flex items-center justify-between pt-2">
                        <button type="submit" class="btn-press px-6 py-2.5 rounded-xl bg-[#d82e46] hover:bg-[#c42840] text-white font-bold text-sm transition shadow-xs">
                            Simpan Perubahan
                        </button>
                        <button type="button" onclick="logoutUser()" class="btn-press px-4 py-2 rounded-xl bg-gray-100 hover:bg-rose-50 text-[#d82e46] font-bold text-xs transition">
                            Keluar Akun
                        </button>
                    </div>
                </form>
            </div>
            <div id="jamaah-passkey-manager" class="glass rounded-3xl p-6 sm:p-8 max-w-xl mx-auto"></div>
        </section>
