<?php

namespace App\Http\Controllers\Api;

use App\Models\Inventaris;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class InventarisController extends BaseApiController
{
    /**
     * AD 8 & AD 9: Daftar barang inventaris.
     */
    public function index(Request $request): JsonResponse
    {
        $query = Inventaris::orderBy('nama_barang');

        if ($request->has('dapat_dipinjam') && $request->string('dapat_dipinjam')->toString() !== '') {
            $query->where('dapat_dipinjam', $request->boolean('dapat_dipinjam'));
        }

        if ($request->filled('search')) {
            $search = $this->escapeLike($request->string('search')->toString());
            $query->where(function ($q) use ($search) {
                $q->where('nama_barang', 'like', "%{$search}%")
                    ->orWhere('deskripsi', 'like', "%{$search}%");
            });
        }

        if ($request->filled('kondisi')) {
            $kondisi = strtolower($request->string('kondisi')->toString());
            if ($kondisi === 'baik') {
                $query->where('kondisi', 'like', '%baik%');
            } elseif ($kondisi === 'perbaikan') {
                $query->where('kondisi', 'not like', '%baik%');
            } else {
                $query->where('kondisi', $request->string('kondisi')->toString());
            }
        }

        $semua = Inventaris::all();
        $totalAset = (int) $semua->sum('jumlah_total');
        $totalTersedia = (int) $semua->sum('jumlah_tersedia');
        $sedangDipinjam = max(0, $totalAset - $totalTersedia);
        $kondisiBaik = (int) $semua->filter(fn ($i) => str_contains(strtolower($i->kondisi), 'baik'))->sum('jumlah_total');
        $perluPerbaikan = max(0, $totalAset - $kondisiBaik);

        return $this->successResponse([
            'statistik' => [
                'total_aset' => $totalAset,
                'kondisi_baik' => $kondisiBaik,
                'perlu_perbaikan' => $perluPerbaikan,
                'sedang_dipinjam' => $sedangDipinjam,
            ],
            'data' => $query->paginate($this->boundedPerPage($request)),
        ], 'Daftar inventaris berhasil diambil.');
    }

    /**
     * AD 9: Detail barang inventaris.
     */
    public function show(int $id): JsonResponse
    {
        $barang = Inventaris::find($id);
        if (! $barang) {
            return $this->errorResponse('Barang inventaris tidak ditemukan.', 404);
        }

        return $this->successResponse($barang, 'Detail inventaris berhasil diambil.');
    }

    /**
     * AD 8: Admin menambah barang inventaris baru.
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_barang' => ['required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'jumlah_total' => ['required', 'integer', 'min:0'],
            'jumlah_tersedia' => ['required', 'integer', 'min:0', 'lte:jumlah_total'],
            'kondisi' => ['required', 'string', 'max:100'],
            'dapat_dipinjam' => ['required', 'boolean'],
        ]);

        $barang = Inventaris::create($validated);

        ActivityLogger::log($request->user()->id, 'Menambah barang inventaris', 'inventaris', $barang->id);

        return $this->successResponse($barang, 'Barang inventaris berhasil ditambahkan.', 201);
    }

    /**
     * AD 8: Admin memperbarui barang inventaris.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $barang = Inventaris::find($id);
        if (! $barang) {
            return $this->errorResponse('Barang inventaris tidak ditemukan.', 404);
        }

        $validated = $request->validate([
            'nama_barang' => ['sometimes', 'required', 'string', 'max:255'],
            'deskripsi' => ['nullable', 'string'],
            'jumlah_total' => ['sometimes', 'required', 'integer', 'min:0'],
            'jumlah_tersedia' => ['sometimes', 'required', 'integer', 'min:0'],
            'kondisi' => ['sometimes', 'required', 'string', 'max:100'],
            'dapat_dipinjam' => ['sometimes', 'required', 'boolean'],
        ]);

        $jumlahTotal = $validated['jumlah_total'] ?? $barang->jumlah_total;
        $jumlahTersedia = $validated['jumlah_tersedia'] ?? $barang->jumlah_tersedia;

        if ($jumlahTersedia > $jumlahTotal) {
            return $this->errorResponse('Jumlah tersedia tidak boleh melebihi jumlah total.', 422);
        }

        $barang->update($validated);

        ActivityLogger::log($request->user()->id, 'Memperbarui barang inventaris', 'inventaris', $barang->id);

        return $this->successResponse($barang->fresh(), 'Barang inventaris berhasil diperbarui.');
    }

    /**
     * AD 8: Admin menghapus barang inventaris.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $barang = Inventaris::find($id);
        if (! $barang) {
            return $this->errorResponse('Barang inventaris tidak ditemukan.', 404);
        }

        if ($barang->detailPeminjaman()->exists()) {
            return $this->errorResponse('Barang tidak dapat dihapus karena masih memiliki riwayat peminjaman.', 409);
        }

        $barang->delete();

        ActivityLogger::log($request->user()->id, 'Menghapus barang inventaris', 'inventaris', $id);

        return $this->successResponse(null, 'Barang inventaris berhasil dihapus.');
    }
}
