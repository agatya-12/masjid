@extends('layouts.app')

@section('title', 'Masuk / Daftar — IMPACT Masjid')

@push('styles')
<style>
    .auth-enter {
        animation: authEnter 0.55s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }
    @keyframes authEnter {
        from { opacity: 0; transform: translateY(22px) scale(0.96); filter: blur(6px); }
        to   { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
    }

    .auth-swap {
        animation: authSwap 0.42s cubic-bezier(0.34, 1.56, 0.64, 1) both;
    }
    @keyframes authSwap {
        from { opacity: 0; transform: translateY(14px) scale(0.96); filter: blur(4px); }
        to   { opacity: 1; transform: translateY(0) scale(1); filter: blur(0); }
    }

    .orbit-slow {
        animation: orbitSlow 24s linear infinite;
    }
    @keyframes orbitSlow {
        from { transform: rotate(0deg); }
        to   { transform: rotate(360deg); }
    }

    .pulse-soft {
        animation: pulseSoft 4.5s ease-in-out infinite;
    }
    @keyframes pulseSoft {
        0%, 100% { transform: scale(1); opacity: 0.16; }
        50%      { transform: scale(1.08); opacity: 0.26; }
    }
</style>
@endpush

@section('content')
<div id="auth-wrapper" class="auth-enter min-h-screen lg:min-h-dvh flex flex-col lg:flex-row-reverse bg-[#f7f8ff] transition-all duration-300 ease-out">
    <!-- Hero Panel (Selalu di Sisi Kanan pada Desktop; Berganti Merah Coral <-> Kuning Emas) -->
    <div id="hero-panel" class="relative lg:w-[52%] bg-masjid-coral pattern-islami-light text-white p-7 sm:p-10 xl:p-14 flex flex-col justify-between overflow-hidden min-h-[260px] lg:min-h-dvh transition-colors duration-500 ease-out">
        <!-- Ornamen Geometri & Lingkaran Animasi -->
        <div id="hero-circle-1" class="pointer-events-none absolute -bottom-24 -right-24 w-72 h-72 rounded-full bg-masjid-indigo opacity-90 transition-all duration-500"></div>
        <div id="hero-circle-2" class="pointer-events-none absolute -bottom-10 right-36 w-32 h-32 rounded-full bg-masjid-yellow transition-all duration-500 float-mid"></div>
        <div class="pointer-events-none absolute -top-16 -left-16 w-48 h-48 rounded-full bg-white/10 float-slow"></div>
        <div class="pointer-events-none absolute top-1/4 right-10 w-24 h-24 rounded-full bg-white/15 pulse-soft"></div>

        <!-- Watermark Ornamen Bintang Islami & Kubah Berputar Halus -->
        <svg class="pointer-events-none select-none absolute -right-20 top-10 w-80 h-80 text-white/10 orbit-slow" viewBox="0 0 200 200" fill="none" aria-hidden="true">
            <circle cx="100" cy="100" r="88" stroke="currentColor" stroke-width="1.2" stroke-dasharray="6 6"/>
            <rect x="42" y="42" width="116" height="116" rx="8" stroke="currentColor" stroke-width="1.2"/>
            <rect x="42" y="42" width="116" height="116" rx="8" stroke="currentColor" stroke-width="1.2" transform="rotate(45 100 100)"/>
        </svg>

        <!-- Siluet Kubah Halus -->
        <svg class="pointer-events-none select-none absolute left-8 bottom-10 w-44 h-44 text-white/10 float-slow" style="animation-delay:1.2s" viewBox="0 0 120 120" fill="currentColor" aria-hidden="true">
            <path d="M60 12c-2 0-3.8 1.2-4.6 3-2.8 6.5-9.5 11-14.4 16C34 38 30 46.5 30 56v6h-7a3 3 0 0 0-3 3v37a5 5 0 0 0 5 5h70a5 5 0 0 0 5-5V65a3 3 0 0 0-3-3h-7v-6c0-9.5-4-18-11-25-4.9-5-11.6-9.5-14.4-16-.8-1.8-2.6-3-4.6-3Zm-15 84V80a15 15 0 0 1 30 0v16H45Z"/>
        </svg>

        <div class="relative z-10 flex items-center justify-between gap-3">
            <a href="/" onclick="return smoothAuthNavigate(event, '/')" class="text-lg sm:text-xl xl:text-2xl font-extrabold flex items-center gap-2.5 group min-w-0">
                <span id="hero-brand-dot" class="w-3.5 h-3.5 rounded-full bg-[#4e4b9f] inline-block shrink-0 transition-all duration-500 group-hover:scale-125"></span>
                <span id="brand-masjid-name" class="truncate">IMPACT Masjid</span>
            </a>
            <a href="/" onclick="return smoothAuthNavigate(event, '/')" class="text-xs sm:text-sm font-semibold bg-white/20 hover:bg-white/30 px-4 py-2 rounded-full transition btn-press shrink-0">
                ← Beranda Awal
            </a>
        </div>

        <div id="hero-copy" class="relative z-10 max-w-md my-6 lg:my-8 auth-swap">
            <div class="inline-flex items-center gap-2 bg-masjid-indigo text-white text-xs sm:text-sm font-semibold px-4 py-1.5 rounded-full mb-4 shadow-sm transition-colors duration-500" id="hero-badge-wrap">
                <svg class="w-3.5 h-3.5 shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2c-.4 0-.75.23-.9.59C10.55 3.9 9.2 4.78 8.2 5.78 6.8 7.18 6 8.85 6 10.75V12H4.5a.75.75 0 0 0-.75.75V20a1 1 0 0 0 1 1h14.5a1 1 0 0 0 1-1v-7.25a.75.75 0 0 0-.75-.75H18v-1.25c0-1.9-.8-3.57-2.2-4.97-1-1-2.35-1.88-2.9-3.19A.98.98 0 0 0 12 2Zm-3 17v-3.25a3 3 0 0 1 6 0V19H9Z"/>
                </svg>
                <span id="hero-badge">Portal Jamaah</span>
            </div>
            <h2 id="hero-heading" class="text-2xl sm:text-3xl xl:text-4xl font-extrabold leading-tight mb-3">
                Selamat datang kembali
            </h2>
            <p id="hero-desc" class="text-white/90 text-sm sm:text-base leading-relaxed">
                Masuk untuk berinfaq, mendaftar kegiatan, dan meminjam inventaris masjid.
            </p>
        </div>

        <div class="relative z-10 text-xs text-white/80 flex items-center justify-between">
            <span>© {{ date('Y') }} <span id="hero-footer-name">IMPACT Masjid</span></span>
            <span class="hidden sm:inline text-white/70">Transparan • Terpercaya • Berjamaah</span>
        </div>
    </div>

    <!-- Form Panel (Selalu di Sisi Kiri pada Desktop) -->
    <div class="lg:w-[48%] flex items-center justify-center p-6 sm:p-10 xl:p-12 bg-[#f7f8ff] overflow-y-auto">
        <div id="auth-form-container" class="w-full max-w-md space-y-5 fade-up">
            <!-- Toggle Jamaah / Pengurus -->
            <div class="bg-[#ececec] p-1.5 rounded-2xl flex gap-1.5 shadow-2xs">
                <button type="button" id="tab-jamaah" onclick="switchRoleTab('jamaah')"
                    class="flex-1 py-2.5 rounded-xl font-bold text-sm sm:text-base transition-all duration-300 bg-[#d82e46] text-white shadow-sm">
                    Jamaah
                </button>
                <button type="button" id="tab-pengurus" onclick="switchRoleTab('admin')"
                    class="flex-1 py-2.5 rounded-xl font-bold text-sm sm:text-base transition-all duration-300 text-masjid-navy hover:bg-white/60">
                    Pengurus
                </button>
            </div>

            <!-- Login Form -->
            <div id="login-box" class="space-y-4 auth-swap">
                <div>
                    <h1 id="login-title" class="text-2xl font-extrabold text-masjid-navy">Masuk Jamaah</h1>
                    <p id="login-subtitle" class="text-sm text-masjid-muted mt-1">Masuk dengan akun yang sudah terdaftar.</p>
                </div>

                <form id="login-form" class="space-y-4">
                    <div>
                        <label class="block text-sm font-semibold text-masjid-navy mb-1.5">Email</label>
                        <input type="email" id="login-email" required placeholder="nama@email.com"
                            class="w-full px-4 py-3 rounded-xl bg-white border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-masjid-indigo focus:border-transparent transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-masjid-navy mb-1.5">Password</label>
                        <div class="relative">
                            <input type="password" id="login-password" required placeholder="Masukkan password"
                                class="w-full px-4 py-3 rounded-xl bg-white border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-masjid-indigo focus:border-transparent transition pr-11">
                            <button type="button" onclick="togglePwd('login-password', this)" aria-label="Tampilkan password"
                                class="absolute right-3 top-1/2 -translate-y-1/2 text-gray-400 hover:text-masjid-navy p-1 transition">
                                <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                            </button>
                        </div>
                    </div>
                    <div class="flex items-center justify-between text-xs text-masjid-muted">
                        <label class="flex items-center gap-2 cursor-pointer">
                            <input type="checkbox" class="rounded border-gray-300 accent-masjid-coral"> Ingat saya
                        </label>
                        <span class="font-semibold text-masjid-navy">Lupa password?</span>
                    </div>
                    <div id="login-lockout-alert" class="hidden rounded-xl border border-red-200 bg-red-50 px-3.5 py-2.5 text-xs font-semibold text-red-700" role="alert"></div>
                    <button type="submit" id="login-submit-btn"
                        class="btn-press w-full py-3.5 rounded-xl bg-[#d82e46] hover:bg-[#c42840] text-white font-bold text-base transition duration-200 flex items-center justify-center gap-2 shadow-sm">
                        <span id="login-btn-text">Masuk</span>
                        <span id="login-btn-spin" class="hidden spin-loader"></span>
                    </button>
                    <button type="button" id="passkey-login-btn"
                        class="btn-press w-full py-3 rounded-xl bg-white hover:bg-[#f0f2ff] border border-[#c9ccef] text-masjid-navy font-bold text-sm transition duration-200 flex items-center justify-center gap-2 shadow-2xs">
                        <svg class="w-4 h-4 text-masjid-indigo shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M2 18v3c0 .6.4 1 1 1h4v-3h3v-3h2l1.4-1.4a6.5 6.5 0 1 0-4-4Z"/><circle cx="16.5" cy="7.5" r=".5" fill="currentColor"/></svg>
                        <span id="passkey-btn-text">Login dengan Passkey</span>
                    </button>
                </form>

                <div id="jamaah-register-prompt" class="text-center text-sm text-masjid-muted">
                    Belum punya akun?
                    <button type="button" onclick="toggleRegister(true)" class="font-bold text-[#d82e46] hover:underline">
                        Daftar sekarang
                    </button>
                </div>
                <div id="admin-note-prompt" class="hidden text-center text-sm text-masjid-muted">
                    Akun pengurus dibuat oleh admin masjid.
                </div>
            </div>

            <!-- Register Form (Khusus Jamaah) -->
            <div id="register-box" class="hidden space-y-4 auth-swap">
                <div>
                    <h1 class="text-2xl font-extrabold text-masjid-navy">Daftar Akun Jamaah</h1>
                    <p class="text-sm text-masjid-muted mt-1">Buat akun baru untuk berinfaq dan meminjam inventaris masjid.</p>
                </div>
                <form id="register-form" class="space-y-3.5">
                    <div>
                        <label class="block text-sm font-semibold text-masjid-navy mb-1">Nama Lengkap</label>
                        <input type="text" id="reg-name" required placeholder="Nama lengkap"
                            class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-masjid-indigo focus:border-transparent transition">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-masjid-navy mb-1">Email</label>
                        <input type="email" id="reg-email" required placeholder="nama@email.com"
                            class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-masjid-indigo focus:border-transparent transition">
                    </div>
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                        <div>
                            <label class="block text-sm font-semibold text-masjid-navy mb-1">Password</label>
                            <div class="relative">
                                <input type="password" id="reg-password" required minlength="8" placeholder="Min. 8 karakter"
                                    class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-masjid-indigo focus:border-transparent transition pr-10">
                                <button type="button" onclick="togglePwd('reg-password', this)" aria-label="Tampilkan password"
                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-masjid-navy p-1 transition">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        </div>
                        <div>
                            <label class="block text-sm font-semibold text-masjid-navy mb-1">Konfirmasi Password</label>
                            <div class="relative">
                                <input type="password" id="reg-password-confirm" required minlength="8" placeholder="Ulangi password"
                                    class="w-full px-4 py-2.5 rounded-xl bg-white border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-masjid-indigo focus:border-transparent transition pr-10">
                                <button type="button" onclick="togglePwd('reg-password-confirm', this)" aria-label="Tampilkan password"
                                    class="absolute right-2.5 top-1/2 -translate-y-1/2 text-gray-400 hover:text-masjid-navy p-1 transition">
                                    <svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>
                                </button>
                            </div>
                        </div>
                    </div>
                    <button type="submit" id="reg-submit-btn"
                        class="btn-press w-full py-3 rounded-xl bg-[#d82e46] hover:bg-[#c42840] text-white font-bold text-base transition flex items-center justify-center gap-2 shadow-sm">
                        <span id="reg-btn-text">Daftar Sekarang</span>
                        <span id="reg-btn-spin" class="hidden spin-loader"></span>
                    </button>
                </form>
                <div class="text-center text-sm text-masjid-muted">
                    Sudah punya akun?
                    <button type="button" onclick="toggleRegister(false)" class="font-bold text-[#d82e46] hover:underline">
                        Masuk di sini
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="/assets/passkey.js"></script>
<script>
    const eyeOpenSvg = `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M1 12s4-8 11-8 11 8 11 8-4 8-11 8-11-8-11-8z"/><circle cx="12" cy="12" r="3"/></svg>`;
    const eyeOffSvg = `<svg class="w-4 h-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M17.94 17.94A10.07 10.07 0 0 1 12 20c-7 0-11-8-11-8a18.45 18.45 0 0 1 5.06-5.94M9.9 4.24A9.12 9.12 0 0 1 12 4c7 0 11 8 11 8a18.5 18.5 0 0 1-2.16 3.19m-6.72-1.07a3 3 0 1 1-4.24-4.24"/><line x1="1" y1="1" x2="23" y2="23"/></svg>`;

    function togglePwd(inputId, btn) {
        const inp = document.getElementById(inputId);
        if (inp.type === 'password') {
            inp.type = 'text';
            btn.innerHTML = eyeOffSvg;
        } else {
            inp.type = 'password';
            btn.innerHTML = eyeOpenSvg;
        }
    }

    function smoothAuthNavigate(e, url) {
        if (e.metaKey || e.ctrlKey || e.shiftKey) return true;
        e.preventDefault();
        const wrapper = document.getElementById('auth-wrapper');
        if (wrapper) {
            wrapper.style.opacity = '0';
            wrapper.style.transform = 'scale(0.96) translateY(10px)';
            wrapper.style.filter = 'blur(6px)';
        }
        setTimeout(() => { window.location.href = url; }, 280);
        return false;
    }

    function replaySwapAnimation(el) {
        if (!el) return;
        el.classList.remove('auth-swap');
        void el.offsetWidth;
        el.classList.add('auth-swap');
    }

    let currentTab = 'jamaah';

    function switchRoleTab(role) {
        currentTab = role;
        toggleRegister(false);

        const heroPanel = document.getElementById('hero-panel');
        const heroCopy = document.getElementById('hero-copy');
        const c1 = document.getElementById('hero-circle-1');
        const c2 = document.getElementById('hero-circle-2');
        const dot = document.getElementById('hero-brand-dot');
        const tabJ = document.getElementById('tab-jamaah');
        const tabP = document.getElementById('tab-pengurus');
        const badgeWrap = document.getElementById('hero-badge-wrap');
        const badge = document.getElementById('hero-badge');
        const heading = document.getElementById('hero-heading');
        const desc = document.getElementById('hero-desc');
        const title = document.getElementById('login-title');
        const sub = document.getElementById('login-subtitle');
        const btn = document.getElementById('login-submit-btn');
        const txt = document.getElementById('login-btn-text');
        const regPrompt = document.getElementById('jamaah-register-prompt');
        const adminNote = document.getElementById('admin-note-prompt');
        const emailInp = document.getElementById('login-email');
        const pwdInp = document.getElementById('login-password');

        if (role === 'admin') {
            // Form TETAP di Kiri, Hero Kanan berganti Kuning Emas dengan animasi
            heroPanel.className = 'relative lg:w-[52%] bg-masjid-yellow pattern-islami-light text-white p-7 sm:p-10 xl:p-14 flex flex-col justify-between overflow-hidden min-h-[260px] lg:min-h-dvh transition-colors duration-500 ease-out';
            c1.className = 'pointer-events-none absolute -bottom-24 -right-24 w-72 h-72 rounded-full bg-masjid-yellowDark opacity-80 transition-all duration-500';
            c2.className = 'pointer-events-none absolute -bottom-10 right-36 w-32 h-32 rounded-full bg-masjid-coral transition-all duration-500 float-mid';
            dot.className = 'w-3.5 h-3.5 rounded-full bg-masjid-coral inline-block shrink-0 transition-all duration-500 group-hover:scale-125';
            badgeWrap.className = 'inline-flex items-center gap-2 bg-masjid-navy text-white text-xs sm:text-sm font-semibold px-4 py-1.5 rounded-full mb-4 shadow-sm transition-colors duration-500';

            tabP.className = 'flex-1 py-2.5 rounded-xl font-bold text-sm sm:text-base transition-all duration-300 bg-masjid-yellow text-masjid-navy shadow-sm';
            tabJ.className = 'flex-1 py-2.5 rounded-xl font-bold text-sm sm:text-base transition-all duration-300 text-masjid-navy hover:bg-white/60';
            badge.textContent = 'Portal Admin / Pengurus';
            heading.textContent = 'Kelola masjid dengan lebih mudah';
            desc.textContent = 'Akses keuangan, kegiatan, inventaris, jadwal petugas, dan pengumuman.';
            title.textContent = 'Masuk Pengurus';
            sub.textContent = 'Khusus akun dengan role admin.';
            if (txt) txt.textContent = 'Masuk sebagai Pengurus';
            btn.className = 'btn-press w-full py-3.5 rounded-xl bg-masjid-yellow hover:bg-masjid-yellowDark text-masjid-navy font-bold text-base transition duration-200 flex items-center justify-center gap-2 shadow-sm';
            emailInp.className = 'w-full px-4 py-3 rounded-xl bg-white border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-masjid-yellowDark focus:border-transparent transition';
            pwdInp.className = 'w-full px-4 py-3 rounded-xl bg-white border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-masjid-yellowDark focus:border-transparent transition pr-11';
            regPrompt.classList.add('hidden');
            adminNote.classList.remove('hidden');
        } else {
            // Form TETAP di Kiri, Hero Kanan Merah Coral dengan animasi
            heroPanel.className = 'relative lg:w-[52%] bg-masjid-coral pattern-islami-light text-white p-7 sm:p-10 xl:p-14 flex flex-col justify-between overflow-hidden min-h-[260px] lg:min-h-dvh transition-colors duration-500 ease-out';
            c1.className = 'pointer-events-none absolute -bottom-24 -right-24 w-72 h-72 rounded-full bg-masjid-indigo opacity-90 transition-all duration-500';
            c2.className = 'pointer-events-none absolute -bottom-10 right-36 w-32 h-32 rounded-full bg-masjid-yellow transition-all duration-500 float-mid';
            dot.className = 'w-3.5 h-3.5 rounded-full bg-masjid-indigo inline-block shrink-0 transition-all duration-500 group-hover:scale-125';
            badgeWrap.className = 'inline-flex items-center gap-2 bg-masjid-indigo text-white text-xs sm:text-sm font-semibold px-4 py-1.5 rounded-full mb-4 shadow-sm transition-colors duration-500';

            tabJ.className = 'flex-1 py-2.5 rounded-xl font-bold text-sm sm:text-base transition-all duration-300 bg-[#d82e46] text-white shadow-sm';
            tabP.className = 'flex-1 py-2.5 rounded-xl font-bold text-sm sm:text-base transition-all duration-300 text-masjid-navy hover:bg-white/60';
            badge.textContent = 'Portal Jamaah';
            heading.textContent = 'Selamat datang kembali';
            desc.textContent = 'Masuk untuk berinfaq, mendaftar kegiatan, dan meminjam inventaris masjid.';
            title.textContent = 'Masuk Jamaah';
            sub.textContent = 'Masuk dengan akun yang sudah terdaftar.';
            if (txt) txt.textContent = 'Masuk';
            btn.className = 'btn-press w-full py-3.5 rounded-xl bg-[#d82e46] hover:bg-[#c42840] text-white font-bold text-base transition duration-200 flex items-center justify-center gap-2 shadow-sm';
            emailInp.className = 'w-full px-4 py-3 rounded-xl bg-white border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-masjid-indigo focus:border-transparent transition';
            pwdInp.className = 'w-full px-4 py-3 rounded-xl bg-white border border-[#c9ccef] focus:outline-none focus:ring-2 focus:ring-masjid-indigo focus:border-transparent transition pr-11';
            regPrompt.classList.remove('hidden');
            adminNote.classList.add('hidden');
        }

        replaySwapAnimation(heroCopy);
        replaySwapAnimation(document.getElementById('login-box'));
    }

    function toggleRegister(show) {
        const loginBox = document.getElementById('login-box');
        const regBox = document.getElementById('register-box');
        loginBox.classList.toggle('hidden', show);
        regBox.classList.toggle('hidden', !show);
        replaySwapAnimation(show ? regBox : loginBox);
    }

    let lockoutTimer = null;

    function showLockoutAlert(seconds) {
        const alertBox = document.getElementById('login-lockout-alert');
        const btn = document.getElementById('login-submit-btn');
        if (!alertBox) return;
        if (lockoutTimer) clearInterval(lockoutTimer);

        if (btn) {
            btn.disabled = true;
            btn.classList.add('opacity-50', 'cursor-not-allowed');
        }

        let remaining = parseInt(seconds, 10);
        const render = () => {
            alertBox.textContent = `Terlalu banyak percobaan login. Silakan coba kembali dalam ${remaining} detik.`;
            alertBox.classList.remove('hidden');
        };

        render();
        lockoutTimer = setInterval(() => {
            remaining -= 1;
            if (remaining <= 0) {
                clearInterval(lockoutTimer);
                lockoutTimer = null;
                alertBox.classList.add('hidden');
                if (btn) {
                    btn.disabled = false;
                    btn.classList.remove('opacity-50', 'cursor-not-allowed');
                }
                return;
            }
            render();
        }, 1000);
    }

    document.getElementById('login-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const btn = document.getElementById('login-submit-btn');
        const txt = document.getElementById('login-btn-text');
        const spin = document.getElementById('login-btn-spin');
        btn.disabled = true;
        txt.textContent = 'Memuat...';
        spin.classList.remove('hidden');
        try {
            const res = await apiFetch('/auth/login', {
                method: 'POST',
                body: JSON.stringify({
                    email: document.getElementById('login-email').value.trim(),
                    password: document.getElementById('login-password').value,
                })
            });
            setAuth(res.data.token, res.data.user);
            showToast('Login berhasil! Mengalihkan...');
            setTimeout(() => {
                window.location.href = res.data.role === 'admin' ? '/admin' : '/portal';
            }, 450);
        } catch (err) {
            const match = err.message && err.message.match(/dalam (\d+) detik/);
            if (match) {
                showLockoutAlert(match[1]);
            }
            showToast(err.message, 'error');
            if (!lockoutTimer) btn.disabled = false;
            if (txt) txt.textContent = currentTab === 'admin' ? 'Masuk sebagai Pengurus' : 'Masuk';
            if (spin) spin.classList.add('hidden');
        }
    });

    document.getElementById('register-form').addEventListener('submit', async (e) => {
        e.preventDefault();
        const password = document.getElementById('reg-password').value;
        const confirm = document.getElementById('reg-password-confirm').value;

        if (password.length < 8) {
            showToast('Password minimal 8 karakter.', 'error');
            return;
        }
        if (password !== confirm) {
            showToast('Konfirmasi password tidak cocok.', 'error');
            return;
        }

        const btn = document.getElementById('reg-submit-btn');
        const txt = document.getElementById('reg-btn-text');
        const spin = document.getElementById('reg-btn-spin');
        btn.disabled = true;
        txt.textContent = 'Mendaftar...';
        spin.classList.remove('hidden');

        try {
            const res = await apiFetch('/auth/register', {
                method: 'POST',
                body: JSON.stringify({
                    name: document.getElementById('reg-name').value.trim(),
                    email: document.getElementById('reg-email').value.trim(),
                    password,
                    password_confirmation: confirm,
                })
            });
            setAuth(res.data.token, res.data.user);
            showToast('Registrasi berhasil! Selamat datang.');
            setTimeout(() => { window.location.href = '/portal'; }, 500);
        } catch (err) {
            const detail = err.errors ? Object.values(err.errors).flat().join(', ') : err.message;
            showToast(detail, 'error');
            btn.disabled = false;
            txt.textContent = 'Daftar Sekarang';
            spin.classList.add('hidden');
        }
    });

    // Default state: Jamaah (Form Kiri, Hero Coral Kanan)
    switchRoleTab('jamaah');
    if (window.location.pathname === '/register') {
        toggleRegister(true);
    }

    // Load nama masjid di header
    apiFetch('/jadwal-salat').then(res => {
        if (res.data?.masjid?.nama_masjid) {
            document.getElementById('brand-masjid-name').textContent = res.data.masjid.nama_masjid;
            document.getElementById('hero-footer-name').textContent = res.data.masjid.nama_masjid;
        }
    }).catch(() => {});

    document.getElementById('passkey-login-btn').addEventListener('click', async () => {
        if (!window.ImpactPasskey) {
            showToast('Modul Passkey belum siap. Muat ulang halaman.', 'error');
            return;
        }
        const btn = document.getElementById('passkey-login-btn');
        const txt = document.getElementById('passkey-btn-text');
        const email = document.getElementById('login-email').value.trim();
        btn.disabled = true;
        txt.textContent = 'Memverifikasi Passkey...';
        try {
            const data = await window.ImpactPasskey.login(email || null, apiFetch);
            setAuth(data.token, data.user);
            showToast('Login dengan Passkey berhasil! Mengalihkan...');
            setTimeout(() => {
                window.location.href = data.role === 'admin' ? '/admin' : '/portal';
            }, 450);
        } catch (err) {
            const match = err.message && err.message.match(/dalam (\d+) detik/);
            if (match) {
                showLockoutAlert(match[1]);
            }
            showToast(err.message, 'error');
            btn.disabled = false;
            txt.textContent = 'Login dengan Passkey';
        }
    });
</script>
@endpush
