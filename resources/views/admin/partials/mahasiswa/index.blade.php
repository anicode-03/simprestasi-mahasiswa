<section id="datamahasiswaTab" class="hidden space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Data Mahasiswa</h2>
            <p class="text-slate-500 text-sm">Kelola data mahasiswa terdaftar di sistem.</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            <div class="px-3 py-2 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700 text-xs font-medium flex items-center gap-2">
                <i class="fas fa-info-circle text-emerald-500"></i>
                Klik ikon <i class="fas fa-print mx-1"></i> untuk cetak surat
            </div>
            <button onclick="exportMahasiswaExcel()"
                class="px-4 py-2 bg-emerald-600 text-white rounded-xl text-xs font-bold hover:bg-emerald-700 transition-all flex items-center gap-2 shadow-lg shadow-emerald-100">
                <i class="fas fa-file-excel"></i> Ekspor Excel
            </button>
        </div>
    </div>

    <div
        class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row gap-3 items-center">
        <select id="mhsJurusanFilter"
            class="px-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 outline-none min-w-[150px]">
            <option value="">Semua Jurusan</option>
            <option value="Teknologi Informasi">Teknologi Informasi</option>
            <option value="Teknologi Pertanian">Teknologi Pertanian</option>
            <option value="Kesehatan">Kesehatan</option>
        </select>

        <div class="relative flex-1 w-full">
            <span class="absolute inset-y-0 left-4 flex items-center text-slate-400">
                <i class="fas fa-search text-xs"></i>
            </span>
            <input type="text" id="mhsSearchInput" placeholder="Cari NIM, Nama, Email, No HP..."
                class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:border-primary transition-all">
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left table-auto">
                <thead>
                    <tr
                        class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="px-6 py-5">NIM</th>
                        <th class="px-6 py-5">Nama</th>
                        <th class="px-6 py-5">Program Studi</th>
                        <th class="px-6 py-5">Jurusan</th>
                        <th class="px-6 py-5">Kontak (HP & Email)</th>
                        <th class="px-6 py-5">Alamat</th>
                        <th class="px-6 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody id="mhsTableBody" class="divide-y divide-slate-100"></tbody>
            </table>

            <div id="mhsNoData" class="hidden p-16 text-center">
                <i class="fas fa-user-slash text-4xl text-slate-200 mb-3 block"></i>
                <p class="text-slate-400 text-sm font-medium italic">Tidak ada data mahasiswa yang sesuai.</p>
                <button onclick="resetFilters()" class="mt-4 text-xs font-bold text-indigo-600 hover:underline">Reset
                    Semua Filter</button>
            </div>
        </div>

        <div
            class="px-4 py-3 bg-slate-50 border-t border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                Menampilkan <span id="visibleCount" class="text-slate-700">0</span> data
            </span>
            <div id="mhsPagination" class="flex items-center gap-1">
            </div>
        </div>
    </div>
</section>


<div id="mhsDetailModal"
    class="fixed inset-0 z-50 hidden overflow-y-auto bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4 transition-all duration-300">
    <div class="bg-white w-full max-w-sm rounded-2xl border border-slate-100 shadow-2xl overflow-hidden relative transform scale-95 opacity-0 transition-all duration-300"
        id="mhsDetailCard">

        <div class="h-24 bg-gradient-to-r from-cyan-500 to-blue-600 relative">
            <button onclick="closeMhsDetailModal()"
                class="absolute top-3 right-3 w-7 h-7 flex items-center justify-center rounded-full bg-black/10 text-white hover:bg-black/20 transition-all text-xs">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <div class="px-6 pb-6 relative flex flex-col items-center -mt-10">
            <div id="mhsDetailAvatar"
                class="w-20 h-20 rounded-full border-4 border-white bg-gradient-to-br from-slate-700 to-slate-900 text-white flex items-center justify-center text-2xl font-bold shadow-md uppercase">
                --
            </div>

            <h3 id="mhsDetailNama" class="text-lg font-bold text-slate-800 mt-3 text-center leading-tight">Nama Laporan</h3>
            <span id="mhsDetailNim"
                class="text-xs font-mono font-bold text-cyan-600 bg-cyan-50 px-2.5 py-0.5 rounded-full mt-1.5">NIM Anda</span>
        </div>

        <div class="border-t border-slate-100 bg-slate-50/50 px-6 py-4 space-y-3 text-xs text-slate-600">
            <div class="flex items-start gap-3">
                <div class="w-5 text-slate-400 mt-0.5 flex justify-center"><i class="fas fa-university text-[11px]"></i>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Jurusan</span>
                    <span id="mhsDetailJurusan" class="font-medium text-slate-700">-</span>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="w-5 text-slate-400 mt-0.5 flex justify-center"><i
                        class="fas fa-graduation-cap text-[11px]"></i></div>
                <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Program Studi</span>
                    <span id="mhsDetailProdi" class="font-medium text-slate-700">-</span>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="w-5 text-slate-400 mt-0.5 flex justify-center"><i class="fas fa-phone text-[11px]"></i>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Nomor HP / WA</span>
                    <span id="mhsDetailNoHp" class="font-medium text-slate-700">-</span>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="w-5 text-slate-400 mt-0.5 flex justify-center"><i class="fas fa-envelope text-[11px]"></i>
                </div>
                <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Email</span>
                    <span id="mhsDetailEmail" class="font-medium text-slate-700 break-all">-</span>
                </div>
            </div>

            <div class="flex items-start gap-3">
                <div class="w-5 text-slate-400 mt-0.5 flex justify-center"><i
                        class="fas fa-map-marker-alt text-[11px]"></i></div>
                <div>
                    <span class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider">Alamat Tinggal</span>
                    <span id="mhsDetailAlamat" class="font-medium text-slate-700">-</span>
                </div>
            </div>
        </div>

        <div class="bg-slate-50 px-6 py-3 border-t border-slate-100 flex justify-end">
            <button onclick="closeMhsDetailModal()"
                class="px-4 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-[11px] font-bold rounded-lg transition-all">
                Tutup Kartu
            </button>
        </div>
    </div>
</div>


<div id="modalCetakSuratPrestasi" 
    class="fixed inset-0 z-50 hidden bg-slate-900/40 backdrop-blur-sm flex items-center justify-center p-4 transition-all duration-300">
    <div class="bg-white w-full max-w-md rounded-2xl border border-slate-100 shadow-2xl overflow-hidden transform transition-all duration-300">
        
        <div class="px-6 py-4 border-b border-slate-100 bg-slate-50 flex justify-between items-center">
            <h3 class="text-sm font-bold text-slate-800 flex items-center gap-2">
                <i class="fas fa-file-contract text-indigo-600 text-xs"></i> Cetak Surat Keterangan Resmi
            </h3>
            <button onclick="closeCetakSuratModal()" class="text-slate-400 hover:text-rose-500 transition-colors">
                <i class="fas fa-times text-sm"></i>
            </button>
        </div>

        <div class="p-6 space-y-4 text-xs">
            <input type="hidden" id="suratMhsId">
            <input type="hidden" id="suratNomorUrut">
            <input type="hidden" id="suratKodeDokumen">

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Nama Mahasiswa</label>
                    <input type="text" id="suratMhsNama" readonly class="w-full px-3 py-2 bg-slate-100 border border-slate-200 rounded-xl font-semibold text-slate-600 cursor-not-allowed outline-none">
                </div>
                <div>
                    <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">NIM</label>
                    <input type="text" id="suratMhsNim" readonly class="w-full px-3 py-2 bg-slate-100 border border-slate-200 rounded-xl font-mono text-slate-600 cursor-not-allowed outline-none">
                </div>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Nomor Surat Resmi (Sistem Keluar)</label>
                <div class="relative">
                    <input type="text" id="suratNomorResmi" readonly class="w-full pl-9 pr-3 py-2.5 bg-emerald-50 border border-emerald-200 rounded-xl text-emerald-700 font-bold cursor-not-allowed outline-none">
                    <i class="fas fa-lock absolute left-3.5 top-3 text-emerald-500"></i>
                </div>
                <p class="text-[9px] text-slate-400 mt-1 italic">*Tercatat otomatis di database kementerian polije untuk menghindari manipulasi.</p>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">Pilih Rekam Prestasi Terverifikasi <span class="text-rose-500">*</span></label>
                <select id="suratPilihPrestasi" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-700 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition-all">
                    <option value="">-- Sedang memuat data prestasi... --</option>
                </select>
            </div>

            <div>
                <label class="block text-[10px] font-bold text-slate-700 uppercase tracking-wider mb-1">Keperluan Penerbitan Surat <span class="text-rose-500">*</span></label>
                <input type="text" id="suratKeperluan" placeholder="Contoh: Pengajuan Beasiswa BI / Lampiran Portofolio SKPI" class="w-full px-3 py-2.5 bg-white border border-slate-200 rounded-xl text-slate-700 focus:border-indigo-500 focus:ring-1 focus:ring-indigo-500 outline-none transition-all">
            </div>
        </div>

        <div class="px-6 py-3 border-t border-slate-100 bg-slate-50 flex justify-end gap-2">
            <button onclick="closeCetakSuratModal()" class="px-4 py-1.5 bg-slate-200 hover:bg-slate-300 text-slate-700 text-[11px] font-bold rounded-lg transition-all">
                Batal
            </button>
            <button onclick="submitCetakSurat()" id="btnSubmitSurat" class="px-4 py-1.5 bg-indigo-600 hover:bg-indigo-700 text-white text-[11px] font-bold rounded-lg transition-all flex items-center gap-1.5 shadow-lg shadow-indigo-100">
                <i class="fas fa-print"></i> Simpan & Cetak Surat
            </button>
        </div>
    </div>
</div>