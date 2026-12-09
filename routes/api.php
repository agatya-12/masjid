<?php

use App\Http\Controllers\Api\AuthController;
use App\Http\Controllers\Api\DashboardController;
use App\Http\Controllers\Api\InfaqController;
use App\Http\Controllers\Api\InventarisController;
use App\Http\Controllers\Api\JadwalSalatController;
use App\Http\Controllers\Api\KegiatanController;
use App\Http\Controllers\Api\KeuanganController;
use App\Http\Controllers\Api\LaporanKeuanganController;
use App\Http\Controllers\Api\LogAktivitasController;
use App\Http\Controllers\Api\PasskeyController;
use App\Http\Controllers\Api\PeminjamanController;
use App\Http\Controllers\Api\PenggunaController;
use App\Http\Controllers\Api\PengumumanController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Public Routes (Tanpa Login)
|--------------------------------------------------------------------------
*/
Route::prefix('auth')->group(function () {
    Route::post('/register', [AuthController::class, 'register']);
    Route::post('/login', [AuthController::class, 'login']);
    Route::post('/passkey/options', [PasskeyController::class, 'authenticationOptions'])->middleware('throttle:15,1');
    Route::post('/passkey/login', [PasskeyController::class, 'login'])->middleware('throttle:15,1');
});

// Webhook callback dari Payment Gateway (AD 3)
Route::post('/infaq/callback', [InfaqController::class, 'callback']);

// Informasi publik untuk Jamaah / Pengunjung (AD 6, 7, 9, 14, 16)
Route::get('/kegiatan', [KegiatanController::class, 'publicIndex']);
Route::get('/kegiatan/{id}', [KegiatanController::class, 'publicShow']);
Route::post('/kegiatan/{id}/daftar', [KegiatanController::class, 'daftar']);

Route::get('/pengumuman', [PengumumanController::class, 'publicIndex']);
Route::get('/pengumuman/{id}', [PengumumanController::class, 'publicShow']);

Route::get('/inventaris', [InventarisController::class, 'index']);
Route::get('/inventaris/{id}', [InventarisController::class, 'show']);

Route::get('/jadwal-salat', [JadwalSalatController::class, 'publicIndex']);

Route::get('/transparansi-keuangan', [LaporanKeuanganController::class, 'transparansiIndex']);
Route::get('/transparansi-keuangan/{id}', [LaporanKeuanganController::class, 'transparansiShow']);

/*
|--------------------------------------------------------------------------
| Authenticated Routes (Admin & Jamaah)
|--------------------------------------------------------------------------
*/
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/auth/logout', [AuthController::class, 'logout']);

    // Profil (AD 18)
    Route::get('/profile', [AuthController::class, 'profile']);
    Route::put('/profile', [AuthController::class, 'updateProfile']);

    // Passkey / WebAuthn Manajemen Perangkat (Semua Role)
    Route::get('/passkeys', [PasskeyController::class, 'index']);
    Route::post('/passkeys/register/options', [PasskeyController::class, 'registrationOptions'])->middleware('throttle:10,1');
    Route::post('/passkeys/register', [PasskeyController::class, 'register'])->middleware('throttle:10,1');
    Route::put('/passkeys/{id}', [PasskeyController::class, 'update']);
    Route::patch('/passkeys/{id}', [PasskeyController::class, 'update']);
    Route::delete('/passkeys/{id}', [PasskeyController::class, 'destroy']);

    // Infaq & Riwayat Infaq Jamaah (AD 3, AD 19)
    Route::post('/infaq', [InfaqController::class, 'store']);
    Route::post('/infaq/{id}/konfirmasi', [InfaqController::class, 'konfirmasi']);
    Route::get('/infaq/riwayat', [InfaqController::class, 'riwayat']);
    Route::get('/infaq/riwayat/{id}', [InfaqController::class, 'detail']);

    // Peminjaman Inventaris oleh Jamaah (AD 10)
    Route::get('/peminjaman', [PeminjamanController::class, 'jamaahIndex']);
    Route::post('/peminjaman', [PeminjamanController::class, 'store']);
    Route::get('/peminjaman/{id}', [PeminjamanController::class, 'jamaahShow']);
    Route::put('/peminjaman/{id}', [PeminjamanController::class, 'update']);
    Route::patch('/peminjaman/{id}', [PeminjamanController::class, 'update']);
    Route::delete('/peminjaman/{id}', [PeminjamanController::class, 'destroy']);

    /*
    |--------------------------------------------------------------------------
    | Admin Routes (role:admin)
    |--------------------------------------------------------------------------
    */
    Route::middleware('role:admin')->prefix('admin')->group(function () {
        // Dashboard Pengurus (Figma UI)
        Route::get('/dashboard', [DashboardController::class, 'index']);

        // Pantau Infaq Jamaah (Figma UI)
        Route::get('/infaq', [InfaqController::class, 'adminIndex']);

        // Kelola Pengguna (Figma UI)
        Route::get('/pengguna', [PenggunaController::class, 'index']);
        Route::post('/pengguna', [PenggunaController::class, 'store']);
        Route::put('/pengguna/{id}', [PenggunaController::class, 'update']);
        Route::delete('/pengguna/{id}', [PenggunaController::class, 'destroy']);

        // Keuangan & Kategori (AD 4)
        Route::get('/kategori-keuangan', [KeuanganController::class, 'kategoriIndex']);
        Route::post('/kategori-keuangan', [KeuanganController::class, 'kategoriStore']);
        Route::delete('/kategori-keuangan/{id}', [KeuanganController::class, 'kategoriDestroy']);
        Route::get('/keuangan', [KeuanganController::class, 'index']);
        Route::post('/keuangan', [KeuanganController::class, 'store']);
        Route::put('/keuangan/{id}', [KeuanganController::class, 'update']);
        Route::post('/keuangan/{id}', [KeuanganController::class, 'update']);

        // Laporan Keuangan & Publikasi (AD 15)
        Route::get('/laporan-keuangan/preview', [LaporanKeuanganController::class, 'preview']);
        Route::get('/laporan-keuangan', [LaporanKeuanganController::class, 'adminIndex']);
        Route::post('/laporan-keuangan', [LaporanKeuanganController::class, 'storeSnapshot']);
        Route::patch('/laporan-keuangan/{id}/status', [LaporanKeuanganController::class, 'updateStatus']);

        // Kegiatan (AD 5)
        Route::get('/kegiatan', [KegiatanController::class, 'adminIndex']);
        Route::post('/kegiatan', [KegiatanController::class, 'store']);
        Route::put('/kegiatan/{id}', [KegiatanController::class, 'update']);
        Route::patch('/kegiatan/{id}', [KegiatanController::class, 'update']);
        Route::delete('/kegiatan/{id}', [KegiatanController::class, 'destroy']);
        Route::get('/kegiatan/{id}/pendaftar', [KegiatanController::class, 'pendaftarIndex']);
        Route::delete('/pendaftaran-kegiatan/{id}', [KegiatanController::class, 'pendaftarDestroy']);

        // Pengumuman (AD 17)
        Route::get('/pengumuman', [PengumumanController::class, 'adminIndex']);
        Route::post('/pengumuman', [PengumumanController::class, 'store']);
        Route::put('/pengumuman/{id}', [PengumumanController::class, 'update']);
        Route::patch('/pengumuman/{id}', [PengumumanController::class, 'update']);
        Route::delete('/pengumuman/{id}', [PengumumanController::class, 'destroy']);

        // Inventaris (AD 8)
        Route::get('/inventaris', [InventarisController::class, 'index']);
        Route::post('/inventaris', [InventarisController::class, 'store']);
        Route::put('/inventaris/{id}', [InventarisController::class, 'update']);
        Route::patch('/inventaris/{id}', [InventarisController::class, 'update']);
        Route::delete('/inventaris/{id}', [InventarisController::class, 'destroy']);

        // Review, Penyerahan, dan Pengembalian Peminjaman (AD 11, AD 12)
        Route::get('/peminjaman', [PeminjamanController::class, 'adminIndex']);
        Route::get('/peminjaman/{id}', [PeminjamanController::class, 'adminShow']);
        Route::post('/peminjaman/{id}/setujui', [PeminjamanController::class, 'setujui']);
        Route::post('/peminjaman/{id}/tolak', [PeminjamanController::class, 'tolak']);
        Route::post('/peminjaman/{id}/serahkan', [PeminjamanController::class, 'serahkan']);
        Route::post('/peminjaman/{id}/kembalikan', [PeminjamanController::class, 'kembalikan']);

        // Jadwal Salat, Lokasi Masjid & Jadwal Petugas (AD 13)
        Route::get('/pengaturan-masjid', [JadwalSalatController::class, 'getPengaturan']);
        Route::put('/pengaturan-masjid', [JadwalSalatController::class, 'updatePengaturan']);

        Route::get('/petugas', [JadwalSalatController::class, 'petugasIndex']);
        Route::post('/petugas', [JadwalSalatController::class, 'petugasStore']);
        Route::put('/petugas/{id}', [JadwalSalatController::class, 'petugasUpdate']);
        Route::delete('/petugas/{id}', [JadwalSalatController::class, 'petugasDestroy']);

        Route::get('/jadwal-petugas', [JadwalSalatController::class, 'jadwalIndex']);
        Route::post('/jadwal-petugas', [JadwalSalatController::class, 'jadwalStore']);
        Route::put('/jadwal-petugas/{id}', [JadwalSalatController::class, 'jadwalUpdate']);
        Route::delete('/jadwal-petugas/{id}', [JadwalSalatController::class, 'jadwalDestroy']);

        // Log Aktivitas
        Route::get('/log-aktivitas', [LogAktivitasController::class, 'index']);
    });
});
