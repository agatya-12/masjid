    <!-- Modal Detail Elegan (Kegiatan & Laporan Keuangan) -->
    <div id="portal-detail-modal" onclick="if(event.target===this) closePortalModal()" class="hidden fixed inset-0 bg-black/45 backdrop-blur-xs z-50 flex items-center justify-center p-4">
        <div class="modal-pop bg-white rounded-3xl max-w-lg w-full p-6 space-y-4 shadow-xl border border-gray-100">
            <div class="flex items-start justify-between gap-3">
                <div>
                    <span id="portal-modal-badge" class="inline-block px-3 py-1 rounded-full bg-rose-50 text-[#d82e46] text-[11px] font-bold mb-1.5">Detail</span>
                    <h3 id="portal-modal-title" class="text-lg font-extrabold text-masjid-navy">Judul</h3>
                </div>
                <button type="button" onclick="closePortalModal()" aria-label="Tutup modal" class="w-8 h-8 rounded-full bg-gray-100 hover:bg-gray-200 flex items-center justify-center text-gray-600 font-bold text-sm transition">✕</button>
            </div>
            <div id="portal-modal-body" class="text-sm text-masjid-muted space-y-2.5 leading-relaxed"></div>
            <div class="pt-2 flex justify-end">
                <button type="button" onclick="closePortalModal()" class="btn-press px-5 py-2 rounded-xl bg-masjid-navy text-white text-xs font-bold">Tutup</button>
            </div>
        </div>
    </div>
