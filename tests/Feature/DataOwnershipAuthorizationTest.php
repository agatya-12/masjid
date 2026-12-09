<?php

namespace Tests\Feature;

use App\Models\DetailPeminjaman;
use App\Models\Infaq;
use App\Models\Inventaris;
use App\Models\KategoriKeuangan;
use App\Models\Peminjaman;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DataOwnershipAuthorizationTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;

    private User $jamaahA;

    private User $jamaahB;

    private Inventaris $inventaris;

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
            'name' => 'Jamaah A',
            'email' => 'jamaah.a@impact.local',
            'password' => 'Password123!',
            'role' => 'jamaah',
            'alamat' => 'Jl. Mawar No. 1',
            'no_telepon' => '081111111111',
        ]);

        $this->jamaahB = User::create([
            'name' => 'Jamaah B',
            'email' => 'jamaah.b@impact.local',
            'password' => 'Password123!',
            'role' => 'jamaah',
            'alamat' => 'Jl. Melati No. 2',
            'no_telepon' => '082222222222',
        ]);

        $this->inventaris = Inventaris::create([
            'nama_barang' => 'Sound System Portable',
            'jumlah_total' => 5,
            'jumlah_tersedia' => 5,
            'kondisi' => 'Baik',
            'dapat_dipinjam' => true,
        ]);
    }

    public function test_jamaah_a_dapat_melihat_dan_mengubah_data_miliknya_sendiri(): void
    {
        // 1. Profil sendiri
        $this->actingAs($this->jamaahA)
            ->getJson('/api/profile')
            ->assertOk()
            ->assertJsonPath('data.email', 'jamaah.a@impact.local');

        $this->actingAs($this->jamaahA)
            ->putJson('/api/profile', [
                'name' => 'Jamaah A Baru',
                'alamat' => 'Jl. Anggrek No. 10',
                'role' => 'admin', // Upaya privilege escalation harus diabaikan
            ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Jamaah A Baru')
            ->assertJsonPath('data.role', 'jamaah');

        // 2. Infaq sendiri (membuat, melihat riwayat, detail, dan konfirmasi)
        config([
            'services.payment_gateway.driver' => 'placeholder',
            'services.midtrans.server_key' => '',
        ]);

        $infaqRes = $this->actingAs($this->jamaahA)
            ->postJson('/api/infaq', [
                'jumlah' => 100000,
                'metode_pembayaran' => 'qris',
                'user_id' => $this->jamaahB->id, // Manipulasi user_id harus diabaikan
            ])
            ->assertCreated()
            ->assertJsonPath('data.infaq.user_id', $this->jamaahA->id);

        $infaqId = $infaqRes->json('data.infaq.id');

        $this->actingAs($this->jamaahA)
            ->getJson('/api/infaq/riwayat')
            ->assertOk()
            ->assertJsonCount(1, 'data.data');

        $this->actingAs($this->jamaahA)
            ->getJson("/api/infaq/riwayat/{$infaqId}")
            ->assertOk()
            ->assertJsonPath('data.id', $infaqId);

        $this->actingAs($this->jamaahA)
            ->postJson("/api/infaq/{$infaqId}/konfirmasi")
            ->assertOk()
            ->assertJsonPath('data.infaq.status', 'berhasil');

        // 3. Peminjaman sendiri (ajukan, lihat daftar, detail, ubah, hapus)
        $pinjamRes = $this->actingAs($this->jamaahA)
            ->postJson('/api/peminjaman', [
                'tanggal_pinjam' => now()->addDay()->toDateString(),
                'tanggal_rencana_kembali' => now()->addDays(2)->toDateString(),
                'keterangan' => 'Acara pengajian RT',
                'user_id' => $this->jamaahB->id, // Manipulasi user_id harus diabaikan
                'items' => [
                    ['inventaris_id' => $this->inventaris->id, 'jumlah' => 1],
                ],
            ])
            ->assertCreated()
            ->assertJsonPath('data.user_id', $this->jamaahA->id);

        $pinjamId = $pinjamRes->json('data.id');

        $this->actingAs($this->jamaahA)
            ->getJson('/api/peminjaman')
            ->assertOk()
            ->assertJsonCount(1, 'data.data');

        $this->actingAs($this->jamaahA)
            ->getJson("/api/peminjaman/{$pinjamId}")
            ->assertOk()
            ->assertJsonPath('data.id', $pinjamId);

        $this->actingAs($this->jamaahA)
            ->putJson("/api/peminjaman/{$pinjamId}", [
                'keterangan' => 'Acara pengajian RT diperbarui',
                'items' => [
                    ['inventaris_id' => $this->inventaris->id, 'jumlah' => 2],
                ],
            ])
            ->assertOk()
            ->assertJsonPath('data.keterangan', 'Acara pengajian RT diperbarui')
            ->assertJsonPath('data.detail_peminjaman.0.jumlah', 2);

        $this->actingAs($this->jamaahA)
            ->deleteJson("/api/peminjaman/{$pinjamId}")
            ->assertOk();

        $this->assertDatabaseMissing('peminjaman', ['id' => $pinjamId]);
    }

    public function test_jamaah_a_tidak_dapat_melihat_data_milik_jamaah_b(): void
    {
        $infaqB = Infaq::create([
            'user_id' => $this->jamaahB->id,
            'jumlah' => 250000,
            'metode_pembayaran' => 'qris',
            'kode_pembayaran' => 'INF-RAHASIA-B',
            'status' => 'pending',
            'tanggal_infaq' => now(),
        ]);

        $peminjamanB = Peminjaman::create([
            'user_id' => $this->jamaahB->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_rencana_kembali' => now()->addDays(3)->toDateString(),
            'status' => 'menunggu',
            'keterangan' => 'Keperluan pribadi Jamaah B',
        ]);

        DetailPeminjaman::create([
            'peminjaman_id' => $peminjamanB->id,
            'inventaris_id' => $this->inventaris->id,
            'jumlah' => 1,
        ]);

        // List infaq Jamaah A harus kosong (tidak bocor data Jamaah B)
        $this->actingAs($this->jamaahA)
            ->getJson('/api/infaq/riwayat')
            ->assertOk()
            ->assertJsonCount(0, 'data.data');

        // Detail infaq Jamaah B via ganti ID di URL harus ditolak 403 tanpa bocor data
        $resInfaq = $this->actingAs($this->jamaahA)
            ->getJson("/api/infaq/riwayat/{$infaqB->id}")
            ->assertForbidden()
            ->assertJsonPath('success', false);
        $this->assertStringNotContainsString('INF-RAHASIA-B', $resInfaq->getContent());

        // List peminjaman Jamaah A harus kosong (tidak bocor data Jamaah B)
        $this->actingAs($this->jamaahA)
            ->getJson('/api/peminjaman')
            ->assertOk()
            ->assertJsonCount(0, 'data.data');

        // Detail peminjaman Jamaah B via ganti ID di URL harus ditolak 403 tanpa bocor data
        $resPinjam = $this->actingAs($this->jamaahA)
            ->getJson("/api/peminjaman/{$peminjamanB->id}")
            ->assertForbidden()
            ->assertJsonPath('success', false);
        $this->assertStringNotContainsString('Keperluan pribadi Jamaah B', $resPinjam->getContent());

        // Endpoint admin juga ditolak 403
        $this->actingAs($this->jamaahA)->getJson('/api/admin/infaq')->assertForbidden();
        $this->actingAs($this->jamaahA)->getJson('/api/admin/keuangan')->assertForbidden();
        $this->actingAs($this->jamaahA)->getJson('/api/admin/pengguna')->assertForbidden();
        $this->actingAs($this->jamaahA)->getJson("/api/admin/peminjaman/{$peminjamanB->id}")->assertForbidden();
    }

    public function test_jamaah_a_tidak_dapat_mengubah_atau_menghapus_data_jamaah_b(): void
    {
        $infaqB = Infaq::create([
            'user_id' => $this->jamaahB->id,
            'jumlah' => 150000,
            'metode_pembayaran' => 'qris',
            'kode_pembayaran' => 'INF-MILIK-B',
            'status' => 'pending',
            'tanggal_infaq' => now(),
        ]);

        $peminjamanB = Peminjaman::create([
            'user_id' => $this->jamaahB->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_rencana_kembali' => now()->addDays(2)->toDateString(),
            'status' => 'menunggu',
            'keterangan' => 'Data asli Jamaah B',
        ]);

        // Konfirmasi infaq milik Jamaah B -> 403 Forbidden
        $this->actingAs($this->jamaahA)
            ->postJson("/api/infaq/{$infaqB->id}/konfirmasi")
            ->assertForbidden();
        $this->assertEquals('pending', $infaqB->fresh()->status);

        // Ubah peminjaman milik Jamaah B (PUT & PATCH) -> 403 Forbidden
        $this->actingAs($this->jamaahA)
            ->putJson("/api/peminjaman/{$peminjamanB->id}", [
                'keterangan' => 'Diubah paksa oleh A',
            ])
            ->assertForbidden();

        $this->actingAs($this->jamaahA)
            ->patchJson("/api/peminjaman/{$peminjamanB->id}", [
                'keterangan' => 'Diubah paksa oleh A',
            ])
            ->assertForbidden();
        $this->assertEquals('Data asli Jamaah B', $peminjamanB->fresh()->keterangan);

        // Hapus peminjaman milik Jamaah B -> 403 Forbidden
        $this->actingAs($this->jamaahA)
            ->deleteJson("/api/peminjaman/{$peminjamanB->id}")
            ->assertForbidden();
        $this->assertDatabaseHas('peminjaman', ['id' => $peminjamanB->id]);

        // Ubah/hapus profil Jamaah B melalui endpoint pengguna admin -> 403 Forbidden
        $this->actingAs($this->jamaahA)
            ->putJson("/api/admin/pengguna/{$this->jamaahB->id}", [
                'name' => 'Diretas A',
            ])
            ->assertForbidden();
        $this->assertEquals('Jamaah B', $this->jamaahB->fresh()->name);

        $this->actingAs($this->jamaahA)
            ->deleteJson("/api/admin/pengguna/{$this->jamaahB->id}")
            ->assertForbidden();
        $this->assertDatabaseHas('users', ['id' => $this->jamaahB->id]);

        // Ubah transaksi keuangan -> 403 Forbidden
        $kategori = KategoriKeuangan::create(['nama_kategori' => 'Infaq Umum', 'jenis' => 'pemasukan']);
        $transaksi = TransaksiKeuangan::create([
            'kategori_id' => $kategori->id,
            'created_by' => $this->admin->id,
            'jumlah' => 50000,
            'tanggal' => now()->toDateString(),
            'keterangan' => 'Catatan resmi',
        ]);

        $this->actingAs($this->jamaahA)
            ->putJson("/api/admin/keuangan/{$transaksi->id}", [
                'jumlah' => 999999,
            ])
            ->assertForbidden();
        $this->assertEquals('50000.00', $transaksi->fresh()->jumlah);
    }

    public function test_admin_tetap_dapat_mengakses_dan_mengelola_data_sesuai_hak_akses(): void
    {
        $infaqB = Infaq::create([
            'user_id' => $this->jamaahB->id,
            'jumlah' => 200000,
            'metode_pembayaran' => 'transfer',
            'kode_pembayaran' => 'INF-ADMIN-VIEW',
            'status' => 'berhasil',
            'tanggal_infaq' => now(),
        ]);

        $peminjamanB = Peminjaman::create([
            'user_id' => $this->jamaahB->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pinjam' => now()->addDay()->toDateString(),
            'tanggal_rencana_kembali' => now()->addDays(2)->toDateString(),
            'status' => 'menunggu',
            'keterangan' => 'Pengajuan B',
        ]);

        DetailPeminjaman::create([
            'peminjaman_id' => $peminjamanB->id,
            'inventaris_id' => $this->inventaris->id,
            'jumlah' => 1,
        ]);

        // Admin dapat melihat semua infaq
        $this->actingAs($this->admin)
            ->getJson('/api/admin/infaq')
            ->assertOk()
            ->assertJsonPath('data.ringkasan.total_semua', 1);

        // Admin dapat melihat & menyetujui peminjaman Jamaah B
        $this->actingAs($this->admin)
            ->getJson("/api/admin/peminjaman/{$peminjamanB->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $peminjamanB->id);

        $this->actingAs($this->admin)
            ->postJson("/api/admin/peminjaman/{$peminjamanB->id}/setujui")
            ->assertOk()
            ->assertJsonPath('data.status', 'disetujui');

        // Admin dapat mengelola data pengguna
        $this->actingAs($this->admin)
            ->putJson("/api/admin/pengguna/{$this->jamaahB->id}", [
                'name' => 'Jamaah B Terverifikasi',
            ])
            ->assertOk()
            ->assertJsonPath('data.name', 'Jamaah B Terverifikasi');

        // Admin dapat melihat & mencatat transaksi keuangan
        $kategori = KategoriKeuangan::create(['nama_kategori' => 'Operasional', 'jenis' => 'pengeluaran']);
        $this->actingAs($this->admin)
            ->postJson('/api/admin/keuangan', [
                'kategori_id' => $kategori->id,
                'jumlah' => 100000,
                'tanggal' => now()->toDateString(),
                'keterangan' => 'Pembelian perlengkapan',
            ])
            ->assertCreated();

        $this->actingAs($this->admin)
            ->getJson('/api/admin/keuangan')
            ->assertOk();
    }
}
