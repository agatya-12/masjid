<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class AuthController extends BaseApiController
{
    /**
     * AD 1: Registrasi Jamaah.
     */
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'alamat' => ['nullable', 'string'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['nullable', 'date'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => $validated['password'],
            'role' => 'jamaah',
            'alamat' => $validated['alamat'] ?? null,
            'no_telepon' => $validated['no_telepon'] ?? null,
            'jenis_kelamin' => $validated['jenis_kelamin'] ?? null,
            'tanggal_lahir' => $validated['tanggal_lahir'] ?? null,
        ]);

        $token = $user->createToken('auth_token')->plainTextToken;

        try {
            ActivityLogger::log($user->id, 'Registrasi akun jamaah', 'users', $user->id);
        } catch (\Throwable) {
            // Jangan gagalkan registrasi jika pencatatan log aktivitas bermasalah
        }

        return $this->successResponse([
            'user' => $user,
            'role' => $user->role,
            'token' => $token,
        ], 'Registrasi berhasil.', 201);
    }

    /**
     * AD 2: Login Pengguna (Admin / Jamaah).
     */
    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $throttleKey = 'login:' . Str::transliterate(Str::lower($validated['email']) . '|' . $request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 3)) {
            $seconds = RateLimiter::availableIn($throttleKey);

            return $this->errorResponse(
                "Terlalu banyak percobaan login. Silakan coba kembali dalam {$seconds} detik.",
                429
            );
        }

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            RateLimiter::hit($throttleKey, 120);

            return $this->errorResponse('Email atau password salah.', 401);
        }

        RateLimiter::clear($throttleKey);

        $token = $user->createToken('auth_token')->plainTextToken;

        try {
            ActivityLogger::log($user->id, 'Login ke sistem', 'users', $user->id);
        } catch (\Throwable) {
            // Jangan gagalkan login jika pencatatan log aktivitas bermasalah
        }

        return $this->successResponse([
            'user' => $user,
            'role' => $user->role,
            'redirect_target' => $user->role === 'admin' ? 'dashboard_admin' : 'halaman_jamaah',
            'token' => $token,
        ], 'Login berhasil.');
    }

    /**
     * Logout dan hapus token aktif.
     */
    public function logout(Request $request): JsonResponse
    {
        $user = $request->user();
        $user->currentAccessToken()?->delete();

        ActivityLogger::log($user->id, 'Logout dari sistem', 'users', $user->id);

        return $this->successResponse(null, 'Logout berhasil.');
    }

    /**
     * AD 18: Melihat data profil pengguna yang login.
     */
    public function profile(Request $request): JsonResponse
    {
        $user = $request->user();
        Gate::forUser($user)->authorize('view', $user);

        return $this->successResponse($user, 'Data profil berhasil diambil.');
    }

    /**
     * AD 18: Memperbarui data profil pengguna yang login.
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $user = $request->user();
        Gate::forUser($user)->authorize('update', $user);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'alamat' => ['nullable', 'string'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['nullable', 'date'],
            'password' => ['nullable', 'confirmed', Password::min(8)],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        ActivityLogger::log($user->id, 'Memperbarui profil', 'users', $user->id);

        return $this->successResponse($user->fresh(), 'Profil berhasil diperbarui.');
    }
}
