(function (window) {
    'use strict';

    function isSupported() {
        return Boolean(
            window.PublicKeyCredential &&
            navigator.credentials &&
            typeof navigator.credentials.create === 'function' &&
            typeof navigator.credentials.get === 'function'
        );
    }

    function bufferToBase64Url(buffer) {
        const bytes = new Uint8Array(buffer);
        let binary = '';
        for (let i = 0; i < bytes.byteLength; i++) {
            binary += String.fromCharCode(bytes[i]);
        }
        return btoa(binary).replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '');
    }

    function base64UrlToBuffer(base64url) {
        if (typeof base64url !== 'string') {
            return base64url;
        }
        const padding = '='.repeat((4 - (base64url.length % 4)) % 4);
        const base64 = (base64url + padding).replace(/-/g, '+').replace(/_/g, '/');
        const raw = atob(base64);
        const output = new Uint8Array(raw.length);
        for (let i = 0; i < raw.length; i++) {
            output[i] = raw.charCodeAt(i);
        }
        return output.buffer;
    }

    function defaultDeviceName() {
        const ua = navigator.userAgent || '';
        if (/Android/i.test(ua)) return 'Perangkat Android';
        if (/iPhone|iPad/i.test(ua)) return 'Perangkat Apple (Touch/Face ID)';
        if (/Mac OS X/i.test(ua)) return 'MacBook / Touch ID';
        if (/Windows/i.test(ua)) return 'Windows Hello';
        if (/Linux/i.test(ua)) return 'Perangkat Linux';
        return 'Perangkat Passkey';
    }

    function formatWebAuthnError(err, fallback) {
        if (!err) return fallback;
        if (err.name === 'NotAllowedError') {
            return 'Autentikasi Passkey dibatalkan atau waktu habis.';
        }
        if (err.name === 'InvalidStateError') {
            return 'Perangkat Passkey ini sudah terdaftar pada akun Anda.';
        }
        if (err.name === 'SecurityError') {
            return 'Domain atau koneksi HTTPS tidak valid untuk Passkey.';
        }
        if (err.name === 'NotSupportedError') {
            return 'Browser atau perangkat ini tidak mendukung Passkey.';
        }
        return err.message || fallback;
    }

    function escapeHtml(text) {
        return String(text ?? '')
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;');
    }

    function formatDate(val) {
        if (!val) return 'Belum pernah';
        const d = new Date(val);
        if (Number.isNaN(d.getTime())) return '-';
        return d.toLocaleDateString('id-ID', {
            day: '2-digit',
            month: 'short',
            year: 'numeric',
            hour: '2-digit',
            minute: '2-digit',
        });
    }

    async function login(email, apiFetchFn) {
        if (!isSupported()) {
            throw new Error('Browser Anda belum mendukung Passkey (WebAuthn). Gunakan browser modern melalui HTTPS.');
        }

        const optRes = await apiFetchFn('/auth/passkey/options', {
            method: 'POST',
            body: JSON.stringify({ email: email ? email.trim() : null }),
        });

        const payload = optRes.data || {};
        const publicKey = payload.options?.publicKey;
        if (!publicKey || !payload.challenge_token) {
            throw new Error('Opsi autentikasi Passkey tidak valid.');
        }

        publicKey.challenge = base64UrlToBuffer(publicKey.challenge);
        if (Array.isArray(publicKey.allowCredentials)) {
            publicKey.allowCredentials = publicKey.allowCredentials.map((cred) => ({
                ...cred,
                id: base64UrlToBuffer(cred.id),
            }));
        }

        let assertion;
        try {
            assertion = await navigator.credentials.get({ publicKey });
        } catch (err) {
            throw new Error(formatWebAuthnError(err, 'Gagal membaca Passkey dari perangkat.'));
        }

        if (!assertion || !assertion.response) {
            throw new Error('Tidak ada respons Passkey dari perangkat.');
        }

        const verifyRes = await apiFetchFn('/auth/passkey/login', {
            method: 'POST',
            body: JSON.stringify({
                challenge_token: payload.challenge_token,
                id: assertion.id,
                clientDataJSON: bufferToBase64Url(assertion.response.clientDataJSON),
                authenticatorData: bufferToBase64Url(assertion.response.authenticatorData),
                signature: bufferToBase64Url(assertion.response.signature),
                userHandle: assertion.response.userHandle
                    ? bufferToBase64Url(assertion.response.userHandle)
                    : null,
            }),
        });

        return verifyRes.data;
    }

    async function register(deviceName, apiFetchFn) {
        if (!isSupported()) {
            throw new Error('Browser Anda belum mendukung Passkey (WebAuthn). Gunakan browser modern melalui HTTPS.');
        }

        const optRes = await apiFetchFn('/passkeys/register/options', {
            method: 'POST',
            body: JSON.stringify({}),
        });

        const payload = optRes.data || {};
        const publicKey = payload.options?.publicKey;
        if (!publicKey || !payload.challenge_token) {
            throw new Error('Opsi registrasi Passkey tidak valid.');
        }

        publicKey.challenge = base64UrlToBuffer(publicKey.challenge);
        if (publicKey.user && publicKey.user.id) {
            publicKey.user.id = base64UrlToBuffer(publicKey.user.id);
        }
        if (Array.isArray(publicKey.excludeCredentials)) {
            publicKey.excludeCredentials = publicKey.excludeCredentials.map((cred) => ({
                ...cred,
                id: base64UrlToBuffer(cred.id),
            }));
        }

        let credential;
        try {
            credential = await navigator.credentials.create({ publicKey });
        } catch (err) {
            throw new Error(formatWebAuthnError(err, 'Gagal mendaftarkan Passkey pada perangkat.'));
        }

        if (!credential || !credential.response) {
            throw new Error('Tidak ada respons registrasi dari perangkat.');
        }

        const transports = typeof credential.response.getTransports === 'function'
            ? credential.response.getTransports()
            : [];

        const regRes = await apiFetchFn('/passkeys/register', {
            method: 'POST',
            body: JSON.stringify({
                challenge_token: payload.challenge_token,
                device_name: (deviceName || '').trim() || defaultDeviceName(),
                clientDataJSON: bufferToBase64Url(credential.response.clientDataJSON),
                attestationObject: bufferToBase64Url(credential.response.attestationObject),
                transports,
            }),
        });

        return regRes.data;
    }

    async function mountManager(container, apiFetchFn, notifyFn) {
        if (!container) return;

        const notify = typeof notifyFn === 'function'
            ? notifyFn
            : (msg) => alert(msg);

        const supported = isSupported();

        container.innerHTML = `
            <div class="space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <div>
                        <h3 class="text-sm font-extrabold text-[#0f0f3d]">Keamanan Akun (Passkey)</h3>
                        <p class="text-xs text-[#6e7382]">Masuk lebih cepat dan aman dengan sidik jari, Face ID, atau PIN perangkat.</p>
                    </div>
                </div>
                ${!supported ? `
                    <div class="p-3 rounded-xl bg-amber-50 border border-amber-200 text-xs text-amber-800">
                        Browser atau koneksi saat ini tidak mendukung Passkey (memerlukan HTTPS & browser modern).
                    </div>
                ` : `
                    <div class="flex flex-col sm:flex-row gap-2">
                        <input type="text" data-passkey-name placeholder="Nama perangkat (mis. Laptop Kerja)" maxlength="120"
                            class="flex-1 px-3 py-2 rounded-xl border border-[#c9ccef] text-xs focus:outline-none focus:ring-2 focus:ring-[#4e4b9f]">
                        <button type="button" data-passkey-add
                            class="btn-press px-4 py-2 rounded-xl bg-[#4e4b9f] hover:bg-[#3f3c87] text-white text-xs font-bold transition whitespace-nowrap">
                            + Daftarkan Passkey
                        </button>
                    </div>
                `}
                <div data-passkey-list class="space-y-2 text-xs">
                    <div class="py-3 text-center text-[#6e7382]">Memuat daftar Passkey...</div>
                </div>
            </div>
        `;

        const listEl = container.querySelector('[data-passkey-list]');
        const nameInput = container.querySelector('[data-passkey-name]');
        const addBtn = container.querySelector('[data-passkey-add]');

        async function refresh() {
            try {
                const res = await apiFetchFn('/passkeys');
                const items = Array.isArray(res.data) ? res.data : [];
                if (!items.length) {
                    listEl.innerHTML = '<div class="py-3 px-3 rounded-xl bg-gray-50 text-center text-[#6e7382]">Belum ada Passkey terdaftar. Login password tetap aktif sebagai alternatif.</div>';
                    return;
                }
                listEl.innerHTML = items.map((item) => `
                    <div class="p-3 rounded-xl border border-[#e3e6f6] bg-white flex flex-col sm:flex-row sm:items-center justify-between gap-2">
                        <div class="min-w-0">
                            <div class="font-bold text-[#0f0f3d] truncate">${escapeHtml(item.device_name)}</div>
                            <div class="text-[11px] text-[#6e7382] mt-0.5">
                                Terdaftar: ${escapeHtml(formatDate(item.registered_at))} • Terakhir dipakai: ${escapeHtml(formatDate(item.last_used_at))}
                            </div>
                        </div>
                        <div class="flex items-center gap-1.5 shrink-0">
                            <button type="button" data-rename-id="${item.id}" data-current-name="${escapeHtml(item.device_name)}"
                                class="px-2.5 py-1.5 rounded-lg bg-gray-100 hover:bg-gray-200 text-[#0f0f3d] font-semibold transition">
                                Ubah Nama
                            </button>
                            <button type="button" data-delete-id="${item.id}"
                                class="px-2.5 py-1.5 rounded-lg bg-rose-50 hover:bg-rose-100 text-[#d82e46] font-semibold transition">
                                Hapus
                            </button>
                        </div>
                    </div>
                `).join('');

                listEl.querySelectorAll('[data-rename-id]').forEach((btn) => {
                    btn.addEventListener('click', async () => {
                        const id = btn.getAttribute('data-rename-id');
                        const curr = btn.getAttribute('data-current-name') || '';
                        const next = window.prompt('Masukkan nama perangkat baru:', curr);
                        if (!next || !next.trim()) return;
                        try {
                            await apiFetchFn(`/passkeys/${id}`, {
                                method: 'PATCH',
                                body: JSON.stringify({ device_name: next.trim() }),
                            });
                            notify('Nama Passkey berhasil diperbarui.', 'success');
                            await refresh();
                        } catch (err) {
                            notify(err.message, 'error');
                        }
                    });
                });

                listEl.querySelectorAll('[data-delete-id]').forEach((btn) => {
                    btn.addEventListener('click', async () => {
                        const id = btn.getAttribute('data-delete-id');
                        if (!window.confirm('Hapus Passkey ini? Anda tetap dapat masuk menggunakan password.')) return;
                        try {
                            await apiFetchFn(`/passkeys/${id}`, { method: 'DELETE' });
                            notify('Passkey berhasil dihapus.', 'success');
                            await refresh();
                        } catch (err) {
                            notify(err.message, 'error');
                        }
                    });
                });
            } catch (err) {
                listEl.innerHTML = `<div class="py-3 text-center text-rose-500">${escapeHtml(err.message)}</div>`;
            }
        }

        if (addBtn) {
            addBtn.addEventListener('click', async () => {
                const orig = addBtn.textContent;
                addBtn.disabled = true;
                addBtn.textContent = 'Menunggu perangkat...';
                try {
                    await register(nameInput ? nameInput.value : '', apiFetchFn);
                    if (nameInput) nameInput.value = '';
                    notify('Passkey berhasil didaftarkan!', 'success');
                    await refresh();
                } catch (err) {
                    notify(err.message, 'error');
                } finally {
                    addBtn.disabled = false;
                    addBtn.textContent = orig;
                }
            });
        }

        await refresh();
    }

    window.ImpactPasskey = {
        isSupported,
        login,
        register,
        mountManager,
    };
})(window);
