<?php

namespace App\Http\Controllers\Api;

use App\Models\JadwalPetugas;
use App\Models\PengaturanMasjid;
use App\Models\Petugas;
use App\Services\ActivityLogger;
use App\Services\PrayerTimeService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Throwable;

class JadwalSalatController extends BaseApiController
{
    public function __construct(
        protected PrayerTimeService $prayerTimeService
    ) {}

    /**
     * AD 14: Jamaah/Publik melihat waktu salat berdasarkan lokasi masjid & jadwal petugas.
     */
    public function publicIndex(Request $request): JsonResponse
    {
        $pengaturan = PengaturanMasjid::first();

        if (! $pengaturan) {
            return $this->errorResponse('Konfigurasi lokasi masjid belum diatur.', 404);
        }

        if ($request->filled('tanggal')) {
            $request->validate(['tanggal' => ['date_format:Y-m-d']]);
            $tanggal = $request->string('tanggal')->toString();
        } else {
            $tanggal = now($pengaturan->zona_waktu ?? 'Asia/Jakarta')->toDateString();
        }
        $apiDate = date('d-m-Y', strtotime($tanggal));

        $waktuSalat = null;
        $apiWarning = null;
        try {
            $waktuSalat = $this->prayerTimeService->getPrayerTimes($pengaturan, $apiDate);
        } catch (Throwable $e) {
            $apiWarning = 'Waktu salat sementara tidak dapat diambil dari Prayer Time API.';
        }

        $orderCase = "CASE waktu_salat WHEN 'subuh' THEN 1 WHEN 'zuhur' THEN 2 WHEN 'asar' THEN 3 WHEN 'maghrib' THEN 4 WHEN 'isya' THEN 5 ELSE 6 END";

        $jadwalPetugas = JadwalPetugas::with('petugas')
            ->whereDate('tanggal', $tanggal)
            ->orderByRaw($orderCase)
            ->get();

        // Jika belum ada jadwal khusus hari ini, tampilkan jadwal petugas terdekat yang ditentukan admin
        // Prioritas: tanggal <= hari ini (terbaru), fallback ke tanggal berikutnya, fallback ke tanggal manapun
        if ($jadwalPetugas->isEmpty()) {
            $latestDate = JadwalPetugas::whereDate('tanggal', '<=', $tanggal)->max('tanggal')
                ?? JadwalPetugas::whereDate('tanggal', '>=', $tanggal)->min('tanggal')
                ?? JadwalPetugas::max('tanggal');

            if ($latestDate) {
                $jadwalPetugas = JadwalPetugas::with('petugas')
                    ->whereDate('tanggal', $latestDate)
                    ->orderByRaw($orderCase)
                    ->get();
            }
        }

        return $this->successResponse([
            'masjid' => [
                'nama_masjid' => $pengaturan->nama_masjid,
                'alamat' => $pengaturan->alamat,
                'zona_waktu' => $pengaturan->zona_waktu,
            ],
            'tanggal' => $tanggal,
            'waktu_salat' => $waktuSalat,
            'jadwal_petugas' => $jadwalPetugas,
            'warning' => $apiWarning,
        ], 'Jadwal salat dan petugas berhasil diambil.');
    }

    /**
     * AD 13: Admin melihat pengaturan lokasi masjid.
     */
    public function getPengaturan(): JsonResponse
    {
        $pengaturan = PengaturanMasjid::first();

        return $this->successResponse($pengaturan, 'Pengaturan lokasi masjid berhasil diambil.');
    }

    /**
     * AD 13: Admin mengubah alamat atau koordinat lokasi masjid & meminta waktu salat ke Prayer Time API.
     */
    public function updatePengaturan(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_masjid' => ['sometimes', 'required', 'string', 'max:255'],
            'alamat' => ['required', 'string'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
            'zona_waktu' => ['required', 'timezone'],
        ]);

        try {
            $waktuSalat = $this->prayerTimeService->fetchFromAladhan(
                (float) $validated['latitude'],
                (float) $validated['longitude'],
                $validated['zona_waktu']
            );
        } catch (Throwable $e) {
            return $this->errorResponse('Gagal memverifikasi waktu salat dari Prayer Time API: ' . $e->getMessage(), 502);
        }

        $pengaturan = PengaturanMasjid::first();
        if ($pengaturan) {
            $pengaturan->update($validated);
        } else {
            $pengaturan = PengaturanMasjid::create(array_merge([
                'nama_masjid' => 'Masjid IMPACT',
            ], $validated));
        }

        // Refresh cache untuk hari ini
        $this->prayerTimeService->getPrayerTimes($pengaturan, null, true);

        ActivityLogger::log(
            $request->user()->id,
            'Memperbarui konfigurasi lokasi dan waktu salat masjid',
            'pengaturan_masjid',
            $pengaturan->id
        );

        return $this->successResponse([
            'pengaturan' => $pengaturan->fresh(),
            'waktu_salat' => $waktuSalat,
        ], 'Konfigurasi lokasi dan waktu salat berhasil diperbarui.');
    }

    // --- Master Petugas ---

    public function petugasIndex(): JsonResponse
    {
        return $this->successResponse(Petugas::orderBy('nama_petugas')->get(), 'Daftar petugas berhasil diambil.');
    }

    public function petugasStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'nama_petugas' => ['required', 'string', 'max:255'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $petugas = Petugas::create($validated);

        ActivityLogger::log($request->user()->id, 'Menambah data petugas', 'petugas', $petugas->id);

        return $this->successResponse($petugas, 'Petugas berhasil ditambahkan.', 201);
    }

    public function petugasUpdate(Request $request, int $id): JsonResponse
    {
        $petugas = Petugas::find($id);
        if (! $petugas) {
            return $this->errorResponse('Petugas tidak ditemukan.', 404);
        }

        $validated = $request->validate([
            'nama_petugas' => ['sometimes', 'required', 'string', 'max:255'],
            'no_telepon' => ['nullable', 'string', 'max:20'],
            'keterangan' => ['nullable', 'string'],
        ]);

        $petugas->update($validated);

        ActivityLogger::log($request->user()->id, 'Memperbarui data petugas', 'petugas', $petugas->id);

        return $this->successResponse($petugas->fresh(), 'Data petugas berhasil diperbarui.');
    }

    public function petugasDestroy(Request $request, int $id): JsonResponse
    {
        $petugas = Petugas::find($id);
        if (! $petugas) {
            return $this->errorResponse('Petugas tidak ditemukan.', 404);
        }

        $petugas->delete();

        ActivityLogger::log($request->user()->id, 'Menghapus data petugas', 'petugas', $id);

        return $this->successResponse(null, 'Data petugas berhasil dihapus.');
    }

    // --- Jadwal Petugas (AD 13: tidak memanggil API) ---

    public function jadwalIndex(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'tanggal' => ['nullable', 'date'],
            'dari_tanggal' => ['nullable', 'date'],
            'sampai_tanggal' => ['nullable', 'date'],
        ]);

        $query = JadwalPetugas::with('petugas')->orderBy('tanggal');

        if (! empty($validated['tanggal'])) {
            $query->whereDate('tanggal', $validated['tanggal']);
        }

        if (! empty($validated['dari_tanggal'])) {
            $query->whereDate('tanggal', '>=', $validated['dari_tanggal']);
        }

        if (! empty($validated['sampai_tanggal'])) {
            $query->whereDate('tanggal', '<=', $validated['sampai_tanggal']);
        }

        return $this->successResponse(
            $query->paginate($this->boundedPerPage($request, 50)),
            'Daftar jadwal petugas berhasil diambil.'
        );
    }

    public function jadwalStore(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'petugas_id' => ['required', 'exists:petugas,id'],
            'tanggal' => ['required', 'date'],
            'waktu_salat' => ['required', Rule::in(['subuh', 'zuhur', 'asar', 'maghrib', 'isya'])],
            'jenis_tugas' => ['required', Rule::in(['imam', 'muazin', 'khatib'])],
        ]);

        $jadwal = JadwalPetugas::create($validated);
        $jadwal->load('petugas');

        ActivityLogger::log($request->user()->id, 'Menambah jadwal petugas', 'jadwal_petugas', $jadwal->id);

        return $this->successResponse($jadwal, 'Jadwal petugas berhasil ditambahkan.', 201);
    }

    public function jadwalUpdate(Request $request, int $id): JsonResponse
    {
        $jadwal = JadwalPetugas::find($id);
        if (! $jadwal) {
            return $this->errorResponse('Jadwal petugas tidak ditemukan.', 404);
        }

        $validated = $request->validate([
            'petugas_id' => ['sometimes', 'required', 'exists:petugas,id'],
            'tanggal' => ['sometimes', 'required', 'date'],
            'waktu_salat' => ['sometimes', 'required', Rule::in(['subuh', 'zuhur', 'asar', 'maghrib', 'isya'])],
            'jenis_tugas' => ['sometimes', 'required', Rule::in(['imam', 'muazin', 'khatib'])],
        ]);

        $jadwal->update($validated);
        $jadwal->load('petugas');

        ActivityLogger::log($request->user()->id, 'Memperbarui jadwal petugas', 'jadwal_petugas', $jadwal->id);

        return $this->successResponse($jadwal->fresh('petugas'), 'Jadwal petugas berhasil diperbarui.');
    }

    public function jadwalDestroy(Request $request, int $id): JsonResponse
    {
        $jadwal = JadwalPetugas::find($id);
        if (! $jadwal) {
            return $this->errorResponse('Jadwal petugas tidak ditemukan.', 404);
        }

        $jadwal->delete();

        ActivityLogger::log($request->user()->id, 'Menghapus jadwal petugas', 'jadwal_petugas', $id);

        return $this->successResponse(null, 'Jadwal petugas berhasil dihapus.');
    }
}
