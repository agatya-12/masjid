<?php

namespace App\Http\Controllers\Api;

use App\Models\User;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;

class PenggunaController extends BaseApiController
{
    /**
     * Daftar pengguna + statistik ringkasan untuk Admin (sesuai UI Pengguna Figma).
     */
    public function index(Request $request): JsonResponse
    {
        Gate::forUser($request->user())->authorize('viewAny', User::class);

        $query = User::query()->orderByDesc('created_at');

        if ($request->filled('role') && in_array($request->string('role')->toString(), ['admin', 'jamaah'], true)) {
            $query->where('role', $request->string('role')->toString());
        }

        if ($request->filled('search')) {
            $search = $this->escapeLike($request->string('search')->toString());
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('email', 'like', "%{$search}%");
            });
        }

        $totalSemua = User::count();
        $totalAdmin = User::where('role', 'admin')->count();
        $totalJamaah = User::where('role', 'jamaah')->count();
        $baruBulanIni = User::whereMonth('created_at', now()->month)
            ->whereYear('created_at', now()->year)
            ->count();

        return $this->successResponse([
            'statistik' => [
                'total_pengguna' => $totalSemua,
                'total_admin' => $totalAdmin,
                'total_jamaah' => $totalJamaah,
                'pengguna_baru_bulan_ini' => $baruBulanIni,
            ],
            'pengguna' => $query->paginate($this->boundedPerPage($request)),
        ], 'Daftar pengguna berhasil diambil.');
    }

    /**
     * Admin menambah pengguna baru (Admin/Pengurus atau Jamaah).
     */
    public function store(Request $request): JsonResponse
    {
        Gate::forUser($request->user())->authorize('create', User::class);

        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'confirmed', Password::min(8)],
            'role' => ['required', Rule::in(['admin', 'jamaah'])],
            'alamat' => ['nullable', 'string'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['nullable', 'date'],
        ]);

        $user = User::create($validated);

        ActivityLogger::log(
            $request->user()->id,
            "Menambah pengguna baru ({$user->role})",
            'users',
            $user->id
        );

        return $this->successResponse($user, 'Pengguna berhasil ditambahkan.', 201);
    }

    /**
     * Admin mengubah data pengguna.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $user = User::find($id);
        if (! $user) {
            return $this->errorResponse('Pengguna tidak ditemukan.', 404);
        }

        Gate::forUser($request->user())->authorize('update', $user);

        $validated = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'email' => ['sometimes', 'required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->id)],
            'password' => ['nullable', 'confirmed', Password::min(8)],
            'role' => ['sometimes', 'required', Rule::in(['admin', 'jamaah'])],
            'alamat' => ['nullable', 'string'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'jenis_kelamin' => ['nullable', Rule::in(['L', 'P'])],
            'tanggal_lahir' => ['nullable', 'date'],
        ]);

        if (empty($validated['password'])) {
            unset($validated['password']);
        }

        $user->update($validated);

        ActivityLogger::log($request->user()->id, 'Memperbarui data pengguna', 'users', $user->id);

        return $this->successResponse($user->fresh(), 'Data pengguna berhasil diperbarui.');
    }

    /**
     * Admin menghapus pengguna.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        if ($request->user()->id === $id) {
            return $this->errorResponse('Anda tidak dapat menghapus akun Anda sendiri.', 422);
        }

        $user = User::find($id);
        if (! $user) {
            return $this->errorResponse('Pengguna tidak ditemukan.', 404);
        }

        Gate::forUser($request->user())->authorize('delete', $user);

        $user->delete();

        ActivityLogger::log($request->user()->id, 'Menghapus pengguna', 'users', $id);

        return $this->successResponse(null, 'Pengguna berhasil dihapus.');
    }
}
