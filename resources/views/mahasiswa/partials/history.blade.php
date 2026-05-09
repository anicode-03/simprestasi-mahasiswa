<!-- HISTORY TAB -->
<div id="subtab-history" role="tabpanel" class="hidden flex-1 overflow-y-auto custom-scroll pb-10"
    style="overflow: visible;">
    <div class="bg-white rounded-[2.5rem] border border-slate-200 overflow-hidden shadow-sm">
        <div class="overflow-x-auto overflow-y-auto max-h-[600px]">
            <table class="w-full text-left" aria-label="Riwayat pengajuan prestasi">
                <thead class="sticky top-0 z-10">
                    <tr class="bg-slate-50 border-b border-slate-200">
                        <th scope="col"
                            class="px-6 py-4 text-[10px] font-black text-blue-900/40 uppercase tracking-widest">
                            Kompetisi</th>
                        <th scope="col"
                            class="px-4 py-4 text-[10px] font-black text-blue-900/40 uppercase tracking-widest text-center">
                            Capaian</th>
                        <th scope="col"
                            class="px-4 py-4 text-[10px] font-black text-blue-900/40 uppercase tracking-widest text-center">
                            Tingkat</th>
                        <th scope="col"
                            class="px-4 py-4 text-[10px] font-black text-blue-900/40 uppercase tracking-widest text-center">
                            Status</th>
                        <th scope="col"
                            class="px-4 py-4 text-[10px] font-black text-blue-900/40 uppercase tracking-widest text-center">
                            Catatan</th>
                        <th scope="col"
                            class="px-4 py-4 text-[10px] font-black text-blue-900/40 uppercase tracking-widest text-center">
                            Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100">
                    @forelse($prestasi as $item)
                        <tr
                            class="hover:bg-blue-50/30 transition group
                            {{ $item->status === 'revisi' ? 'bg-amber-50/20' : '' }}
                            {{ $item->status === 'ditolak' ? 'bg-rose-50/20' : '' }}
                            {{ $item->status === 'disetujui' ? 'bg-emerald-50/20' : '' }}">

                            {{-- KOLOM 1: Informasi Kompetisi --}}
                            <td class="px-6 py-4">
                                <div class="flex items-start gap-3">
                                    {{-- Status indicator --}}
                                    <div class="mt-0.5 shrink-0">
                                        @if ($item->status === 'revisi')
                                            <span class="w-2.5 h-2.5 rounded-full bg-amber-400 inline-block"
                                                title="Perlu revisi"></span>
                                        @elseif($item->status === 'ditolak')
                                            <span class="w-2.5 h-2.5 rounded-full bg-rose-400 inline-block"
                                                title="Ditolak"></span>
                                        @elseif($item->status === 'disetujui')
                                            <span class="w-2.5 h-2.5 rounded-full bg-emerald-400 inline-block"
                                                title="Disetujui"></span>
                                        @else
                                            <span class="w-2.5 h-2.5 rounded-full bg-slate-300 inline-block"
                                                title="Pending"></span>
                                        @endif
                                    </div>
                                    <div class="min-w-0">
                                        <p class="text-sm font-bold text-slate-800 truncate">{{ $item->nama_kompetisi }}
                                        </p>
                                        <p class="text-[11px] text-slate-400 mt-0.5">
                                            {{ $item->penyelenggara }}
                                            @if ($item->lokasi)
                                                <span class="mx-1">·</span> {{ $item->lokasi }}
                                            @endif
                                            <span class="mx-1">·</span>
                                            {{ \Carbon\Carbon::parse($item->tanggal_pelaksanaan)->format('Y') }}
                                        </p>
                                        {{-- Kategori badge kecil --}}
                                        <span
                                            class="inline-block mt-1.5 px-2 py-0.5 bg-slate-100 text-slate-500 rounded-md text-[10px] font-bold">
                                            {{ $item->kategori->nama_kategori ?? '-' }}
                                        </span>
                                    </div>
                                </div>
                            </td>

                            {{-- KOLOM 2: Capaian --}}
                            <td class="px-4 py-4 text-center">
                                @php
                                    $namaCapaian = strtolower($item->capaian->nama_capaian ?? '');
                                    if (str_contains($namaCapaian, '1') || str_contains($namaCapaian, 'pertama')) {
                                        $warnaBadge = 'bg-yellow-100 text-yellow-700 border-yellow-200';
                                        $iconCapaian = '🥇';
                                    } elseif (str_contains($namaCapaian, '2') || str_contains($namaCapaian, 'kedua')) {
                                        $warnaBadge = 'bg-slate-100 text-slate-600 border-slate-200';
                                        $iconCapaian = '🥈';
                                    } elseif (str_contains($namaCapaian, '3') || str_contains($namaCapaian, 'ketiga')) {
                                        $warnaBadge = 'bg-orange-100 text-orange-700 border-orange-200';
                                        $iconCapaian = '🥉';
                                    } else {
                                        $warnaBadge = 'bg-blue-50 text-blue-600 border-blue-100';
                                        $iconCapaian = '🏅';
                                    }
                                @endphp
                                <span
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-black border {{ $warnaBadge }}">
                                    <span class="text-xs">{{ $iconCapaian }}</span>
                                    {{ $item->capaian->nama_capaian ?? 'N/A' }}
                                </span>
                            </td>

                            {{-- KOLOM 3: Tingkat --}}
                            <td class="px-4 py-4 text-center">
                                @php
                                    $tingkatLower = strtolower($item->tingkat->nama_tingkat ?? '');
                                    if (str_contains($tingkatLower, 'internasional')) {
                                        $tingkatColor = 'bg-purple-100 text-purple-600 border-purple-200';
                                        $tingkatIcon = '🌍';
                                    } elseif (str_contains($tingkatLower, 'nasional')) {
                                        $tingkatColor = 'bg-emerald-100 text-emerald-600 border-emerald-200';
                                        $tingkatIcon = '🇮🇩';
                                    } elseif (str_contains($tingkatLower, 'provinsi')) {
                                        $tingkatColor = 'bg-blue-100 text-blue-600 border-blue-200';
                                        $tingkatIcon = '🏙️';
                                    } elseif (str_contains($tingkatLower, 'kabupaten')) {
                                        $tingkatColor = 'bg-orange-100 text-orange-600 border-orange-200';
                                        $tingkatIcon = '🏘️';
                                    } else {
                                        $tingkatColor = 'bg-slate-100 text-slate-500 border-slate-200';
                                        $tingkatIcon = '📍';
                                    }
                                @endphp
                                <span
                                    class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-[10px] font-bold border {{ $tingkatColor }}">
                                    <span class="text-xs">{{ $tingkatIcon }}</span>
                                    {{ $item->tingkat->nama_tingkat ?? 'N/A' }}
                                </span>
                            </td>

                            {{-- KOLOM 4: Status --}}
                            <td class="px-4 py-4 text-center">
                                @php
                                    $status = strtolower($item->status ?? '');
                                    if ($status === 'pending' || str_contains($status, 'menunggu')) {
                                        $statusColor = 'bg-slate-100 text-slate-500';
                                        $statusIcon = 'fa-clock';
                                        $statusText = 'Pending';
                                    } elseif ($status === 'disetujui' || str_contains($status, 'setuju')) {
                                        $statusColor = 'bg-emerald-100 text-emerald-600';
                                        $statusIcon = 'fa-check-circle';
                                        $statusText = 'Disetujui';
                                    } elseif ($status === 'ditolak' || str_contains($status, 'tolak')) {
                                        $statusColor = 'bg-rose-100 text-rose-600';
                                        $statusIcon = 'fa-times-circle';
                                        $statusText = 'Ditolak';
                                    } elseif ($status === 'revisi') {
                                        $statusColor = 'bg-amber-100 text-amber-600';
                                        $statusIcon = 'fa-redo-alt';
                                        $statusText = 'Revisi';
                                    } else {
                                        $statusColor = 'bg-blue-100 text-blue-600';
                                        $statusIcon = 'fa-info-circle';
                                        $statusText = $item->status;
                                    }
                                @endphp
                                <span
                                    class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-[10px] font-black {{ $statusColor }}">
                                    <i class="fas {{ $statusIcon }} text-[9px]"></i>
                                    {{ $statusText }}
                                </span>
                            </td>

                            {{-- KOLOM 5: Catatan Admin --}}
                            <td class="px-4 py-4 text-center">
                                @if ($item->catatan_admin && in_array($item->status, ['revisi', 'ditolak']))
                                    <button onclick="showCatatanDetail(event, '{{ $item->id }}')"
                                        class="inline-flex items-center justify-center w-9 h-9 rounded-xl transition-all
                                        {{ $item->status === 'revisi' ? 'bg-amber-100 text-amber-600 hover:bg-amber-200' : 'bg-rose-100 text-rose-600 hover:bg-rose-200' }}"
                                        title="Lihat catatan admin">
                                        <i class="fas fa-sticky-note text-sm"></i>
                                    </button>
                                @elseif($item->status === 'disetujui')
                                    <span
                                        class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-emerald-50 text-emerald-400"
                                        title="Disetujui">
                                        <i class="fas fa-check text-sm"></i>
                                    </span>
                                @else
                                    <span class="text-[10px] text-slate-300">-</span>
                                @endif
                            </td>

                            {{-- KOLOM 6: Aksi --}}
                            <td class="px-4 py-4 text-center">
                                <div class="flex items-center justify-center gap-1.5">
                                    {{-- Tombol Update --}}
                                    @if (in_array($item->status, ['revisi', 'pending']))
                                        <button type="button"
                                            onclick="openUpdateModal({{ json_encode([
                                                'id' => $item->id,
                                                'nama_kompetisi' => $item->nama_kompetisi,
                                                'penyelenggara' => $item->penyelenggara,
                                                'tanggal_pelaksanaan' => $item->tanggal_pelaksanaan ? $item->tanggal_pelaksanaan->format('Y-m-d') : '',
                                                'kategori_id' => $item->kategori_id,
                                                'tingkat_id' => $item->tingkat_id,
                                                'capaian_id' => $item->capaian_id,
                                                'dosen_pembimbing' => $item->dosen_pembimbing,
                                                'lokasi' => $item->lokasi,
                                                'link_pendukung' => $item->link_pendukung,
                                                'deskripsi' => $item->deskripsi,
                                                'buktis' => $item->buktis->map(function ($b) {
                                                        return [
                                                            'id' => $b->id,
                                                            'name' => basename(str_replace('\\', '/', $b->file_path)),
                                                            'path' => str_replace('\\', '/', $b->file_path),
                                                            'url' => asset('storage/' . str_replace('\\', '/', $b->file_path)),
                                                        ];
                                                    })->values()->toArray(),
                                            ]) }})"
                                            class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-blue-50 text-blue-600 hover:bg-blue-600 hover:text-white transition-all"
                                            title="Update prestasi">
                                            <i class="fas fa-pen text-xs"></i>
                                        </button>
                                    @endif

                                    {{-- Tombol Hapus --}}
                                    @if ($item->status !== 'disetujui')
                                        <form action="{{ route('mahasiswa.prestasi.destroy', $item->id) }}"
                                            method="POST" class="inline-flex"
                                            onsubmit="return confirm('Hapus prestasi ini?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit"
                                                class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-red-50 text-red-500 hover:bg-red-500 hover:text-white transition-all"
                                                title="Hapus prestasi">
                                                <i class="fas fa-trash-alt text-xs"></i>
                                            </button>
                                        </form>
                                    @else
                                        <span
                                            class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-slate-50 text-slate-300 cursor-not-allowed"
                                            title="Prestasi disetujui">
                                            <i class="fas fa-trash-alt text-xs"></i>
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-20 text-slate-400">
                                <div class="flex flex-col items-center justify-center">
                                    <i class="fas fa-history text-4xl mb-4 opacity-10"></i>
                                    <p class="font-bold text-sm uppercase tracking-widest opacity-40">Belum ada riwayat
                                        prestasi</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if ($prestasi->hasPages())
            <div class="px-6 py-4 border-t border-slate-100 bg-slate-50/50">
                {{ $prestasi->links() }}
            </div>
        @endif
    </div>
</div>
{{-- ⬆️ HISTORY TAB BERAKHIR DISINI ⬆️ --}}
