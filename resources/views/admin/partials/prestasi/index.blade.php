<section id="dataprestasiTab" class="hidden space-y-6">
    <div class="flex flex-col md:flex-row md:items-center justify-between gap-4">
        <div>
            <h2 class="text-2xl font-bold text-slate-800 tracking-tight">Data Prestasi Mahasiswa</h2>
            <p class="text-slate-500 text-sm">Manajemen dan verifikasi data capaian mahasiswa terdaftar.</p>
        </div>
        <div class="flex items-center gap-2 flex-wrap">
            {{-- <button onclick="openPrestasiModal()"
                class="px-4 py-2 bg-cyan-500 text-white rounded-xl text-xs font-bold hover:bg-cyan-600 transition-all flex items-center gap-2 shadow-lg shadow-cyan-100">
                <i class="fas fa-plus"></i> Tambah Data Prestasi
            </button> --}}
            <button onclick="exportPrestasiExcel()"
                class="px-4 py-2 bg-emerald-600 text-white rounded-xl text-xs font-bold hover:bg-emerald-700 transition-all flex items-center gap-2 shadow-lg shadow-emerald-100">
                <i class="fas fa-file-excel"></i> Ekspor Excel
            </button>

        </div>
    </div>

    <div
        class="bg-white p-4 rounded-2xl border border-slate-200 shadow-sm flex flex-col md:flex-row gap-3 items-center">
        <div class="relative flex-1 w-full">
            <span class="absolute inset-y-0 left-4 flex items-center text-slate-400">
                <i class="fas fa-search text-xs"></i>
            </span>
            <input type="text" id="searchFilter" placeholder="Cari berdasarkan Nama atau NIM..."
                class="w-full pl-10 pr-4 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs outline-none focus:border-primary transition-all">
        </div>
        <div class="flex flex-wrap items-center gap-2 w-full md:w-auto">
            <select id="jurusanFilterPrestasi"
                class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 outline-none min-w-[120px] flex-1 md:flex-initial">
                <option value="">Semua Jurusan</option>
                <option value="Teknologi Informasi">Teknologi Informasi</option>
                <option value="Teknik">Teknik</option>
                <option value="Pertanian">Pertanian</option>
                <option value="Kesehatan">Kesehatan</option>
            </select>
            <select id="kategoriFilter"
                class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 outline-none min-w-[110px] flex-1 md:flex-initial">
                <option value="">Kategori</option>
                <option value="Akademik">Akademik</option>
                <option value="Olahraga">Olahraga</option>
                <option value="Sains">Sains</option>
                <option value="Karya Ilmiah">Karya Ilmiah</option>
                <option value="Wirausaha">Wirausaha</option>
                <option value="Seni">Seni</option>
            </select>
            <select id="tingkatFilter"
                class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 outline-none min-w-[100px] flex-1 md:flex-initial">
                <option value="">Tingkat</option>
                <option value="Internasional">Internasional</option>
                <option value="Nasional">Nasional</option>
                <option value="Provinsi">Provinsi</option>
                <option value="Kabupaten">Kabupaten</option>
            </select>
            <select id="tahunFilter"
                class="px-3 py-2.5 bg-slate-50 border border-slate-200 rounded-xl text-xs font-bold text-slate-600 outline-none min-w-[90px] flex-1 md:flex-initial">
                <option value="">Tahun</option>
                <option value="2026">2026</option>
                <option value="2025">2025</option>
                <option value="2024">2024</option>
                <option value="2023">2023</option>
            </select>
        </div>
    </div>

    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse table-fixed" id="tablePrestasi">
                <colgroup>
                    <col style="width: 20%">
                    <col style="width: 40%">
                    <col style="width: 15%">
                    <col style="width: 17%">
                    <col style="width: 8%">
                </colgroup>
                <thead>
                    <tr
                        class="bg-slate-50 border-b border-slate-200 text-[11px] font-bold text-slate-500 uppercase tracking-wider">
                        <th class="px-4 py-5">Nama / NIM</th>
                        <th class="px-4 py-5">Informasi Lomba</th>
                        <th class="px-4 py-5 text-center">Klasifikasi</th>
                        <th class="px-4 py-5">Waktu & Tempat</th>
                        <th class="px-4 py-5 text-center">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100" id="prestasiTableBody">
                </tbody>
            </table>

            <div id="noData" class="hidden p-16 text-center">
                <i class="fas fa-folder-open text-4xl text-slate-200 mb-3 block"></i>
                <p class="text-slate-400 text-sm font-medium italic">Tidak ada data yang sesuai dengan kriteria filter.
                </p>
                <button onclick="resetFilters()" class="mt-4 text-xs font-bold text-indigo-600 hover:underline">Reset
                    Semua Filter</button>
            </div>
        </div>

        <div
            class="px-4 py-3 bg-slate-50 border-t border-slate-200 flex flex-col md:flex-row md:items-center justify-between gap-3">
            <span class="text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                Menampilkan <span id="visibleCountPrestasi" class="text-slate-700">0</span> data
            </span>
            <div id="prestasiPagination" class="flex items-center gap-1">
                {{-- Diisi otomatis oleh updatePaginationUI() --}}
            </div>
        </div>
    </div>
</section>

{{-- ===== MODAL DETAIL PRESTASI ===== --}}
<div id="prestasiDetailModal" class="hidden fixed inset-0 z-50 flex items-center justify-center p-4"
    style="background:rgba(15,23,42,0.6);backdrop-filter:blur(6px);">
    <div id="prestasiDetailCard"
        class="bg-white rounded-3xl shadow-2xl w-full max-w-md transform scale-95 opacity-0 transition-all duration-300 overflow-hidden">

        {{-- Header Gradient --}}
        <div id="prestasiDetailHeader" class="relative px-6 pt-6 pb-4 bg-gradient-to-br from-indigo-600 to-cyan-500">
            <button onclick="closePrestasiDetailModal()"
                class="absolute top-4 right-4 w-8 h-8 rounded-full bg-white/20 hover:bg-white/35 text-white transition-all flex items-center justify-center">
                <i class="fas fa-times text-xs"></i>
            </button>
            <div class="flex items-start gap-3 pr-8">
                <div
                    class="w-11 h-11 rounded-2xl bg-white/20 text-white flex items-center justify-center text-lg shrink-0 mt-0.5">
                    <i class="fas fa-trophy"></i>
                </div>
                <div class="min-w-0 flex-1">
                    <p id="prestasiDetailNamaKompetisi" class="text-white font-black text-sm leading-snug"></p>
                    <p id="prestasiDetailPenyelenggara" class="text-white/70 text-[11px] mt-1 leading-relaxed"></p>
                    <div class="flex items-center gap-1.5 mt-2 flex-wrap">
                        <span id="prestasiDetailStatusBadge"
                            class="text-[10px] font-black px-2.5 py-0.5 rounded-full bg-white/25 text-white"></span>
                        <span id="prestasiDetailCapaianBadge"
                            class="text-[10px] font-black px-2.5 py-0.5 rounded-full bg-white/25 text-white"></span>
                    </div>
                </div>
            </div>
        </div>

        {{-- Body --}}
        <div class="px-5 pb-5 space-y-3">

            {{-- Chip Mahasiswa --}}
            <div class="bg-white rounded-2xl shadow-lg border border-slate-100 px-4 py-3 flex items-center gap-3">
                <div id="prestasiDetailMhsAvatar"
                    class="w-10 h-10 rounded-xl bg-indigo-100 text-indigo-600 flex items-center justify-center text-sm font-black shrink-0">
                </div>
                <div class="min-w-0">
                    <p id="prestasiDetailMhsNama" class="text-sm font-black text-slate-800 leading-tight"></p>
                    <p id="prestasiDetailMhsNim" class="text-[11px] font-mono text-slate-400 mt-0.5"></p>
                    <p id="prestasiDetailMhsJurusan" class="text-[11px] text-slate-500 mt-0.5"></p>
                </div>
            </div>

            {{-- Grid Info --}}
            <div class="grid grid-cols-2 gap-2">
                <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Kategori</p>
                    <p id="prestasiDetailKategori" class="text-xs font-bold text-slate-700"></p>
                </div>
                <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Tingkat</p>
                    <p id="prestasiDetailTingkat" class="text-xs font-bold text-slate-700"></p>
                </div>
                <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Tahun</p>
                    <p id="prestasiDetailTahun" class="text-xs font-bold text-slate-700"></p>
                </div>
                <div class="bg-slate-50 rounded-xl p-3 border border-slate-100">
                    <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-1">Lokasi</p>
                    <p id="prestasiDetailLokasi" class="text-xs font-bold text-slate-700"></p>
                </div>
            </div>

            {{-- Dosen Pembimbing --}}
            <div id="prestasiDetailDosenWrap" class="hidden bg-indigo-50 border border-indigo-100 rounded-xl p-3">
                <p class="text-[9px] font-black text-indigo-400 uppercase tracking-widest mb-1">Dosen Pembimbing</p>
                <p id="prestasiDetailDosen" class="text-xs font-bold text-indigo-700"></p>
            </div>

            {{-- Berkas --}}
            <div>
                <p class="text-[9px] font-black text-slate-400 uppercase tracking-widest mb-2">Berkas Pendukung</p>
                <div id="prestasiDetailBuktiList" class="grid grid-cols-2 gap-2">
                    <p class="text-slate-400 text-xs italic col-span-2">Tidak ada berkas</p>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="px-5 pb-5">
            <button onclick="closePrestasiDetailModal()"
                class="w-full py-2.5 rounded-xl text-sm font-bold text-slate-600 bg-slate-100 hover:bg-slate-200 transition-all">
                Tutup
            </button>
        </div>
    </div>
</div>
