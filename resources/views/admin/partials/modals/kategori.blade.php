<div id="modalKategori" class="modal-overlay fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="modal-box bg-white rounded-[2rem] shadow-2xl w-full max-w-md">
        <div class="flex items-center justify-between p-8 pb-0">
            <div>
                <h3 id="kategoriModalTitle" class="text-xl font-black text-slate-800">Tambah Kategori</h3>
                <p class="text-xs text-slate-400 font-medium mt-1">Tambah kategori prestasi baru.</p>
            </div>
            <button onclick="closeModal('modalKategori')" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 transition-all">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-8 space-y-4">
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Nama Kategori</label>
                <input type="text" id="kategoriNama" class="form-input" placeholder="Contoh: Akademik">
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Ikon</label>
                <select id="kategoriIcon" class="form-input">
                    <option value="fas fa-graduation-cap">🎓 Akademik</option>
                    <option value="fas fa-trophy">🏆 Olahraga</option>
                    <option value="fas fa-flask">🔬 Sains</option>
                    <option value="fas fa-palette">🎨 Seni</option>
                    <option value="fas fa-hands-helping">🤝 Sosial</option>
                    <option value="fas fa-briefcase">💼 Wirausaha</option>
                </select>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Warna Tema</label>
                <div class="flex gap-3 mt-1" id="colorPicker">
                    <button onclick="selectColor(this,'blue')" class="w-8 h-8 rounded-full bg-blue-500 ring-2 ring-offset-2 ring-transparent hover:ring-blue-400 transition-all" data-color="blue"></button>
                    <button onclick="selectColor(this,'emerald')" class="w-8 h-8 rounded-full bg-emerald-500 ring-2 ring-offset-2 ring-transparent hover:ring-emerald-400 transition-all" data-color="emerald"></button>
                    <button onclick="selectColor(this,'amber')" class="w-8 h-8 rounded-full bg-amber-500 ring-2 ring-offset-2 ring-transparent hover:ring-amber-400 transition-all" data-color="amber"></button>
                    <button onclick="selectColor(this,'purple')" class="w-8 h-8 rounded-full bg-purple-500 ring-2 ring-offset-2 ring-transparent hover:ring-purple-400 transition-all" data-color="purple"></button>
                    <button onclick="selectColor(this,'rose')" class="w-8 h-8 rounded-full bg-rose-500 ring-2 ring-offset-2 ring-transparent hover:ring-rose-400 transition-all" data-color="rose"></button>
                    <button onclick="selectColor(this,'orange')" class="w-8 h-8 rounded-full bg-orange-500 ring-2 ring-offset-2 ring-transparent hover:ring-orange-400 transition-all" data-color="orange"></button>
                </div>
                <input type="hidden" id="kategoriColor" value="blue">
            </div>
        </div>
        <div class="px-8 pb-8 flex gap-3">
            <button onclick="closeModal('modalKategori')" class="flex-1 py-3 border border-slate-200 rounded-2xl text-sm font-bold text-slate-600 hover:bg-slate-50 transition-all">Batal</button>
            <button onclick="saveKategori()" class="flex-1 py-3 bg-emerald-500 text-white rounded-2xl text-sm font-black hover:bg-emerald-600 transition-all shadow-lg shadow-emerald-100">Simpan</button>
        </div>
    </div>
</div>