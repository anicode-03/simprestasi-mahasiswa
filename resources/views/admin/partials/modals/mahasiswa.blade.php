<div id="modalMahasiswa" class="modal-overlay fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="modal-box bg-white rounded-[2rem] shadow-2xl w-full max-w-lg">
        <div class="flex items-center justify-between p-8 pb-0">
            <div>
                <h3 id="mhsModalTitle" class="text-xl font-black text-slate-800">Tambah Mahasiswa</h3>
                <p class="text-xs text-slate-400 font-medium mt-1">Isi data mahasiswa dengan lengkap dan benar.</p>
            </div>
            <button onclick="closeModal('modalMahasiswa')" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 transition-all">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-8 space-y-4">
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">NIM</label>
                <input type="text" id="mhsNIM" class="form-input" placeholder="Contoh: E41251200">
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Nama Lengkap</label>
                <input type="text" id="mhsNama" class="form-input" placeholder="Nama lengkap mahasiswa">
            </div>
            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Jurusan</label>
                    <select id="mhsJurusan" class="form-input">
                        <option value="">Pilih Jurusan</option>
                        <option>Teknologi Informasi</option>
                        <option>Pertanian</option>
                        <option>Kesehatan</option>
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Angkatan</label>
                    <select id="mhsAngkatan" class="form-input">
                        <option>2025</option>
                        <option>2024</option>
                        <option>2023</option>
                    </select>
                </div>
            </div>
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Status</label>
                <select id="mhsStatus" class="form-input">
                    <option>Aktif</option>
                    <option>Cuti</option>
                    <option>Lulus</option>
                </select>
            </div>
        </div>
        <div class="px-8 pb-8 flex gap-3">
            <button onclick="closeModal('modalMahasiswa')" class="flex-1 py-3 border border-slate-200 rounded-2xl text-sm font-bold text-slate-600 hover:bg-slate-50 transition-all">Batal</button>
            <button onclick="saveMahasiswa()" class="flex-1 py-3 bg-primary text-white rounded-2xl text-sm font-black hover:bg-blue-900 transition-all shadow-lg shadow-blue-100">Simpan Data</button>
        </div>
    </div>
</div>