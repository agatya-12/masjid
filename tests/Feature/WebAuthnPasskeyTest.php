<?php

namespace Tests\Feature;

use App\Models\PasskeyCredential;
use App\Models\User;
use App\Models\WebauthnChallenge;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class WebAuthnPasskeyTest extends TestCase
{
    use RefreshDatabase;

    private User $jamaah;

    private User $jamaahLain;

    private User $admin;

    protected function setUp(): void
    {
        parent::setUp();

        config([
            'webauthn.rp_id' => 'localhost',
            'webauthn.rp_name' => 'IMPACT',
            'webauthn.origin' => 'http://localhost',
            'webauthn.challenge_ttl_seconds' => 300,
        ]);

        $this->jamaah = User::create([
            'name' => 'Ahmad Jamaah',
            'email' => 'ahmad@impact.local',
            'password' => 'Jamaah123!',
            'role' => 'jamaah',
        ]);

        $this->jamaahLain = User::create([
            'name' => 'Budi Jamaah',
            'email' => 'budi@impact.local',
            'password' => 'Jamaah123!',
            'role' => 'jamaah',
        ]);

        $this->admin = User::create([
            'name' => 'Pengurus Masjid',
            'email' => 'admin@impact.local',
            'password' => 'Admin123!',
            'role' => 'admin',
        ]);
    }

    public function test_halaman_login_menampilkan_tombol_passkey_dan_aset_tersedia(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('id="passkey-login-btn"', false)
            ->assertSee('Login dengan Passkey')
            ->assertSee('/assets/passkey.js', false);

        $this->assertFileExists(public_path('assets/passkey.js'));
    }

    public function test_registrasi_passkey_berhasil_untuk_jamaah_dan_admin(): void
    {
        foreach ([$this->jamaah, $this->admin] as $user) {
            $optRes = $this->actingAs($user)
                ->postJson('/api/passkeys/register/options')
                ->assertOk()
                ->assertJsonPath('data.options.publicKey.rp.name', 'IMPACT')
                ->assertJsonPath('data.options.publicKey.rp.id', 'localhost');

            $challengeToken = $optRes->json('data.challenge_token');
            $challengeB64 = $optRes->json('data.options.publicKey.challenge');

            $authenticator = $this->generateVirtualAuthenticator();
            $attestation = $this->buildRegistrationPayload($challengeB64, 'http://localhost', 'localhost', $authenticator);

            $regRes = $this->actingAs($user)
                ->postJson('/api/passkeys/register', [
                    'challenge_token' => $challengeToken,
                    'device_name' => 'Laptop '.$user->role,
                    'clientDataJSON' => $attestation['clientDataJSON'],
                    'attestationObject' => $attestation['attestationObject'],
                    'transports' => ['internal'],
                ])
                ->assertCreated()
                ->assertJsonPath('data.device_name', 'Laptop '.$user->role);

            $this->assertDatabaseHas('passkey_credentials', [
                'id' => $regRes->json('data.id'),
                'user_id' => $user->id,
                'device_name' => 'Laptop '.$user->role,
            ]);
        }
    }

    public function test_challenge_registrasi_tidak_valid_ditolak(): void
    {
        $optRes = $this->actingAs($this->jamaah)
            ->postJson('/api/passkeys/register/options')
            ->assertOk();

        $authenticator = $this->generateVirtualAuthenticator();
        $attestation = $this->buildRegistrationPayload('challenge-palsu-123', 'http://localhost', 'localhost', $authenticator);

        $this->actingAs($this->jamaah)
            ->postJson('/api/passkeys/register', [
                'challenge_token' => $optRes->json('data.challenge_token'),
                'device_name' => 'Perangkat Uji',
                'clientDataJSON' => $attestation['clientDataJSON'],
                'attestationObject' => $attestation['attestationObject'],
            ])
            ->assertStatus(422);
    }

    public function test_challenge_kedaluwarsa_ditolak(): void
    {
        $optRes = $this->actingAs($this->jamaah)
            ->postJson('/api/passkeys/register/options')
            ->assertOk();

        $challengeToken = $optRes->json('data.challenge_token');
        $challengeB64 = $optRes->json('data.options.publicKey.challenge');

        WebauthnChallenge::where('id', $challengeToken)->update([
            'expires_at' => now()->subMinute(),
        ]);

        $authenticator = $this->generateVirtualAuthenticator();
        $attestation = $this->buildRegistrationPayload($challengeB64, 'http://localhost', 'localhost', $authenticator);

        $this->actingAs($this->jamaah)
            ->postJson('/api/passkeys/register', [
                'challenge_token' => $challengeToken,
                'device_name' => 'Perangkat Kedaluwarsa',
                'clientDataJSON' => $attestation['clientDataJSON'],
                'attestationObject' => $attestation['attestationObject'],
            ])
            ->assertStatus(422);
    }

    public function test_login_passkey_valid_berhasil_untuk_semua_role(): void
    {
        foreach ([
            [$this->jamaah, 'halaman_jamaah'],
            [$this->admin, 'dashboard_admin'],
        ] as [$user, $expectedTarget]) {
            $authenticator = $this->registerPasskeyForUser($user, 'Device '.$user->role);

            $optRes = $this->postJson('/api/auth/passkey/options', [
                'email' => $user->email,
            ])->assertOk();

            $challengeToken = $optRes->json('data.challenge_token');
            $challengeB64 = $optRes->json('data.options.publicKey.challenge');

            $assertion = $this->buildAssertionPayload(
                $challengeB64,
                'http://localhost',
                'localhost',
                $authenticator,
                $user->id,
                5
            );

            $loginRes = $this->postJson('/api/auth/passkey/login', [
                'challenge_token' => $challengeToken,
                'id' => $authenticator['credentialIdB64'],
                'clientDataJSON' => $assertion['clientDataJSON'],
                'authenticatorData' => $assertion['authenticatorData'],
                'signature' => $assertion['signature'],
                'userHandle' => $assertion['userHandle'],
            ]);

            $loginRes->assertOk()
                ->assertJsonPath('data.role', $user->role)
                ->assertJsonPath('data.redirect_target', $expectedTarget)
                ->assertJsonStructure(['data' => ['token', 'user']]);

            $this->assertDatabaseHas('passkey_credentials', [
                'credential_id' => $authenticator['credentialIdB64'],
                'sign_count' => 5,
            ]);
        }
    }

    public function test_signature_tidak_valid_ditolak(): void
    {
        $authenticator = $this->registerPasskeyForUser($this->jamaah);

        $optRes = $this->postJson('/api/auth/passkey/options', [
            'email' => $this->jamaah->email,
        ])->assertOk();

        $assertion = $this->buildAssertionPayload(
            $optRes->json('data.options.publicKey.challenge'),
            'http://localhost',
            'localhost',
            $authenticator,
            $this->jamaah->id,
            1
        );

        // Rusak signature
        $assertion['signature'] = $this->base64UrlEncode(random_bytes(64));

        $this->postJson('/api/auth/passkey/login', [
            'challenge_token' => $optRes->json('data.challenge_token'),
            'id' => $authenticator['credentialIdB64'],
            'clientDataJSON' => $assertion['clientDataJSON'],
            'authenticatorData' => $assertion['authenticatorData'],
            'signature' => $assertion['signature'],
            'userHandle' => $assertion['userHandle'],
        ])->assertStatus(401);
    }

    public function test_credential_tidak_dikenal_ditolak(): void
    {
        $optRes = $this->postJson('/api/auth/passkey/options')->assertOk();

        $authenticator = $this->generateVirtualAuthenticator();
        $assertion = $this->buildAssertionPayload(
            $optRes->json('data.options.publicKey.challenge'),
            'http://localhost',
            'localhost',
            $authenticator,
            $this->jamaah->id,
            1
        );

        $this->postJson('/api/auth/passkey/login', [
            'challenge_token' => $optRes->json('data.challenge_token'),
            'id' => $authenticator['credentialIdB64'],
            'clientDataJSON' => $assertion['clientDataJSON'],
            'authenticatorData' => $assertion['authenticatorData'],
            'signature' => $assertion['signature'],
        ])->assertStatus(401);
    }

    public function test_challenge_tidak_dapat_digunakan_ulang(): void
    {
        $authenticator = $this->registerPasskeyForUser($this->jamaah);

        $optRes = $this->postJson('/api/auth/passkey/options', [
            'email' => $this->jamaah->email,
        ])->assertOk();

        $challengeToken = $optRes->json('data.challenge_token');
        $challengeB64 = $optRes->json('data.options.publicKey.challenge');

        $assertion = $this->buildAssertionPayload(
            $challengeB64,
            'http://localhost',
            'localhost',
            $authenticator,
            $this->jamaah->id,
            2
        );

        // Penggunaan pertama berhasil
        $this->postJson('/api/auth/passkey/login', [
            'challenge_token' => $challengeToken,
            'id' => $authenticator['credentialIdB64'],
            'clientDataJSON' => $assertion['clientDataJSON'],
            'authenticatorData' => $assertion['authenticatorData'],
            'signature' => $assertion['signature'],
        ])->assertOk();

        // Replay dengan challenge yang sama harus ditolak
        $this->postJson('/api/auth/passkey/login', [
            'challenge_token' => $challengeToken,
            'id' => $authenticator['credentialIdB64'],
            'clientDataJSON' => $assertion['clientDataJSON'],
            'authenticatorData' => $assertion['authenticatorData'],
            'signature' => $assertion['signature'],
        ])->assertStatus(422);
    }

    public function test_pengguna_tidak_dapat_mengakses_mengubah_atau_menghapus_credential_pengguna_lain(): void
    {
        $this->registerPasskeyForUser($this->jamaah, 'Passkey Ahmad');
        $passkeyAhmad = PasskeyCredential::where('user_id', $this->jamaah->id)->firstOrFail();

        // Daftar milik Budi tidak menampilkan Passkey Ahmad
        $this->actingAs($this->jamaahLain)
            ->getJson('/api/passkeys')
            ->assertOk()
            ->assertJsonCount(0, 'data');

        // Budi (atau bahkan admin) tidak dapat mengubah nama Passkey Ahmad
        $this->actingAs($this->jamaahLain)
            ->patchJson("/api/passkeys/{$passkeyAhmad->id}", [
                'device_name' => 'Dibajak Budi',
            ])
            ->assertForbidden();

        $this->actingAs($this->admin)
            ->patchJson("/api/passkeys/{$passkeyAhmad->id}", [
                'device_name' => 'Diubah Admin',
            ])
            ->assertForbidden();

        $this->assertEquals('Passkey Ahmad', $passkeyAhmad->fresh()->device_name);

        // Budi tidak dapat menghapus Passkey Ahmad
        $this->actingAs($this->jamaahLain)
            ->deleteJson("/api/passkeys/{$passkeyAhmad->id}")
            ->assertForbidden();

        $this->assertDatabaseHas('passkey_credentials', ['id' => $passkeyAhmad->id]);

        // Pemilik sah (Ahmad) dapat mengubah nama dan menghapus miliknya sendiri
        $this->actingAs($this->jamaah)
            ->patchJson("/api/passkeys/{$passkeyAhmad->id}", [
                'device_name' => 'Laptop Baru Ahmad',
            ])
            ->assertOk()
            ->assertJsonPath('data.device_name', 'Laptop Baru Ahmad');

        $this->actingAs($this->jamaah)
            ->deleteJson("/api/passkeys/{$passkeyAhmad->id}")
            ->assertOk();

        $this->assertDatabaseMissing('passkey_credentials', ['id' => $passkeyAhmad->id]);
    }

    public function test_login_password_lama_tetap_berfungsi_untuk_semua_role(): void
    {
        $this->postJson('/api/auth/login', [
            'email' => $this->jamaah->email,
            'password' => 'Jamaah123!',
        ])->assertOk()->assertJsonPath('data.redirect_target', 'halaman_jamaah');

        $this->postJson('/api/auth/login', [
            'email' => $this->admin->email,
            'password' => 'Admin123!',
        ])->assertOk()->assertJsonPath('data.redirect_target', 'dashboard_admin');
    }

    public function test_login_passkey_tanpa_email_dan_sign_count_nol_berhasil(): void
    {
        $authenticator = $this->registerPasskeyForUser($this->jamaah, 'Windows Hello');

        // Login berulang dengan sign_count = 0 (perilaku standar platform authenticator)
        for ($i = 0; $i < 2; $i++) {
            $optRes = $this->postJson('/api/auth/passkey/options')->assertOk();
            $assertion = $this->buildAssertionPayload(
                $optRes->json('data.options.publicKey.challenge'),
                'http://localhost',
                'localhost',
                $authenticator,
                $this->jamaah->id,
                0
            );

            $this->postJson('/api/auth/passkey/login', [
                'challenge_token' => $optRes->json('data.challenge_token'),
                'id' => $authenticator['credentialIdB64'],
                'clientDataJSON' => $assertion['clientDataJSON'],
                'authenticatorData' => $assertion['authenticatorData'],
                'signature' => $assertion['signature'],
                'userHandle' => $assertion['userHandle'],
            ])->assertOk()->assertJsonPath('data.role', 'jamaah');
        }
    }

    public function test_signature_counter_mundur_atau_origin_salah_ditolak(): void
    {
        $authenticator = $this->registerPasskeyForUser($this->jamaah);

        // Login awal dengan counter = 5
        $opt1 = $this->postJson('/api/auth/passkey/options', ['email' => $this->jamaah->email])->assertOk();
        $assert1 = $this->buildAssertionPayload(
            $opt1->json('data.options.publicKey.challenge'),
            'http://localhost',
            'localhost',
            $authenticator,
            $this->jamaah->id,
            5
        );
        $this->postJson('/api/auth/passkey/login', [
            'challenge_token' => $opt1->json('data.challenge_token'),
            'id' => $authenticator['credentialIdB64'],
            'clientDataJSON' => $assert1['clientDataJSON'],
            'authenticatorData' => $assert1['authenticatorData'],
            'signature' => $assert1['signature'],
        ])->assertOk();

        // Counter lebih kecil (3 <= 5) -> indikasi kloning authenticator harus ditolak (401)
        $opt2 = $this->postJson('/api/auth/passkey/options', ['email' => $this->jamaah->email])->assertOk();
        $assert2 = $this->buildAssertionPayload(
            $opt2->json('data.options.publicKey.challenge'),
            'http://localhost',
            'localhost',
            $authenticator,
            $this->jamaah->id,
            3
        );
        $this->postJson('/api/auth/passkey/login', [
            'challenge_token' => $opt2->json('data.challenge_token'),
            'id' => $authenticator['credentialIdB64'],
            'clientDataJSON' => $assert2['clientDataJSON'],
            'authenticatorData' => $assert2['authenticatorData'],
            'signature' => $assert2['signature'],
        ])->assertStatus(401);

        // Origin salah harus ditolak (422)
        $opt3 = $this->postJson('/api/auth/passkey/options', ['email' => $this->jamaah->email])->assertOk();
        $assert3 = $this->buildAssertionPayload(
            $opt3->json('data.options.publicKey.challenge'),
            'https://evil.example.com',
            'localhost',
            $authenticator,
            $this->jamaah->id,
            6
        );
        $this->postJson('/api/auth/passkey/login', [
            'challenge_token' => $opt3->json('data.challenge_token'),
            'id' => $authenticator['credentialIdB64'],
            'clientDataJSON' => $assert3['clientDataJSON'],
            'authenticatorData' => $assert3['authenticatorData'],
            'signature' => $assert3['signature'],
        ])->assertStatus(422);
    }

    // ==================== VIRTUAL WEBAUTHN AUTHENTICATOR HELPERS ====================

    private function registerPasskeyForUser(User $user, string $deviceName = 'Test Device'): array
    {
        $optRes = $this->actingAs($user)
            ->postJson('/api/passkeys/register/options')
            ->assertOk();

        $authenticator = $this->generateVirtualAuthenticator();
        $attestation = $this->buildRegistrationPayload(
            $optRes->json('data.options.publicKey.challenge'),
            'http://localhost',
            'localhost',
            $authenticator
        );

        $this->actingAs($user)
            ->postJson('/api/passkeys/register', [
                'challenge_token' => $optRes->json('data.challenge_token'),
                'device_name' => $deviceName,
                'clientDataJSON' => $attestation['clientDataJSON'],
                'attestationObject' => $attestation['attestationObject'],
                'transports' => ['internal'],
            ])
            ->assertCreated();

        return $authenticator;
    }

    private function generateVirtualAuthenticator(): array
    {
        $options = [
            'curve_name' => 'prime256v1',
            'private_key_type' => OPENSSL_KEYTYPE_EC,
        ];

        $key = @openssl_pkey_new($options);
        if ($key === false) {
            $candidates = array_filter([
                getenv('OPENSSL_CONF') ?: null,
                'D:/Website BEM SV/Git/ucrt64/etc/ssl/openssl.cnf',
                'C:/Program Files/Git/usr/ssl/openssl.cnf',
            ]);
            foreach ($candidates as $cnf) {
                if (is_file($cnf)) {
                    $key = openssl_pkey_new($options + ['config' => $cnf]);
                    if ($key !== false) {
                        break;
                    }
                }
            }
        }

        $this->assertNotFalse($key, 'Gagal membuat kunci EC P-256 virtual authenticator.');

        $details = openssl_pkey_get_details($key);
        $x = str_pad($details['ec']['x'], 32, "\x00", STR_PAD_LEFT);
        $y = str_pad($details['ec']['y'], 32, "\x00", STR_PAD_LEFT);
        $credentialId = random_bytes(32);

        return [
            'privateKey' => $key,
            'x' => $x,
            'y' => $y,
            'credentialId' => $credentialId,
            'credentialIdB64' => $this->base64UrlEncode($credentialId),
        ];
    }

    private function buildRegistrationPayload(string $challengeB64, string $origin, string $rpId, array $authenticator): array
    {
        $clientDataJSON = json_encode([
            'type' => 'webauthn.create',
            'challenge' => $challengeB64,
            'origin' => $origin,
            'crossOrigin' => false,
        ], JSON_UNESCAPED_SLASHES);

        // COSE_Key ES256 (map of 5 items): {1: 2 (EC2), 3: -7 (ES256), -1: 1 (P-256), -2: x, -3: y}
        $coseKey = "\xA5"
            ."\x01\x02"
            ."\x03\x26"
            ."\x20\x01"
            ."\x21\x58\x20".$authenticator['x']
            ."\x22\x58\x20".$authenticator['y'];

        $rpIdHash = hash('sha256', $rpId, true);
        $flags = "\x45"; // UP (0x01) + UV (0x04) + AT (0x40)
        $signCount = pack('N', 0);
        $aaguid = str_repeat("\x00", 16);
        $credIdLen = pack('n', strlen($authenticator['credentialId']));

        $authData = $rpIdHash.$flags.$signCount.$aaguid.$credIdLen.$authenticator['credentialId'].$coseKey;

        // CBOR map(3): {"fmt": "none", "attStmt": {}, "authData": bstr}
        $attestationObject = "\xA3"
            ."\x63fmt\x64none"
            ."\x67attStmt\xA0"
            ."\x68authData".$this->cborBytes($authData);

        return [
            'clientDataJSON' => $this->base64UrlEncode($clientDataJSON),
            'attestationObject' => $this->base64UrlEncode($attestationObject),
        ];
    }

    private function buildAssertionPayload(
        string $challengeB64,
        string $origin,
        string $rpId,
        array $authenticator,
        int $userId,
        int $counter
    ): array {
        $clientDataJSON = json_encode([
            'type' => 'webauthn.get',
            'challenge' => $challengeB64,
            'origin' => $origin,
            'crossOrigin' => false,
        ], JSON_UNESCAPED_SLASHES);

        $rpIdHash = hash('sha256', $rpId, true);
        $flags = "\x05"; // UP (0x01) + UV (0x04)
        $signCount = pack('N', $counter);
        $authenticatorData = $rpIdHash.$flags.$signCount;

        $dataToSign = $authenticatorData.hash('sha256', $clientDataJSON, true);
        openssl_sign($dataToSign, $signature, $authenticator['privateKey'], OPENSSL_ALGO_SHA256);

        return [
            'clientDataJSON' => $this->base64UrlEncode($clientDataJSON),
            'authenticatorData' => $this->base64UrlEncode($authenticatorData),
            'signature' => $this->base64UrlEncode($signature),
            'userHandle' => $this->base64UrlEncode((string) $userId),
        ];
    }

    private function cborBytes(string $bytes): string
    {
        $len = strlen($bytes);
        if ($len < 24) {
            return chr(0x40 + $len).$bytes;
        }
        if ($len < 256) {
            return "\x58".chr($len).$bytes;
        }

        return "\x59".pack('n', $len).$bytes;
    }

    private function base64UrlEncode(string $binary): string
    {
        return rtrim(strtr(base64_encode($binary), '+/', '-_'), '=');
    }
}
