<?php

namespace Tests\Feature;

use App\Models\DetailPeminjaman;
use App\Models\Infaq;
use App\Models\Inventaris;
use App\Models\KategoriKeuangan;
use App\Models\Kegiatan;
use App\Models\LogAktivitas;
use App\Models\Peminjaman;
use App\Models\PengaturanMasjid;
use App\Models\Pengumuman;
use App\Models\Petugas;
use App\Models\PublikasiLaporanKeuangan;
use App\Models\TransaksiKeuangan;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ImpactDatabaseRelationsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed();
    }

    public function test_user_and_all_relations(): void
    {
        $admin = User::where('role', 'admin')->first();
        $this->assertNotNull($admin);
        $this->assertTrue(Hash::check('Admin123!', $admin->password));

        $jamaah = User::where('role', 'jamaah')->first();
        $this->assertNotNull($jamaah);

        // Test Pengaturan Masjid
        $pengaturan = PengaturanMasjid::first();
        $this->assertNotNull($pengaturan);
        $this->assertEquals('Masjid Jami Al-Muhajirin IMPACT', $pengaturan->nama_masjid);

        // Test Petugas & Jadwal
        $petugas = Petugas::first();
        $this->assertNotNull($petugas);
        $this->assertGreaterThanOrEqual(1, $petugas->jadwalPetugas()->count());
        $jadwal = $petugas->jadwalPetugas->first();
        $this->assertEquals($petugas->id, $jadwal->petugas->id);

        // Test Kategori & Kegiatan & Transaksi
        $kategori = KategoriKeuangan::where('jenis', 'pemasukan')->first();
        $this->assertNotNull($kategori);

        $kegiatan = Kegiatan::create([
            'user_id' => $admin->id,
            'nama_kegiatan' => 'Kajian Rutin Ahad Pagi',
            'deskripsi' => 'Kajian tafsir fiqih muamalah',
            'tanggal_mulai' => now(),
            'tanggal_selesai' => now()->addHours(2),
            'lokasi' => 'Ruang Utama Masjid',
            'status' => 'publikasi',
        ]);
        $this->assertEquals($admin->id, $kegiatan->user->id);

        $transaksi = TransaksiKeuangan::create([
            'kategori_id' => $kategori->id,
            'created_by' => $admin->id,
            'kegiatan_id' => $kegiatan->id,
            'jumlah' => 250000.00,
            'tanggal' => now()->toDateString(),
            'keterangan' => 'Infaq kajian ahad',
        ]);
        $this->assertEquals($kategori->id, $transaksi->kategori->id);
        $this->assertEquals($admin->id, $transaksi->creator->id);
        $this->assertEquals($kegiatan->id, $transaksi->kegiatan->id);

        // Test Infaq
        $infaq = Infaq::create([
            'user_id' => $jamaah->id,
            'transaksi_id' => $transaksi->id,
            'jumlah' => 250000.00,
            'metode_pembayaran' => 'QRIS',
            'kode_pembayaran' => 'QRIS-'.uniqid(),
            'status' => 'berhasil',
            'tanggal_infaq' => now(),
        ]);
        $this->assertEquals($jamaah->id, $infaq->user->id);
        $this->assertEquals($transaksi->id, $infaq->transaksiKeuangan->id);
        $this->assertEquals($infaq->id, $transaksi->infaq->id);

        // Test Publikasi Laporan Keuangan
        $laporan = PublikasiLaporanKeuangan::create([
            'user_id' => $admin->id,
            'periode_mulai' => now()->startOfMonth()->toDateString(),
            'periode_selesai' => now()->endOfMonth()->toDateString(),
            'total_pemasukan' => 15000000.00,
            'total_pengeluaran' => 8000000.00,
            'saldo_akhir' => 7000000.00,
            'status' => 'publikasi',
            'tanggal_publikasi' => now(),
        ]);
        $this->assertEquals($admin->id, $laporan->user->id);

        // Test Pengumuman
        $pengumuman = Pengumuman::create([
            'user_id' => $admin->id,
            'judul' => 'Jadwal Safari Ramadhan',
            'isi' => 'Rangkaian kegiatan safari ramadhan tahun ini',
            'status' => 'publikasi',
            'tanggal_publikasi' => now(),
        ]);
        $this->assertEquals($admin->id, $pengumuman->user->id);

        // Test Inventaris, Peminjaman, Detail Peminjaman
        $barang = Inventaris::where('dapat_dipinjam', true)->first();
        $this->assertNotNull($barang);

        $peminjaman = Peminjaman::create([
            'user_id' => $jamaah->id,
            'admin_id' => $admin->id,
            'diserahkan_oleh' => $admin->id,
            'tanggal_pengajuan' => now(),
            'tanggal_pinjam' => now()->toDateString(),
            'tanggal_rencana_kembali' => now()->addDays(2)->toDateString(),
            'status' => 'dipinjam',
            'keterangan' => 'Peminjaman sound system acara keluarga',
        ]);
        $this->assertEquals($jamaah->id, $peminjaman->peminjam->id);
        $this->assertEquals($admin->id, $peminjaman->admin->id);
        $this->assertEquals($admin->id, $peminjaman->petugasPenyerahan->id);

        $detail = DetailPeminjaman::create([
            'peminjaman_id' => $peminjaman->id,
            'inventaris_id' => $barang->id,
            'jumlah' => 1,
        ]);
        $this->assertEquals($peminjaman->id, $detail->peminjaman->id);
        $this->assertEquals($barang->id, $detail->inventaris->id);

        // Test Log Aktivitas
        $log = LogAktivitas::create([
            'user_id' => $admin->id,
            'aktivitas' => 'Test Relasi Sukses',
            'tabel_terkait' => 'peminjaman',
            'data_id' => $peminjaman->id,
            'waktu_aktivitas' => now(),
            'keterangan' => 'Automated test suite assertion',
        ]);
        $this->assertEquals($admin->id, $log->user->id);
    }
}
