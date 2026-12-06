<?php

namespace App\Http\Controllers\Api;

use App\Models\PublikasiLaporanKeuangan;
use App\Models\TransaksiKeuangan;
use App\Services\ActivityLogger;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class LaporanKeuanganController extends BaseApiController
{
    /**
     * AD 15: Admin melihat preview laporan keuangan pada periode tertentu.
     */
    public function preview(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'periode_mulai' => ['required', 'date'],
            'periode_selesai' => ['required', 'date', 'after_or_equal:periode_mulai'],
        ]);

        $ringkasan = $this->hitungLaporanPeriode(
            $validated['periode_mulai'],
            $validated['periode_selesai']
        );

        $transaksi = TransaksiKeuangan::with(['kategori', 'kegiatan:id,nama_kegiatan'])
            ->whereDate('tanggal', '>=', $validated['periode_mulai'])
            ->whereDate('tanggal', '<=', $validated['periode_selesai'])
            ->orderBy('tanggal')
            ->get();

        return $this->successResponse([
            'periode_mulai' => $validated['periode_mulai'],
            'periode_selesai' => $validated['periode_selesai'],
            'ringkasan' => $ringkasan,
            'transaksi' => $transaksi,
        ], 'Preview laporan keuangan berhasil dibuat.');
    }

    /**
     * AD 15: Admin menyimpan snapshot laporan dan status publikasi.
     */
    public function storeSnapshot(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'periode_mulai' => ['required', 'date'],
            'periode_selesai' => ['required', 'date', 'after_or_equal:periode_mulai'],
            'status' => ['required', Rule::in(['draft', 'publikasi'])],
        ]);

        $ringkasan = $this->hitungLaporanPeriode(
            $validated['periode_mulai'],
            $validated['periode_selesai']
        );

        $laporan = PublikasiLaporanKeuangan::create([
            'user_id' => $request->user()->id,
            'periode_mulai' => $validated['periode_mulai'],
            'periode_selesai' => $validated['periode_selesai'],
            'total_pemasukan' => $ringkasan['total_pemasukan'],
            'total_pengeluaran' => $ringkasan['total_pengeluaran'],
            'saldo_akhir' => $ringkasan['saldo_akhir'],
            'status' => $validated['status'],
            'tanggal_publikasi' => $validated['status'] === 'publikasi' ? now() : null,
        ]);

        ActivityLogger::log(
            $request->user()->id,
            "Menyimpan snapshot laporan keuangan ({$laporan->status})",
            'publikasi_laporan_keuangan',
            $laporan->id
        );

        return $this->successResponse($laporan, 'Snapshot laporan keuangan berhasil disimpan.', 201);
    }

    /**
     * Daftar seluruh snapshot laporan untuk Admin.
     */
    public function adminIndex(Request $request): JsonResponse
    {
        $laporan = PublikasiLaporanKeuangan::with('user:id,name')
            ->orderByDesc('periode_selesai')
            ->paginate($request->integer('per_page', 15));

        return $this->successResponse($laporan, 'Daftar laporan keuangan berhasil diambil.');
    }

    /**
     * Ubah status publikasi snapshot laporan.
     */
    public function updateStatus(Request $request, int $id): JsonResponse
    {
        $laporan = PublikasiLaporanKeuangan::find($id);
        if (! $laporan) {
            return $this->errorResponse('Laporan keuangan tidak ditemukan.', 404);
        }

        $validated = $request->validate([
            'status' => ['required', Rule::in(['draft', 'publikasi'])],
        ]);

        $laporan->update([
            'status' => $validated['status'],
            'tanggal_publikasi' => $validated['status'] === 'publikasi' ? ($laporan->tanggal_publikasi ?? now()) : null,
        ]);

        ActivityLogger::log(
            $request->user()->id,
            "Mengubah status laporan keuangan menjadi {$laporan->status}",
            'publikasi_laporan_keuangan',
            $laporan->id
        );

        return $this->successResponse($laporan->fresh(), 'Status publikasi laporan berhasil diperbarui.');
    }

    /**
     * AD 16: Jamaah melihat transparansi keuangan (hanya ringkasan publikasi, tanpa identitas donatur & transaksi individual).
     */
    public function transparansiIndex(Request $request): JsonResponse
    {
        $laporan = PublikasiLaporanKeuangan::where('status', 'publikasi')
            ->select([
                'id',
                'periode_mulai',
                'periode_selesai',
                'total_pemasukan',
                'total_pengeluaran',
                'saldo_akhir',
                'tanggal_publikasi',
            ])
            ->orderByDesc('periode_selesai')
            ->paginate($request->integer('per_page', 12));

        $alokasiPengeluaran = TransaksiKeuangan::query()
            ->join('kategori_keuangan', 'transaksi_keuangan.kategori_id', '=', 'kategori_keuangan.id')
            ->where('kategori_keuangan.jenis', 'pengeluaran')
            ->selectRaw('kategori_keuangan.nama_kategori, SUM(transaksi_keuangan.jumlah) as total')
            ->groupBy('kategori_keuangan.id', 'kategori_keuangan.nama_kategori')
            ->orderByDesc('total')
            ->get()
            ->map(fn ($row) => [
                'nama_kategori' => $row->nama_kategori,
                'total' => (float) $row->total,
            ])
            ->values();

        $payload = $laporan->toArray();
        $payload['alokasi_pengeluaran'] = $alokasiPengeluaran;

        return $this->successResponse($payload, 'Daftar transparansi laporan keuangan berhasil diambil.');
    }

    /**
     * AD 16: Jamaah melihat ringkasan laporan periode terpilih.
     */
    public function transparansiShow(int $id): JsonResponse
    {
        $laporan = PublikasiLaporanKeuangan::where('status', 'publikasi')
            ->select([
                'id',
                'periode_mulai',
                'periode_selesai',
                'total_pemasukan',
                'total_pengeluaran',
                'saldo_akhir',
                'tanggal_publikasi',
            ])
            ->find($id);

        if (! $laporan) {
            return $this->errorResponse('Laporan keuangan tidak ditemukan atau belum dipublikasikan.', 404);
        }

        return $this->successResponse($laporan, 'Ringkasan laporan keuangan berhasil diambil.');
    }

    /**
     * Hitung pemasukan, pengeluaran, dan saldo pada periode tertentu.
     *
     * @return array<string, float>
     */
    private function hitungLaporanPeriode(string $mulai, string $selesai): array
    {
        $pemasukan = (float) TransaksiKeuangan::whereHas(
            'kategori',
            fn ($q) => $q->where('jenis', 'pemasukan')
        )
            ->whereDate('tanggal', '>=', $mulai)
            ->whereDate('tanggal', '<=', $selesai)
            ->sum('jumlah');

        $pengeluaran = (float) TransaksiKeuangan::whereHas(
            'kategori',
            fn ($q) => $q->where('jenis', 'pengeluaran')
        )
            ->whereDate('tanggal', '>=', $mulai)
            ->whereDate('tanggal', '<=', $selesai)
            ->sum('jumlah');

        return [
            'total_pemasukan' => $pemasukan,
            'total_pengeluaran' => $pengeluaran,
            'saldo_akhir' => $pemasukan - $pengeluaran,
        ];
    }
}
