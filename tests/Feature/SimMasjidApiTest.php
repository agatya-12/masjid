<?php

namespace Tests\Feature;

use App\Models\Inventaris;
use App\Models\KategoriKeuangan;
use App\Models\PengaturanMasjid;
use App\Models\Petugas;
use App\Models\User;
use App\Services\PaymentGatewayService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class SimMasjidApiTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $jamaah;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Masjid',
            'email' => 'admin@impact.local',
            'password' => 'Admin123!',
            'role' => 'admin',
        ]);

        $this->jamaah = User::create([
            'name' => 'Ahmad Jamaah',
            'email' => 'ahmad@impact.local',
            'password' => 'Jamaah123!',
            'role' => 'jamaah',
        ]);

        PengaturanMasjid::create([
            'nama_masjid' => 'Masjid IMPACT',
            'alamat' => 'Jl. Raya Masjid No. 1',
            'latitude' => -7.5583850,
            'longitude' => 110.8562150,
            'zona_waktu' => 'Asia/Jakarta',
        ]);
    }

    public function test_registrasi_login_dan_profil_jamaah(): void
    {
        $res = $this->postJson('/api/auth/register', [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'password' => 'Password123!',
            'password_confirmation' => 'Password123!',
        ]);

        $res->assertCreated()
            ->assertJsonPath('data.role', 'jamaah');

        $login = $this->postJson('/api/auth/login', [
            'email' => 'budi@example.com',
            'password' => 'Password123!',
        ]);

        $login->assertOk()
            ->assertJsonPath('data.redirect_target', 'halaman_jamaah');

        $token = $login->json('data.token');

        $this->withToken($token)
            ->putJson('/api/profile', [
                'name' => 'Budi Santoso Updated',
                'no_telepon' => '08123456789',
            ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Budi Santoso Updated');
    }

    public function test_jamaah_tidak_bisa_akses_endpoint_admin(): void
    {
        $this->actingAs($this->jamaah)
            ->getJson('/api/admin/keuangan')
            ->assertForbidden();
    }

    public function test_alur_infaq_online_callback_dan_riwayat(): void
    {
        config([
            'services.payment_gateway.driver' => 'placeholder',
            'services.midtrans.server_key' => '',
        ]);

        $create = $this->actingAs($this->jamaah)
            ->postJson('/api/infaq', [
                'jumlah' => 50000,
                'metode_pembayaran' => 'qris',
            ]);

        $create->assertCreated()
            ->assertJsonPath('data.infaq.status', 'pending')
            ->assertJsonPath('data.instruksi_pembayaran.instruksi.tipe', 'QRIS');

        $kode = $create->json('data.infaq.kode_pembayaran');
        $infaqId = $create->json('data.infaq.id');

        $this->assertDatabaseCount('transaksi_keuangan', 0);

        $gateway = app(PaymentGatewayService::class);
        $sig = $gateway->generateSignature($kode, 'berhasil');

        // Callback tidak valid diabaikan
        $this->postJson('/api/infaq/callback', [
            'kode_pembayaran' => $kode,
            'status' => 'berhasil',
        ], ['X-Callback-Signature' => 'invalid-sig'])->assertStatus(400);

        $this->assertDatabaseCount('transaksi_keuangan', 0);

        // Callback valid mengubah status menjadi berhasil dan membuat transaksi keuangan
        $this->postJson('/api/infaq/callback', [
            'kode_pembayaran' => $kode,
            'status' => 'berhasil',
        ], ['X-Callback-Signature' => $sig])->assertOk();

        $this->assertDatabaseCount('transaksi_keuangan', 1);

        // Callback kedua (idempotent) tidak membuat transaksi ganda
        $this->postJson('/api/infaq/callback', [
            'kode_pembayaran' => $kode,
            'status' => 'berhasil',
        ], ['X-Callback-Signature' => $sig])->assertOk();

        $this->assertDatabaseCount('transaksi_keuangan', 1);

        // Riwayat infaq jamaah
        $this->actingAs($this->jamaah)
            ->getJson("/api/infaq/riwayat/{$infaqId}")
            ->assertOk()
            ->assertJsonPath('data.kode_pembayaran', $kode)
            ->assertJsonPath('data.status', 'berhasil');
    }

    public function test_keuangan_laporan_dan_transparansi_publik(): void
    {
        $katMasuk = KategoriKeuangan::create(['nama_kategori' => 'Infaq Jumat', 'jenis' => 'pemasukan']);
        $katKeluar = KategoriKeuangan::create(['nama_kategori' => 'Listrik', 'jenis' => 'pengeluaran']);

        $this->actingAs($this->admin)->postJson('/api/admin/keuangan', [
            'kategori_id' => $katMasuk->id,
            'jumlah' => 1000000,
            'tanggal' => now()->toDateString(),
            'keterangan' => 'Kotak Jumat',
        ])->assertCreated();

        $this->actingAs($this->admin)->postJson('/api/admin/keuangan', [
            'kategori_id' => $katKeluar->id,
            'jumlah' => 250000,
            'tanggal' => now()->toDateString(),
            'keterangan' => 'Bayar listrik',
        ])->assertCreated()
            ->assertJsonPath('data.saldo.saldo_akhir', 750000);

        $pub = $this->actingAs($this->admin)->postJson('/api/admin/laporan-keuangan', [
            'periode_mulai' => now()->startOfMonth()->toDateString(),
            'periode_selesai' => now()->endOfMonth()->toDateString(),
            'status' => 'publikasi',
        ]);

        $pub->assertCreated()
            ->assertJsonPath('data.saldo_akhir', '750000.00');

        $this->getJson('/api/transparansi-keuangan')
            ->assertOk()
            ->assertJsonCount(1, 'data.data');
    }

    public function test_kegiatan_dan_pengumuman_publik_hanya_tampil_jika_publikasi(): void
    {
        $this->actingAs($this->admin)->postJson('/api/admin/kegiatan', [
            'nama_kegiatan' => 'Kajian Draft',
            'deskripsi' => 'Draft',
            'tanggal_mulai' => now()->addDay()->toDateTimeString(),
            'tanggal_selesai' => now()->addDay()->addHours(2)->toDateTimeString(),
            'lokasi' => 'Aula',
            'status' => 'draft',
        ])->assertCreated();

        $this->actingAs($this->admin)->postJson('/api/admin/kegiatan', [
            'nama_kegiatan' => 'Kajian Publik',
            'deskripsi' => 'Terbuka untuk umum',
            'tanggal_mulai' => now()->addDays(2)->toDateTimeString(),
            'tanggal_selesai' => now()->addDays(2)->addHours(2)->toDateTimeString(),
            'lokasi' => 'Ruang Utama',
            'tautan_pendaftaran' => 'https://example.com/daftar',
            'status' => 'publikasi',
        ])->assertCreated();

        $this->getJson('/api/kegiatan')
            ->assertOk()
            ->assertJsonCount(1, 'data.data')
            ->assertJsonPath('data.data.0.nama_kegiatan', 'Kajian Publik');

        $this->actingAs($this->admin)->postJson('/api/admin/pengumuman', [
            'judul' => 'Info Shalat Idul Fitri',
            'isi' => 'Dilaksanakan pukul 06.30 WIB',
            'status' => 'publikasi',
        ])->assertCreated();

        $this->getJson('/api/pengumuman')
            ->assertOk()
            ->assertJsonCount(1, 'data.data');
    }

    public function test_alur_peminjaman_persetujuan_penyerahan_dan_pengembalian_inventaris(): void
    {
        $barang = Inventaris::create([
            'nama_barang' => 'Proyektor',
            'jumlah_total' => 3,
            'jumlah_tersedia' => 3,
            'kondisi' => 'Baik',
            'dapat_dipinjam' => true,
        ]);

        // 1. Jamaah ajukan peminjaman (stok belum berkurang)
        $pengajuan = $this->actingAs($this->jamaah)->postJson('/api/peminjaman', [
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_rencana_kembali' => now()->addDays(3)->toDateString(),
            'items' => [
                ['inventaris_id' => $barang->id, 'jumlah' => 2],
            ],
        ]);

        $pengajuan->assertCreated()
            ->assertJsonPath('data.status', 'menunggu');
        $this->assertEquals(3, $barang->fresh()->jumlah_tersedia);

        $peminjamanId = $pengajuan->json('data.id');

        // 2. Admin setujui (stok dialokasikan: 3 -> 1)
        $this->actingAs($this->admin)
            ->postJson("/api/admin/peminjaman/{$peminjamanId}/setujui")
            ->assertOk()
            ->assertJsonPath('data.status', 'disetujui');
        $this->assertEquals(1, $barang->fresh()->jumlah_tersedia);

        // 3. Admin serahkan fisik barang (disetujui -> dipinjam)
        $this->actingAs($this->admin)
            ->postJson("/api/admin/peminjaman/{$peminjamanId}/serahkan")
            ->assertOk()
            ->assertJsonPath('data.status', 'dipinjam');

        // 4. Admin proses pengembalian keseluruhan (stok bertambah sesuai layak kembali)
        $this->actingAs($this->admin)
            ->postJson("/api/admin/peminjaman/{$peminjamanId}/kembalikan", [
                'items' => [
                    [
                        'inventaris_id' => $barang->id,
                        'jumlah_layak_kembali' => 2,
                        'kondisi_kembali' => 'Baik semua',
                    ],
                ],
            ])
            ->assertOk()
            ->assertJsonPath('data.status', 'dikembalikan');

        $this->assertEquals(3, $barang->fresh()->jumlah_tersedia);
    }

    public function test_jadwal_salat_aladhan_dan_jadwal_petugas(): void
    {
        Http::fake([
            'api.aladhan.com/*' => Http::response([
                'code' => 200,
                'data' => [
                    'timings' => [
                        'Imsak' => '04:15',
                        'Fajr' => '04:25',
                        'Sunrise' => '05:40',
                        'Dhuhr' => '11:50',
                        'Asr' => '15:10',
                        'Maghrib' => '17:55',
                        'Isha' => '19:05',
                    ],
                    'date' => [
                        'readable' => '25 Nov 2026',
                        'hijri' => ['date' => '15-06-1448'],
                    ],
                ],
            ], 200),
        ]);

        \App\Models\JadwalPetugas::query()->delete();

        $petugas = Petugas::create(['nama_petugas' => 'Ust. Zaki']);

        $this->actingAs($this->admin)->postJson('/api/admin/jadwal-petugas', [
            'petugas_id' => $petugas->id,
            'tanggal' => now('Asia/Jakarta')->toDateString(),
            'waktu_salat' => 'subuh',
            'jenis_tugas' => 'imam',
        ])->assertCreated();

        $this->getJson('/api/jadwal-salat')
            ->assertOk()
            ->assertJsonPath('data.waktu_salat.jadwal.subuh', '04:25')
            ->assertJsonCount(1, 'data.jadwal_petugas');
    }

    public function test_dashboard_admin_infaq_monitoring_dan_kelola_pengguna(): void
    {
        Http::fake([
            'api.aladhan.com/*' => Http::response([
                'code' => 200,
                'data' => [
                    'timings' => [
                        'Imsak' => '04:15',
                        'Fajr' => '04:25',
                        'Sunrise' => '05:40',
                        'Dhuhr' => '11:50',
                        'Asr' => '15:10',
                        'Maghrib' => '17:55',
                        'Isha' => '19:05',
                    ],
                    'date' => ['readable' => '25 Nov 2026'],
                ],
            ], 200),
        ]);

        // Dashboard Admin
        $this->actingAs($this->admin)
            ->getJson('/api/admin/dashboard')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'masjid',
                    'jadwal_salat',
                    'ringkasan_keuangan',
                    'tren_keuangan_6_bulan',
                    'riwayat_infaq_terbaru',
                    'permintaan_peminjaman',
                    'kegiatan_terdekat',
                ],
            ]);

        // Admin monitoring infaq
        $this->actingAs($this->admin)
            ->getJson('/api/admin/infaq')
            ->assertOk()
            ->assertJsonStructure([
                'data' => [
                    'ringkasan',
                    'persentase_status',
                    'tren_7_hari',
                    'infaq',
                ],
            ]);

        // Admin kelola pengguna (tambah pengurus baru + list)
        $this->actingAs($this->admin)
            ->postJson('/api/admin/pengguna', [
                'name' => 'Pengurus Baru',
                'email' => 'pengurus2@impact.local',
                'password' => 'Password123!',
                'password_confirmation' => 'Password123!',
                'role' => 'admin',
            ])
            ->assertCreated()
            ->assertJsonPath('data.role', 'admin');

        $this->actingAs($this->admin)
            ->getJson('/api/admin/pengguna?role=admin')
            ->assertOk()
            ->assertJsonPath('data.statistik.total_admin', 2);
    }

    public function test_upload_gambar_kegiatan_dan_pengumuman_tersedia_di_storage_route(): void
    {
        $pngBytes = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNk+M9QDwADhgGAWjR9awAAAABJRU5ErkJggg==');
        $png = \Illuminate\Http\UploadedFile::fake()->createWithContent('poster.png', $pngBytes);

        $kegRes = $this->actingAs($this->admin)
            ->post('/api/admin/kegiatan', [
                'nama_kegiatan' => 'Kajian Subuh',
                'deskripsi' => 'Kajian rutin',
                'tanggal_mulai' => now()->addDay()->toDateTimeString(),
                'tanggal_selesai' => now()->addDay()->addHours(2)->toDateTimeString(),
                'lokasi' => 'Masjid Utama',
                'status' => 'publikasi',
                'gambar' => $png,
            ], ['Accept' => 'application/json']);

        $kegRes->assertCreated();
        $kegPath = $kegRes->json('data.gambar');
        $this->assertNotEmpty($kegPath);
        $this->assertDatabaseHas('uploaded_files', ['path' => $kegPath]);

        $this->get("/storage/{$kegPath}")
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');

        $pengPng = \Illuminate\Http\UploadedFile::fake()->createWithContent('pengumuman.png', $pngBytes);
        $pengRes = $this->actingAs($this->admin)
            ->post('/api/admin/pengumuman', [
                'judul' => 'Info Jumat',
                'isi' => 'Harap hadir tepat waktu.',
                'status' => 'publikasi',
                'gambar' => $pengPng,
            ], ['Accept' => 'application/json']);

        $pengRes->assertCreated();
        $pengPath = $pengRes->json('data.gambar');
        $this->assertNotEmpty($pengPath);
        $this->assertDatabaseHas('uploaded_files', ['path' => $pengPath]);

        $this->get("/storage/{$pengPath}")
            ->assertOk()
            ->assertHeader('Content-Type', 'image/png');
    }

    public function test_pendaftaran_kegiatan_user_dan_daftar_peserta_admin(): void
    {
        $kegiatan = \App\Models\Kegiatan::create([
            'user_id' => $this->admin->id,
            'nama_kegiatan' => 'Kajian Pemuda Masjid',
            'deskripsi' => 'Kajian rutin malam Ahad',
            'tanggal_mulai' => now()->addDays(2),
            'tanggal_selesai' => now()->addDays(2)->addHours(2),
            'lokasi' => 'Ruang Utama Masjid',
            'status' => 'publikasi',
        ]);

        // User mendaftar kegiatan
        $daftarRes = $this->actingAs($this->jamaah)
            ->postJson("/api/kegiatan/{$kegiatan->id}/daftar", [
                'nama_peserta' => 'Ahmad Jamaah',
                'no_telepon' => '081234567890',
                'email' => 'ahmad@masjid.test',
                'catatan' => 'Hadir bersama 1 teman',
            ])
            ->assertCreated();

        $pendaftaranId = $daftarRes->json('data.id');

        // Pendaftaran ganda dengan nomor/akun sama ditolak
        $this->actingAs($this->jamaah)
            ->postJson("/api/kegiatan/{$kegiatan->id}/daftar", [
                'nama_peserta' => 'Ahmad Jamaah',
                'no_telepon' => '081234567890',
            ])
            ->assertStatus(422);

        // Public index menampilkan jumlah pendaftar
        $this->getJson('/api/kegiatan')
            ->assertOk()
            ->assertJsonPath('data.data.0.pendaftaran_count', 1);

        // Admin melihat daftar pendaftar kegiatan
        $this->actingAs($this->admin, 'sanctum')
            ->getJson("/api/admin/kegiatan/{$kegiatan->id}/pendaftar")
            ->assertOk()
            ->assertJsonCount(1, 'data.pendaftar')
            ->assertJsonPath('data.pendaftar.0.nama_peserta', 'Ahmad Jamaah');

        // Admin menghapus pendaftar
        $this->actingAs($this->admin, 'sanctum')
            ->deleteJson("/api/admin/pendaftaran-kegiatan/{$pendaftaranId}")
            ->assertOk();

        $this->actingAs($this->admin, 'sanctum')
            ->getJson("/api/admin/kegiatan/{$kegiatan->id}/pendaftar")
            ->assertOk()
            ->assertJsonCount(0, 'data.pendaftar');
    }

    public function test_infaq_midtrans_snap_dan_webhook_callback(): void
    {
        config([
            'services.payment_gateway.driver' => 'midtrans',
            'services.midtrans.server_key' => 'SB-Mid-server-test-key',
            'services.midtrans.client_key' => 'SB-Mid-client-test-key',
            'services.midtrans.snap_url' => 'https://app.sandbox.midtrans.com/snap/v1/transactions',
            'services.midtrans.snap_js_url' => 'https://app.sandbox.midtrans.com/snap/snap.js',
        ]);

        Http::fake([
            'app.sandbox.midtrans.com/*' => Http::response([
                'token' => 'snap-token-12345',
                'redirect_url' => 'https://app.sandbox.midtrans.com/snap/v2/vtweb/snap-token-12345',
            ], 201),
            'api.sandbox.midtrans.com/v2/*' => Http::response([
                'transaction_status' => 'pending',
                'fraud_status' => 'accept',
            ], 200),
        ]);

        $res = $this->actingAs($this->jamaah)
            ->postJson('/api/infaq', [
                'jumlah' => 75000,
                'metode_pembayaran' => 'qris',
            ])
            ->assertCreated()
            ->assertJsonPath('data.infaq.snap_token', 'snap-token-12345')
            ->assertJsonPath('data.instruksi_pembayaran.gateway', 'midtrans')
            ->assertJsonPath('data.instruksi_pembayaran.snap_token', 'snap-token-12345');

        $infaqId = $res->json('data.infaq.id');
        $kode = $res->json('data.infaq.kode_pembayaran');

        // Jika status di Midtrans masih pending, konfirmasi tidak boleh menandai berhasil
        $this->actingAs($this->jamaah)
            ->postJson("/api/infaq/{$infaqId}/konfirmasi")
            ->assertOk()
            ->assertJsonPath('data.payment_status', 'pending')
            ->assertJsonPath('data.infaq.status', 'pending');
        $grossAmount = '75000.00';
        $statusCode = '200';
        $signatureKey = hash('sha512', $kode . $statusCode . $grossAmount . 'SB-Mid-server-test-key');

        $this->postJson('/api/infaq/callback', [
            'order_id' => $kode,
            'status_code' => $statusCode,
            'gross_amount' => $grossAmount,
            'transaction_status' => 'settlement',
            'signature_key' => $signatureKey,
        ])->assertOk()
            ->assertJsonPath('data.status', 'berhasil');

        $this->assertDatabaseHas('infaq', [
            'kode_pembayaran' => $kode,
            'status' => 'berhasil',
        ]);
    }
}
