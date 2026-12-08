@extends('layouts.app')

@section('title', 'IMPACT Masjid — Menyatukan Jamaah, Memakmurkan Masjid')

@section('content')
<div id="landing-root" class="relative min-h-screen lg:h-dvh lg:overflow-hidden w-full bg-white pattern-islami flex flex-col justify-between transition-all duration-500 ease-out">
    <!-- Gen Z Liquid Portal Transition Overlay -->
    <div id="portal-transition-overlay" class="pointer-events-none fixed inset-0 z-50 flex items-center justify-center opacity-0" style="clip-path: circle(0% at 50% 50%); transition: clip-path 0.52s cubic-bezier(0.22, 1, 0.36, 1), opacity 0.2s ease;">
        <div id="portal-transition-bg" class="absolute inset-0 bg-gradient-to-br from-[#ec3d56] via-[#f04760] to-[#4e4b9f]"></div>
        <div id="portal-transition-pill" class="relative z-10 flex items-center gap-3 px-6 py-3.5 rounded-full bg-white/15 backdrop-blur-md border border-white/25 text-white shadow-2xl scale-75 opacity-0 transition-all duration-300" style="transition-timing-function: cubic-bezier(0.34, 1.56, 0.64, 1);">
            <span class="w-8 h-8 rounded-full bg-white text-[#ec3d56] flex items-center justify-center shadow-sm">
                <svg class="w-4 h-4 animate-pulse" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                    <path d="M12 2c-.4 0-.75.23-.9.59C10.55 3.9 9.2 4.78 8.2 5.78 6.8 7.18 6 8.85 6 10.75V12H4.5a.75.75 0 0 0-.75.75V20a1 1 0 0 0 1 1h14.5a1 1 0 0 0 1-1v-7.25a.75.75 0 0 0-.75-.75H18v-1.25c0-1.9-.8-3.57-2.2-4.97-1-1-2.35-1.88-2.9-3.19A.98.98 0 0 0 12 2Zm-3 17v-3.25a3 3 0 0 1 6 0V19H9Z"/>
                </svg>
            </span>
            <span id="portal-transition-label" class="text-sm sm:text-base font-extrabold tracking-tight">Menuju Portal...</span>
        </div>
    </div>
    <!-- Background Layers Persis Figma -->
    <img src="{{ asset('assets/landing/bg-base.svg') }}" alt="" class="pointer-events-none select-none absolute inset-0 w-full h-full object-cover z-0">
    <div class="pointer-events-none select-none absolute inset-0 overflow-hidden z-0">
        <img src="{{ asset('assets/landing/bg-ilustrasi.svg') }}" alt="" class="absolute left-[-21.5%] top-[-32.2%] w-[143.75%] h-[167.8%] max-w-none object-cover">
    </div>

    <!-- Header -->
    <header class="relative z-10 w-full max-w-[1440px] mx-auto px-6 sm:px-10 xl:px-14 pt-4 sm:pt-5 lg:pt-6 flex items-center justify-between shrink-0 fade-up">
        <a href="/" class="flex items-center gap-3 group focus-visible:ring-2 focus-visible:ring-masjid-indigo focus-visible:ring-offset-2 rounded-xl">
            <img src="{{ asset('assets/landing/logo-icon.svg') }}" alt="Logo Masjid" class="w-10 h-10 sm:w-11 sm:h-11 shrink-0 transition duration-300 group-hover:scale-110 group-hover:rotate-3">
            <span id="landing-masjid-name" class="text-base sm:text-lg xl:text-xl font-bold text-masjid-navy tracking-tight truncate max-w-[200px] sm:max-w-sm">
                IMPACT Masjid
            </span>
        </a>

        <!-- Optional quick link kalau sudah login -->
        <div id="landing-session-badge" class="hidden items-center gap-2 shrink-0">
            <a id="landing-session-link" href="/portal"
                class="px-4 py-2 rounded-xl bg-masjid-yellow text-masjid-navy text-xs sm:text-sm font-bold shadow-sm hover:opacity-90 transition btn-press focus-visible:ring-2 focus-visible:ring-masjid-indigo focus-visible:ring-offset-2">
                Buka Portal
            </a>
        </div>
    </header>

    <!-- Main Hero Section -->
    <main class="relative z-10 w-full max-w-[1440px] mx-auto px-6 sm:px-10 xl:px-14 py-4 lg:py-4 flex-1 min-h-0 flex flex-col lg:flex-row items-center justify-between gap-6 lg:gap-10">
        <!-- Left Text & CTA -->
        <div class="w-full lg:w-[48%] space-y-3.5 sm:space-y-4 lg:space-y-[clamp(0.75rem,1.8vh,1.5rem)]">
            <div class="fade-up">
                <span class="inline-block bg-masjid-yellow text-masjid-navy text-xs sm:text-sm font-bold px-4 sm:px-5 py-1.5 lg:py-2 rounded-full shadow-sm">
                    Assalamu'alaikum, selamat datang
                </span>
            </div>

            <h1 class="text-3xl sm:text-4xl lg:text-[clamp(2.1rem,min(3.6vw,5.6vh),3.5rem)] font-extrabold text-masjid-navy leading-[1.1] tracking-tight fade-up fade-up-d1">
                <span class="block">Menyatukan jamaah,</span>
                <span class="block mt-1">memakmurkan</span>
                <span class="inline-block relative mt-1.5 px-4 py-0.5 rounded-2xl bg-[#ececec]/85">
                    masjid.
                </span>
            </h1>

            <p class="text-sm sm:text-base xl:text-lg text-masjid-muted max-w-md leading-relaxed fade-up fade-up-d2">
                Sistem informasi <span id="landing-desc-name">IMPACT Masjid</span>. Masuk atau daftar untuk memulai.
            </p>

            <div class="flex flex-wrap items-center gap-3.5 pt-1 fade-up fade-up-d3">
                <a href="/login" onclick="return smoothNavigate(event, '/login', 'masuk')"
                    class="btn-press group relative overflow-hidden inline-flex items-center justify-center gap-2 min-w-[136px] px-7 py-2.5 sm:py-3 xl:py-3.5 rounded-2xl bg-[#d82e46] hover:bg-[#c42840] text-white font-bold text-sm sm:text-base shadow-md hover:shadow-xl hover:-translate-y-0.5 transition-all duration-300 focus-visible:ring-2 focus-visible:ring-masjid-indigo focus-visible:ring-offset-2">
                    <span>Masuk</span>
                    <svg class="w-4 h-4 transition-transform duration-300 group-hover:translate-x-1" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>
                </a>
                <a href="/register" onclick="return smoothNavigate(event, '/register', 'daftar')"
                    class="btn-press group inline-flex items-center justify-center gap-2 min-w-[136px] px-7 py-2.5 sm:py-3 xl:py-3.5 rounded-2xl bg-white hover:bg-[#fff5f6] text-masjid-navy border-2 border-[#d82e46] font-bold text-sm sm:text-base transition-all duration-300 shadow-sm hover:shadow-md hover:-translate-y-0.5 focus-visible:ring-2 focus-visible:ring-masjid-indigo focus-visible:ring-offset-2">
                    <span>Daftar</span>
                    <svg class="w-4 h-4 text-[#d82e46] transition-transform duration-300 group-hover:rotate-12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.3" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="M16 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"/><circle cx="8.5" cy="7" r="4"/><line x1="20" y1="8" x2="20" y2="14"/><line x1="23" y1="11" x2="17" y2="11"/></svg>
                </a>
            </div>

            <!-- Feature pills dengan ikon vektor proper & glass -->
            <div class="flex flex-wrap gap-2 fade-up fade-up-d4">
                <span class="glass inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full text-masjid-muted">
                    <svg class="w-3.5 h-3.5 text-masjid-coral shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="3" y="4" width="18" height="18" rx="2" ry="2"></rect>
                        <line x1="16" y1="2" x2="16" y2="6"></line>
                        <line x1="8" y1="2" x2="8" y2="6"></line>
                        <line x1="3" y1="10" x2="21" y2="10"></line>
                    </svg>
                    <span>Jadwal Salat</span>
                </span>
                <span class="glass inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full text-masjid-muted">
                    <svg class="w-3.5 h-3.5 text-masjid-coral shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <rect x="2" y="5" width="20" height="14" rx="2"></rect>
                        <line x1="2" y1="10" x2="22" y2="10"></line>
                    </svg>
                    <span>Transparansi Keuangan</span>
                </span>
                <span class="glass inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full text-masjid-muted">
                    <svg class="w-3.5 h-3.5 text-masjid-coral shrink-0" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                        <path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"></path>
                    </svg>
                    <span>Inventaris</span>
                </span>
                <span class="glass inline-flex items-center gap-1.5 text-xs font-semibold px-3 py-1.5 rounded-full text-masjid-muted">
                    <svg class="w-3.5 h-3.5 text-masjid-coral shrink-0" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                        <path d="M12 2c-.4 0-.75.23-.9.59C10.55 3.9 9.2 4.78 8.2 5.78 6.8 7.18 6 8.85 6 10.75V12H4.5a.75.75 0 0 0-.75.75V20a1 1 0 0 0 1 1h14.5a1 1 0 0 0 1-1v-7.25a.75.75 0 0 0-.75-.75H18v-1.25c0-1.9-.8-3.57-2.2-4.97-1-1-2.35-1.88-2.9-3.19A.98.98 0 0 0 12 2Zm-3 17v-3.25a3 3 0 0 1 6 0V19H9Z"/>
                    </svg>
                    <span>Kegiatan Masjid</span>
                </span>
            </div>
        </div>

        <!-- Right Mosque Illustration (Persis Figma + adaptive viewport) -->
        <div class="w-full lg:w-[48%] flex items-center justify-center hero-fade">
            <div class="relative w-full max-w-[290px] sm:max-w-[360px] lg:max-w-[min(38vw,58vh,500px)] aspect-[540/560]">
                <!-- Lingkaran kuning kecil kiri bawah -->
                <img src="{{ asset('assets/landing/art-circle-yellow.svg') }}" alt=""
                    class="pointer-events-none select-none absolute left-[-4%] bottom-[2%] w-[28%] h-auto z-0 float-mid">

                <!-- Lingkaran outline kuning kanan atas -->
                <img src="{{ asset('assets/landing/art-circle-outline.svg') }}" alt=""
                    class="pointer-events-none select-none absolute right-[-4%] top-[-2%] w-[19%] h-auto z-0 float-slow" style="animation-delay:1s">

                <!-- Lingkaran utama ilustrasi masjid -->
                <div class="relative w-[86%] aspect-square mx-auto mt-[4%] z-10 float-slow">
                    <img src="{{ asset('assets/landing/art-mosque-bg.svg') }}" alt="" class="absolute inset-0 w-full h-full object-contain">
                    <div class="absolute inset-0 w-full h-full" style="-webkit-mask-image: url('{{ asset('assets/landing/art-mosque-mask.svg') }}'); mask-image: url('{{ asset('assets/landing/art-mosque-mask.svg') }}'); -webkit-mask-size: 100% 100%; mask-size: 100% 100%; -webkit-mask-repeat: no-repeat; mask-repeat: no-repeat;">
                        <img src="{{ asset('assets/landing/art-mosque.svg') }}" alt="Ilustrasi Masjid" class="w-full h-full object-cover object-top">
                    </div>
                </div>
            </div>
        </div>
    </main>

    <!-- Footer -->
    <footer class="relative z-10 w-full max-w-[1440px] mx-auto px-6 sm:px-10 xl:px-14 pb-3 sm:pb-4 pt-1 flex flex-col sm:flex-row items-center justify-between gap-2 text-xs text-masjid-muted shrink-0">
        <span id="landing-masjid-alamat">Surakarta, Jawa Tengah</span>
        <span>© {{ date('Y') }} <span id="landing-footer-name">IMPACT Masjid</span></span>
    </footer>
</div>
@endsection

@push('scripts')
<script>
    function smoothNavigate(e, url, mode = 'masuk') {
        if (e.metaKey || e.ctrlKey || e.shiftKey) return true;
        e.preventDefault();

        const overlay = document.getElementById('portal-transition-overlay');
        const bg = document.getElementById('portal-transition-bg');
        const pill = document.getElementById('portal-transition-pill');
        const label = document.getElementById('portal-transition-label');
        const root = document.getElementById('landing-root');

        const rect = e.currentTarget?.getBoundingClientRect?.();
        const x = rect ? Math.round(rect.left + rect.width / 2) : Math.round(window.innerWidth / 2);
        const y = rect ? Math.round(rect.top + rect.height / 2) : Math.round(window.innerHeight / 2);

        if (overlay && bg && pill) {
            if (mode === 'daftar') {
                bg.className = 'absolute inset-0 bg-gradient-to-br from-[#ec3d56] via-[#f5735c] to-[#fec227]';
                if (label) label.textContent = 'Menyiapkan Pendaftaran...';
            } else {
                bg.className = 'absolute inset-0 bg-gradient-to-br from-[#ec3d56] via-[#d9386a] to-[#4e4b9f]';
                if (label) label.textContent = 'Membuka Halaman Masuk...';
            }

            overlay.style.clipPath = `circle(0px at ${x}px ${y}px)`;
            overlay.style.opacity = '1';
            overlay.style.pointerEvents = 'auto';

            requestAnimationFrame(() => {
                overlay.style.clipPath = `circle(150vmax at ${x}px ${y}px)`;
                setTimeout(() => {
                    pill.style.opacity = '1';
                    pill.style.transform = 'scale(1)';
                }, 120);
            });
        }

        if (root) {
            root.style.transform = 'scale(0.97)';
        }

        setTimeout(() => { window.location.href = url; }, 440);
        return false;
    }

    // Cek jika user sudah login, tampilkan tombol akses cepat ke portal/admin
    const user = getAuthUser();
    if (user) {
        const badge = document.getElementById('landing-session-badge');
        const link = document.getElementById('landing-session-link');
        badge.classList.remove('hidden');
        badge.classList.add('flex');
        link.href = user.role === 'admin' ? '/admin' : '/portal';
        link.textContent = user.role === 'admin' ? `Dashboard (${user.name}) →` : `Portal Jamaah (${user.name}) →`;
    }

    // Ambil nama dan alamat masjid dinamis dari API
    apiFetch('/jadwal-salat').then(res => {
        const m = res.data?.masjid;
        if (!m) return;
        if (m.nama_masjid) {
            document.getElementById('landing-masjid-name').textContent = m.nama_masjid;
            document.getElementById('landing-desc-name').textContent = m.nama_masjid;
            document.getElementById('landing-footer-name').textContent = m.nama_masjid;
        }
        if (m.alamat) {
            document.getElementById('landing-masjid-alamat').textContent = m.alamat;
        }
    }).catch(() => {});
</script>
@endpush
