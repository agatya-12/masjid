<!-- ==================== MODAL: CATAT / UBAH TRANSAKSI ==================== -->
<div id="modal-transaksi" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 id="modal-trx-title" class="text-lg font-extrabold text-[#0f0f3d]">Catat Transaksi</h3>
            <button onclick="closeModal('modal-transaksi')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <form id="form-transaksi" class="space-y-3 text-sm">
            <input type="hidden" id="trx-id">
            <div>
                <label class="block font-semibold mb-1">Kategori</label>
                <select id="trx-kategori" required class="w-full px-3 py-2.5 rounded-xl border border-[#c9ccef]"></select>
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Nominal (Rp)</label>
                    <input type="number" id="trx-jumlah" min="1" required class="w-full px-3 py-2.5 rounded-xl border border-[#c9ccef]">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Tanggal</label>
                    <input type="date" id="trx-tanggal" required class="w-full px-3 py-2.5 rounded-xl border border-[#c9ccef]">
                </div>
            </div>
            <div>
                <label class="block font-semibold mb-1">Kegiatan Terkait (Opsional)</label>
                <select id="trx-kegiatan" class="w-full px-3 py-2.5 rounded-xl border border-[#c9ccef]">
                    <option value="">— Tidak ada —</option>
                </select>
            </div>
            <div>
                <label class="block font-semibold mb-1">Keterangan</label>
                <input type="text" id="trx-keterangan" placeholder="Catatan transaksi..." class="w-full px-3 py-2.5 rounded-xl border border-[#c9ccef]">
            </div>
            <div>
                <label class="block font-semibold mb-1">Bukti Transaksi (Opsional: JPG/PNG/PDF)</label>
                <input type="file" id="trx-bukti" accept=".jpg,.jpeg,.png,.pdf" class="w-full text-xs">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-transaksi')" class="px-4 py-2 rounded-xl bg-gray-100 font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold">Simpan Transaksi</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL: KELOLA KATEGORI ==================== -->
<div id="modal-kategori" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-[#0f0f3d]">Kelola Kategori Keuangan</h3>
            <button onclick="closeModal('modal-kategori')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <form id="form-kategori" class="grid grid-cols-1 sm:grid-cols-3 gap-2 text-sm">
            <input type="text" id="kat-nama" placeholder="Nama kategori" required class="sm:col-span-2 px-3 py-2 rounded-xl border border-[#c9ccef]">
            <select id="kat-jenis" class="px-3 py-2 rounded-xl border border-[#c9ccef]">
                <option value="pemasukan">Pemasukan</option>
                <option value="pengeluaran">Pengeluaran</option>
            </select>
            <button type="submit" class="sm:col-span-3 py-2 rounded-xl bg-[#fec227] text-white font-bold">+ Tambah Kategori</button>
        </form>
        <div id="list-kategori-modal" class="max-h-60 overflow-y-auto divide-y divide-gray-100 text-sm"></div>
    </div>
</div>

<!-- ==================== MODAL: TERBITKAN LAPORAN KEUANGAN ==================== -->
<div id="modal-laporan" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-[#0f0f3d]">Terbitkan Laporan Keuangan</h3>
            <button onclick="closeModal('modal-laporan')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <form id="form-laporan" class="space-y-3 text-sm">
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Periode Mulai</label>
                    <input type="date" id="lap-mulai" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Periode Selesai</label>
                    <input type="date" id="lap-selesai" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
            </div>
            <div>
                <label class="block font-semibold mb-1">Status Publikasi</label>
                <select id="lap-status" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                    <option value="publikasi">Publikasi (Tampil ke Jamaah)</option>
                    <option value="draft">Simpan sebagai Draft</option>
                </select>
            </div>
            <div id="lap-preview-box" class="hidden p-3.5 rounded-2xl bg-[#f6f7fa] text-xs space-y-1"></div>
            <div class="flex justify-between gap-2 pt-2">
                <button type="button" onclick="previewLaporan()" class="px-4 py-2 rounded-xl bg-gray-100 font-bold text-[#0f0f3d]">Preview</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#4e4b9f] text-white font-bold">Simpan Snapshot</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL: DETAIL INFAQ ==================== -->
<div id="modal-infaq-detail" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-[#0f0f3d]">Detail Transaksi Infaq</h3>
            <button onclick="closeModal('modal-infaq-detail')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <div id="infaq-detail-body" class="space-y-2.5 text-sm"></div>
        <div class="flex justify-end pt-2">
            <button onclick="closeModal('modal-infaq-detail')" class="px-4 py-2 rounded-xl bg-gray-100 font-bold text-xs">Tutup</button>
        </div>
    </div>
</div>

<!-- ==================== MODAL: TAMBAH / UBAH KEGIATAN ==================== -->
<div id="modal-kegiatan" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl max-h-[92vh] overflow-y-auto">
        <div class="flex items-center justify-between">
            <h3 id="modal-keg-title" class="text-lg font-extrabold text-[#0f0f3d]">Tambah Kegiatan</h3>
            <button onclick="closeModal('modal-kegiatan')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <form id="form-kegiatan" class="space-y-3 text-sm">
            <input type="hidden" id="keg-id">
            <div>
                <label class="block font-semibold mb-1">Nama Kegiatan</label>
                <input type="text" id="keg-nama" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Waktu Mulai</label>
                    <input type="datetime-local" id="keg-mulai" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Waktu Selesai</label>
                    <input type="datetime-local" id="keg-selesai" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Lokasi</label>
                    <input type="text" id="keg-lokasi" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Status</label>
                    <select id="keg-status" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                        <option value="publikasi">Publikasi</option>
                        <option value="draft">Draft</option>
                        <option value="selesai">Selesai</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block font-semibold mb-1">Tautan Pendaftaran Eksternal (Opsional)</label>
                <input type="url" id="keg-tautan" placeholder="https://..." class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
            </div>
            <div>
                <label class="block font-semibold mb-1">Deskripsi</label>
                <textarea id="keg-deskripsi" rows="3" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]"></textarea>
            </div>
            <div>
                <label class="block font-semibold mb-1">Gambar Kegiatan (Opsional)</label>
                <input type="file" id="keg-gambar" accept="image/*" class="w-full text-xs">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-kegiatan')" class="px-4 py-2 rounded-xl bg-gray-100 font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold">Simpan Kegiatan</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL: TAMBAH / UBAH INVENTARIS ==================== -->
<div id="modal-inventaris" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 id="modal-inv-title" class="text-lg font-extrabold text-[#0f0f3d]">Tambah Barang Inventaris</h3>
            <button onclick="closeModal('modal-inventaris')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <form id="form-inventaris" class="space-y-3 text-sm">
            <input type="hidden" id="inv-id">
            <div>
                <label class="block font-semibold mb-1">Nama Barang</label>
                <input type="text" id="inv-nama" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Jumlah Total</label>
                    <input type="number" id="inv-total" min="0" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Jumlah Tersedia</label>
                    <input type="number" id="inv-tersedia" min="0" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
            </div>
            <div>
                <label class="block font-semibold mb-1">Kondisi</label>
                <input type="text" id="inv-kondisi" value="Baik" placeholder="Baik / Sangat Baik / Perlu perbaikan" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
            </div>
            <div>
                <label class="block font-semibold mb-1">Deskripsi</label>
                <textarea id="inv-deskripsi" rows="2" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]"></textarea>
            </div>
            <label class="flex items-center gap-2 font-semibold">
                <input type="checkbox" id="inv-pinjam" checked> Dapat dipinjam oleh jamaah
            </label>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-inventaris')" class="px-4 py-2 rounded-xl bg-gray-100 font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold">Simpan Barang</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL: PENGEMBALIAN PEMINJAMAN (AD 12) ==================== -->
<div id="modal-pengembalian" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-[#0f0f3d]">Catat Pengembalian Barang</h3>
            <button onclick="closeModal('modal-pengembalian')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <p class="text-xs text-[#6e7382]">Pengembalian diproses keseluruhan. Catat jumlah layak kembali & kondisi tiap barang.</p>
        <form id="form-pengembalian" class="space-y-3 text-sm">
            <input type="hidden" id="kembali-pinjam-id">
            <div id="kembali-items-container" class="space-y-3 max-h-72 overflow-y-auto"></div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-pengembalian')" class="px-4 py-2 rounded-xl bg-gray-100 font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#16a34a] text-white font-bold">Konfirmasi Dikembalikan</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL: KELOLA PETUGAS & LOKASI MASJID ==================== -->
<div id="modal-petugas" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-2xl w-full p-6 space-y-5 shadow-xl max-h-[92vh] overflow-y-auto">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-[#0f0f3d]">Kelola Petugas & Lokasi Masjid</h3>
            <button onclick="closeModal('modal-petugas')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5 text-sm">
            <!-- Tambah Petugas -->
            <div class="space-y-3">
                <h4 class="font-bold text-[#0f0f3d]">Master Data Petugas</h4>
                <form id="form-petugas" class="space-y-2">
                    <input type="text" id="pet-nama" placeholder="Nama Petugas" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                    <input type="text" id="pet-telp" placeholder="No. Telepon" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                    <input type="text" id="pet-ket" placeholder="Keterangan (Imam/Muazin/Khatib)" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                    <button type="submit" class="w-full py-2 rounded-xl bg-[#fec227] text-white font-bold">+ Tambah Petugas</button>
                </form>
                <div id="list-petugas-modal" class="max-h-44 overflow-y-auto divide-y divide-gray-100 text-xs"></div>
            </div>

            <!-- Pengaturan Lokasi Masjid (Aladhan API) -->
            <div class="space-y-3">
                <h4 class="font-bold text-[#0f0f3d]">Lokasi Masjid (Aladhan API)</h4>
                <form id="form-lokasi" class="space-y-2">
                    <input type="text" id="lok-nama" placeholder="Nama Masjid" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                    <input type="text" id="lok-alamat" placeholder="Alamat" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                    <div class="grid grid-cols-2 gap-2">
                        <input type="text" id="lok-lat" placeholder="Latitude" required class="px-3 py-2 rounded-xl border border-[#c9ccef]">
                        <input type="text" id="lok-lng" placeholder="Longitude" required class="px-3 py-2 rounded-xl border border-[#c9ccef]">
                    </div>
                    <input type="text" id="lok-tz" value="Asia/Jakarta" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                    <button type="submit" class="w-full py-2 rounded-xl bg-[#4e4b9f] text-white font-bold">Simpan & Sinkron API</button>
                </form>
            </div>
        </div>
    </div>
</div>

<!-- ==================== MODAL: TAMBAH / UBAH JADWAL PETUGAS ==================== -->
<div id="modal-jadwal" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 class="text-lg font-extrabold text-[#0f0f3d]">Tambah Jadwal Petugas</h3>
            <button onclick="closeModal('modal-jadwal')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <form id="form-jadwal-petugas" class="space-y-3 text-sm">
            <div>
                <label class="block font-semibold mb-1">Petugas</label>
                <select id="jp-petugas" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]"></select>
            </div>
            <div>
                <label class="block font-semibold mb-1">Tanggal</label>
                <input type="date" id="jp-tanggal" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
            </div>
            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Waktu Salat</label>
                    <select id="jp-waktu" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                        <option value="subuh">Subuh</option><option value="zuhur">Zuhur</option><option value="asar">Asar</option><option value="maghrib">Maghrib</option><option value="isya">Isya</option>
                    </select>
                </div>
                <div>
                    <label class="block font-semibold mb-1">Jenis Tugas</label>
                    <select id="jp-tugas" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                        <option value="imam">Imam</option><option value="muazin">Muazin</option><option value="khatib">Khatib</option>
                    </select>
                </div>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-jadwal')" class="px-4 py-2 rounded-xl bg-gray-100 font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#fec227] text-white font-bold">Simpan Jadwal</button>
            </div>
        </form>
    </div>
</div>

<!-- ==================== MODAL: TAMBAH / UBAH PENGGUNA ==================== -->
<div id="modal-pengguna" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl">
        <div class="flex items-center justify-between">
            <h3 id="modal-usr-title" class="text-lg font-extrabold text-[#0f0f3d]">Tambah Pengguna</h3>
            <button onclick="closeModal('modal-pengguna')" class="text-gray-400 hover:text-gray-600 text-xl font-bold">&times;</button>
        </div>
        <form id="form-pengguna" class="space-y-3 text-sm">
            <input type="hidden" id="usr-id">
            <div>
                <label class="block font-semibold mb-1">Nama Lengkap</label>
                <input type="text" id="usr-name" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Email</label>
                    <input type="email" id="usr-email" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
                <div>
                    <label class="block font-semibold mb-1">Role</label>
                    <select id="usr-role" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                        <option value="jamaah">Jamaah</option>
                        <option value="admin">Admin / Pengurus</option>
                    </select>
                </div>
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Password <span id="usr-pass-hint" class="text-xs font-normal text-[#6e7382]">(min 8)</span></label>
                    <input type="password" id="usr-pass" minlength="8" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
                <div>
                    <label class="block font-semibold mb-1">No. Telepon</label>
                    <input type="text" id="usr-telp" placeholder="08..." class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
            </div>
            <div>
                <label class="block font-semibold mb-1">Alamat</label>
                <textarea id="usr-alamat" rows="2" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]"></textarea>
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-pengguna')" class="px-4 py-2 rounded-xl bg-gray-100 font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-white font-bold">Simpan Pengguna</button>
            </div>
        </form>
    </div>
</div>

<!-- MODAL PROFIL ADMIN -->
<div id="modal-admin-profile" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 space-y-4 shadow-xl max-h-[90vh] overflow-y-auto">
        <div class="flex justify-between items-center">
            <div>
                <h3 class="text-lg font-extrabold text-[#0f0f3d]">Profil Pengurus</h3>
                <p class="text-xs text-[#6e7382]">Perbarui informasi akun dan kata sandi Anda.</p>
            </div>
            <button type="button" onclick="closeModal('modal-admin-profile')" aria-label="Tutup modal profil" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
        </div>
        <form id="form-admin-profile" class="space-y-3 text-sm">
            <div>
                <label class="block font-semibold mb-1">Nama Lengkap</label>
                <input type="text" id="prof-adm-name" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
            </div>
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                <div>
                    <label class="block font-semibold mb-1">Email</label>
                    <input type="email" id="prof-adm-email" required class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
                <div>
                    <label class="block font-semibold mb-1">No. Telepon</label>
                    <input type="text" id="prof-adm-telp" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
                </div>
            </div>
            <div>
                <label class="block font-semibold mb-1">Alamat</label>
                <textarea id="prof-adm-alamat" rows="2" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]"></textarea>
            </div>
            <div>
                <label class="block font-semibold mb-1">Password Baru <span class="text-xs font-normal text-[#6e7382]">(opsional, min 8 karakter)</span></label>
                <input type="password" id="prof-adm-pass" minlength="8" placeholder="Kosongkan jika tidak ingin ubah" class="w-full px-3 py-2 rounded-xl border border-[#c9ccef]">
            </div>
            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="closeModal('modal-admin-profile')" class="px-4 py-2 rounded-xl bg-gray-100 font-semibold">Batal</button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-[#fec227] hover:bg-[#e6a600] text-[#0f0f3d] font-bold">Simpan Profil</button>
            </div>
        </form>
        <div id="admin-passkey-manager" class="pt-4 border-t border-gray-100"></div>
    </div>
</div>

<!-- MODAL PENDAFTAR KEGIATAN -->
<div id="modal-kegiatan-pendaftar" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-2xl w-full p-6 space-y-4 shadow-xl max-h-[85vh] flex flex-col">
        <div class="flex justify-between items-center shrink-0">
            <div>
                <h3 id="modal-keg-pendaftar-title" class="text-lg font-extrabold text-[#0f0f3d]">Peserta Kegiatan</h3>
                <p class="text-xs text-[#6e7382]">Daftar jamaah yang telah mendaftar pada kegiatan ini.</p>
            </div>
            <button type="button" onclick="closeModal('modal-kegiatan-pendaftar')" aria-label="Tutup daftar peserta" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
        </div>
        <div id="kegiatan-pendaftar-list" class="overflow-y-auto divide-y divide-slate-100 text-xs flex-1 pr-1">
            <div class="py-8 text-center text-[#6e7382]">Memuat daftar peserta...</div>
        </div>
    </div>
</div>

<!-- MODAL LOG AKTIVITAS -->
<div id="modal-log-aktivitas" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-2xl w-full p-6 space-y-4 shadow-xl max-h-[85vh] flex flex-col">
        <div class="flex justify-between items-center shrink-0">
            <div>
                <h3 class="text-lg font-extrabold text-[#0f0f3d]">Log Aktivitas Pengurus</h3>
                <p class="text-xs text-[#6e7382]">Catatan perubahan data dan aktivitas sistem terbaru.</p>
            </div>
            <button type="button" onclick="closeModal('modal-log-aktivitas')" aria-label="Tutup log aktivitas" class="text-gray-400 hover:text-gray-700 text-xl font-bold">&times;</button>
        </div>
        <div id="log-aktivitas-list" class="overflow-y-auto divide-y divide-slate-100 text-xs flex-1 pr-1">
            <div class="py-8 text-center text-[#6e7382]">Memuat riwayat aktivitas...</div>
        </div>
    </div>
</div>
