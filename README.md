# IMPACT Masjid — Sistem Informasi Manajemen Masjid

Aplikasi web manajemen masjid berbasis **Laravel**, **Blade**, dan **Tailwind CSS** dengan antarmuka untuk **Jamaah** (`/portal`), **Pengurus/Admin** (`/admin`), serta halaman awal (`/`) dan autentikasi (`/login`, `/register`).

---

## Panduan Struktur Folder (Untuk Presentasi)

### 1. Backend (`app/` & `routes/`)
- **`routes/web.php`** — Route halaman tampilan (`landing`, `portal`, `auth`, `admin`, serta serving file `/storage/{path}`).
- **`routes/api.php`** — Endpoint REST API publik, jamaah (`auth:sanctum`), dan admin (`role:admin`).
- **`app/Http/Controllers/Api/`** — Controller per modul fitur:
  - `AuthController.php` — Registrasi, login, logout, dan profil pengguna.
  - `JadwalSalatController.php` — Jadwal waktu salat & jadwal petugas ibadah.
  - `KegiatanController.php` — Manajemen & publikasi kegiatan masjid.
  - `PengumumanController.php` — Pengumuman resmi masjid.
  - `KeuanganController.php` — Kategori & pencatatan transaksi kas.
  - `LaporanKeuanganController.php` — Snapshot laporan keuangan & transparansi publik.
  - `InfaqController.php` — Pengajuan infaq 2-tahap (QRIS/VA/E-Wallet), konfirmasi, callback gateway, dan monitoring admin.
  - `InventarisController.php` & `PeminjamanController.php` — Aset barang & pengajuan peminjaman.
  - `PenggunaController.php`, `DashboardController.php`, `LogAktivitasController.php`.
- **`app/Models/`** — Model Eloquent (`User`, `Infaq`, `Kegiatan`, `Pengumuman`, `Inventaris`, `Peminjaman`, `DetailPeminjaman`, `KategoriKeuangan`, `TransaksiKeuangan`, `PublikasiLaporanKeuangan`, `Petugas`, `JadwalPetugas`, `PengaturanMasjid`, `LogAktivitas`, `UploadedFile`).
- **`app/Services/`** — Layanan terpisah:
  - `PrayerTimeService.php` — Integrasi Aladhan Prayer Time API.
  - `PaymentGatewayService.php` — Generator instruksi pembayaran (QRIS, VA, E-Wallet) & verifikasi callback.
  - `FileStorageService.php` & `ActivityLogger.php`.

### 2. Frontend (`resources/views/`)
- **`resources/views/layouts/app.blade.php`** — Layout utama, konfigurasi tema Tailwind `masjid.*`, motif `.pattern-islami`, `.glass`, animasi, dan helper JS global (`apiFetch`, `formatRupiah`, `showToast`).
- **`resources/views/landing.blade.php`** — Halaman depan (Landing Page).
- **`resources/views/auth/login.blade.php`** — Halaman Masuk & Daftar (Jamaah / Pengurus).
- **`resources/views/portal/`** — Portal Jamaah (modular):
  - `index.blade.php` — Kerangka utama & script Portal Jamaah.
  - `partials/` — `navbar.blade.php`, `footer.blade.php`, `modal-detail.blade.php`.
  - `sections/` — `beranda.blade.php`, `kegiatan.blade.php`, `pengumuman.blade.php`, `laporan-keuangan.blade.php`, `berinfaq.blade.php`, `pinjam-inventaris.blade.php`, `profil.blade.php`.
- **`resources/views/admin/`** — Dashboard Pengurus (modular):
  - `index.blade.php` — Kerangka utama & script Dashboard Admin.
  - `partials/` — `sidebar.blade.php`, `modals.blade.php`.
  - `sections/` — `dashboard.blade.php`, `keuangan.blade.php`, `infaq.blade.php`, `kegiatan.blade.php`, `inventaris.blade.php`, `peminjaman.blade.php`, `jadwal.blade.php`, `pengumuman.blade.php`, `pengguna.blade.php`.

### 3. Database, Aset, Deployment, & Dokumentasi
- **`database/migrations/` & `database/seeders/`** — Skema tabel dan seeder data awal.
- **`public/assets/landing/`** — Aset vektor SVG halaman landing.
- **`api/index.php` & `vercel.json`** — Entrypoint & konfigurasi deployment serverless Vercel.
- **`docs/`** — Dokumen proyek (`PPL Project akhir.pdf`, `Manual_Book_IMPACT_Masjid.docx`).
- **`tests/Feature/SimMasjidApiTest.php`** — Pengujian otomatis alur API utama.
