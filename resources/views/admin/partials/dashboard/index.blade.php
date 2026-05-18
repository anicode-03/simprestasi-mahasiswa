<section id="dashboardTab" class="space-y-8 fade-in">
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
        <div class="bg-white p-6 rounded-3xl border-2 border-slate-200 shadow-sm flex items-center space-x-5">
            <div class="w-14 h-14 bg-blue-50 text-blue-600 rounded-2xl flex items-center justify-center text-xl shrink-0">
                <i class="fas fa-trophy"></i>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Total Prestasi</p>
                <h3 class="text-2xl font-black text-slate-800 mt-0.5" id="dashTotalPrestasi">0</h3>
                <p class="text-[10px] text-emerald-500 font-semibold flex items-center mt-0.5" id="dashPercentChange">
                    <i class="fas fa-caret-up mr-1"></i> <span id="dashPercentValue">0%</span> mtd
                </p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border-2 border-slate-200 shadow-sm flex items-center space-x-5">
            <div class="w-14 h-14 bg-amber-50 text-amber-600 rounded-2xl flex items-center justify-center text-xl shrink-0">
                <i class="fas fa-file-invoice"></i>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Menunggu Verif</p>
                <h3 class="text-2xl font-black text-slate-800 mt-0.5" id="dashMenungguVerif">0</h3>
                <p class="text-[10px] text-amber-500 font-medium mt-0.5 flex items-center">
                    <i class="fas fa-exclamation-circle mr-1"></i> Perlu tindakan
                </p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border-2 border-slate-200 shadow-sm flex items-center space-x-5">
            <div class="w-14 h-14 bg-emerald-50 text-emerald-600 rounded-2xl flex items-center justify-center text-xl shrink-0">
                <i class="fas fa-graduation-cap"></i>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Mahasiswa Aktif</p>
                <h3 class="text-2xl font-black text-slate-800 mt-0.5" id="dashTotalMahasiswa">0</h3>
                <p class="text-[10px] text-slate-400 font-medium mt-0.5 truncate">Terdaftar di Sistem</p>
            </div>
        </div>

        <div class="bg-white p-6 rounded-3xl border-2 border-slate-200 shadow-sm flex items-center space-x-5">
            <div class="w-14 h-14 bg-rose-50 text-rose-600 rounded-2xl flex items-center justify-center text-xl shrink-0">
                <i class="fas fa-undo-alt"></i>
            </div>
            <div class="min-w-0 flex-1">
                <p class="text-[10px] font-bold text-slate-400 uppercase tracking-wider truncate">Perlu Perbaikan</p>
                <h3 class="text-2xl font-black text-slate-800 mt-0.5" id="dashTotalRevisi">0</h3>
                <p class="text-[10px] text-rose-400 font-medium mt-0.5 truncate">Dikembalikan ke mhs</p>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 bg-white p-6 md:p-8 rounded-[2rem] border-2 border-slate-200 shadow-sm">
            <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
                <div>
                    <h4 class="text-base md:text-lg font-black text-slate-800">Tren Pertumbuhan Prestasi</h4>
                    <p class="text-xs text-slate-400 font-medium">Grafik akumulasi data prestasi mahasiswa yang disetujui</p>
                </div>
                <select id="chartYearFilter" onchange="loadRealDashboardStats(this.value)" class="bg-slate-50 border-2 border-slate-200 text-xs font-bold text-slate-600 rounded-xl px-3 py-2 outline-none cursor-pointer self-start sm:self-auto">
                    <option value="2026" selected>Tahun 2026</option>
                    <option value="2025">Tahun 2025</option>
                    <option value="2024">Tahun 2024</option>
                </select>
            </div>
            <div class="h-64 md:h-72 relative">
                <canvas id="trendChart"></canvas>
            </div>
        </div>

        <div class="bg-white p-6 md:p-8 rounded-[2rem] border-2 border-slate-200 shadow-sm flex flex-col justify-between">
            <div>
                <h4 class="text-base md:text-lg font-black text-slate-800">Performa Jurusan</h4>
                <p class="text-xs text-slate-400 font-medium mb-6">Distribusi kuantitas berkas prestasi berdasarkan jurusan</p>
                <div class="h-48 md:h-52 relative flex items-center justify-center">
                    <canvas id="jurusanChart"></canvas>
                </div>
            </div>
            <div class="mt-6 space-y-2.5 max-h-32 overflow-y-auto pr-1" id="jurusanLegendContainer">
                <div class="text-center text-xs text-slate-400 py-2">Memuat data jurusan...</div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
        <div class="bg-white p-6 md:p-8 rounded-[2rem] border-2 border-slate-200 shadow-sm">
            <div class="flex items-center justify-between mb-6">
                <h4 class="text-base md:text-lg font-black text-slate-800">Log Aktivitas Validasi</h4>
                <span class="text-[10px] font-bold text-slate-400 uppercase tracking-widest">Real-time</span>
            </div>
            <div class="space-y-5" id="adminActivityLogContainer">
                <div class="text-center py-6 text-slate-400 text-xs">Memuat log aktivitas...</div>
            </div>
        </div>

        <div class="bg-white p-6 md:p-8 rounded-[2rem] border-2 border-slate-200 shadow-sm">
            <div>
                <h4 class="text-base md:text-lg font-black text-slate-800">Top Mahasiswa Berprestasi</h4>
                <p class="text-xs text-slate-400 font-medium mb-4">Mahasiswa dengan kuantitas berkas disetujui terbanyak</p>
            </div>
            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b-2 border-slate-200 text-[10px] font-bold text-slate-400 uppercase tracking-wider">
                            <th class="pb-3 font-bold">Mahasiswa</th>
                            <th class="pb-3 text-right font-bold">Jumlah Prestasi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100" id="topMahasiswaContainer">
                        <tr>
                            <td colspan="2" class="py-4 text-center text-slate-400 text-xs">Memuat daftar peringkat...</td>
                        </tr>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</section>