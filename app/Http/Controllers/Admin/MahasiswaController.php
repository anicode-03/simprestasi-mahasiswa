<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Cell\Coordinate;

class MahasiswaController extends Controller
{
    /**
     * Method lama — dipertahankan agar tidak breaking
     */
    public function getData()
    {
        $mahasiswa = DB::table('mahasiswas')
            ->join('users', 'mahasiswas.user_id', '=', 'users.id')
            ->select(
                'mahasiswas.id',
                'mahasiswas.nim',
                'users.name as nama',
                'mahasiswas.jurusan',
                'mahasiswas.angkatan',
                DB::raw("'Aktif' as status")
            )
            ->get();

        return response()->json($mahasiswa);
    }

    /**
     * Dipakai oleh JS: /admin/mahasiswa-data
     * Mengembalikan data lengkap termasuk prodi, no_hp, email, alamat
     */
    public function getMahasiswaData()
    {
        $mahasiswa = DB::table('mahasiswas')
            ->join('users', 'mahasiswas.user_id', '=', 'users.id')
            ->select(
                'mahasiswas.id',
                'mahasiswas.nim',
                'users.name as nama',
                'mahasiswas.jurusan',
                'mahasiswas.prodi',
                'mahasiswas.no_hp',
                'users.email',
                'mahasiswas.alamat',
                'mahasiswas.angkatan',
                DB::raw("'Aktif' as status")
            )
            ->get()
            ->map(function ($m) {
                return [
                    'id'      => $m->id,
                    'nim'     => $m->nim     ?? '-',
                    'nama'    => $m->nama    ?? '-',
                    'jurusan' => $m->jurusan ?? '-',
                    'prodi'   => $m->prodi   ?? '-',
                    'no_hp'   => $m->no_hp   ?? '-',
                    'email'   => $m->email   ?? '-',
                    'alamat'  => $m->alamat  ?? '-',
                ];
            });

        return response()->json($mahasiswa);
    }

    /**
     * Dipakai oleh JS: DELETE /admin/mahasiswa/{id}
     */
    public function deleteMahasiswa(int $id)
    {
        $mahasiswa = Mahasiswa::findOrFail($id);
        $mahasiswa->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data mahasiswa berhasil dihapus.',
        ]);
    }

    /**
     * Dipakai oleh JS: GET /admin/mahasiswa/export-excel
     * Export dengan filter aktif (search & jurusan)
     */
    public function exportExcel(Request $request)
    {
        // ── Query dengan filter ──
        $query = DB::table('mahasiswas')
            ->join('users', 'mahasiswas.user_id', '=', 'users.id')
            ->select(
                'mahasiswas.id',
                'mahasiswas.nim',
                'users.name as nama',
                'mahasiswas.jurusan',
                'mahasiswas.prodi',
                'mahasiswas.no_hp',
                'users.email',
                'mahasiswas.alamat'
            );

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('mahasiswas.nim',     'like', "%$search%")
                  ->orWhere('mahasiswas.jurusan', 'like', "%$search%")
                  ->orWhere('mahasiswas.prodi',   'like', "%$search%")
                  ->orWhere('mahasiswas.no_hp',   'like', "%$search%")
                  ->orWhere('mahasiswas.alamat',  'like', "%$search%")
                  ->orWhere('users.name',          'like', "%$search%")
                  ->orWhere('users.email',         'like', "%$search%");
            });
        }

        if ($request->filled('jurusan')) {
            $query->where('mahasiswas.jurusan', $request->jurusan);
        }

        $data = $query->get();

        // ── Spreadsheet ──
        $spreadsheet = new Spreadsheet();
        $sheet       = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Data Mahasiswa');

        $filterDesc = collect([
            $request->jurusan ? 'Jurusan: ' . $request->jurusan : null,
            $request->search  ? 'Cari: '    . $request->search  : null,
        ])->filter()->implode(' | ');

        // Baris 1 — Judul
        $sheet->mergeCells('A1:H1');
        $sheet->setCellValue('A1', 'DATA MAHASISWA' . ($filterDesc ? ' — ' . $filterDesc : ''));
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 13, 'color' => ['rgb' => 'FFFFFF']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0e7490']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(30);

        // Baris 2 — Sub info
        $sheet->mergeCells('A2:H2');
        $sheet->setCellValue('A2', 'Diekspor pada: ' . now()->format('d/m/Y H:i') . '   |   Total: ' . $data->count() . ' mahasiswa');
        $sheet->getStyle('A2')->applyFromArray([
            'font'      => ['italic' => true, 'size' => 9, 'color' => ['rgb' => '64748b']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);

        // Baris 3 — Header kolom
        $headers = ['No', 'NIM', 'Nama', 'Jurusan', 'Program Studi', 'No HP', 'Email', 'Alamat'];
        foreach ($headers as $col => $header) {
            $colLetter = Coordinate::stringFromColumnIndex($col + 1);
            $sheet->setCellValue("{$colLetter}3", $header);
        }
        $sheet->getStyle('A3:H3')->applyFromArray([
            'font'      => ['bold' => true, 'color' => ['rgb' => 'FFFFFF'], 'size' => 10],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => '0e7490']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER, 'vertical' => Alignment::VERTICAL_CENTER],
            'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'FFFFFF']]],
        ]);
        $sheet->getRowDimension(3)->setRowHeight(22);

        // Baris 4+ — Isi data
        foreach ($data as $i => $m) {
            $row   = $i + 4;
            $bgRgb = ($i % 2 === 0) ? 'f0f9ff' : 'ffffff';

            $rowData = [
                $i + 1,
                $m->nim     ?? '-',
                $m->nama    ?? '-',
                $m->jurusan ?? '-',
                $m->prodi   ?? '-',
                $m->no_hp   ?? '-',
                $m->email   ?? '-',
                $m->alamat  ?? '-',
            ];

            foreach ($rowData as $col => $value) {
                $colLetter = Coordinate::stringFromColumnIndex($col + 1);
                $sheet->setCellValue("{$colLetter}{$row}", $value);
            }

            $sheet->getStyle("A{$row}:H{$row}")->applyFromArray([
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'startColor' => ['rgb' => $bgRgb]],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
                'borders'   => ['allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['rgb' => 'e2e8f0']]],
            ]);
            $sheet->getRowDimension($row)->setRowHeight(18);
        }

        // Lebar kolom
        $colWidths = [5, 14, 28, 22, 26, 16, 30, 36];
        foreach ($colWidths as $col => $width) {
            $colLetter = Coordinate::stringFromColumnIndex($col + 1);
            $sheet->getColumnDimension($colLetter)->setWidth($width);
        }

        // ── Output ──
        $filterLabel = collect([$request->jurusan])
            ->filter()->map(fn($v) => str_replace(' ', '-', $v))->implode('_');
        $filename = 'mahasiswa' . ($filterLabel ? "_{$filterLabel}" : '') . '_' . date('Ymd_His') . '.xlsx';

        $writer = new Xlsx($spreadsheet);
        header('Content-Type: application/vnd.openxmlformats-officedocument.spreadsheetml.sheet');
        header('Content-Disposition: attachment; filename="' . $filename . '"');
        header('Cache-Control: max-age=0');
        ob_end_clean();
        $writer->save('php://output');
        exit;
    }
}