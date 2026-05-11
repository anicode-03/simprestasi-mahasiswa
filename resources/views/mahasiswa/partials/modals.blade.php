{{-- MODAL CATATAN ADMIN --}}
<div id="modalCatatanDetail" class="fixed inset-0 z-[9999] hidden"
    style="background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(8px);">
    <div class="modal-box bg-white rounded-[2rem] shadow-2xl w-full max-w-lg" onclick="event.stopPropagation()">
        <div class="flex items-center justify-between p-8 pb-0">
            <div>
                <h3 class="text-xl font-black text-slate-800">Catatan dari Admin</h3>
                <p class="text-xs text-slate-400 font-medium mt-1" id="catatanStatusLabel"></p>
            </div>
            <button onclick="closeCatatanDetail()"
                class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 transition-all">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-8">
            <div class="flex items-start gap-4 mb-6">
                <div class="w-12 h-12 rounded-2xl bg-primary/10 flex items-center justify-center shrink-0">
                    <i class="fas fa-user-shield text-primary"></i>
                </div>
                <div>
                    <p class="text-sm font-bold text-slate-700">Administrator SIMPRESMA</p>
                    <p class="text-[10px] text-slate-400" id="catatanWaktu"></p>
                </div>
            </div>
            <div class="p-5 rounded-2xl border-2 border-dashed border-slate-200">
                <p class="text-slate-500 text-sm leading-relaxed" id="catatanIsi"></p>
            </div>
            <div class="mt-4 p-4 bg-amber-50 rounded-2xl border border-amber-100">
                <p class="text-[10px] font-bold text-amber-600 uppercase tracking-widest mb-1">
                    <i class="fas fa-info-circle mr-1"></i> Tindakan Selanjutnya
                </p>
                <p class="text-xs text-amber-700" id="catatanTindakan"></p>
            </div>
        </div>
        <div class="px-8 pb-8 flex gap-3">
            <button onclick="closeCatatanDetail()"
                class="flex-1 py-3 bg-primary text-white rounded-2xl text-sm font-black hover:bg-blue-900 transition-all">Mengerti</button>
        </div>
    </div>
</div>

{{-- MODAL UPDATE PRESTASI --}}
<div id="modalUpdatePrestasi" class="fixed inset-0 z-[9999] hidden"
    style="background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(8px);" onclick="closeUpdateModal()">
    <div class="modal-container" onclick="event.stopPropagation()">
        <div class="gradient-bar"></div>

        <!-- Header -->
        <div class="flex items-center justify-between px-6 md:px-8 py-5 border-b border-slate-100 shrink-0">
            <div>
                <h3 class="text-xl font-black text-slate-800">Update Prestasi</h3>
                <p class="text-xs text-slate-400 font-medium mt-0.5" id="updatePrestasiTitle">-</p>
            </div>
            <button onclick="closeUpdateModal()"
                class="w-10 h-10 flex items-center justify-center rounded-xl bg-slate-50 text-slate-400 hover:bg-red-50 hover:text-red-500 transition-all">
                <i class="fas fa-times"></i>
            </button>
        </div>

        <!-- Body Scrollable -->
        <div class="modal-scroll px-6 md:px-8 py-6">
            <form id="formUpdatePrestasi" method="POST" enctype="multipart/form-data" class="space-y-6">
                @csrf
                @method('PUT')
                <input type="hidden" id="update_prestasi_id" name="prestasi_id">

                {{-- Identitas Kompetisi --}}
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="h-px flex-1 bg-slate-100"></div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest whitespace-nowrap">
                            <i class="fas fa-trophy mr-1"></i> Identitas Kompetisi
                        </span>
                        <div class="h-px flex-1 bg-slate-100"></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">
                                Nama Kompetisi <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="update_nama" name="nama_kompetisi" required
                                class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-medium focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white outline-none transition-all"
                                placeholder="Masukkan nama kompetisi">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">
                                Penyelenggara <span class="text-rose-500">*</span>
                            </label>
                            <input type="text" id="update_penyelenggara" name="penyelenggara" required
                                class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-medium focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white outline-none transition-all"
                                placeholder="Nama penyelenggara">
                        </div>
                    </div>
                </div>

                {{-- Klasifikasi & Tanggal --}}
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="h-px flex-1 bg-slate-100"></div>
                        <span class="text-[10px] font-black text-slate-400 uppercase tracking-widest whitespace-nowrap">
                            <i class="fas fa-tags mr-1"></i> Klasifikasi & Tanggal
                        </span>
                        <div class="h-px flex-1 bg-slate-100"></div>
                    </div>
                    <div class="grid grid-cols-2 md:grid-cols-4 gap-3">
                        <div class="space-y-1.5">
                            <label
                                class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">Kategori</label>
                            <select id="update_kategori" name="kategori_id" required
                                class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-bold focus:ring-4 focus:ring-blue-500/10 outline-none transition-all cursor-pointer">
                                @foreach ($kategori as $ktgr)
                                    <option value="{{ $ktgr->id }}">{{ $ktgr->nama_kategori }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label
                                class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">Tingkat</label>
                            <select id="update_tingkat" name="tingkat_id" required
                                class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-bold focus:ring-4 focus:ring-blue-500/10 outline-none transition-all cursor-pointer">
                                @foreach ($tingkat as $tkt)
                                    <option value="{{ $tkt->id }}">{{ $tkt->nama_tingkat }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label
                                class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">Capaian</label>
                            <select id="update_capaian" name="capaian_id" required
                                class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-bold focus:ring-4 focus:ring-blue-500/10 outline-none transition-all cursor-pointer">
                                @foreach ($capaian as $cpn)
                                    <option value="{{ $cpn->id }}">{{ $cpn->nama_capaian }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="space-y-1.5">
                            <label
                                class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">Tanggal</label>
                            <input type="date" id="update_tanggal" name="tanggal" required
                                class="w-full px-4 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-bold focus:ring-4 focus:ring-blue-500/10 outline-none transition-all">
                        </div>
                    </div>
                </div>

                {{-- Informasi Tambahan --}}
                <div class="space-y-4">
                    <div class="flex items-center gap-3">
                        <div class="h-px flex-1 bg-slate-100"></div>
                        <span
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest whitespace-nowrap">
                            <i class="fas fa-info-circle mr-1"></i> Informasi Tambahan
                        </span>
                        <div class="h-px flex-1 bg-slate-100"></div>
                    </div>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4">
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">Dosen
                                Pembimbing</label>
                            <input type="text" id="update_dosen" name="dosen"
                                class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-medium focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white outline-none transition-all"
                                placeholder="Nama dosen pembimbing">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">Lokasi
                                (Kota)</label>
                            <input type="text" id="update_lokasi" name="lokasi"
                                class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-medium focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white outline-none transition-all"
                                placeholder="Kota penyelenggaraan">
                        </div>
                        <div class="space-y-1.5">
                            <label class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">Link
                                Pendukung</label>
                            <input type="url" id="update_link" name="link_pendukung"
                                class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-medium focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white outline-none transition-all"
                                placeholder="https://...">
                        </div>
                    </div>
                </div>

                {{-- Deskripsi --}}
                <div class="space-y-1.5">
                    <label class="text-[11px] font-black text-slate-500 uppercase tracking-widest ml-1">
                        Deskripsi
                        <span class="ml-2 normal-case font-semibold text-slate-300 tracking-normal">(opsional)</span>
                    </label>
                    <textarea id="update_deskripsi" name="deskripsi" rows="4" maxlength="1000"
                        class="w-full px-5 py-3.5 bg-slate-50 border border-slate-200 rounded-2xl text-sm font-medium focus:ring-4 focus:ring-blue-500/10 focus:border-blue-500 focus:bg-white outline-none transition-all resize-none"
                        placeholder="Ceritakan secara singkat tentang kompetisi, proses, dan pencapaian yang diraih..."></textarea>
                </div>

                {{-- File Pendukung --}}
                <div class="space-y-4 pt-2">
                    <div class="flex items-center gap-3">
                        <div class="h-px flex-1 bg-slate-100"></div>
                        <span
                            class="text-[10px] font-black text-slate-400 uppercase tracking-widest whitespace-nowrap">
                            <i class="fas fa-paperclip mr-1"></i> Dokumen & Berkas Pendukung
                        </span>
                        <div class="h-px flex-1 bg-slate-100"></div>
                    </div>

                    {{-- Existing Files --}}
                    <div id="update-existing-files" class="space-y-2"></div>

                    {{-- Upload New Files --}}
                    <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                        <div
                            class="upload-zone relative p-6 bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl text-center hover:border-blue-400 hover:bg-blue-50/50 transition-all cursor-pointer group">
                            <input type="file" name="file_sertifikat[]"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept=".pdf"
                                multiple onchange="handleUpdateFileSelect(this, 'cert')"> {{-- ✅ TAMBAHKAN INI --}}
                            <div
                                class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                                <i class="fas fa-file-pdf text-rose-500"></i>
                            </div>
                            <p class="text-[10px] font-black text-slate-500 uppercase tracking-wider">Upload Sertifikat
                                Baru</p>
                            <p class="text-[9px] text-slate-400 mt-1">PDF only</p>

                            
                            <div id="update-cert-preview" class="mt-3 space-y-2 hidden"></div>
                        </div>

                        
                        <div
                            class="upload-zone relative p-6 bg-slate-50 border-2 border-dashed border-slate-200 rounded-2xl text-center hover:border-indigo-400 hover:bg-indigo-50/50 transition-all cursor-pointer group">
                            <input type="file" name="file_foto[]"
                                class="absolute inset-0 w-full h-full opacity-0 cursor-pointer z-10" accept="image/*"
                                multiple onchange="handleUpdateFileSelect(this, 'photo')"> {{-- ✅ TAMBAHKAN INI --}}
                            <div
                                class="w-10 h-10 bg-white border border-slate-200 rounded-xl flex items-center justify-center mx-auto mb-2 group-hover:scale-110 transition-transform">
                                <i class="fas fa-image text-blue-500"></i>
                            </div>
                            <p class="text-[10px] font-black text-slate-500 uppercase tracking-wider">Upload Foto Baru
                            </p>
                            <p class="text-[9px] text-slate-400 mt-1">JPG/PNG only</p>

                            
                            <div id="update-photo-preview" class="mt-3 flex flex-wrap gap-2 justify-center hidden">
                            </div>
                        </div>
                    </div>
                </div>
            </form>
        </div>

        <!-- Footer -->
        <div
            class="px-6 md:px-8 py-4 border-t border-slate-100 bg-slate-50 flex items-center justify-end gap-3 shrink-0">
            <button onclick="closeUpdateModal()"
                class="px-6 py-2.5 border border-slate-200 rounded-xl text-sm font-bold text-slate-600 hover:bg-slate-100 transition-all">
                <i class="fas fa-times mr-2"></i> Batal
            </button>

            <button onclick="submitUpdatePrestasi()"
                id="btnSubmitPrestasi" class="px-8 py-2.5 bg-gradient-to-r from-blue-700 to-indigo-700 text-white rounded-xl text-sm font-black hover:from-blue-800 hover:to-indigo-800 transition-all shadow-lg shadow-blue-200 flex items-center gap-2">
                    <i id="btnSubmitIcon" class="fas fa-save mr-2"></i>
                <span id="btnSubmitText">Simpan Perubahan</span>
            </button>
        </div>
    </div>
</div>

{{-- MODAL PREVIEW GAMBAR --}}
<div id="imgPreviewModal" class="fixed inset-0 z-[99999] hidden" 
    style="background: rgba(0, 0, 0, 0.9);"
    onclick="closeImgPreview()">
    <div class="relative w-full h-full flex items-center justify-center p-4" onclick="event.stopPropagation()">
        {{-- Tombol Tutup --}}
        <button onclick="closeImgPreview()" 
            class="absolute top-6 right-6 w-12 h-12 bg-white/20 hover:bg-white/30 rounded-full flex items-center justify-center text-white transition-all z-10">
            <i class="fas fa-times text-xl"></i>
        </button>
        
        {{-- Gambar --}}
        <img id="imgPreviewSrc" src="" alt="Preview" 
            class="max-w-[90vw] max-h-[85vh] rounded-2xl shadow-2xl object-contain"
            onerror="this.src='https://via.placeholder.com/400x300?text=Gambar+Tidak+Ditemukan'">
        
        {{-- Caption --}}
        <p id="imgPreviewCaption" class="absolute bottom-6 left-1/2 transform -translate-x-1/2 text-white/70 text-sm font-medium bg-black/50 px-4 py-2 rounded-full"></p>
    </div>
</div>