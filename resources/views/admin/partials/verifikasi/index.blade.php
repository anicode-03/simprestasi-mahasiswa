<section id="verifikasiTab" class="hidden space-y-8">
    <div class="flex items-center justify-between mb-2">
        <div>
            <h3 class="text-xl font-black text-slate-800">Menunggu Verifikasi</h3>
            <p class="text-sm text-slate-400 font-medium">
                Terdapat <span class="text-primary font-bold"
                    id="pendingCount">{{ isset($prestasiPending) ? $prestasiPending->count() : 0 }}</span> pengajuan
                prestasi baru mahasiswa.
            </p>
        </div>
        {{-- <div class="flex space-x-3">
            <button onclick="loadVerifikasiData()"
                class="bg-white border border-slate-200 px-4 py-2 rounded-xl text-xs font-bold text-slate-600 hover:bg-slate-50 transition-all flex items-center space-x-2">
                <i class="fas fa-sync-alt"></i> <span>Refresh</span>
            </button>
        </div> --}}
    </div>

    <div id="verifikasiContainer" class="grid grid-cols-1 gap-8">
        @forelse($prestasiPending ?? [] as $prestasi)
            <!-- ====== CARD VERIFIKASI ====== -->
            <div class="bg-white verif-card rounded-[2.5rem] card-shadow overflow-hidden"
                id="prestasi-{{ $prestasi->id }}">
                <!-- Header strip -->
                <div
                    class="bg-gradient-to-r from-amber-400/10 to-orange-400/5 border-b border-amber-100 px-8 py-4 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <span class="w-2.5 h-2.5 rounded-full bg-amber-400 animate-pulse"></span>
                        <span class="text-[11px] font-black text-amber-600 uppercase tracking-widest">Menunggu
                            Verifikasi</span>
                        <span class="text-[10px] text-slate-400 font-medium">
                            · Diajukan {{ $prestasi->created_at ? $prestasi->created_at->format('d M Y, H:i') : '-' }}
                            WIB
                        </span>
                    </div>
                    <span
                        class="text-[10px] font-black text-slate-400 bg-white border border-slate-200 px-3 py-1 rounded-full">
                        #VRF-{{ $prestasi->created_at ? $prestasi->created_at->format('Y') : date('Y') }}-{{ str_pad($prestasi->id, 3, '0', STR_PAD_LEFT) }}
                    </span>
                </div>

                <div class="p-8 space-y-7">
                    <!-- ROW 1: Profil + Judul Prestasi -->
                    <div class="flex flex-col lg:flex-row gap-8">
                        <!-- Foto & Identitas Mahasiswa -->
                        <div class="flex gap-5 shrink-0">
                            <div class="relative">
                                <div
                                    class="w-24 h-24 bg-slate-100 rounded-2xl overflow-hidden border-2 border-white shadow-lg">
                                    <img src="{{ $prestasi->mahasiswa->avatar_url ?? 'https://ui-avatars.com/api/?name=' . urlencode($prestasi->mahasiswa->user->name ?? 'User') . '&size=96&background=random' }}"
                                        class="w-full h-full object-cover" alt="Foto Mahasiswa">
                                </div>
                            </div>
                            <div class="flex flex-col justify-center gap-2">
                                <div>
                                    <h4 class="text-xl font-black text-slate-800 leading-tight">
                                        {{ $prestasi->mahasiswa->user->name ?? 'Nama Tidak Diketahui' }}
                                    </h4>
                                    <div class="flex items-center gap-2 mt-1 flex-wrap">
                                        <span
                                            class="text-xs font-mono font-bold text-primary bg-blue-50 px-2 py-0.5 rounded-lg border border-blue-100">
                                            {{ $prestasi->mahasiswa->nim ?? 'NIM Tidak Ada' }}
                                        </span>
                                        <span class="text-slate-300 text-xs">|</span>
                                        <span
                                            class="text-xs font-bold text-slate-500">{{ $prestasi->mahasiswa->prodi ?? '-' }}</span>
                                        <span class="text-slate-300 text-xs">|</span>
                                        <span
                                            class="text-xs font-bold text-slate-500">{{ $prestasi->mahasiswa->jurusan ?? '-' }}</span>
                                    </div>
                                    <div class="flex items-center gap-2 mt-1.5">
                                        <span class="text-[10px] font-bold text-slate-400">
                                            <i class="fas fa-chalkboard-teacher mr-1"></i>Dosen Pembimbing:
                                        </span>
                                        <span class="text-[10px] font-extrabold text-slate-600">
                                            {{ $prestasi->dosen_pembimbing ?? 'Tidak ada' }}
                                        </span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Judul Kompetisi -->
                        <div
                            class="flex-1 bg-primary/5 border border-primary/10 rounded-2xl p-5 flex flex-col justify-center">
                            <p class="text-[9px] font-black text-primary uppercase tracking-widest mb-1.5">Nama
                                Kompetisi / Kegiatan</p>
                            <h5 class="text-lg font-extrabold text-slate-800 leading-tight mb-2">
                                {{ $prestasi->capaian->nama_capaian ?? '' }} {{ $prestasi->nama_kompetisi }}
                            </h5>
                            <p class="text-[10px] text-slate-500 font-medium">
                                <i class="fas fa-building mr-1"></i>Penyelenggara:
                                <span class="font-bold text-slate-700">{{ $prestasi->penyelenggara ?? '-' }}</span>
                            </p>
                        </div>
                    </div>

                    <!-- SECTION DETAIL LENGKAP (accordion) -->
                    <div>
                        <div class="accordion-toggle flex items-center justify-between cursor-pointer py-2 group"
                            onclick="toggleAccordion('acc{{ $prestasi->id }}')">
                            <div class="detail-section-title flex-1 mr-4" style="margin-bottom:0">
                                <i class="fas fa-list-ul text-primary"></i>
                                <span>Detail Lengkap Prestasi</span>
                            </div>
                            <div
                                class="w-7 h-7 rounded-full bg-slate-100 group-hover:bg-primary group-hover:text-white flex items-center justify-center transition-all">
                                <i class="fas fa-chevron-down chevron-icon text-[10px] text-slate-500 group-hover:text-white"
                                    id="chevron-acc{{ $prestasi->id }}"></i>
                            </div>
                        </div>

                        <div class="accordion-body mt-4 space-y-5" id="acc{{ $prestasi->id }}">
                            <!-- Grid info chips -->
                            <div class="grid grid-cols-2 md:grid-cols-4 lg:grid-cols-5 gap-3">

                                {{-- Capaian --}}
                                <div class="info-chip">
                                    <span class="info-chip-label"><i class="fas fa-medal mr-1"></i>Capaian</span>
                                    <span class="info-chip-value" style="color: #4338ca !important;">
                                        @if ($prestasi->capaian && str_contains(strtolower($prestasi->capaian->nama_capaian), 'juara 1'))
                                            🥇 {{ $prestasi->capaian->nama_capaian }}
                                        @elseif($prestasi->capaian && str_contains(strtolower($prestasi->capaian->nama_capaian), 'juara 2'))
                                            🥈 {{ $prestasi->capaian->nama_capaian }}
                                        @elseif($prestasi->capaian && str_contains(strtolower($prestasi->capaian->nama_capaian), 'juara 3'))
                                            🥉 {{ $prestasi->capaian->nama_capaian }}
                                        @else
                                            {{ $prestasi->capaian->nama_capaian ?? '-' }}
                                        @endif
                                    </span>
                                </div>

                                {{-- Kategori --}}
                                <div class="info-chip">
                                    <span class="info-chip-label"><i class="fas fa-tags mr-1"></i>Kategori</span>
                                    <span class="info-chip-value" style="color: #0f766e !important;">
                                        {{ $prestasi->kategori->nama_kategori ?? '-' }}
                                    </span>
                                </div>

                                {{-- Tingkat - dengan warna berdasarkan tingkat --}}
                                <div class="info-chip">
                                    <span class="info-chip-label"><i class="fas fa-globe mr-1"></i>Tingkat</span>
                                    @php
                                        $tingkatNama = strtolower($prestasi->tingkat->nama_tingkat ?? '');
                                        if (str_contains($tingkatNama, 'internasional')) {
                                            $tingkatColor = '#6d28d9'; // purple
                                        } elseif (str_contains($tingkatNama, 'nasional')) {
                                            $tingkatColor = '#047857'; // emerald
                                        } elseif (str_contains($tingkatNama, 'provinsi')) {
                                            $tingkatColor = '#1d4ed8'; // blue
                                        } elseif (str_contains($tingkatNama, 'kabupaten')) {
                                            $tingkatColor = '#b45309'; // amber
                                        } else {
                                            $tingkatColor = '#475569'; // slate
                                        }
                                    @endphp
                                    <span class="info-chip-value" style="color: {{ $tingkatColor }} !important;">
                                        {{ $prestasi->tingkat->nama_tingkat ?? '-' }}
                                    </span>
                                </div>

                                {{-- Tanggal --}}
                                <div class="info-chip">
                                    <span class="info-chip-label"><i class="fas fa-calendar mr-1"></i>Tanggal</span>
                                    <span class="info-chip-value" style="color: #0f172a !important;">
                                        {{ $prestasi->tanggal_pelaksanaan ? \Carbon\Carbon::parse($prestasi->tanggal_pelaksanaan)->format('d M Y') : '-' }}
                                    </span>
                                </div>

                                {{-- Lokasi --}}
                                <div class="info-chip">
                                    <span class="info-chip-label"><i
                                            class="fas fa-map-marker-alt mr-1"></i>Lokasi</span>
                                    <span class="info-chip-value" style="color: #be123c !important;">
                                        {{ $prestasi->lokasi ?? '-' }}
                                    </span>
                                </div>
                            </div>

                            <!-- Deskripsi mahasiswa -->
                            @if ($prestasi->deskripsi)
                                <div>
                                    <p class="detail-section-title">
                                        <i class="fas fa-align-left text-primary"></i>Deskripsi yang Diisi Mahasiswa
                                    </p>
                                    <div class="desc-box">
                                        "{{ $prestasi->deskripsi }}"
                                    </div>
                                </div>
                            @endif

                            <!-- Dokumen yang diupload -->
                            @php
                                // Query ulang untuk memastikan semua data terambil
                                $allBuktis = \App\Models\BuktiPrestasi::where('prestasi_id', $prestasi->id)->get();
                            @endphp

                            @if ($allBuktis && $allBuktis->count() > 0)
                                <div>
                                    <p class="detail-section-title">
                                        <i class="fas fa-paperclip text-primary"></i>Dokumen & Berkas yang Diupload
                                        ({{ $allBuktis->count() }} file)
                                    </p>
                                    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-3 gap-3">
                                        @foreach ($allBuktis as $bukti)
                                            @php
                                                // Dapatkan informasi file
                                                $filePath = str_replace('\\', '/', $bukti->file_path);
                                                $namaFile = basename($filePath);
                                                $ext = strtolower(pathinfo($filePath, PATHINFO_EXTENSION));
                                                $tipeFile = $bukti->tipe_file ?? '';

                                                // Tentukan URL file
                                                if (str_starts_with($filePath, 'storage/')) {
                                                    $fileUrl = asset($filePath);
                                                } elseif (Str::startsWith($filePath, 'public/')) {
                                                    $fileUrl = asset(
                                                        Str::replaceFirst('public/', 'storage/', $filePath),
                                                    );
                                                } else {
                                                    $fileUrl = asset('storage/' . $filePath);
                                                }

                                                // Tentukan apakah file bisa dipreview
                                                $isImage = in_array($ext, [
                                                    'jpg',
                                                    'jpeg',
                                                    'png',
                                                    'gif',
                                                    'webp',
                                                    'bmp',
                                                    'svg',
                                                ]);
                                                $isPDF = $ext === 'pdf';

                                                // Tampilkan tipe file yang readable
                                                if ($tipeFile) {
                                                    $typeLabel = ucfirst($tipeFile);
                                                } elseif ($isImage) {
                                                    $typeLabel = 'Gambar';
                                                } elseif ($isPDF) {
                                                    $typeLabel = 'PDF';
                                                } else {
                                                    $typeLabel = 'File';
                                                }

                                                // Warna ikon berdasarkan tipe
                                                if ($isPDF) {
                                                    $iconBg = 'bg-rose-100 text-rose-600';
                                                } elseif ($isImage) {
                                                    $iconBg = 'bg-blue-100 text-blue-600';
                                                } else {
                                                    $iconBg = 'bg-slate-100 text-slate-600';
                                                }

                                                // Tentukan aksi klik
                                                if ($isImage) {
                                                    $onclick = "previewImg('{$fileUrl}', '{$namaFile}')";
                                                } elseif ($isPDF) {
                                                    $onclick = "openPDF('{$fileUrl}', '{$namaFile}')";
                                                } else {
                                                    $onclick = "window.open('{$fileUrl}', '_blank')";
                                                }
                                            @endphp

                                            <div class="doc-file-card" onclick="{{ $onclick }}"
                                                title="Klik untuk melihat file">
                                                {{-- ✅ THUMBNAIL UNTUK GAMBAR --}}
                                                @if ($isImage)
                                                    <div
                                                        class="w-10 h-10 rounded-lg overflow-hidden border border-slate-200 shadow-sm shrink-0">
                                                        <img src="{{ $fileUrl }}"
                                                            class="w-full h-full object-cover"
                                                            alt="{{ $namaFile }}"
                                                            onerror="this.style.display='none'; this.parentElement.querySelector('.fallback-icon').style.display='flex';">
                                                        <div class="fallback-icon w-full h-full rounded-lg {{ $iconBg }} flex items-center justify-center text-sm"
                                                            style="display: none;">
                                                            <i class="fas fa-image"></i>
                                                        </div>
                                                    </div>
                                                @else
                                                    <div class="doc-file-icon {{ $iconBg }}">
                                                        <i class="fas {{ $isPDF ? 'fa-file-pdf' : 'fa-file' }}"></i>
                                                    </div>
                                                @endif

                                                <div class="flex-1 min-w-0">
                                                    <p class="text-xs font-bold text-slate-800 truncate">
                                                        {{ $namaFile }}</p>
                                                    <p class="text-[10px] text-slate-400 font-medium mt-0.5">
                                                        @if ($ext)
                                                            {{ strtoupper($ext) }} ·
                                                        @endif
                                                        {{ $typeLabel }}
                                                        @if ($tipeFile)
                                                            · {{ $tipeFile }}
                                                        @endif
                                                    </p>
                                                </div>

                                                {{-- Ikon aksi --}}
                                                <i
                                                    class="fas {{ $isImage ? 'fa-eye' : ($isPDF ? 'fa-eye' : 'fa-external-link-alt') }} text-slate-300 hover:text-primary text-sm"></i>
                                            </div>
                                        @endforeach
                                    </div>
                                </div>
                            @else
                                <div>
                                    <p class="detail-section-title">
                                        <i class="fas fa-paperclip text-primary"></i>Dokumen & Berkas yang Diupload
                                    </p>
                                    <div
                                        class="p-6 bg-slate-50 rounded-2xl border border-dashed border-slate-300 text-center">
                                        <i class="fas fa-file-upload text-3xl text-slate-300 mb-2 block"></i>
                                        <p class="text-xs text-slate-400">Tidak ada berkas yang diupload</p>
                                    </div>
                                </div>
                            @endif

                            <!-- Link Pendukung -->
                            @if ($prestasi->link_pendukung)
                                <div>
                                    <p class="detail-section-title">
                                        <i class="fas fa-link text-primary"></i>Link Pendukung
                                    </p>
                                    <a href="{{ $prestasi->link_pendukung }}" target="_blank"
                                        class="inline-flex items-center gap-2 text-primary text-sm font-bold hover:underline">
                                        <i class="fas fa-external-link-alt"></i>
                                        <span>{{ $prestasi->link_pendukung }}</span>
                                    </a>
                                </div>
                            @endif

                            <!-- Catatan Admin (sebelumnya) -->
                            @if ($prestasi->catatan_admin)
                                <div>
                                    <p class="detail-section-title">
                                        <i class="fas fa-history text-amber-600"></i>Catatan Sebelumnya
                                    </p>
                                    <div class="p-4 bg-amber-50 rounded-2xl border border-amber-100">
                                        <p class="text-xs text-amber-700">{{ $prestasi->catatan_admin }}</p>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Action Buttons -->
                <div
                    class="bg-slate-50 border-t border-slate-100 px-8 py-5 flex flex-col sm:flex-row items-center justify-between gap-4">
                    <div class="flex items-center gap-2 text-xs text-slate-400">
                        <i class="fas fa-clock"></i>
                        <span>Diajukan oleh mahasiswa pada
                            <strong class="text-slate-600">
                                {{ $prestasi->created_at ? $prestasi->created_at->format('d M Y, H:i') : '-' }} WIB
                            </strong>
                        </span>
                    </div>
                    <div class="flex gap-3 shrink-0">
                        <button onclick="verifikasiAction('revisi', {{ $prestasi->id }})"
                            class="btn-action bg-slate-700 text-white px-6 py-3 rounded-2xl font-black text-xs shadow-lg shadow-slate-700/20 uppercase tracking-widest flex items-center gap-2">
                            <i class="fas fa-redo-alt"></i> Minta Revisi
                        </button>
                        <button onclick="verifikasiAction('ditolak', {{ $prestasi->id }})"
                            class="btn-action bg-rose-500 text-white px-6 py-3 rounded-2xl font-black text-xs shadow-lg shadow-rose-500/20 uppercase tracking-widest flex items-center gap-2">
                            <i class="fas fa-times"></i> Tolak
                        </button>
                        <button onclick="verifikasiAction('disetujui', {{ $prestasi->id }})"
                            class="btn-action bg-emerald-500 text-white px-7 py-3 rounded-2xl font-black text-xs shadow-lg shadow-emerald-500/20 uppercase tracking-widest flex items-center gap-2">
                            <i class="fas fa-check"></i> Setujui
                        </button>
                    </div>
                </div>
            </div>
        @empty
            <div class="text-center py-20 col-span-full">
                <i class="fas fa-check-circle text-5xl text-emerald-300 mb-4 block"></i>
                <p class="text-slate-400 text-lg font-medium">Tidak ada pengajuan yang menunggu verifikasi</p>
                <p class="text-slate-300 text-sm mt-1">Semua prestasi sudah diverifikasi</p>
            </div>
        @endforelse
    </div>
</section>

<!-- Modal Catatan -->
<div id="modalCatatan"
    class="modal-overlay fixed inset-0 bg-black/50 backdrop-blur-sm z-50 hidden flex items-center justify-center p-4">
    <div class="modal-box bg-white rounded-[2rem] shadow-2xl w-full max-w-md">
        <div class="flex items-center justify-between p-8 pb-0">
            <div>
                <h3 id="catatanModalTitle" class="text-xl font-black text-slate-800">Konfirmasi Tindakan</h3>
                <p class="text-xs text-slate-400 font-medium mt-1">Berikan catatan untuk tindakan ini.</p>
            </div>
            <button onclick="closeCatatanModal()"
                class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-slate-200 transition-all">
                <i class="fas fa-times"></i>
            </button>
        </div>
        <div class="p-8 space-y-4">
            <div>
                <label class="block text-xs font-black text-slate-500 uppercase tracking-widest mb-2">Catatan <span
                        class="text-rose-500">*</span></label>
                <textarea id="catatanText" class="form-input h-32" placeholder="Masukkan alasan atau catatan untuk mahasiswa..."
                    required></textarea>
                <p class="text-[10px] text-slate-400 mt-1">Catatan ini akan ditampilkan ke mahasiswa</p>
            </div>
            <input type="hidden" id="currentPrestasiId">
            <input type="hidden" id="currentAction">
        </div>
        <div class="px-8 pb-8 flex gap-3">
            <button onclick="closeCatatanModal()"
                class="flex-1 py-3 border border-slate-200 rounded-2xl text-sm font-bold text-slate-600 hover:bg-slate-50 transition-all">Batal</button>
            <button onclick="executeAction()" id="confirmActionBtn"
                class="flex-1 py-3 bg-primary text-white rounded-2xl text-sm font-black hover:bg-blue-900 transition-all shadow-lg shadow-blue-100">Konfirmasi</button>
        </div>
    </div>
</div>

<!-- Modal Preview Gambar -->
<div id="imgPreviewModal" class="fixed inset-0 z-[9999] hidden flex items-center justify-center p-4"
    style="background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(8px);" onclick="closeImgPreview()">
    <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-5xl overflow-hidden flex flex-col"
        style="max-height: 90vh; height: 85vh;" onclick="event.stopPropagation()">

        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 shrink-0">
            <div>
                <h3 class="text-lg font-black text-slate-800" id="imgPreviewTitle">Preview Gambar</h3>
                <p class="text-xs text-slate-400" id="imgPreviewFileName"></p>
            </div>
            <div class="flex items-center gap-2">
                <a id="imgDownloadBtn" href="#" download
                    class="px-4 py-2 bg-primary text-white rounded-xl text-xs font-bold hover:bg-blue-900 transition-all flex items-center gap-2">
                    <i class="fas fa-download"></i> Download
                </a>
                <button onclick="closeImgPreview()"
                    class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-red-50 hover:text-red-500 transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        {{-- Body - Full Height dengan background gelap untuk gambar --}}
        <div class="flex-1 bg-slate-900 flex items-center justify-center"
            style="height: calc(100% - 60px); overflow: hidden; position: relative;">
            {{-- Loading --}}
            <div id="imgLoading" class="flex items-center justify-center h-full">
                <div class="text-center">
                    <i class="fas fa-spinner fa-spin text-4xl text-slate-500 mb-3"></i>
                    <p class="text-slate-400">Memuat Gambar...</p>
                </div>
            </div>
            {{-- Gambar --}}
            <img id="imgPreviewSrc" src="" alt="Preview" class="max-w-full max-h-full object-contain"
                style="display: none;"
                onload="document.getElementById('imgLoading').style.display='none'; this.style.display='block';"
                onerror="document.getElementById('imgLoading').innerHTML='<div class=\'text-center\'><i class=\'fas fa-exclamation-triangle text-4xl text-slate-500 mb-3\'></i><p class=\'text-slate-400\'>Gagal memuat gambar</p></div>';">
        </div>
    </div>
</div>

<!-- Modal PDF Viewer -->
<div id="modalPDF" class="fixed inset-0 z-[9999] hidden flex items-center justify-center p-4"
    style="background: rgba(15, 23, 42, 0.5); backdrop-filter: blur(8px);" onclick="closePDFModal()">
    <div class="bg-white rounded-[2rem] shadow-2xl w-full max-w-5xl overflow-hidden flex flex-col"
        style="max-height: 90vh; height: 85vh;" onclick="event.stopPropagation()">

        {{-- Header --}}
        <div class="flex items-center justify-between px-6 py-4 border-b border-slate-100 shrink-0">
            <div>
                <h3 class="text-lg font-black text-slate-800" id="pdfTitle">Preview PDF</h3>
                <p class="text-xs text-slate-400" id="pdfFileName"></p>
            </div>
            <div class="flex items-center gap-2">
                <a id="pdfDownloadBtn" href="#" target="_blank"
                    class="px-4 py-2 bg-primary text-white rounded-xl text-xs font-bold hover:bg-blue-900 transition-all flex items-center gap-2">
                    <i class="fas fa-external-link-alt"></i> Buka di Tab Baru
                </a>
                <button onclick="closePDFModal()"
                    class="w-10 h-10 rounded-full bg-slate-100 flex items-center justify-center text-slate-500 hover:bg-red-50 hover:text-red-500 transition-all">
                    <i class="fas fa-times"></i>
                </button>
            </div>
        </div>

        {{-- Body - Full Height --}}
        <div class="flex-1" style="height: calc(100% - 60px); overflow: hidden;">
            {{-- Loading --}}
            <div id="pdfLoading" class="flex items-center justify-center h-full">
                <div class="text-center">
                    <i class="fas fa-spinner fa-spin text-4xl text-slate-300 mb-3"></i>
                    <p class="text-slate-400">Memuat PDF...</p>
                </div>
            </div>
            {{-- Iframe --}}
            <iframe id="pdfViewer" src="" width="100%" height="100%"
                style="border: none; display: none; min-height: 500px;"
                onload="document.getElementById('pdfLoading').style.display='none'; this.style.display='block';">
            </iframe>
        </div>
    </div>
</div>
