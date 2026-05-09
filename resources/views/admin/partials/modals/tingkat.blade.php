<div id="modalTingkat" class="modal-overlay fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="modal-box bg-white rounded-[2rem] shadow-2xl w-full max-w-md">
        <div class="flex items-center justify-between p-8 pb-0">
            <div>
                <h3 id="tingkatModalTitle" class="text-xl font-black text-slate-800">Tambah Tingkat</h3>
                <p class="text-xs text-slate-400 font-medium mt-1">Tambah tingkat prestasi baru.</p>
            </div>
            <button onclick="closeModal('modalTingkat')" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 transition-all">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-8 space-y-4">
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Nama Tingkat</label>
                <input type="text" id="tingkatNama" class="form-input" placeholder="Contoh: Internasional">
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Ikon</label>
                <select id="tingkatIcon" class="form-input">
                    <option value="fas fa-map-marker-alt">📍 Kabupaten/Kota</option>
                    <option value="fas fa-globe-asia">🌏 Provinsi</option>
                    <option value="fas fa-flag">🏳 Nasional</option>
                    <option value="fas fa-globe">🌍 Internasional</option>
                    <option value="fas fa-building">🏢 Lokal/Kampus</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Poin Bobot</label>
                <input type="number" id="tingkatPoin" class="form-input" placeholder="Contoh: 100" min="0">
            </div>
        </div>
        <div class="px-8 pb-8 flex gap-3">
            <button onclick="closeModal('modalTingkat')" class="flex-1 py-3 border border-slate-200 rounded-2xl text-sm font-bold text-slate-600 hover:bg-slate-50 transition-all">Batal</button>
            <button onclick="saveTingkat()" class="flex-1 py-3 bg-primary text-white rounded-2xl text-sm font-black hover:bg-blue-900 transition-all shadow-lg shadow-blue-100">Simpan</button>
        </div>
    </div>
</div>