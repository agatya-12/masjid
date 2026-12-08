        <!-- SECTION: BERINFAQ (PERSIS FIGMA) -->
        <section id="sec-infaq" class="portal-section space-y-6">
            <!-- Coral hero banner -->
            <div class="relative overflow-hidden rounded-3xl px-7 py-7 text-white shadow-md bg-masjid-coral pattern-islami-light">
                <div class="pointer-events-none absolute -right-12 -top-12 w-48 h-48 rounded-full bg-white/10"></div>
                <h1 class="relative z-10 text-2xl sm:text-[32px] font-extrabold tracking-tight">Berinfaq</h1>
                <p class="relative z-10 text-xs sm:text-sm text-white/90 mt-1">Infaq anda tercatat otomatis di laporan keuangan.</p>
            </div>

            <!-- Guest notice -->
            <div id="infaq-guest-notice" class="hidden bg-amber-50 border border-amber-200 rounded-2xl p-5 flex items-center justify-between gap-4">
                <p class="text-sm font-medium text-amber-900">Silakan masuk terlebih dahulu untuk melakukan infaq online.</p>
                <a href="/login" class="btn-press px-4 py-2 rounded-xl bg-[#ec3d56] text-white font-bold text-sm shrink-0">Masuk</a>
            </div>

            <!-- Auth area: 2-column adaptive layout -->
            <div id="infaq-auth-area" class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
                <!-- Kolom Kiri: Nominal, Metode, CTA & Instruksi Pembayaran -->
                <div class="lg:col-span-7 space-y-5 min-w-0">
                    <!-- Card 1: Nominal input -->
                    <div class="bg-white rounded-2xl border border-[#ebebeb] p-5 sm:p-6 space-y-5 shadow-2xs">
                        <div class="text-xs font-semibold text-[#6e7382]">Nominal infaq</div>
                        <div class="flex items-baseline border-b-2 border-[#ec3d56] pb-2.5">
                            <span class="text-xl sm:text-2xl font-bold text-[#6e7382] mr-2">Rp</span>
                            <input type="number" id="infaq-jumlah" min="1000" step="1000" value="0" oninput="updateInfaqButtonState()"
                                class="flex-1 text-3xl sm:text-4xl font-extrabold bg-transparent border-0 focus:outline-none text-[#0f0f3d] placeholder-gray-300 min-w-0"
                                placeholder="0">
                        </div>

                        <div class="space-y-2">
                            <div class="text-xs font-medium text-[#6e7382]">Pilih cepat</div>
                            <div class="flex flex-wrap gap-2">
                                <button type="button" onclick="setInfaqNominal(10000)" class="btn-press px-3.5 py-1.5 rounded-full bg-white border border-gray-200 hover:border-[#ec3d56] hover:text-[#ec3d56] text-xs font-bold text-[#0f0f3d] transition">Rp 10.000</button>
                                <button type="button" onclick="setInfaqNominal(25000)" class="btn-press px-3.5 py-1.5 rounded-full bg-white border border-gray-200 hover:border-[#ec3d56] hover:text-[#ec3d56] text-xs font-bold text-[#0f0f3d] transition">Rp 25.000</button>
                                <button type="button" onclick="setInfaqNominal(50000)" class="btn-press px-3.5 py-1.5 rounded-full bg-white border border-gray-200 hover:border-[#ec3d56] hover:text-[#ec3d56] text-xs font-bold text-[#0f0f3d] transition">Rp 50.000</button>
                                <button type="button" onclick="setInfaqNominal(100000)" class="btn-press px-3.5 py-1.5 rounded-full bg-white border border-gray-200 hover:border-[#ec3d56] hover:text-[#ec3d56] text-xs font-bold text-[#0f0f3d] transition">Rp 100.000</button>
                                <button type="button" onclick="setInfaqNominal(250000)" class="btn-press px-3.5 py-1.5 rounded-full bg-white border border-gray-200 hover:border-[#ec3d56] hover:text-[#ec3d56] text-xs font-bold text-[#0f0f3d] transition">Rp 250.000</button>
                            </div>
                        </div>

                        <button type="button" id="btn-infaq-submit-top" onclick="submitInfaq()"
                            class="btn-press w-full py-3 rounded-xl bg-[#f3f4f6] hover:bg-[#e5e7eb] text-[#0f0f3d] font-bold text-sm transition">
                            Submit
                        </button>
                    </div>

                    <!-- Card 2: Metode pembayaran -->
                    <div class="bg-white rounded-2xl border border-[#ebebeb] p-5 sm:p-6 space-y-3.5 shadow-2xs">
                        <div>
                            <h3 class="text-sm sm:text-base font-extrabold text-[#0f0f3d]">Metode pembayaran</h3>
                            <p class="text-xs text-[#6e7382] mt-0.5">Pilih salah satu metode</p>
                        </div>
                        <div id="infaq-metode-list" class="space-y-2.5">
                            <label class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-white hover:bg-gray-50 has-[:checked]:bg-[#fdecee]/60 cursor-pointer border border-gray-200 has-[:checked]:border-[#ec3d56] transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-9 h-9 rounded-xl bg-[#fdecee] text-[#ec3d56] flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="3" y="3" width="7" height="7"></rect>
                                            <rect x="14" y="3" width="7" height="7"></rect>
                                            <rect x="3" y="14" width="7" height="7"></rect>
                                            <path d="M14 14h3v3h-3z"></path>
                                            <path d="M20 14v7h-7"></path>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-[#0f0f3d]">QRIS</div>
                                        <div class="text-xs text-[#6e7382] truncate">Scan dengan aplikasi pembayaran apa pun</div>
                                    </div>
                                </div>
                                <input type="radio" name="infaq-metode" value="qris" checked onchange="updateInfaqButtonState()" class="accent-[#ec3d56] w-4 h-4 shrink-0">
                            </label>

                            <label class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-white hover:bg-gray-50 has-[:checked]:bg-[#fdecee]/60 cursor-pointer border border-gray-200 has-[:checked]:border-[#ec3d56] transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-9 h-9 rounded-xl bg-[#f3f4f6] text-[#4a4a7a] flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <path d="M3 21h18"></path>
                                            <path d="M3 10h18"></path>
                                            <path d="M5 6l7-3 7 3"></path>
                                            <path d="M4 10v11"></path>
                                            <path d="M20 10v11"></path>
                                            <path d="M8 14v3"></path>
                                            <path d="M12 14v3"></path>
                                            <path d="M16 14v3"></path>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-[#0f0f3d]">Transfer Bank</div>
                                        <div class="text-xs text-[#6e7382] truncate">BCA, BRI, Mandiri, BNI</div>
                                    </div>
                                </div>
                                <input type="radio" name="infaq-metode" value="va_bca" onchange="updateInfaqButtonState()" class="accent-[#ec3d56] w-4 h-4 shrink-0">
                            </label>

                            <label class="flex items-center justify-between gap-3 p-3.5 rounded-2xl bg-white hover:bg-gray-50 has-[:checked]:bg-[#fdecee]/60 cursor-pointer border border-gray-200 has-[:checked]:border-[#ec3d56] transition">
                                <div class="flex items-center gap-3 min-w-0">
                                    <span class="w-9 h-9 rounded-xl bg-[#f3f4f6] text-[#4a4a7a] flex items-center justify-center shrink-0">
                                        <svg class="w-5 h-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                            <rect x="2" y="6" width="20" height="12" rx="2"></rect>
                                            <circle cx="16" cy="12" r="2"></circle>
                                        </svg>
                                    </span>
                                    <div class="min-w-0">
                                        <div class="text-sm font-bold text-[#0f0f3d]">E-Wallet</div>
                                        <div class="text-xs text-[#6e7382] truncate">GoPay, OVO, DANA, ShopeePay</div>
                                    </div>
                                </div>
                                <input type="radio" name="infaq-metode" value="ewallet" onchange="updateInfaqButtonState()" class="accent-[#ec3d56] w-4 h-4 shrink-0">
                            </label>
                        </div>
                    </div>

                    <!-- Large CTA button -->
                    <button id="btn-infaq-cta" type="button" onclick="submitInfaq()"
                        class="btn-press w-full py-3.5 rounded-2xl bg-[#d82e46] hover:bg-[#c42840] text-white font-bold text-sm sm:text-base transition shadow-sm">
                        → Lanjut ke Pembayaran
                    </button>

                    <!-- Instruksi Pembayaran QRIS / VA / E-Wallet (tampil setelah submit, status pending) -->
                    <div id="infaq-instruction-box" class="hidden bg-white rounded-2xl border-2 border-[#ec3d56] p-5 sm:p-6 space-y-4 shadow-sm modal-pop">
                        <div class="flex items-center justify-between gap-2">
                            <div>
                                <span id="infaq-inst-badge" class="inline-block px-3 py-0.5 rounded-full bg-amber-100 text-amber-800 text-[11px] font-bold">Menunggu Pembayaran</span>
                                <h3 class="text-base font-extrabold text-[#0f0f3d] mt-1">Selesaikan Pembayaran Infaq</h3>
                            </div>
                            <button type="button" onclick="document.getElementById('infaq-instruction-box').classList.add('hidden')" class="text-xs text-[#6e7382] hover:text-[#0f0f3d] font-bold">Tutup</button>
                        </div>
                        <div id="infaq-instruction-detail" class="space-y-3 text-xs text-[#0f0f3d]"></div>
                    </div>
                </div>

                <!-- Kolom Kanan: Ringkasan, Penyaluran Infaq & Riwayat -->
                <div class="lg:col-span-5 space-y-5 min-w-0">
                    <!-- Ringkasan -->
                    <div class="bg-white rounded-2xl border border-[#ebebeb] p-5 sm:p-6 space-y-4 shadow-2xs">
                        <div>
                            <h3 class="text-base font-extrabold text-[#0f0f3d]">Ringkasan</h3>
                            <p class="text-xs text-[#6e7382] mt-0.5">Rincian infaq Anda</p>
                        </div>
                        <div class="space-y-2.5 text-xs sm:text-sm">
                            <div class="flex items-center justify-between">
                                <span class="text-[#6e7382]">Nominal</span>
                                <span id="infaq-sum-nominal" class="font-bold text-[#0f0f3d]">Rp 0</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[#6e7382]">Metode</span>
                                <span id="infaq-sum-metode" class="font-bold text-[#0f0f3d]">QRIS</span>
                            </div>
                            <div class="flex items-center justify-between">
                                <span class="text-[#6e7382]">Biaya admin</span>
                                <span class="font-bold text-[#0f0f3d]">Rp 0</span>
                            </div>
                            <div class="border-t border-gray-100 pt-2.5 flex items-center justify-between">
                                <span class="font-extrabold text-[#0f0f3d]">Total</span>
                                <span id="infaq-sum-total" class="text-base font-extrabold text-[#ec3d56]">Rp 0</span>
                            </div>
                        </div>
                        <div class="flex items-center gap-2.5 p-3 rounded-xl bg-emerald-50 text-emerald-800 text-xs font-semibold">
                            <svg class="w-4 h-4 text-emerald-600 shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="16 10 11 15 8 12"></polyline>
                            </svg>
                            <span>Tercatat otomatis di laporan keuangan</span>
                        </div>
                    </div>

                    <!-- Penyaluran Infaq -->
                    <div class="bg-white rounded-2xl border border-[#ebebeb] p-5 sm:p-6 space-y-4 shadow-2xs">
                        <div>
                            <h3 class="text-base font-extrabold text-[#0f0f3d]">Penyaluran Infaq</h3>
                            <p id="infaq-penyaluran-sub" class="text-xs text-[#6e7382] mt-0.5">Alokasi dana masjid</p>
                        </div>
                        <div id="infaq-penyaluran-list" class="space-y-3 text-xs"></div>
                    </div>

                    <!-- Riwayat Infaq -->
                    <div class="bg-white rounded-2xl border border-[#ebebeb] p-5 sm:p-6 space-y-3 shadow-2xs">
                        <h3 class="text-sm font-extrabold text-[#0f0f3d]">Riwayat Infaq Saya</h3>
                        <div id="list-riwayat-infaq" class="space-y-2.5 text-sm"></div>
                    </div>
                </div>
            </div>
        </section>
