<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'IMPACT Masjid')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    fontFamily: {
                        sans: ['"Plus Jakarta Sans"', 'sans-serif'],
                    },
                    colors: {
                        masjid: {
                            yellow: '#fec227',
                            yellowDark: '#e6a600',
                            indigo: '#4e4b9f',
                            coral: '#ec3d56',
                            navy: '#0f0f3d',
                            muted: '#4a4a7a',
                            bg: '#f6f7fa',
                        }
                    }
                }
            }
        }
    </script>
    <style>
        :root {
            --masjid-yellow: #fec227;
            --masjid-yellow-dark: #e6a600;
            --masjid-indigo: #4e4b9f;
            --masjid-coral: #ec3d56;
            --masjid-coral-aa: #d82e46;
            --masjid-coral-aa-hover: #c42840;
            --masjid-navy: #0f0f3d;
            --masjid-muted: #4a4a7a;
            --masjid-bg: #f6f7fa;
            --shadow-soft: 0 4px 20px -2px rgba(15, 15, 61, 0.06), 0 2px 6px -1px rgba(15, 15, 61, 0.03);
            --shadow-card: 0 10px 30px -6px rgba(15, 15, 61, 0.08), 0 4px 12px -4px rgba(15, 15, 61, 0.04);
            --shadow-elevated: 0 18px 40px -10px rgba(15, 15, 61, 0.14), 0 6px 16px -4px rgba(15, 15, 61, 0.06);
        }

        html { scroll-behavior: smooth; }
        body { font-family: 'Plus Jakarta Sans', sans-serif; }

        /* ── Global Focus Visible (A11y) ── */
        :focus-visible {
            outline: 2px solid var(--masjid-indigo);
            outline-offset: 2px;
        }

        /* ── Motif Geometris Islami (Bintang 8 Sudut Halus) ── */
        .pattern-islami {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 64 64' fill='none'%3E%3Cg stroke='%234e4b9f' stroke-opacity='0.06' stroke-width='1'%3E%3Crect x='18' y='18' width='28' height='28' rx='2'/%3E%3Crect x='18' y='18' width='28' height='28' rx='2' transform='rotate(45 32 32)'/%3E%3Ccircle cx='32' cy='32' r='6'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 64px 64px;
        }
        .pattern-islami-light {
            background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='64' height='64' viewBox='0 0 64 64' fill='none'%3E%3Cg stroke='%23ffffff' stroke-opacity='0.08' stroke-width='1'%3E%3Crect x='18' y='18' width='28' height='28' rx='2'/%3E%3Crect x='18' y='18' width='28' height='28' rx='2' transform='rotate(45 32 32)'/%3E%3Ccircle cx='32' cy='32' r='6'/%3E%3C/g%3E%3C/svg%3E");
            background-size: 64px 64px;
        }

        /* ── Glassmorphism Ringan ── */
        .glass {
            background: rgba(255, 255, 255, 0.72);
            backdrop-filter: blur(12px);
            -webkit-backdrop-filter: blur(12px);
            border: 1px solid rgba(255, 255, 255, 0.65);
            box-shadow: var(--shadow-soft);
        }

        /* ── Custom Scrollbar ── */
        ::-webkit-scrollbar { width: 7px; height: 7px; }
        ::-webkit-scrollbar-track { background: transparent; }
        ::-webkit-scrollbar-thumb { background: rgba(15, 15, 61, 0.16); border-radius: 9999px; }
        ::-webkit-scrollbar-thumb:hover { background: rgba(15, 15, 61, 0.3); }
        .no-scrollbar::-webkit-scrollbar { display: none; }
        .no-scrollbar { -ms-overflow-style: none; scrollbar-width: none; }

        /* ── Modal Pop ── */
        .modal-pop { animation: modalPop 0.22s cubic-bezier(0.22,1,0.36,1) both; }
        @keyframes modalPop {
            from { transform: scale(0.95) translateY(8px); opacity: 0; }
            to   { transform: scale(1)    translateY(0);   opacity: 1; }
        }

        /* ── Toast ── */
        .toast-enter { animation: toastIn 0.3s cubic-bezier(0.34,1.56,0.64,1) both; }
        @keyframes toastIn {
            from { transform: translateX(60px) scale(0.9); opacity: 0; }
            to   { transform: translateX(0)    scale(1);   opacity: 1; }
        }

        /* ── Fade-up (section / card entry) ── */
        .fade-up { animation: fadeUp 0.45s cubic-bezier(0.22,1,0.36,1) both; }
        @keyframes fadeUp {
            from { transform: translateY(22px); opacity: 0; }
            to   { transform: translateY(0);    opacity: 1; }
        }
        .fade-up-d1 { animation-delay: 0.07s; }
        .fade-up-d2 { animation-delay: 0.14s; }
        .fade-up-d3 { animation-delay: 0.21s; }
        .fade-up-d4 { animation-delay: 0.28s; }

        /* ── Float (mosque illustration, decorative circles) ── */
        .float-slow { animation: floatSlow 5s ease-in-out infinite; }
        .float-mid  { animation: floatSlow 3.5s ease-in-out infinite alternate; }
        @keyframes floatSlow {
            0%,100% { transform: translateY(0); }
            50%      { transform: translateY(-12px); }
        }

        /* ── Shimmer skeleton ── */
        .skeleton {
            background: linear-gradient(90deg, #e5e7eb 25%, #f3f4f6 50%, #e5e7eb 75%);
            background-size: 200% 100%;
            animation: shimmer 1.4s infinite;
            border-radius: 10px;
        }
        @keyframes shimmer {
            0%   { background-position: 200% 0; }
            100% { background-position: -200% 0; }
        }

        /* ── Pulse ring (active prayer time) ── */
        .pulse-ring {
            animation: pulseRing 2s cubic-bezier(0.4,0,0.6,1) infinite;
        }
        @keyframes pulseRing {
            0%,100% { box-shadow: 0 0 0 0 rgba(255,255,255,0.45); }
            50%      { box-shadow: 0 0 0 8px rgba(255,255,255,0); }
        }

        /* ── Card lift on hover ── */
        .card-lift {
            transition: transform 0.22s ease, box-shadow 0.22s ease;
        }
        .card-lift:hover {
            transform: translateY(-2px);
            box-shadow: var(--shadow-card);
        }

        /* ── Button press ── */
        .btn-press { transition: transform 0.1s ease; }
        .btn-press:active { transform: scale(0.96); }

        /* ── Smooth section switch ── */
        .portal-section, .admin-section { display: none; }
        .portal-section.active-section, .admin-section.active-section {
            display: block;
            animation: fadeUp 0.35s cubic-bezier(0.22,1,0.36,1) both;
        }

        /* ── Page-load hero fade ── */
        .hero-fade { animation: heroFade 0.6s ease both; }
        @keyframes heroFade {
            from { opacity: 0; transform: scale(0.98); }
            to   { opacity: 1; transform: scale(1); }
        }

        /* ── Spin loader ── */
        .spin-loader {
            width: 20px; height: 20px;
            border: 3px solid rgba(255,255,255,0.3);
            border-top-color: white;
            border-radius: 50%;
            animation: spin 0.7s linear infinite;
            display: inline-block;
        }
        @keyframes spin { to { transform: rotate(360deg); } }

        /* ── Number count-up (admin stats) ── */
        .count-ready { transition: all 0.6s ease; }

        /* ── Reduced Motion (A11y) ── */
        @media (prefers-reduced-motion: reduce) {
            *, *::before, *::after {
                animation-duration: 0.01ms !important;
                animation-iteration-count: 1 !important;
                transition-duration: 0.01ms !important;
                scroll-behavior: auto !important;
            }
        }
    </style>
    @stack('styles')
</head>
<body class="bg-masjid-bg text-masjid-navy antialiased min-h-screen overflow-x-hidden">
    @yield('content')

    <!-- Global Toast Notification -->
    <div id="toast-container" class="fixed bottom-5 right-5 z-50 flex flex-col gap-2 max-w-sm"></div>

    <script>
        window.API_BASE = '/api';

        window.getAuthToken = () => localStorage.getItem('impact_token');
        window.getAuthUser = () => {
            try {
                return JSON.parse(localStorage.getItem('impact_user') || 'null');
            } catch {
                return null;
            }
        };
        window.setAuth = (token, user) => {
            localStorage.setItem('impact_token', token);
            localStorage.setItem('impact_user', JSON.stringify(user));
        };
        window.clearAuth = () => {
            localStorage.removeItem('impact_token');
            localStorage.removeItem('impact_user');
        };

        window.showToast = (message, type = 'success') => {
            const container = document.getElementById('toast-container');
            const el = document.createElement('div');
            const bg = type === 'error' ? 'bg-masjid-coral text-white' : (type === 'warning' ? 'bg-amber-500 text-white' : 'bg-emerald-600 text-white');
            el.className = `toast-enter px-4 py-3 rounded-xl shadow-lg text-sm font-semibold flex items-center justify-between gap-3 ${bg}`;
            el.innerHTML = `<span>${message}</span><button onclick="this.parentElement.remove()" class="opacity-80 hover:opacity-100">&times;</button>`;
            container.appendChild(el);
            setTimeout(() => el.remove(), 4500);
        };

        window.apiFetch = async (path, options = {}) => {
            const token = getAuthToken();
            const isFormData = options.body instanceof FormData;
            const headers = {
                'Accept': 'application/json',
                ...(isFormData ? {} : { 'Content-Type': 'application/json' }),
                ...(token ? { 'Authorization': `Bearer ${token}` } : {}),
                ...(options.headers || {}),
            };

            const res = await fetch(`${window.API_BASE}${path}`, {
                ...options,
                headers,
            });

            const json = await res.json().catch(() => ({}));
            if (!res.ok) {
                const errMsg = json.message || 'Terjadi kesalahan pada server.';
                if (res.status === 401) {
                    clearAuth();
                }
                const err = new Error(errMsg);
                err.status = res.status;
                err.errors = json.errors || null;
                throw err;
            }
            return json;
        };

        window.formatRupiah = (angka) => {
            return new Intl.NumberFormat('id-ID', {
                style: 'currency',
                currency: 'IDR',
                minimumFractionDigits: 0,
            }).format(Number(angka || 0));
        };

        window.formatTanggal = (iso) => {
            if (!iso) return '-';
            return new Date(iso).toLocaleDateString('id-ID', {
                day: '2-digit', month: 'short', year: 'numeric'
            });
        };
    </script>
    @stack('scripts')
</body>
</html>
