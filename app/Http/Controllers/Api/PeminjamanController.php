<?php

namespace App\Http\Controllers\Api;

use App\Models\DetailPeminjaman;
use App\Models\Inventaris;
use App\Models\Peminjaman;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;

class PeminjamanController extends BaseApiController
{
    /**
     * AD 10: Jamaah melihat daftar pengajuan peminjaman miliknya.
     */
    public function jamaahIndex(Request $request): JsonResponse
    {
        $peminjaman = Peminjaman::with('detailPeminjaman.inventaris')
            ->where('user_id', $request->user()->id)
            ->orderByDesc('tanggal_pengajuan')
            ->paginate($request->integer('per_page', 15));

        return $this->successResponse($peminjaman, 'Daftar pengajuan peminjaman berhasil diambil.');
    }

    /**
     * AD 10: Jamaah mengajukan peminjaman (status menunggu, belum mengurangi stok).
     */
    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tanggal_pinjam' => ['required', 'date', 'after_or_equal:today'],
            'tanggal_rencana_kembali' => ['required', 'date', 'after_or_equal:tanggal_pinjam'],
            'keterangan' => ['nullable', 'string'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.inventaris_id' => ['required', 'integer', 'distinct', 'exists:inventaris,id'],
            'items.*.jumlah' => ['required', 'integer', 'min:1'],
        ]);

        // Validasi ketersediaan barang & izin pinjam (tanpa mengurangi stok)
        if ($errorResponse = $this->validateItemsAvailability($validated['items'])) {
            return $errorResponse;
        }

        $peminjaman = DB::transaction(function () use ($request, $validated) {
            $pinjam = Peminjaman::create([
                'user_id' => $request->user()->id,
                'tanggal_pengajuan' => now(),
                'tanggal_pinjam' => $validated['tanggal_pinjam'],
                'tanggal_rencana_kembali' => $validated['tanggal_rencana_kembali'],
                'status' => 'menunggu',
                'keterangan' => $validated['keterangan'] ?? null,
            ]);

            foreach ($validated['items'] as $item) {
                DetailPeminjaman::create([
                    'peminjaman_id' => $pinjam->id,
                    'inventaris_id' => $item['inventaris_id'],
                    'jumlah' => $item['jumlah'],
                ]);
            }

            return $pinjam->load('detailPeminjaman.inventaris');
        });

        ActivityLogger::log($request->user()->id, 'Mengajukan peminjaman inventaris', 'peminjaman', $peminjaman->id);

        return $this->successResponse($peminjaman, 'Pengajuan peminjaman berhasil dikirim dan menunggu review admin.', 201);
    }

    /**
     * AD 10: Jamaah melihat detail pengajuan peminjaman miliknya sendiri.
     */
    public function jamaahShow(Request $request, int $id): JsonResponse
    {
        $peminjaman = Peminjaman::with('detailPeminjaman.inventaris')->find($id);
        if (! $peminjaman) {
            return $this->errorResponse('Data peminjaman tidak ditemukan.', 404);
        }

        Gate::forUser($request->user())->authorize('view', $peminjaman);

        return $this->successResponse($peminjaman, 'Detail pengajuan peminjaman berhasil diambil.');
    }

    /**
     * AD 10: Jamaah mengubah pengajuan peminjaman miliknya sendiri (hanya saat status menunggu).
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $peminjaman = Peminjaman::with('detailPeminjaman')->find($id);
        if (! $peminjaman) {
            return $this->errorResponse('Data peminjaman tidak ditemukan.', 404);
        }

        Gate::forUser($request->user())->authorize('update', $peminjaman);

        if ($peminjaman->status !== 'menunggu') {
            return $this->errorResponse('Hanya pengajuan berstatus menunggu yang dapat diubah.', 422);
        }

        $validated = $request->validate([
            'tanggal_pinjam' => ['sometimes', 'required', 'date', 'after_or_equal:today'],
            'tanggal_rencana_kembali' => ['sometimes', 'required', 'date'],
            'keterangan' => ['nullable', 'string'],
            'items' => ['sometimes', 'required', 'array', 'min:1'],
            'items.*.inventaris_id' => ['required_with:items', 'integer', 'distinct', 'exists:inventaris,id'],
            'items.*.jumlah' => ['required_with:items', 'integer', 'min:1'],
        ]);

        $tanggalPinjam = $validated['tanggal_pinjam'] ?? $peminjaman->tanggal_pinjam->toDateString();
        $tanggalKembali = $validated['tanggal_rencana_kembali'] ?? $peminjaman->tanggal_rencana_kembali->toDateString();
        if (strtotime($tanggalKembali) < strtotime($tanggalPinjam)) {
            return $this->errorResponse('Tanggal rencana kembali harus sama atau setelah tanggal pinjam.', 422);
        }

        if (isset($validated['items'])) {
            if ($errorResponse = $this->validateItemsAvailability($validated['items'])) {
                return $errorResponse;
            }
        }

        $updated = DB::transaction(function () use ($peminjaman, $validated, $tanggalPinjam, $tanggalKembali) {
            $locked = Peminjaman::where('id', $peminjaman->id)->lockForUpdate()->first();
            if (! $locked || $locked->status !== 'menunggu') {
                return null;
            }

            $locked->update([
                'tanggal_pinjam' => $tanggalPinjam,
                'tanggal_rencana_kembali' => $tanggalKembali,
                'keterangan' => array_key_exists('keterangan', $validated)
                    ? $validated['keterangan']
                    : $locked->keterangan,
            ]);

            if (isset($validated['items'])) {
                $locked->detailPeminjaman()->delete();
                foreach ($validated['items'] as $item) {
                    DetailPeminjaman::create([
                        'peminjaman_id' => $locked->id,
                        'inventaris_id' => $item['inventaris_id'],
                        'jumlah' => $item['jumlah'],
                    ]);
                }
            }

            return $locked->fresh('detailPeminjaman.inventaris');
        });

        if (! $updated) {
            return $this->errorResponse('Hanya pengajuan berstatus menunggu yang dapat diubah.', 422);
        }

        ActivityLogger::log($request->user()->id, 'Memperbarui pengajuan peminjaman inventaris', 'peminjaman', $peminjaman->id);

        return $this->successResponse($updated, 'Pengajuan peminjaman berhasil diperbarui.');
    }

    /**
     * AD 10: Jamaah membatalkan/menghapus pengajuan peminjaman miliknya sendiri (hanya saat status menunggu).
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $peminjaman = Peminjaman::find($id);
        if (! $peminjaman) {
            return $this->errorResponse('Data peminjaman tidak ditemukan.', 404);
        }

        Gate::forUser($request->user())->authorize('delete', $peminjaman);

        if ($peminjaman->status !== 'menunggu') {
            return $this->errorResponse('Hanya pengajuan berstatus menunggu yang dapat dibatalkan.', 422);
        }

        $deleted = DB::transaction(function () use ($peminjaman) {
            $locked = Peminjaman::where('id', $peminjaman->id)->lockForUpdate()->first();
            if (! $locked || $locked->status !== 'menunggu') {
                return false;
            }

            $locked->detailPeminjaman()->delete();
            $locked->delete();

            return true;
        });

        if (! $deleted) {
            return $this->errorResponse('Hanya pengajuan berstatus menunggu yang dapat dibatalkan.', 422);
        }

        ActivityLogger::log($request->user()->id, 'Membatalkan pengajuan peminjaman inventaris', 'peminjaman', $id);

        return $this->successResponse(null, 'Pengajuan peminjaman berhasil dibatalkan.');
    }

    /**
     * Validasi ketersediaan stok & izin pinjam barang inventaris.
     */
    private function validateItemsAvailability(array $items): ?JsonResponse
    {
        $inventarisMap = Inventaris::whereIn('id', collect($items)->pluck('inventaris_id'))
            ->get()
            ->keyBy('id');

        foreach ($items as $item) {
            $barang = $inventarisMap->get($item['inventaris_id']);
            if (! $barang || ! $barang->dapat_dipinjam) {
                return $this->errorResponse(
                    "Barang '{$barang?->nama_barang}' tidak dapat dipinjam.",
                    422
                );
            }
            if ($barang->jumlah_tersedia < $item['jumlah']) {
                return $this->errorResponse(
                    "Stok '{$barang->nama_barang}' tidak mencukupi (tersedia: {$barang->jumlah_tersedia}).",
                    422
                );
            }
        }

        return null;
    }

    /**
     * AD 11 & AD 12: Admin melihat daftar peminjaman (bisa filter status).
     */
    public function adminIndex(Request $request): JsonResponse
    {
        Gate::forUser($request->user())->authorize('viewAny', Peminjaman::class);

        $query = Peminjaman::with(['peminjam:id,name,email,no_telepon', 'detailPeminjaman.inventaris'])
            ->orderByDesc('tanggal_pengajuan');

        if ($request->filled('status')) {
            $query->where('status', $request->string('status')->toString());
        }

        return $this->successResponse(
            $query->paginate($request->integer('per_page', 15)),
            'Daftar peminjaman berhasil diambil.'
        );
    }

    /**
     * AD 11 & AD 12: Admin melihat detail peminjaman.
     */
    public function adminShow(Request $request, int $id): JsonResponse
    {
        $peminjaman = Peminjaman::with([
            'peminjam:id,name,email,no_telepon,alamat',
            'admin:id,name',
            'petugasPenyerahan:id,name',
            'detailPeminjaman.inventaris',
        ])->find($id);

        if (! $peminjaman) {
            return $this->errorResponse('Data peminjaman tidak ditemukan.', 404);
        }

        Gate::forUser($request->user())->authorize('view', $peminjaman);

        return $this->successResponse($peminjaman, 'Detail peminjaman berhasil diambil.');
    }

    /**
     * AD 11: Admin menolak pengajuan peminjaman dengan alasan penolakan.
     */
    public function tolak(Request $request, int $id): JsonResponse
    {
        Gate::forUser($request->user())->authorize('manage', Peminjaman::class);

        $peminjaman = Peminjaman::find($id);
        if (! $peminjaman) {
            return $this->errorResponse('Data peminjaman tidak ditemukan.', 404);
        }

        if ($peminjaman->status !== 'menunggu') {
            return $this->errorResponse('Hanya pengajuan berstatus menunggu yang dapat ditolak.', 422);
        }

        $validated = $request->validate([
            'alasan_penolakan' => ['required', 'string'],
        ]);

        $peminjaman->update([
            'admin_id' => $request->user()->id,
            'status' => 'ditolak',
            'keterangan' => $validated['alasan_penolakan'],
        ]);

        ActivityLogger::log(
            $request->user()->id,
            'Menolak pengajuan peminjaman',
            'peminjaman',
            $peminjaman->id,
            $validated['alasan_penolakan']
        );

        return $this->successResponse($peminjaman->fresh('detailPeminjaman.inventaris'), 'Pengajuan peminjaman berhasil ditolak.');
    }

    /**
     * AD 11: Admin menyetujui pengajuan (periksa ulang stok & alokasikan stok barang).
     */
    public function setujui(Request $request, int $id): JsonResponse
    {
        Gate::forUser($request->user())->authorize('manage', Peminjaman::class);

        $result = DB::transaction(function () use ($request, $id) {
            $peminjaman = Peminjaman::with('detailPeminjaman')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (! $peminjaman) {
                return ['code' => 404, 'message' => 'Data peminjaman tidak ditemukan.'];
            }

            if ($peminjaman->status !== 'menunggu') {
                return ['code' => 422, 'message' => 'Hanya pengajuan berstatus menunggu yang dapat disetujui.'];
            }

            $konflikStok = [];
            $lockedInventaris = [];

            foreach ($peminjaman->detailPeminjaman as $detail) {
                $barang = Inventaris::where('id', $detail->inventaris_id)
                    ->lockForUpdate()
                    ->first();

                if (! $barang || ! $barang->dapat_dipinjam || $barang->jumlah_tersedia < $detail->jumlah) {
                    $konflikStok[] = [
                        'inventaris_id' => $detail->inventaris_id,
                        'nama_barang' => $barang?->nama_barang,
                        'diminta' => $detail->jumlah,
                        'tersedia' => $barang?->jumlah_tersedia ?? 0,
                    ];
                } else {
                    $lockedInventaris[] = ['barang' => $barang, 'jumlah' => $detail->jumlah];
                }
            }

            if (! empty($konflikStok)) {
                return [
                    'code' => 409,
                    'message' => 'Konflik stok: stok barang tidak mencukupi, stok tidak dialokasikan.',
                    'errors' => $konflikStok,
                ];
            }

            foreach ($lockedInventaris as $entry) {
                $entry['barang']->decrement('jumlah_tersedia', $entry['jumlah']);
            }

            $peminjaman->update([
                'admin_id' => $request->user()->id,
                'status' => 'disetujui',
            ]);

            ActivityLogger::log(
                $request->user()->id,
                'Menyetujui pengajuan peminjaman dan mengalokasikan stok',
                'peminjaman',
                $peminjaman->id
            );

            return [
                'code' => 200,
                'data' => $peminjaman->fresh(['detailPeminjaman.inventaris', 'peminjam:id,name']),
            ];
        });

        if ($result['code'] !== 200) {
            return $this->errorResponse($result['message'], $result['code'], $result['errors'] ?? null);
        }

        return $this->successResponse($result['data'], 'Pengajuan peminjaman disetujui dan stok berhasil dialokasikan.');
    }

    /**
     * Penyerahan fisik barang (transisi disetujui -> dipinjam).
     */
    public function serahkan(Request $request, int $id): JsonResponse
    {
        Gate::forUser($request->user())->authorize('manage', Peminjaman::class);

        $peminjaman = Peminjaman::find($id);
        if (! $peminjaman) {
            return $this->errorResponse('Data peminjaman tidak ditemukan.', 404);
        }

        if ($peminjaman->status !== 'disetujui') {
            return $this->errorResponse('Hanya peminjaman berstatus disetujui yang dapat diserahkan.', 422);
        }

        $peminjaman->update([
            'diserahkan_oleh' => $request->user()->id,
            'tanggal_penyerahan' => now(),
            'status' => 'dipinjam',
        ]);

        ActivityLogger::log($request->user()->id, 'Menyerahkan barang peminjaman', 'peminjaman', $peminjaman->id);

        return $this->successResponse($peminjaman->fresh('detailPeminjaman.inventaris'), 'Barang berhasil diserahkan ke peminjam.');
    }

    /**
     * AD 12: Mengelola pengembalian (keseluruhan, bukan parsial) untuk status dipinjam.
     */
    public function kembalikan(Request $request, int $id): JsonResponse
    {
        Gate::forUser($request->user())->authorize('manage', Peminjaman::class);

        $validated = $request->validate([
            'tanggal_pengembalian' => ['nullable', 'date'],
            'items' => ['required', 'array', 'min:1'],
            'items.*.inventaris_id' => ['required', 'integer', 'distinct'],
            'items.*.jumlah_layak_kembali' => ['required', 'integer', 'min:0'],
            'items.*.kondisi_kembali' => ['required', 'string'],
        ]);

        $result = DB::transaction(function () use ($request, $validated, $id) {
            $peminjaman = Peminjaman::with('detailPeminjaman')
                ->where('id', $id)
                ->lockForUpdate()
                ->first();

            if (! $peminjaman) {
                return ['code' => 404, 'message' => 'Data peminjaman tidak ditemukan.'];
            }

            if ($peminjaman->status !== 'dipinjam') {
                return ['code' => 422, 'message' => 'Hanya peminjaman berstatus dipinjam yang dapat dikembalikan.'];
            }

            $detailMap = $peminjaman->detailPeminjaman->keyBy('inventaris_id');
            $itemsInput = collect($validated['items'])->keyBy('inventaris_id');

            // Pengembalian diproses keseluruhan, bukan parsial
            if ($detailMap->keys()->sort()->values()->all() !== $itemsInput->keys()->sort()->values()->all()) {
                return [
                    'code' => 422,
                    'message' => 'Pengembalian harus mencakup seluruh jenis barang pada peminjaman ini (tidak boleh parsial).',
                ];
            }

            foreach ($detailMap as $inventarisId => $detail) {
                $input = $itemsInput->get($inventarisId);
                if ($input['jumlah_layak_kembali'] > $detail->jumlah) {
                    throw ValidationException::withMessages([
                        'items' => ["Jumlah layak kembali untuk inventaris #{$inventarisId} melebihi jumlah dipinjam ({$detail->jumlah})."],
                    ]);
                }

                $detail->update([
                    'jumlah_layak_kembali' => $input['jumlah_layak_kembali'],
                    'kondisi_kembali' => $input['kondisi_kembali'],
                ]);

                if ($input['jumlah_layak_kembali'] > 0) {
                    Inventaris::where('id', $inventarisId)
                        ->lockForUpdate()
                        ->first()
                        ?->increment('jumlah_tersedia', $input['jumlah_layak_kembali']);
                }
            }

            $peminjaman->update([
                'tanggal_pengembalian' => $validated['tanggal_pengembalian'] ?? now(),
                'status' => 'dikembalikan',
            ]);

            ActivityLogger::log(
                $request->user()->id,
                'Memproses pengembalian peminjaman inventaris',
                'peminjaman',
                $peminjaman->id
            );

            return [
                'code' => 200,
                'data' => $peminjaman->fresh(['detailPeminjaman.inventaris', 'peminjam:id,name']),
            ];
        });

        if ($result['code'] !== 200) {
            return $this->errorResponse($result['message'], $result['code']);
        }

        return $this->successResponse($result['data'], 'Pengembalian barang berhasil diproses dan stok diperbarui.');
    }
}
