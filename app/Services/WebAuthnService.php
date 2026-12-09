<?php

namespace App\Services;

use App\Models\PasskeyCredential;
use App\Models\User;
use App\Models\WebauthnChallenge;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use lbuchs\WebAuthn\Binary\ByteBuffer;
use lbuchs\WebAuthn\WebAuthn;
use lbuchs\WebAuthn\WebAuthnException;
use RuntimeException;

class WebAuthnService
{
    private const ALLOWED_FORMATS = [
        'none',
        'packed',
        'apple',
        'fido-u2f',
        'android-key',
        'android-safetynet',
        'tpm',
    ];

    public function resolveRpId(?Request $request = null): string
    {
        $configured = config('webauthn.rp_id');
        if (is_string($configured) && trim($configured) !== '') {
            return trim($configured);
        }

        if ($request && $request->getHost() !== '') {
            return $request->getHost();
        }

        $appHost = parse_url((string) config('app.url'), PHP_URL_HOST);

        return is_string($appHost) && $appHost !== '' ? $appHost : 'localhost';
    }

    public function resolveRpName(): string
    {
        $name = config('webauthn.rp_name', 'IMPACT');

        return is_string($name) && trim($name) !== '' ? trim($name) : 'IMPACT';
    }

    public function resolveExpectedOrigin(?Request $request = null): string
    {
        $configured = config('webauthn.origin');
        if (is_string($configured) && trim($configured) !== '') {
            return rtrim(trim($configured), '/');
        }

        if ($request && $request->getSchemeAndHttpHost() !== '') {
            return rtrim($request->getSchemeAndHttpHost(), '/');
        }

        return rtrim((string) config('app.url', 'http://localhost'), '/');
    }

    /**
     * Membuat registration options & challenge sekali pakai untuk pengguna yang login.
     *
     * @return array{challenge_token: string, options: object}
     */
    public function createRegistrationOptions(User $user, ?Request $request = null): array
    {
        $rpId = $this->resolveRpId($request);
        $webauthn = $this->makeServer($rpId);
        $timeout = max(15, (int) config('webauthn.timeout_seconds', 60));

        $excludeIds = PasskeyCredential::where('user_id', $user->id)
            ->pluck('credential_id')
            ->map(fn (string $id) => ByteBuffer::fromBase64Url($id))
            ->all();

        $options = $webauthn->getCreateArgs(
            (string) $user->id,
            $user->email,
            $user->name,
            $timeout,
            'required',
            'required',
            null,
            $excludeIds
        );

        $challenge = $this->encodeBase64Url($webauthn->getChallenge()->getBinaryString());
        $challengeRecord = $this->storeChallenge($challenge, 'registration', $rpId, $user->id);

        return [
            'challenge_token' => $challengeRecord->id,
            'options' => $options,
        ];
    }

    /**
     * Memverifikasi registration response WebAuthn dan menyimpan credential baru.
     *
     * @param  array<string, mixed>  $payload
     */
    public function verifyRegistration(User $user, string $challengeToken, array $payload, ?Request $request = null): PasskeyCredential
    {
        $rpId = $this->resolveRpId($request);
        $challengeRecord = $this->consumeChallenge($challengeToken, 'registration', $rpId, $user->id);

        $clientDataJSON = $this->decodeBase64UrlField($payload['clientDataJSON'] ?? '', 'clientDataJSON');
        $attestationObject = $this->decodeBase64UrlField($payload['attestationObject'] ?? '', 'attestationObject');
        $this->assertValidOrigin($clientDataJSON, $request);

        $webauthn = $this->makeServer($rpId);
        $challengeBinary = ByteBuffer::fromBase64Url($challengeRecord->challenge);

        try {
            $data = $webauthn->processCreate(
                $clientDataJSON,
                $attestationObject,
                $challengeBinary,
                true,
                true,
                false,
                false
            );
        } catch (WebAuthnException $e) {
            throw new RuntimeException('Verifikasi registrasi Passkey gagal: '.$e->getMessage(), 422, $e);
        }

        $credentialId = $this->encodeBase64Url((string) $data->credentialId);

        if (PasskeyCredential::where('credential_id', $credentialId)->exists()) {
            throw new RuntimeException('Perangkat Passkey ini sudah terdaftar.', 409);
        }

        $transports = array_values(array_filter(
            is_array($payload['transports'] ?? null) ? $payload['transports'] : [],
            fn ($t) => is_string($t) && in_array($t, ['usb', 'nfc', 'ble', 'hybrid', 'internal'], true)
        ));

        $deviceName = trim((string) ($payload['device_name'] ?? ''));
        if ($deviceName === '') {
            $deviceName = 'Perangkat Passkey';
        }

        $aaguid = null;
        if (! empty($data->AAGUID)) {
            $aaguid = bin2hex((string) $data->AAGUID);
        }

        return PasskeyCredential::create([
            'user_id' => $user->id,
            'credential_id' => $credentialId,
            'public_key' => (string) $data->credentialPublicKey,
            'sign_count' => (int) ($data->signatureCounter ?? 0),
            'device_name' => Str::limit($deviceName, 120, ''),
            'transports' => $transports ?: null,
            'aaguid' => $aaguid,
            'registered_at' => now(),
            'last_used_at' => null,
        ]);
    }

    /**
     * Membuat authentication options & challenge sekali pakai.
     *
     * @return array{challenge_token: string, options: object}
     */
    public function createAuthenticationOptions(?string $email = null, ?Request $request = null): array
    {
        $rpId = $this->resolveRpId($request);
        $webauthn = $this->makeServer($rpId);
        $timeout = max(15, (int) config('webauthn.timeout_seconds', 60));

        $userId = null;
        $credentialIds = [];

        if (is_string($email) && trim($email) !== '') {
            $user = User::where('email', trim($email))->first();
            if ($user) {
                $userId = $user->id;
                $credentialIds = PasskeyCredential::where('user_id', $user->id)
                    ->pluck('credential_id')
                    ->map(fn (string $id) => ByteBuffer::fromBase64Url($id))
                    ->all();
            }
        }

        $options = $webauthn->getGetArgs(
            $credentialIds,
            $timeout,
            true,
            true,
            true,
            true,
            true,
            'required'
        );

        $challenge = $this->encodeBase64Url($webauthn->getChallenge()->getBinaryString());
        $challengeRecord = $this->storeChallenge($challenge, 'authentication', $rpId, $userId);

        return [
            'challenge_token' => $challengeRecord->id,
            'options' => $options,
        ];
    }

    /**
     * Memverifikasi assertion WebAuthn, signature, origin, RP ID, dan signature counter.
     *
     * @param  array<string, mixed>  $payload
     */
    public function verifyAuthentication(string $challengeToken, array $payload, ?Request $request = null): PasskeyCredential
    {
        $rpId = $this->resolveRpId($request);
        $challengeRecord = $this->consumeChallenge($challengeToken, 'authentication', $rpId, null);

        $credentialId = trim((string) ($payload['id'] ?? ''));
        if ($credentialId === '') {
            throw new RuntimeException('Credential ID tidak valid.', 422);
        }

        $credential = PasskeyCredential::with('user')
            ->where('credential_id', $credentialId)
            ->first();

        if (! $credential || ! $credential->user) {
            throw new RuntimeException('Passkey tidak dikenal atau telah dicabut.', 401);
        }

        if ($challengeRecord->user_id !== null && (int) $credential->user_id !== (int) $challengeRecord->user_id) {
            throw new RuntimeException('Passkey tidak cocok dengan akun yang diminta.', 401);
        }

        if (! empty($payload['userHandle'])) {
            $userHandle = $this->decodeBase64UrlField((string) $payload['userHandle'], 'userHandle');
            if ($userHandle !== (string) $credential->user_id) {
                throw new RuntimeException('User handle tidak sesuai dengan pemilik Passkey.', 401);
            }
        }

        $clientDataJSON = $this->decodeBase64UrlField($payload['clientDataJSON'] ?? '', 'clientDataJSON');
        $authenticatorData = $this->decodeBase64UrlField($payload['authenticatorData'] ?? '', 'authenticatorData');
        $signature = $this->decodeBase64UrlField($payload['signature'] ?? '', 'signature');

        $this->assertValidOrigin($clientDataJSON, $request);

        $webauthn = $this->makeServer($rpId);
        $challengeBinary = ByteBuffer::fromBase64Url($challengeRecord->challenge);

        try {
            $webauthn->processGet(
                $clientDataJSON,
                $authenticatorData,
                $signature,
                $credential->public_key,
                $challengeBinary,
                $credential->sign_count,
                true,
                true
            );
        } catch (WebAuthnException $e) {
            throw new RuntimeException('Autentikasi Passkey gagal: '.$e->getMessage(), 401, $e);
        }

        $newCounter = $webauthn->getSignatureCounter();
        $credential->update([
            'sign_count' => $newCounter !== null ? $newCounter : $credential->sign_count,
            'last_used_at' => now(),
        ]);

        return $credential->fresh('user');
    }

    private function makeServer(string $rpId): WebAuthn
    {
        return new WebAuthn($this->resolveRpName(), $rpId, self::ALLOWED_FORMATS, true);
    }

    private function storeChallenge(string $challenge, string $type, string $rpId, ?int $userId): WebauthnChallenge
    {
        $ttl = max(60, (int) config('webauthn.challenge_ttl_seconds', 300));

        // Bersihkan challenge kedaluwarsa secara berkala agar tabel tetap ramping
        WebauthnChallenge::where('expires_at', '<', now()->subMinutes(10))->delete();

        return WebauthnChallenge::create([
            'id' => (string) Str::uuid(),
            'user_id' => $userId,
            'type' => $type,
            'challenge' => $challenge,
            'rp_id' => $rpId,
            'expires_at' => now()->addSeconds($ttl),
            'used_at' => null,
            'created_at' => now(),
        ]);
    }

    private function consumeChallenge(string $challengeToken, string $expectedType, string $expectedRpId, ?int $expectedUserId): WebauthnChallenge
    {
        return DB::transaction(function () use ($challengeToken, $expectedType, $expectedRpId, $expectedUserId) {
            $record = WebauthnChallenge::where('id', $challengeToken)
                ->lockForUpdate()
                ->first();

            if (! $record || $record->type !== $expectedType) {
                throw new RuntimeException('Challenge tidak valid.', 422);
            }

            if ($record->used_at !== null) {
                throw new RuntimeException('Challenge sudah pernah digunakan.', 422);
            }

            if ($record->expires_at->isPast()) {
                throw new RuntimeException('Challenge sudah kedaluwarsa. Silakan ulangi proses.', 422);
            }

            if ($record->rp_id !== $expectedRpId) {
                throw new RuntimeException('RP ID challenge tidak sesuai.', 422);
            }

            if ($expectedUserId !== null && (int) $record->user_id !== $expectedUserId) {
                throw new RuntimeException('Challenge bukan milik akun ini.', 403);
            }

            $record->update(['used_at' => now()]);

            return $record;
        });
    }

    private function assertValidOrigin(string $clientDataJSON, ?Request $request): void
    {
        $decoded = json_decode($clientDataJSON, true);
        if (! is_array($decoded) || empty($decoded['origin']) || ! is_string($decoded['origin'])) {
            throw new RuntimeException('Origin clientDataJSON tidak valid.', 422);
        }

        $actualOrigin = rtrim($decoded['origin'], '/');
        $expectedOrigin = $this->resolveExpectedOrigin($request);

        if (! hash_equals($expectedOrigin, $actualOrigin)) {
            throw new RuntimeException('Origin WebAuthn tidak diizinkan.', 422);
        }
    }

    private function decodeBase64UrlField(string $value, string $field): string
    {
        if ($value === '') {
            throw new RuntimeException("Field {$field} tidak boleh kosong.", 422);
        }

        $normalized = strtr($value, '-_', '+/');
        $pad = strlen($normalized) % 4;
        if ($pad !== 0) {
            $normalized .= str_repeat('=', 4 - $pad);
        }

        $decoded = base64_decode($normalized, true);
        if ($decoded === false) {
            throw new RuntimeException("Format base64url pada {$field} tidak valid.", 422);
        }

        return $decoded;
    }

    private function encodeBase64Url(string $binary): string
    {
        return rtrim(strtr(base64_encode($binary), '+/', '-_'), '=');
    }
}
