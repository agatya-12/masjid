<?php

namespace App\Http\Controllers\Api;

use App\Models\PasskeyCredential;
use App\Services\ActivityLogger;
use App\Services\WebAuthnService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use RuntimeException;

class PasskeyController extends BaseApiController
{
    public function __construct(
        protected WebAuthnService $webAuthnService
    ) {}

    /**
     * Daftar Passkey milik pengguna yang sedang login.
     */
    public function index(Request $request): JsonResponse
    {
        $user = $request->user();
        Gate::forUser($user)->authorize('viewAny', PasskeyCredential::class);

        $passkeys = PasskeyCredential::where('user_id', $user->id)
            ->orderByDesc('created_at')
            ->get([
                'id',
                'device_name',
                'transports',
                'registered_at',
                'last_used_at',
                'created_at',
            ]);

        return $this->successResponse($passkeys, 'Daftar Passkey berhasil diambil.');
    }

    /**
     * Membuat registration challenge & options untuk mendaftarkan Passkey baru.
     */
    public function registrationOptions(Request $request): JsonResponse
    {
        $user = $request->user();
        Gate::forUser($user)->authorize('create', PasskeyCredential::class);

        $data = $this->webAuthnService->createRegistrationOptions($user, $request);

        return $this->successResponse($data, 'Challenge registrasi Passkey berhasil dibuat.');
    }

    /**
     * Memverifikasi attestation dan menyimpan Passkey baru milik pengguna.
     */
    public function register(Request $request): JsonResponse
    {
        $user = $request->user();
        Gate::forUser($user)->authorize('create', PasskeyCredential::class);

        $validated = $request->validate([
            'challenge_token' => ['required', 'uuid'],
            'device_name' => ['nullable', 'string', 'max:120'],
            'clientDataJSON' => ['required', 'string'],
            'attestationObject' => ['required', 'string'],
            'transports' => ['nullable', 'array'],
            'transports.*' => ['string'],
        ]);

        try {
            $passkey = $this->webAuthnService->verifyRegistration(
                $user,
                $validated['challenge_token'],
                $validated,
                $request
            );
        } catch (RuntimeException $e) {
            $status = in_array($e->getCode(), [403, 409, 422], true) ? $e->getCode() : 422;

            return $this->errorResponse($e->getMessage(), $status);
        }

        try {
            ActivityLogger::log($user->id, 'Mendaftarkan Passkey perangkat: '.$passkey->device_name, 'passkey_credentials', $passkey->id);
        } catch (\Throwable) {
            // Jangan gagalkan registrasi passkey jika pencatatan log aktivitas bermasalah
        }

        return $this->successResponse([
            'id' => $passkey->id,
            'device_name' => $passkey->device_name,
            'transports' => $passkey->transports,
            'registered_at' => $passkey->registered_at,
            'last_used_at' => $passkey->last_used_at,
        ], 'Passkey berhasil didaftarkan.', 201);
    }

    /**
     * Mengubah nama perangkat Passkey milik pengguna.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $passkey = PasskeyCredential::find($id);
        if (! $passkey) {
            return $this->errorResponse('Passkey tidak ditemukan.', 404);
        }

        Gate::forUser($request->user())->authorize('update', $passkey);

        $validated = $request->validate([
            'device_name' => ['required', 'string', 'min:1', 'max:120'],
        ]);

        $passkey->update([
            'device_name' => trim($validated['device_name']),
        ]);

        try {
            ActivityLogger::log($request->user()->id, 'Mengubah nama Passkey', 'passkey_credentials', $passkey->id);
        } catch (\Throwable) {
        }

        return $this->successResponse(
            $passkey->fresh()->only(['id', 'device_name', 'transports', 'registered_at', 'last_used_at']),
            'Nama perangkat Passkey berhasil diperbarui.'
        );
    }

    /**
     * Menghapus Passkey milik pengguna.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $passkey = PasskeyCredential::find($id);
        if (! $passkey) {
            return $this->errorResponse('Passkey tidak ditemukan.', 404);
        }

        Gate::forUser($request->user())->authorize('delete', $passkey);

        $passkey->delete();

        try {
            ActivityLogger::log($request->user()->id, 'Menghapus Passkey perangkat', 'passkey_credentials', $id);
        } catch (\Throwable) {
        }

        return $this->successResponse(null, 'Passkey berhasil dihapus.');
    }

    /**
     * Membuat authentication challenge & options untuk login dengan Passkey.
     */
    public function authenticationOptions(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['nullable', 'email', 'max:255'],
        ]);

        $data = $this->webAuthnService->createAuthenticationOptions(
            $validated['email'] ?? null,
            $request
        );

        return $this->successResponse($data, 'Challenge autentikasi Passkey berhasil dibuat.');
    }

    /**
     * Memverifikasi assertion WebAuthn dan menerbitkan token/session login.
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'challenge_token' => ['required', 'uuid'],
            'id' => ['required', 'string'],
            'clientDataJSON' => ['required', 'string'],
            'authenticatorData' => ['required', 'string'],
            'signature' => ['required', 'string'],
            'userHandle' => ['nullable', 'string'],
        ]);

        try {
            $credential = $this->webAuthnService->verifyAuthentication(
                $validated['challenge_token'],
                $validated,
                $request
            );
        } catch (RuntimeException $e) {
            $status = in_array($e->getCode(), [401, 403, 422], true) ? $e->getCode() : 401;

            return $this->errorResponse($e->getMessage(), $status);
        }

        $user = $credential->user;

        if ($request->hasSession()) {
            $request->session()->regenerate();
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        try {
            ActivityLogger::log($user->id, 'Login menggunakan Passkey ('.$credential->device_name.')', 'passkey_credentials', $credential->id);
        } catch (\Throwable) {
        }

        return $this->successResponse([
            'user' => $user,
            'role' => $user->role,
            'redirect_target' => $user->role === 'admin' ? 'dashboard_admin' : 'halaman_jamaah',
            'token' => $token,
        ], 'Login dengan Passkey berhasil.');
    }
}
