<section id="kategoriTab" class="hidden space-y-6">
    <div>
        <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Kategori Prestasi</h2>
        <p class="text-slate-500 text-sm">Kelola kategori dan tingkat prestasi mahasiswa.</p>
    </div>
    <div class="flex gap-3">
        <button onclick="openKategoriModal()" class="px-6 py-3 bg-emerald-500 text-white rounded-2xl text-sm font-bold hover:bg-emerald-600 transition-all flex items-center gap-2 shadow-lg shadow-emerald-100">
            <i class="fas fa-plus"></i> Tambah Kategori
        </button>
        <button onclick="openTingkatModal()" class="px-6 py-3 bg-primary text-white rounded-2xl text-sm font-bold hover:bg-blue-900 transition-all flex items-center gap-2 shadow-lg shadow-blue-100">
            <i class="fas fa-plus"></i> Tambah Tingkat
        </button>
    </div>
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-sm font-black text-slate-700 uppercase tracking-widest">Kategori</h3>
                <div class="relative mt-3">
                    <span class="absolute inset-y-0 left-3 flex items-center text-slate-400"><i class="fas fa-search text-xs"></i></span>
                    <input type="text" id="katSearchInput" placeholder="Cari..." class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:border-primary transition-all">
                </div>
            </div>
            <div id="kategoriList" class="divide-y divide-slate-100 max-h-96 overflow-y-auto"></div>
            <div class="px-6 py-3 border-t border-slate-100">
                <button onclick="openKategoriModal()" class="w-full py-2.5 border border-dashed border-slate-300 rounded-xl text-xs font-bold text-slate-400 hover:text-primary hover:border-primary transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-plus"></i> Tambah Baru
                </button>
            </div>
        </div>
        <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
            <div class="px-6 py-4 border-b border-slate-100">
                <h3 class="text-sm font-black text-slate-700 uppercase tracking-widest">Tingkat</h3>
                <div class="relative mt-3">
                    <span class="absolute inset-y-0 left-3 flex items-center text-slate-400"><i class="fas fa-search text-xs"></i></span>
                    <input type="text" id="tingkatSearchInput" placeholder="Cari..." class="w-full pl-9 pr-4 py-2 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:border-primary transition-all">
                </div>
            </div>
            <div id="tingkatList" class="divide-y divide-slate-100 max-h-96 overflow-y-auto"></div>
            <div class="px-6 py-3 border-t border-slate-100">
                <button onclick="openTingkatModal()" class="w-full py-2.5 border border-dashed border-slate-300 rounded-xl text-xs font-bold text-slate-400 hover:text-primary hover:border-primary transition-all flex items-center justify-center gap-2">
                    <i class="fas fa-plus"></i> Tambah Baru
                </button>
            </div>
        </div>
    </div>
</section>