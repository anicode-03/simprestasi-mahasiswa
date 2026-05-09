<section id="datajurusanTab" class="hidden space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Data Jurusan</h2>
            <p class="text-slate-500 text-sm">Kelola data jurusan dan program studi.</p>
        </div>
        <button onclick="openJurusanModal()" class="px-4 py-2 bg-cyan-500 text-white rounded-xl text-xs font-bold hover:bg-cyan-600 transition-all flex items-center gap-2 shadow-lg shadow-cyan-100">
            <i class="fas fa-plus"></i> Tambah Jurusan
        </button>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm">
        <div class="relative">
            <span class="absolute inset-y-0 left-4 flex items-center text-slate-400"><i class="fas fa-search text-xs"></i></span>
            <input type="text" id="jurusanSearchInput" placeholder="Cari jurusan..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:border-primary transition-all">
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-5 w-12">No</th>
                        <th class="px-6 py-5">Kode</th>
                        <th class="px-6 py-5">Nama Jurusan</th>
                        <th class="px-6 py-5">Kajur</th>
                        <th class="px-6 py-5 text-center">Jumlah Prodi</th>
                        <th class="px-6 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="jurusanTableBody" class="divide-y divide-slate-100"></tbody>
            </table>
            <div id="jurusanNoData" class="hidden p-16 text-center">
                <i class="fas fa-university text-4xl text-slate-200 mb-3 block"></i>
                <p class="text-slate-400 text-sm font-medium italic">Tidak ada jurusan ditemukan.</p>
            </div>
        </div>
    </div>
</section>