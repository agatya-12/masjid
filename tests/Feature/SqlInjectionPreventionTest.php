<?php

namespace Tests\Feature;

use App\Models\Infaq;
use App\Models\Inventaris;
use App\Models\KategoriKeuangan;
use App\Models\PengaturanMasjid;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SqlInjectionPreventionTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $jamaahA;

    private User $jamaahB;

    protected function setUp(): void
    {
        parent::setUp();

        $this->admin = User::create([
            'name' => 'Admin Masjid',
            'email' => 'admin@impact.local',
            'password' => 'Admin123!',
            'role' => 'admin',
        ]);

        $this->jamaahA = User::create([
            'name' => 'Ahmad Jamaah',
            'email' => 'ahmad@impact.local',
            'password' => 'Jamaah123!',
            'role' => 'jamaah',
        ]);

        $this->jamaahB = User::create([
            'name' => 'Budi Jamaah',
            'email' => 'budi@impact.local',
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

    public function test_input_normal_dan_petik_tunggal_aman_diproses(): void
    {
        $barang = Inventaris::create([
            'nama_barang' => "Karpet Al-Qur'an",
            'deskripsi' => "Untuk majelis ta'lim",
            'jumlah_total' => 10,
            'jumlah_tersedia' => 10,
            'kondisi' => 'Baik',
            'dapat_dipinjam' => true,
        ]);

        $this->getJson('/api/inventaris?search='.urlencode("Al-Qur'an"))
            ->assertOk()
            ->assertJsonPath('data.data.total', 1)
            ->assertJsonPath('data.data.data.0.id', $barang->id);
    }

    public function test_payload_sql_injection_pada_autentikasi_ditolak(): void
    {
        $payloads = [
            "' OR '1'='1",
            "admin'--",
            "admin@impact.local' OR '1'='1",
            "'; DROP TABLE users; --",
        ];

        foreach ($payloads as $payload) {
            $res = $this->postJson('/api/auth/login', [
                'email' => $payload,
                'password' => "' OR '1'='1",
            ]);

            $this->assertContains($res->status(), [401, 422]);
            $this->assertNull($res->json('data.token'));
        }

        $this->assertTrue(Schema::hasTable('users'));
        $this->assertSame(3, User::count());
    }

    public function test_union_boolean_dan_stacked_query_pada_search_tidak_memanipulasi_query(): void
    {
        Inventaris::create([
            'nama_barang' => 'Proyektor',
            'jumlah_total' => 2,
            'jumlah_tersedia' => 2,
            'kondisi' => 'Baik',
            'dapat_dipinjam' => true,
        ]);

        $infaq = Infaq::create([
            'user_id' => $this->jamaahA->id,
            'jumlah' => 50000,
            'metode_pembayaran' => 'qris',
            'kode_pembayaran' => 'INF-AMAN-001',
            'status' => 'berhasil',
            'tanggal_infaq' => now(),
        ]);

        $maliciousPayloads = [
            "' OR '1'='1",
            "' UNION SELECT id, email, password, null, null, null, null, null, null FROM users --",
            "'; DROP TABLE users; --",
            "'; DELETE FROM infaq; --",
            "%' OR 1=1 --",
        ];

        foreach ($maliciousPayloads as $payload) {
            // Pencarian inventaris publik tidak boleh mengembalikan baris akibat boolean true
            $this->getJson('/api/inventaris?search='.urlencode($payload))
                ->assertOk()
                ->assertJsonPath('data.data.total', 0);

            // Pencarian pengguna admin tidak boleh mengembalikan baris atau membocorkan password
            $userRes = $this->actingAs($this->admin)
                ->getJson('/api/admin/pengguna?search='.urlencode($payload))
                ->assertOk()
                ->assertJsonPath('data.pengguna.total', 0);
            $this->assertStringNotContainsString($this->admin->password, $userRes->getContent());

            // Pencarian infaq admin tidak boleh mengembalikan seluruh data
            $this->actingAs($this->admin)
                ->getJson('/api/admin/infaq?search='.urlencode($payload))
                ->assertOk()
                ->assertJsonPath('data.infaq.total', 0);
        }

        // Stacked query tidak menghapus tabel atau data
        $this->assertTrue(Schema::hasTable('users'));
        $this->assertTrue(Schema::hasTable('infaq'));
        $this->assertDatabaseHas('infaq', ['id' => $infaq->id]);
    }

    public function test_wildcard_like_dinetralkan_pada_parameter_pencarian(): void
    {
        Inventaris::create([
            'nama_barang' => 'Mimbar Kayu',
            'jumlah_total' => 1,
            'jumlah_tersedia' => 1,
            'kondisi' => 'Baik',
            'dapat_dipinjam' => false,
        ]);

        // Karakter '%' saja tidak boleh cocok dengan 'Mimbar Kayu'
        $this->getJson('/api/inventaris?search='.urlencode('%'))
            ->assertOk()
            ->assertJsonPath('data.data.total', 0);

        $this->getJson('/api/inventaris?search='.urlencode('____'))
            ->assertOk()
            ->assertJsonPath('data.data.total', 0);
    }

    public function test_parameter_tanggal_dan_filter_menolak_payload_sqli_dan_pagination_dibatasi(): void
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
                    'date' => ['readable' => '09 Dec 2026'],
                ],
            ], 200),
        ]);

        // Tanggal tidak valid / payload SQLi harus ditolak 422 (bukan 500)
        $this->getJson('/api/jadwal-salat?tanggal='.urlencode("' OR '1'='1"))
            ->assertStatus(422);

        $this->actingAs($this->admin)
            ->getJson('/api/admin/jadwal-petugas?tanggal='.urlencode("2026-12-09' OR '1'='1"))
            ->assertStatus(422);

        $this->actingAs($this->admin)
            ->getJson('/api/admin/keuangan?dari_tanggal='.urlencode("'; DROP TABLE users;--"))
            ->assertStatus(422);

        $this->actingAs($this->admin)
            ->getJson('/api/admin/keuangan?jenis='.urlencode("pemasukan' OR '1'='1"))
            ->assertStatus(422);

        // per_page ekstrem dibatasi maksimal 100
        $this->getJson('/api/inventaris?per_page=9999999')
            ->assertOk()
            ->assertJsonPath('data.data.per_page', 100);
    }

    public function test_filter_pagination_dan_ownership_tetap_berjalan_normal(): void
    {
        $kat = KategoriKeuangan::create(['nama_kategori' => 'Infaq Jumat', 'jenis' => 'pemasukan']);
        TransaksiKeuangan::create([
            'kategori_id' => $kat->id,
            'created_by' => $this->admin->id,
            'jumlah' => 100000,
            'tanggal' => '2026-12-09',
            'keterangan' => 'Infaq rutin pekanan',
        ]);

        $this->actingAs($this->admin)
            ->getJson('/api/admin/keuangan?jenis=pemasukan&dari_tanggal=2026-12-01&sampai_tanggal=2026-12-31&search=pekanan&per_page=10')
            ->assertOk()
            ->assertJsonPath('data.transaksi.total', 1)
            ->assertJsonPath('data.transaksi.per_page', 10);

        $infaqB = Infaq::create([
            'user_id' => $this->jamaahB->id,
            'jumlah' => 75000,
            'metode_pembayaran' => 'qris',
            'kode_pembayaran' => 'INF-MILIK-B-SQLI',
            'status' => 'pending',
            'tanggal_infaq' => now(),
        ]);

        // Manipulasi ID + parameter SQLi oleh Jamaah A tetap ditolak 403/404 oleh ownership authorization
        $this->actingAs($this->jamaahA)
            ->getJson("/api/infaq/riwayat/{$infaqB->id}?user_id={$this->jamaahB->id}")
            ->assertForbidden();
    }
}
