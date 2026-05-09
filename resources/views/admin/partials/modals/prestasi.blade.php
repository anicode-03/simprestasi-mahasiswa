<div id="modalPrestasi" class="modal-overlay fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="modal-box bg-white rounded-[2rem] shadow-2xl w-full max-w-2xl max-h-[90vh] overflow-y-auto">
        <div class="flex items-center justify-between p-8 pb-0">
            <div>
                <h3 id="prestasiModalTitle" class="text-xl font-black text-slate-800">Tambah Data Prestasi</h3>
                <p class="text-xs text-slate-400 font-medium mt-1">Isi data prestasi mahasiswa secara lengkap.</p>
            </div>
            <button onclick="closeModal('modalPrestasi')" class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 transition-all">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-8 space-y-5">
            <!-- Identitas Mahasiswa -->
            <div class="pb-4 border-b border-slate-100">
                <p class="text-[10px] font-black text-primary uppercase tracking-widest mb-3">Identitas Mahasiswa</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">NIM</label>
                        <input type="text" id="presNIM" class="form-input" placeholder="Contoh: E41251131">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Nama Mahasiswa</label>
                        <input type="text" id="presNama" class="form-input" placeholder="Nama lengkap mahasiswa">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Jurusan / Prodi</label>
                        <select id="presJurusan" class="form-input">
                            <option value="">Pilih Jurusan</option>
                            <option value="Teknologi Informasi">Teknologi Informasi</option>
                            <option value="Teknik">Teknik</option>
                            <option value="Pertanian">Pertanian</option>
                            <option value="Kesehatan">Kesehatan</option>
                        </select>
                    </div>
                </div>
            </div>
            <!-- Detail Prestasi -->
            <div class="pb-4 border-b border-slate-100">
                <p class="text-[10px] font-black text-primary uppercase tracking-widest mb-3">Detail Prestasi</p>
                <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                    <div class="md:col-span-2">
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Nama Lomba / Kegiatan</label>
                        <input type="text" id="presLomba" class="form-input" placeholder="Contoh: Robotic International Challenge">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Prestasi / Peringkat</label>
                        <select id="presPrestasi" class="form-input">
                            <option value="">Pilih Prestasi</option>
                            <option value="Juara 1">Juara 1</option>
                            <option value="Juara 2">Juara 2</option>
                            <option value="Juara 3">Juara 3</option>
                            <option value="Finalis">Finalis</option>
                            <option value="Peserta">Peserta</option>
                            <option value="Pemenang">Pemenang</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Kategori</label>
                        <select id="presKategori" class="form-input">
                            <option value="">Pilih Kategori</option>
                            <option value="Akademik">Akademik</option>
                            <option value="Olahraga">Olahraga</option>
                            <option value="Sains">Sains</option>
                            <option value="Karya Ilmiah">Karya Ilmiah</option>
                            <option value="Wirausaha">Wirausaha</option>
                            <option value="Seni">Seni</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Tingkat</label>
                        <select id="presTingkat" class="form-input">
                            <option value="">Pilih Tingkat</option>
                            <option value="Internasional">Internasional</option>
                            <option value="Nasional">Nasional</option>
                            <option value="Provinsi">Provinsi</option>
                            <option value="Kabupaten">Kabupaten</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Tahun</label>
                        <select id="presTahun" class="form-input">
                            <option value="2026">2026</option>
                            <option value="2025">2025</option>
                            <option value="2024">2024</option>
                            <option value="2023">2023</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Tanggal Pelaksanaan</label>
                        <input type="date" id="presTanggal" class="form-input">
                    </div>
                    <div>
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Lokasi</label>
                        <input type="text" id="presLokasi" class="form-input" placeholder="Contoh: Yogyakarta">
                    </div>
                    <div class="md:col-span-2">
                        <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Penyelenggara</label>
                        <input type="text" id="presPenyelenggara" class="form-input" placeholder="Contoh: Universitas Gadjah Mada">
                    </div>
                </div>
            </div>
        </div>
        <div class="px-8 pb-8 flex gap-3">
            <button onclick="closeModal('modalPrestasi')" class="flex-1 py-3 border border-slate-200 rounded-2xl text-sm font-bold text-slate-600 hover:bg-slate-50 transition-all">Batal</button>
            <button onclick="savePrestasi()" class="flex-1 py-3 bg-cyan-500 text-white rounded-2xl text-sm font-black hover:bg-cyan-600 transition-all shadow-lg shadow-cyan-100">Simpan Data</button>
        </div>
    </div>
</div>