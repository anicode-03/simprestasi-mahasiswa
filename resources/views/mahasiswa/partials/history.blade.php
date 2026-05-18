<!-- HISTORY TAB -->
<div id="subtab-history" role="tabpanel" class="hidden h-full overflow-y-auto">
    <div class="bg-white rounded-[2.5rem] border border-slate-200 shadow-sm overflow-hidden" style="min-height: 500px;">
        {{-- SCROLL AREA --}}
        <div class="overflow-y-auto" style="height: calc(100vh - 220px); min-height: 400px;">
            <table class="w-full text-left" aria-label="Riwayat pengajuan prestasi">
                <thead class="sticky top-0 z-20">
                    <tr class="bg-slate-50 border-b-2 border-slate-200">
                        <th class="px-5 py-3.5 text-[10px] font-bold text-slate-500 uppercase tracking-wider w-[35%]">
                            Kompetisi</th>
                        <th
                            class="px-3 py-3.5 text-[10px] font-bold text-slate-500 uppercase tracking-wider text-center w-[12%]">
                            Capaian</th>
                        <th
                            class="px-3 py-3.5 text-[10px] font-bold text-slate-500 uppercase tracking-wider text-center w-[12%]">
                            Tingkat</th>
                        <th
                            class="px-3 py-3.5 text-[10px] font-bold text-slate-500 uppercase tracking-wider text-center w-[13%]">
                            Status</th>
                        <th
                            class="px-3 py-3.5 text-[10px] font-bold text-slate-500 uppercase tracking-wider text-center w-[13%]">
                            Catatan</th>
                        <th
                            class="px-3 py-3.5 text-[10px] font-bold text-slate-500 uppercase tracking-wider text-center w-[15%]">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($prestasi as $item)
                        @php
                            // Data untuk popup detail
                            $detailData = [
                                'id' => $item->id,
                                'nama_kompetisi' => $item->nama_kompetisi,
                                'penyelenggara' => $item->penyelenggara,
                                'lokasi' => $item->lokasi,
                                'tanggal_pelaksanaan' => $item->tanggal_pelaksanaan
                                    ? $item->tanggal_pelaksanaan->format('d F Y')
                                    : '-',
                                'deskripsi' => $item->deskripsi,
                                'dosen_pembimbing' => $item->dosen_pembimbing,
                                'status' => $item->status,
                                'nama' => $item->mahasiswa->user->name ?? '',
                                'nim' => $item->mahasiswa->nim ?? '',
                                'jurusan' => $item->mahasiswa->jurusan ?? '',
                                'link_pendukung' => $item->link_pendukung ?? '',
                                'prodi' => $item->mahasiswa->prodi ?? ($item->mahasiswa->jurusan ?? ''),
                                'capaian' => $item->capaian->nama_capaian ?? '',
                                'tingkat' => $item->tingkat->nama_tingkat ?? '',
                                'buktis' => $item->buktis
                                    ->map(function ($b) {
                                        return [
                                            'id' => $b->id,
                                            'file_path' => $b->file_path,
                                            'tipe_file' => $b->tipe_file,
                                        ];
                                    })
                                    ->values()
                                    ->toArray(),
                            ];

                            // Data untuk modal update
                            $updateData = [
                                'id' => $item->id,
                                'nama_kompetisi' => $item->nama_kompetisi,
                                'penyelenggara' => $item->penyelenggara,
                                'tanggal_pelaksanaan' => $item->tanggal_pelaksanaan
                                    ? $item->tanggal_pelaksanaan->format('Y-m-d')
                                    : '',
                                'kategori_id' => $item->kategori_id,
                                'tingkat_id' => $item->tingkat_id,
                                'capaian_id' => $item->capaian_id,
                                'dosen_pembimbing' => $item->dosen_pembimbing,
                                'lokasi' => $item->lokasi,
                                'link_pendukung' => $item->link_pendukung,
                                'deskripsi' => $item->deskripsi,
                                'buktis' => $item->buktis
                                    ->map(function ($b) {
                                        return [
                                            'id' => $b->id,
                                            'name' => basename(str_replace('\\', '/', $b->file_path)),
                                            'path' => str_replace('\\', '/', $b->file_path),
                                            'url' => asset('storage/' . str_replace('\\', '/', $b->file_path)),
                                        ];
                                    })
                                    ->values()
                                    ->toArray(),
                            ];
                        @endphp

                        <tr class="border-b border-slate-50 hover:bg-slate-50/50 transition-colors">
                            {{-- Kompetisi --}}
                            <td class="px-5 py-3">
                                <p class="text-sm font-semibold text-slate-800 leading-snug">{{ $item->nama_kompetisi }}
                                </p>
                                <p class="text-[11px] text-slate-400 mt-0.5">
                                    {{ $item->penyelenggara }} ·
                                    {{ \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->format('d/m/Y') }}
                                </p>
                            </td>
                            {{-- Capaian --}}
                            <td class="px-3 py-3 text-center">
                                <span
                                    class="text-xs font-semibold text-slate-700">{{ $item->capaian->nama_capaian ?? '-' }}</span>
                            </td>
                            {{-- Tingkat --}}
                            <td class="px-3 py-3 text-center">
                                <span class="text-xs text-slate-600">{{ $item->tingkat->nama_tingkat ?? '-' }}</span>
                            </td>
                            {{-- Status --}}
                            <td class="px-3 py-3 text-center">
                                @php
                                    $status = strtolower($item->status ?? '');
                                    if ($status === 'disetujui') {
                                        $badge = 'bg-emerald-50 text-emerald-600 border-emerald-200';
                                        $text = 'Disetujui';
                                    } elseif ($status === 'ditolak') {
                                        $badge = 'bg-red-50 text-red-600 border-red-200';
                                        $text = 'Ditolak';
                                    } elseif ($status === 'revisi') {
                                        $badge = 'bg-amber-50 text-amber-600 border-amber-200';
                                        $text = 'Revisi';
                                    } else {
                                        $badge = 'bg-slate-100 text-slate-500 border-slate-200';
                                        $text = 'Pending';
                                    }
                                @endphp
                                <span
                                    class="inline-block px-2 py-0.5 rounded-md text-[10px] font-bold border {{ $badge }}">{{ $text }}</span>
                            </td>
                            {{-- Catatan - Ikon selalu muncul di tengah --}}
                            <td class="px-3 py-3 text-center">
                                @if ($item->catatan_admin && in_array($item->status, ['revisi', 'ditolak']))
                                    <button onclick="showCatatanDetail(event, '{{ $item->id }}')"
                                        class="w-8 h-8 flex items-center justify-center rounded-lg text-amber-500 hover:bg-amber-50 transition-all mx-auto"
                                        title="Lihat catatan admin">
                                        <i class="fas fa-sticky-note text-base"></i>
                                    </button>
                                @else
                                    <span class="text-slate-300">-</span>
                                @endif
                            </td>
                            {{-- Aksi - Semua tombol muncul, yang tidak bisa diakses dalam keadaan disabled --}}
                            <td class="px-3 py-3">
                                <div class="flex items-center justify-center gap-1.5">
                                    {{-- Lihat Detail (selalu aktif) --}}
                                    <button type="button" data-detail="{{ base64_encode(json_encode($detailData)) }}"
                                        onclick="showDetailPopup(JSON.parse(atob(this.getAttribute('data-detail'))))"
                                        class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-blue-500 hover:bg-blue-50 transition-all"
                                        title="Lihat detail">
                                        <i class="fas fa-eye"></i>
                                    </button>

                                    {{-- Update (disabled jika status disetujui atau ditolak) --}}
                                    @php
                                        $canUpdate = in_array($item->status, ['revisi', 'pending']);
                                    @endphp
                                    <button type="button" data-update="{{ base64_encode(json_encode($updateData)) }}"
                                        onclick="{{ $canUpdate ? 'openUpdateModal(JSON.parse(atob(this.getAttribute(\'data-update\'))))' : 'return false;' }}"
                                        class="w-8 h-8 flex items-center justify-center rounded-lg transition-all {{ $canUpdate ? 'text-slate-400 hover:text-blue-500 hover:bg-blue-50 cursor-pointer' : 'text-slate-300 cursor-not-allowed opacity-50' }}"
                                        title="{{ $canUpdate ? 'Update' : 'Tidak dapat diupdate (status ' . $item->status . ')' }}"
                                        {{ !$canUpdate ? 'disabled' : '' }}>
                                        <i class="fas fa-pen"></i>
                                    </button>

                                    {{-- Hapus (disabled jika status disetujui) --}}
                                    @php
                                        $canDelete = $item->status !== 'disetujui';
                                    @endphp
                                    @if ($canDelete)
                                        <button type="button"
                                            onclick="confirmDeletePrestasi('{{ route('mahasiswa.prestasi.destroy', $item->id) }}', '{{ addslashes($item->nama_kompetisi) }}', '{{ $item->status }}')"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-400 hover:text-red-500 hover:bg-red-50 transition-all transform hover:scale-110 duration-200"
                                            title="Hapus Prestasi">
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    @else
                                        <button type="button"
                                            class="w-8 h-8 flex items-center justify-center rounded-lg text-slate-300 cursor-not-allowed opacity-50"
                                            title="Tidak dapat dihapus (status sudah disetujui)" disabled>
                                            <i class="fas fa-trash-alt"></i>
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-20">
                                <div class="flex flex-col items-center">
                                    <div
                                        class="w-16 h-16 bg-slate-100 rounded-2xl flex items-center justify-center mb-4">
                                        <i class="fas fa-trophy text-2xl text-slate-300"></i>
                                    </div>
                                    <p class="text-slate-400 font-semibold">Belum ada prestasi</p>
                                    <p class="text-xs text-slate-300 mt-1">Riwayat pengajuan akan muncul di sini</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($prestasi->hasPages())
            <div class="px-5 py-3 border-t border-slate-100 bg-slate-50/50 flex justify-center">
                {{ $prestasi->links() }}
            </div>
        @endif
    </div>
</div>
