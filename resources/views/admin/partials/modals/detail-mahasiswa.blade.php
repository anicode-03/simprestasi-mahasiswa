<div id="modalDetailMhs" class="modal-overlay fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="modal-box bg-white rounded-[2rem] shadow-2xl w-full max-w-lg">
        <div class="flex items-center justify-between p-8 pb-0">
            <h3 class="text-xl font-black text-slate-800">Detail Mahasiswa</h3>
            <button onclick="closeModal('modalDetailMhs')" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 transition-all">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-8">
            <div class="flex items-center gap-6 mb-8">
                <div id="detailAvatar" class="w-20 h-20 rounded-2xl bg-primary flex items-center justify-center text-white text-3xl font-black overflow-hidden"></div>
                <div>
                    <h4 id="detailNama" class="text-xl font-black text-slate-800"></h4>
                    <p id="detailNIM" class="text-primary font-bold text-sm mt-1"></p>
                </div>
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div class="p-4 bg-slate-50 rounded-2xl"><p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Jurusan</p><p id="detailJurusan" class="text-xs font-extrabold text-slate-700 mt-1"></p></div>
                <div class="p-4 bg-slate-50 rounded-2xl"><p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Angkatan</p><p id="detailAngkatan" class="text-xs font-extrabold text-slate-700 mt-1"></p></div>
                <div class="p-4 bg-slate-50 rounded-2xl"><p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Status</p><p id="detailStatus" class="text-xs font-extrabold text-slate-700 mt-1"></p></div>
                <div class="p-4 bg-slate-50 rounded-2xl"><p class="text-[9px] font-black text-slate-400 uppercase tracking-widest">Total Prestasi</p><p id="detailPrestasi" class="text-xs font-extrabold text-slate-700 mt-1"></p></div>
            </div>
        </div>
        <div class="px-8 pb-8">
            <button onclick="closeModal('modalDetailMhs')" class="w-full py-3 bg-primary text-white rounded-2xl text-sm font-black hover:bg-blue-900 transition-all">Tutup</button>
        </div>
    </div>
</div>