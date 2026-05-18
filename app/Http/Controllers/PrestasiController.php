<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use App\Models\Kategori;
use App\Models\Tingkat;
use App\Models\Capaian;
use App\Models\BuktiPrestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class PrestasiController extends Controller
{
    public function index()
    {
        $user     = Auth::user();
        $kategori = Kategori::all();
        $tingkat  = Tingkat::all();
        $capaian  = Capaian::all();

        $query = Prestasi::with([
            'mahasiswa.user',
            'kategori',
            'tingkat',
            'capaian',
            'verifier',
        ])->latest();

        if ($user->role === 'mahasiswa') {
            $query->where('mahasiswa_id', $user->mahasiswa->id);
        }

        $prestasi = $query->paginate(10);

        return view('mahasiswa.dashboard', compact('prestasi', 'kategori', 'tingkat', 'capaian'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nama_kompetisi'    => 'required|string|max:255',
            'penyelenggara'     => 'required|string|max:255',
            'kategori_id'       => 'required|exists:kategoris,id',
            'tingkat_id'        => 'required|exists:tingkats,id',
            'capaian_id'        => 'required|exists:capaians,id',
            'tanggal'           => 'required|date',
            'dosen'             => 'nullable|string|max:255',
            'lokasi'            => 'nullable|string|max:255',
            'link_pendukung'    => 'nullable|url|max:255',
            'deskripsi'         => 'nullable|string|max:1000',
            'file_sertifikat.*' => 'nullable|file|mimes:pdf|max:5120',
            'file_foto.*'       => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $prestasi = Prestasi::create([
            'mahasiswa_id'        => $user->mahasiswa->id,
            'kategori_id'         => $request->kategori_id,
            'tingkat_id'          => $request->tingkat_id,
            'capaian_id'          => $request->capaian_id,
            'nama_kompetisi'      => $request->nama_kompetisi,
            'penyelenggara'       => $request->penyelenggara,
            'dosen_pembimbing'    => $request->dosen,
            'lokasi'              => $request->lokasi,
            'tanggal_pelaksanaan' => $request->tanggal,
            'link_pendukung'      => $request->link_pendukung,
            'deskripsi'           => $request->deskripsi,
            'status'              => 'pending',
        ]);

        if ($request->hasFile('file_sertifikat')) {
            foreach ($request->file('file_sertifikat') as $file) {
                $path = $file->store('bukti/sertifikat', 'public');
                BuktiPrestasi::create([
                    'prestasi_id' => $prestasi->id,
                    'file_path'   => $path,
                    'tipe_file'   => 'sertifikat',
                ]);
            }
        }

        if ($request->hasFile('file_foto')) {
            foreach ($request->file('file_foto') as $file) {
                $path = $file->store('bukti/foto', 'public');
                BuktiPrestasi::create([
                    'prestasi_id' => $prestasi->id,
                    'file_path'   => $path,
                    'tipe_file'   => 'foto',
                ]);
            }
        }

        return redirect()->back()->with([
            'pengajuan_success' => 'Prestasi berhasil diajukan! Menunggu verifikasi admin.',
            'last_section'      => 'pengajuan',
        ]);
    }

    public function show(int $id)
    {
        $prestasi = Prestasi::with([
            'mahasiswa.user',
            'kategori',
            'tingkat',
            'capaian',
            'buktis',
            'verifier',
        ])->findOrFail($id);

        $this->authorizeOwner($prestasi);

        return view('mahasiswa.prestasi.show', compact('prestasi'));
    }

    public function approve(int $id)
    {
        $prestasi = Prestasi::findOrFail($id);

        $prestasi->update([
            'status'      => 'disetujui',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return back()->with('verifikasi_success', 'Prestasi berhasil disetujui.');
    }

    public function reject(Request $request, int $id)
    {
        $request->validate(['catatan_admin' => 'required|string|max:500']);

        $prestasi = Prestasi::findOrFail($id);
        $prestasi->update([
            'status'        => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
            'verified_by'   => Auth::id(),
            'verified_at'   => now(),
        ]);

        return back()->with('verifikasi_success', 'Prestasi telah ditolak.');
    }

    public function revisi(Request $request, int $id)
    {
        $request->validate(['catatan_admin' => 'required|string|max:500']);

        $prestasi = Prestasi::findOrFail($id);
        $prestasi->update([
            'status'        => 'revisi',
            'catatan_admin' => $request->catatan_admin,
            'verified_by'   => Auth::id(),
            'verified_at'   => now(),
        ]);

        return back()->with('verifikasi_success', 'Prestasi dikembalikan untuk revisi.');
    }

    public function edit(int $id)
    {
        $prestasi = Prestasi::with(['kategori', 'tingkat', 'capaian', 'buktis'])->findOrFail($id);
        $this->authorizeOwner($prestasi);

        return response()->json($prestasi);
    }

    public function update(Request $request, int $id)
    {
        $prestasi = Prestasi::findOrFail($id);
        $this->authorizeOwner($prestasi);

        $request->validate([
            'nama_kompetisi'    => 'required|string|max:255',
            'penyelenggara'     => 'required|string|max:255',
            'kategori_id'       => 'required|exists:kategoris,id',
            'tingkat_id'        => 'required|exists:tingkats,id',
            'capaian_id'        => 'required|exists:capaians,id',
            'tanggal'           => 'required|date',
            'dosen'             => 'nullable|string|max:255',
            'lokasi'            => 'nullable|string|max:255',
            'link_pendukung'    => 'nullable|url|max:255',
            'deskripsi'         => 'nullable|string|max:1000',
            'file_sertifikat.*' => 'nullable|file|mimes:pdf|max:5120',
            'file_foto.*'       => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $prestasi->update([
            'kategori_id'         => $request->kategori_id,
            'tingkat_id'          => $request->tingkat_id,
            'capaian_id'          => $request->capaian_id,
            'nama_kompetisi'      => $request->nama_kompetisi,
            'penyelenggara'       => $request->penyelenggara,
            'dosen_pembimbing'    => $request->dosen,
            'lokasi'              => $request->lokasi,
            'tanggal_pelaksanaan' => $request->tanggal,
            'link_pendukung'      => $request->link_pendukung,
            'deskripsi'           => $request->deskripsi,
            'status'              => 'pending',
        ]);

        if ($request->has('delete_files')) {
            foreach ($request->delete_files as $fileId) {
                $bukti = BuktiPrestasi::find($fileId);
                if ($bukti) {
                    Storage::disk('public')->exists($bukti->file_path)
                        && Storage::disk('public')->delete($bukti->file_path);
                    $bukti->delete();
                }
            }
        }

        if ($request->hasFile('file_sertifikat')) {
            foreach ($request->file('file_sertifikat') as $file) {
                $path = $file->store('bukti/sertifikat', 'public');
                BuktiPrestasi::create(['prestasi_id' => $prestasi->id, 'file_path' => $path, 'tipe_file' => 'sertifikat']);
            }
        }

        if ($request->hasFile('file_foto')) {
            foreach ($request->file('file_foto') as $file) {
                $path = $file->store('bukti/foto', 'public');
                BuktiPrestasi::create(['prestasi_id' => $prestasi->id, 'file_path' => $path, 'tipe_file' => 'foto']);
            }
        }

        return redirect()->route('mahasiswa.dashboard')->with([
            'pengajuan_success' => 'Data prestasi berhasil diperbarui!',
            'last_section'      => 'pengajuan',
        ]);
    }

    public function destroy(int $id)
    {
        $prestasi = Prestasi::with('buktis')->findOrFail($id);
        $this->authorizeOwner($prestasi);

        foreach ($prestasi->buktis as $bukti) {
            Storage::disk('public')->exists($bukti->file_path)
                && Storage::disk('public')->delete($bukti->file_path);
        }

        $prestasi->delete();

        return redirect()->route('mahasiswa.dashboard')->with([
            'pengajuan_success' => 'Data prestasi berhasil dihapus!',
            'last_section'      => 'pengajuan',
        ]);
    }

    private function authorizeOwner(Prestasi $prestasi)
    {
        $user = Auth::user();
        if ($user->role === 'mahasiswa' && $prestasi->mahasiswa_id !== $user->mahasiswa->id) {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }
    }

    // ===================== EXPORT EXCEL =====================
    public function exportExcel(Request $request)
    {
        // ── Query dengan filter ──
        $query = Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat', 'capaian'])->latest();

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_kompetisi', 'like', "%$search%")
                  ->orWhereHas('mahasiswa.user', fn($q2) => $q2->where('name', 'like', "%$search%"))
                  ->orWhereHas('mahasiswa',      fn($q2) => $q2->where('nim',  'like', "%$search%"));
            });
        }

        if ($request->filled('jurusan')) {
            $query->whereHas('mahasiswa', fn($q) => $q->where('jurusan', $request->jurusan));
        }

        if ($request->filled('kategori')) {
            $query->whereHas('kategori', fn($q) => $q->where('nama_kategori', $request->kategori));
        }

        if ($request->filled('tingkat')) {
            $query->whereHas('tingkat', fn($q) => $q->where('nama_tingkat', $request->tingkat));
        }

        if ($request->filled('tahun')) {
            $query->whereYear('tanggal_pelaksanaan', $request->tahun);
        }

        $data = $query->get();

        // ── Spreadsheet ──
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Prestasi');

        $filterDesc = collect([
            $request->jurusan  ? 'Jurusan: '  . $request->jurusan  : null,
            $request->kategori ? 'Kategori: ' . $request->kategori : null,
            $request->tingkat  ? 'Tingkat: '  . $request->tingkat  : null,
            $request->tahun    ? 'Tahun: '    . $request->tahun    : null,
            $request->search   ? 'Cari: '     . $request->search   : null,
        ])->filter()->implode(' | ');

        // Baris 1 — Judul
        $sheet->mergeCells('A1:K1');
        $sheet->setCellValue('A1', 'DATA PRESTASI MAHASISWA' . ($filterDesc ? ' — ' . $filterDesc : ''));
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1e3a8a']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(30);

        // Baris 2 — Sub info
        $sheet->mergeCells('A2:K2');
        $sheet->setCellValue('A2', 'Diekspor pada: ' . now()->format('d/m/Y H:i') . '   |   Total data: ' . $data->count() . ' baris');
        $sheet->getStyle('A2')->applyFromArray([
            'font'      => ['italic' => true, 'size' => 9, 'color' => ['rgb' => '64748b']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Baris 3 — Header kolom
        $headers = ['No', 'NIM', 'Nama Mahasiswa', 'Jurusan', 'Program Studi',
                    'Nama Kompetisi', 'Penyelenggara', 'Kategori', 'Tingkat', 'Capaian', 'Status'];

        foreach ($headers as $col => $header) {
            // ✅ Pakai Coordinate::stringFromColumnIndex() — API baru PhpSpreadsheet
            $colLetter = Coordinate::stringFromColumnIndex($col + 1);
            $sheet->setCellValue("{$colLetter}3", $header);
        }

        $sheet->getStyle('A3:K3')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '1d4ed8']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FFFFFF']]],
        ]);
        $sheet->getRowDimension(3)->setRowHeight(22);

        // Baris 4+ — Isi data
        $statusColors = [
            'disetujui' => ['bg' => 'd1fae5', 'fg' => '065f46'],
            'ditolak'   => ['bg' => 'fee2e2', 'fg' => '991b1b'],
            'pending'   => ['bg' => 'fef3c7', 'fg' => '92400e'],
            'revisi'    => ['bg' => 'dbeafe', 'fg' => '1e40af'],
        ];

        foreach ($data as $i => $p) {
            $row   = $i + 4;
            $bgRgb = ($i % 2 === 0) ? 'f8fafc' : 'ffffff';

            $rowData = [
                $i + 1,
                $p->mahasiswa->nim            ?? '-',
                $p->mahasiswa->user->name     ?? '-',
                $p->mahasiswa->jurusan        ?? '-',
                $p->mahasiswa->program_studi  ?? '-',
                $p->nama_kompetisi            ?? '-',
                $p->penyelenggara             ?? '-',
                $p->kategori->nama_kategori   ?? '-',
                $p->tingkat->nama_tingkat     ?? '-',
                $p->capaian->nama_capaian     ?? '-',
                ucfirst($p->status),
            ];

            foreach ($rowData as $col => $value) {
                // ✅ Pakai Coordinate::stringFromColumnIndex() — API baru PhpSpreadsheet
                $colLetter = Coordinate::stringFromColumnIndex($col + 1);
                $sheet->setCellValue("{$colLetter}{$row}", $value);
            }

            $sheet->getStyle("A{$row}:K{$row}")->applyFromArray([
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgRgb]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'e2e8f0']]],
            ]);

            $sc = $statusColors[$p->status] ?? ['bg' => 'f1f5f9', 'fg' => '475569'];
            $sheet->getStyle("K{$row}")->applyFromArray([
                'font'      => ['bold' => true, 'color' => ['rgb' => $sc['fg']]],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $sc['bg']]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);

            $sheet->getRowDimension($row)->setRowHeight(18);
        }

        // Lebar kolom
        $colWidths = [5, 14, 28, 22, 24, 36, 26, 16, 14, 16, 12];
        foreach ($colWidths as $col => $width) {
            // ✅ Pakai Coordinate::stringFromColumnIndex() — API baru PhpSpreadsheet
            $colLetter = Coordinate::stringFromColumnIndex($col + 1);
            $sheet->getColumnDimension($colLetter)->setWidth($width);
        }

        // ── Output ──
        $filterLabel = collect([$request->jurusan, $request->kategori, $request->tingkat, $request->tahun])
            ->filter()->map(fn($v) => str_replace(' ', '-', $v))->implode('_');

        $filename = 'prestasi' . ($filterLabel ? "_{$filterLabel}" : '') . '_' . date('Ymd_His') . '.xlsx';

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        $writer->save('php://output');
        exit;
    }
}