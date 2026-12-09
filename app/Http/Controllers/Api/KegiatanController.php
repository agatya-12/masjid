<?php

namespace App\Http\Controllers\Api;

use App\Models\Kegiatan;
use App\Models\PendaftaranKegiatan;
use App\Services\ActivityLogger;
use App\Services\FileStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class KegiatanController extends BaseApiController
{
    /**
     * AD 6: Daftar kegiatan berstatus publikasi untuk Jamaah/Publik.
     */
    public function publicIndex(Request $request): JsonResponse
    {
        $kegiatan = Kegiatan::where('status', 'publikasi')
            ->withCount(['pendaftaran' => fn ($q) => $q->where('status', 'terdaftar')])
            ->orderBy('tanggal_mulai')
            ->paginate($this->boundedPerPage($request));

        return $this->successResponse($kegiatan, 'Daftar kegiatan berhasil diambil.');
    }

    /**
     * AD 6: Detail kegiatan berstatus publikasi untuk Jamaah/Publik.
     */
    public function publicShow(int $id): JsonResponse
    {
        $kegiatan = Kegiatan::where('status', 'publikasi')
            ->withCount(['pendaftaran' => fn ($q) => $q->where('status', 'terdaftar')])
            ->find($id);

        if (! $kegiatan) {
            return $this->errorResponse('Kegiatan tidak ditemukan atau belum dipublikasikan.', 404);
        }

        return $this->successResponse($kegiatan, 'Detail kegiatan berhasil diambil.');
    }

    /**
     * AD 5: Daftar seluruh kegiatan untuk Admin.
     */
    public function adminIndex(Request $request): JsonResponse
    {
        $query = Kegiatan::with('user:id,name')
            ->withCount(['pendaftaran' => fn ($q) => $q->where('status', 'terdaftar')])
            ->orderByDesc('tanggal_mulai');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        if ($request->filled('search')) {
            $search = $this->escapeLike($request->string('search')->toString());
            $query->where(function ($q) use ($search) {
                $q->where('nama_kegiatan', 'like', "%{$search}%")
                    ->orWhere('lokasi', 'like', "%{$search}%");
            });
        }

        $kegiatan = $query->paginate($this->boundedPerPage($request));

        return $this->successResponse($kegiatan, 'Daftar seluruh kegiatan berhasil diambil.');
    }

    /**
     * AD 5: Admin menambah kegiatan baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_kegiatan' => ['required', 'string', 'max:255'],
            'deskripsi' => ['required', 'string'],
            'tanggal_mulai' => ['required', 'date'],
            'tanggal_selesai' => ['required', 'date', 'after_or_equal:tanggal_mulai'],
            'lokasi' => ['required', 'string', 'max:255'],
            'gambar' => ['nullable', 'image', 'max:5120'],
            'tautan_pendaftaran' => ['nullable', 'url', 'max:255'],
            'status' => ['required', Rule::in(['draft', 'publikasi', 'selesai'])],
        ]);

        $gambarPath = null;
        if ($request->hasFile('gambar')) {
            $gambarPath = FileStorageService::store($request->file('gambar'), 'kegiatan');
        }

        $kegiatan = Kegiatan::create([
            'user_id' => $request->user()->id,
            'nama_kegiatan' => $validated['nama_kegiatan'],
            'deskripsi' => $validated['deskripsi'],
            'tanggal_mulai' => $validated['tanggal_mulai'],
            'tanggal_selesai' => $validated['tanggal_selesai'],
            'lokasi' => $validated['lokasi'],
            'gambar' => $gambarPath,
            'tautan_pendaftaran' => $validated['tautan_pendaftaran'] ?? null,
            'status' => $validated['status'],
        ]);

        ActivityLogger::log($request->user()->id, 'Menambah kegiatan', 'kegiatan', $kegiatan->id);

        return $this->successResponse($kegiatan, 'Kegiatan berhasil ditambahkan.', 201);
    }

    /**
     * AD 5: Admin memperbarui kegiatan.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $kegiatan = Kegiatan::find($id);
        if (! $kegiatan) {
            return $this->errorResponse('Kegiatan tidak ditemukan.', 404);
        }

        $validated = $request->validate([
            'nama_kegiatan' => ['sometimes', 'required', 'string', 'max:255'],
            'deskripsi' => ['sometimes', 'required', 'string'],
            'tanggal_mulai' => ['sometimes', 'required', 'date'],
            'tanggal_selesai' => ['sometimes', 'required', 'date', 'after_or_equal:tanggal_mulai'],
            'lokasi' => ['sometimes', 'required', 'string', 'max:255'],
            'gambar' => ['nullable', 'image', 'max:5120'],
            'tautan_pendaftaran' => ['nullable', 'url', 'max:255'],
            'status' => ['sometimes', 'required', Rule::in(['draft', 'publikasi', 'selesai'])],
        ]);

        if ($request->hasFile('gambar')) {
            FileStorageService::delete($kegiatan->gambar);
            $validated['gambar'] = FileStorageService::store($request->file('gambar'), 'kegiatan');
        }

        $kegiatan->update($validated);

        ActivityLogger::log($request->user()->id, 'Memperbarui kegiatan', 'kegiatan', $kegiatan->id);

        return $this->successResponse($kegiatan->fresh(), 'Kegiatan berhasil diperbarui.');
    }

    /**
     * AD 5: Admin menghapus kegiatan.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $kegiatan = Kegiatan::find($id);
        if (! $kegiatan) {
            return $this->errorResponse('Kegiatan tidak ditemukan.', 404);
        }

        FileStorageService::delete($kegiatan->gambar);

        $kegiatan->delete();

        ActivityLogger::log($request->user()->id, 'Menghapus kegiatan', 'kegiatan', $id);

        return $this->successResponse(null, 'Kegiatan berhasil dihapus.');
    }

    /**
     * Jamaah/Publik mendaftar pada kegiatan berstatus publikasi.
     */
    public function daftar(Request $request, int $id): JsonResponse
    {
        $kegiatan = Kegiatan::where('status', 'publikasi')->find($id);
        if (! $kegiatan) {
            return $this->errorResponse('Kegiatan tidak ditemukan atau pendaftaran ditutup.', 404);
        }

        $validated = $request->validate([
            'nama_peserta' => ['required', 'string', 'max:255'],
            'no_telepon' => ['required', 'string', 'max:30'],
            'email' => ['nullable', 'email', 'max:255'],
            'catatan' => ['nullable', 'string', 'max:500'],
        ]);

        $authUser = auth('sanctum')->user();

        $sudahTerdaftar = PendaftaranKegiatan::where('kegiatan_id', $kegiatan->id)
            ->where('status', 'terdaftar')
            ->where(function ($q) use ($authUser, $validated) {
                if ($authUser) {
                    $q->where('user_id', $authUser->id)
                        ->orWhere('no_telepon', $validated['no_telepon']);
                } else {
                    $q->where('no_telepon', $validated['no_telepon']);
                }
            })
            ->exists();

        if ($sudahTerdaftar) {
            return $this->errorResponse('Nomor telepon atau akun ini sudah terdaftar pada kegiatan tersebut.', 422);
        }

        $pendaftaran = PendaftaranKegiatan::create([
            'kegiatan_id' => $kegiatan->id,
            'user_id' => $authUser?->id,
            'nama_peserta' => $validated['nama_peserta'],
            'no_telepon' => $validated['no_telepon'],
            'email' => $validated['email'] ?? $authUser?->email,
            'catatan' => $validated['catatan'] ?? null,
            'status' => 'terdaftar',
        ]);

        if ($authUser) {
            ActivityLogger::log($authUser->id, 'Mendaftar kegiatan: '.$kegiatan->nama_kegiatan, 'pendaftaran_kegiatan', $pendaftaran->id);
        }

        return $this->successResponse($pendaftaran, 'Pendaftaran kegiatan berhasil dikirim!', 201);
    }

    /**
     * Admin melihat daftar peserta yang mendaftar pada suatu kegiatan.
     */
    public function pendaftarIndex(Request $request, int $id): JsonResponse
    {
        Gate::forUser($request->user())->authorize('viewAny', PendaftaranKegiatan::class);

        $kegiatan = Kegiatan::find($id);
        if (! $kegiatan) {
            return $this->errorResponse('Kegiatan tidak ditemukan.', 404);
        }

        $pendaftar = PendaftaranKegiatan::with('user:id,name,email')
            ->where('kegiatan_id', $kegiatan->id)
            ->orderByDesc('created_at')
            ->get();

        return $this->successResponse([
            'kegiatan' => $kegiatan,
            'pendaftar' => $pendaftar,
        ], 'Daftar peserta kegiatan berhasil diambil.');
    }

    /**
     * Admin menghapus data pendaftaran peserta kegiatan.
     */
    public function pendaftarDestroy(Request $request, int $id): JsonResponse
    {
        $pendaftaran = PendaftaranKegiatan::find($id);
        if (! $pendaftaran) {
            return $this->errorResponse('Data pendaftaran tidak ditemukan.', 404);
        }

        Gate::forUser($request->user())->authorize('delete', $pendaftaran);

        $pendaftaran->delete();

        ActivityLogger::log($request->user()->id, 'Menghapus peserta kegiatan', 'pendaftaran_kegiatan', $id);

        return $this->successResponse(null, 'Data peserta berhasil dihapus.');
    }
}
