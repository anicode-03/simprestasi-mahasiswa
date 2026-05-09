<section id="datamahasiswaTab" class="hidden space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Data Mahasiswa</h2>
            <p class="text-slate-500 text-sm">Kelola data mahasiswa terdaftar di sistem.</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <button onclick="showToast('Mengimpor data dari Excel...','info')" class="px-4 py-2 bg-indigo-600 text-white rounded-xl text-xs font-bold hover:bg-indigo-700 transition-all flex items-center gap-2 shadow-lg shadow-indigo-100">
                <i class="fas fa-file-excel"></i> Impor Excel
            </button>
            <button onclick="showToast('Mengekspor ke PDF...','info')" class="px-4 py-2 bg-emerald-600 text-white rounded-xl text-xs font-bold hover:bg-emerald-700 transition-all flex items-center gap-2 shadow-lg shadow-emerald-100">
                <i class="fas fa-file-pdf"></i> Ekspor PDF
            </button>
        </div>
    </div>
    <div class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row gap-3 items-center">
        <span class="text-xs font-black text-slate-400 uppercase tracking-widest shrink-0">Filter</span>
        <select id="mhsJurusanFilter" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 outline-none min-w-[150px]">
            <option value="">Semua Jurusan</option>
            <option value="Teknologi Informasi">Teknologi Informasi</option>
            <option value="Pertanian">Pertanian</option>
            <option value="Kesehatan">Kesehatan</option>
        </select>
        <select id="mhsAngkatanFilter" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 outline-none min-w-[130px]">
            <option value="">Semua Angkatan</option>
            <option value="2025">2025</option>
            <option value="2024">2024</option>
            <option value="2023">2023</option>
        </select>
        <select id="mhsStatusFilter" class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 outline-none min-w-[130px]">
            <option value="">Semua Status</option>
            <option value="Aktif">Aktif</option>
            <option value="Cuti">Cuti</option>
            <option value="Lulus">Lulus</option>
        </select>
        <div class="relative flex-1 w-full">
            <span class="absolute inset-y-0 left-4 flex items-center text-slate-400"><i class="fas fa-search text-xs"></i></span>
            <input type="text" id="mhsSearchInput" placeholder="Cari NIM atau Nama..." class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:border-primary transition-all">
        </div>
    </div>
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left">
                <thead>
                    <tr class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-5">NIM</th>
                        <th class="px-6 py-5">Nama</th>
                        <th class="px-6 py-5">Jurusan</th>
                        <th class="px-6 py-5 text-center">Angkatan</th>
                        <th class="px-6 py-5 text-center">Status</th>
                        <th class="px-6 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="mhsTableBody" class="divide-y divide-slate-100"></tbody>
            </table>
            <div id="mhsNoData" class="hidden p-16 text-center">
                <i class="fas fa-user-slash text-4xl text-slate-200 mb-3 block"></i>
                <p class="text-slate-400 text-sm font-medium italic">Tidak ada mahasiswa yang sesuai dengan filter.</p>
            </div>
        </div>
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between">
            <span class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Menampilkan <span id="mhsCount" class="text-slate-700">0</span> data</span>
            <div class="flex items-center gap-1">
                <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-400"><i class="fas fa-chevron-left text-[10px]"></i></button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg bg-indigo-900 text-white font-bold text-[10px]">1</button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-600 font-bold text-[10px]">2</button>
                <button class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 text-slate-600"><i class="fas fa-chevron-right text-[10px]"></i></button>
            </div>
        </div>
    </div>
</section>