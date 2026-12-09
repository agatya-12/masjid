<?php

namespace App\Http\Controllers\Api;

use App\Models\KategoriKeuangan;
use App\Models\TransaksiKeuangan;
use App\Services\ActivityLogger;
use App\Services\FileStorageService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\Rule;

class KeuanganController extends BaseApiController
{
    /**
     * Daftar kategori keuangan.
     */
    public function kategoriIndex(): JsonResponse
    {
        $kategori = KategoriKeuangan::orderBy('jenis')->orderBy('nama_kategori')->get();

        return $this->successResponse($kategori, 'Daftar kategori keuangan berhasil diambil.');
    }

    /**
     * Tambah kategori keuangan.
     */
    public function kategoriStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'jenis' => ['required', Rule::in(['pemasukan', 'pengeluaran'])],
            'keterangan' => ['nullable', 'string'],
        ]);

        $kategori = KategoriKeuangan::create($validated);

        ActivityLogger::log($request->user()->id, 'Menambah kategori keuangan', 'kategori_keuangan', $kategori->id);

        return $this->successResponse($kategori, 'Kategori keuangan berhasil ditambahkan.', 201);
    }

    /**
     * Hapus kategori keuangan jika belum dipakai transaksi.
     */
    public function kategoriDestroy(Request $request, int $id): JsonResponse
    {
        $kategori = KategoriKeuangan::find($id);
        if (! $kategori) {
            return $this->errorResponse('Kategori tidak ditemukan.', 404);
        }

        if ($kategori->transaksiKeuangan()->exists()) {
            return $this->errorResponse('Kategori tidak dapat dihapus karena masih digunakan oleh transaksi.', 409);
        }

        $kategori->delete();
        ActivityLogger::log($request->user()->id, 'Menghapus kategori keuangan', 'kategori_keuangan', $id);

        return $this->successResponse(null, 'Kategori keuangan berhasil dihapus.');
    }

    /**
     * AD 4 & Figma Keuangan: Menampilkan daftar transaksi, saldo terkini, dan grafik tren.
     */
    public function index(Request $request): JsonResponse
    {
        Gate::forUser($request->user())->authorize('viewAny', TransaksiKeuangan::class);

        $validated = $request->validate([
            'jenis' => ['nullable', Rule::in(['pemasukan', 'pengeluaran'])],
            'kategori_id' => ['nullable', 'integer', 'min:1'],
            'dari_tanggal' => ['nullable', 'date'],
            'sampai_tanggal' => ['nullable', 'date'],
            'search' => ['nullable', 'string', 'max:100'],
        ]);

        $query = TransaksiKeuangan::with(['kategori', 'creator:id,name', 'kegiatan:id,nama_kegiatan'])
            ->orderByDesc('tanggal')
            ->orderByDesc('id');

        if (! empty($validated['jenis'])) {
            $jenis = $validated['jenis'];
            $query->whereHas('kategori', fn ($q) => $q->where('jenis', $jenis));
        }

        if (! empty($validated['kategori_id'])) {
            $query->where('kategori_id', (int) $validated['kategori_id']);
        }

        if (! empty($validated['search'])) {
            $search = $this->escapeLike($validated['search']);
            $query->where(function ($q) use ($search) {
                $q->where('keterangan', 'like', "%{$search}%")
                    ->orWhereHas('kategori', fn ($kq) => $kq->where('nama_kategori', 'like', "%{$search}%"));
            });
        }

        if (! empty($validated['dari_tanggal'])) {
            $query->whereDate('tanggal', '>=', $validated['dari_tanggal']);
        }

        if (! empty($validated['sampai_tanggal'])) {
            $query->whereDate('tanggal', '<=', $validated['sampai_tanggal']);
        }

        $transaksi = $query->paginate($this->boundedPerPage($request));

        $bulanCount = max(1, min(12, $request->integer('bulan', 6)));
        $tren = [];
        for ($i = $bulanCount - 1; $i >= 0; $i--) {
            $bulan = Carbon::now()->subMonths($i);
            $awal = $bulan->copy()->startOfMonth()->toDateString();
            $akhir = $bulan->copy()->endOfMonth()->toDateString();

            $masuk = (float) TransaksiKeuangan::whereHas(
                'kategori',
                fn ($q) => $q->where('jenis', 'pemasukan')
            )->whereBetween('tanggal', [$awal, $akhir])->sum('jumlah');

            $keluar = (float) TransaksiKeuangan::whereHas(
                'kategori',
                fn ($q) => $q->where('jenis', 'pengeluaran')
            )->whereBetween('tanggal', [$awal, $akhir])->sum('jumlah');

            $tren[] = [
                'bulan' => $bulan->format('Y-m'),
                'label' => $bulan->translatedFormat('M'),
                'pemasukan' => $masuk,
                'pengeluaran' => $keluar,
            ];
        }

        return $this->successResponse([
            'saldo' => $this->hitungSaldo(),
            'tren' => $tren,
            'transaksi' => $transaksi,
        ], 'Daftar transaksi dan saldo berhasil diambil.');
    }

    /**
     * AD 4: Mencatat transaksi pemasukan/pengeluaran manual dan menghitung ulang saldo.
     */
    public function store(Request $request): JsonResponse
    {
        Gate::forUser($request->user())->authorize('create', TransaksiKeuangan::class);

        $validated = $request->validate([
            'kategori_id' => ['required', 'exists:kategori_keuangan,id'],
            'kegiatan_id' => ['nullable', 'exists:kegiatan,id'],
            'jumlah' => ['required', 'numeric', 'gt:0'],
            'tanggal' => ['required', 'date'],
            'keterangan' => ['nullable', 'string'],
            'bukti_transaksi' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        $buktiPath = null;
        if ($request->hasFile('bukti_transaksi')) {
            $buktiPath = FileStorageService::store($request->file('bukti_transaksi'), 'bukti-transaksi');
        }

        $transaksi = TransaksiKeuangan::create([
            'kategori_id' => $validated['kategori_id'],
            'created_by' => $request->user()->id,
            'kegiatan_id' => $validated['kegiatan_id'] ?? null,
            'jumlah' => $validated['jumlah'],
            'tanggal' => $validated['tanggal'],
            'keterangan' => $validated['keterangan'] ?? null,
            'bukti_transaksi' => $buktiPath,
        ]);

        $transaksi->load(['kategori', 'creator:id,name', 'kegiatan:id,nama_kegiatan']);

        ActivityLogger::log(
            $request->user()->id,
            'Mencatat transaksi keuangan manual',
            'transaksi_keuangan',
            $transaksi->id,
            "Jumlah: {$transaksi->jumlah}"
        );

        return $this->successResponse([
            'transaksi' => $transaksi,
            'saldo' => $this->hitungSaldo(),
        ], 'Transaksi berhasil dicatat dan saldo diperbarui.', 201);
    }

    /**
     * Ubah transaksi keuangan manual.
     */
    public function update(Request $request, int $id): JsonResponse
    {
        $transaksi = TransaksiKeuangan::with('infaq')->find($id);
        if (! $transaksi) {
            return $this->errorResponse('Transaksi tidak ditemukan.', 404);
        }

        Gate::forUser($request->user())->authorize('update', $transaksi);

        if ($transaksi->infaq) {
            return $this->errorResponse('Transaksi infaq online otomatis tidak dapat diubah manual.', 422);
        }

        $validated = $request->validate([
            'kategori_id' => ['sometimes', 'required', 'exists:kategori_keuangan,id'],
            'kegiatan_id' => ['nullable', 'exists:kegiatan,id'],
            'jumlah' => ['sometimes', 'required', 'numeric', 'gt:0'],
            'tanggal' => ['sometimes', 'required', 'date'],
            'keterangan' => ['nullable', 'string'],
            'bukti_transaksi' => ['nullable', 'file', 'mimes:jpg,jpeg,png,pdf', 'max:5120'],
        ]);

        if ($request->hasFile('bukti_transaksi')) {
            FileStorageService::delete($transaksi->bukti_transaksi);
            $validated['bukti_transaksi'] = FileStorageService::store($request->file('bukti_transaksi'), 'bukti-transaksi');
        }

        $transaksi->update($validated);

        ActivityLogger::log($request->user()->id, 'Memperbarui transaksi keuangan', 'transaksi_keuangan', $transaksi->id);

        return $this->successResponse([
            'transaksi' => $transaksi->fresh(['kategori', 'creator:id,name', 'kegiatan:id,nama_kegiatan']),
            'saldo' => $this->hitungSaldo(),
        ], 'Transaksi berhasil diperbarui.');
    }

    /**
     * Menghitung total pemasukan, pengeluaran, dan saldo keseluruhan.
     *
     * @return array<string, float>
     */
    private function hitungSaldo(): array
    {
        $totalPemasukan = (float) TransaksiKeuangan::whereHas(
            'kategori',
            fn ($q) => $q->where('jenis', 'pemasukan')
        )->sum('jumlah');

        $totalPengeluaran = (float) TransaksiKeuangan::whereHas(
            'kategori',
            fn ($q) => $q->where('jenis', 'pengeluaran')
        )->sum('jumlah');

        return [
            'total_pemasukan' => $totalPemasukan,
            'total_pengeluaran' => $totalPengeluaran,
            'saldo_akhir' => $totalPemasukan - $totalPengeluaran,
        ];
    }
}
