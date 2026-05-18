<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SuratKeterangan;
use App\Models\Prestasi;
use App\Models\Mahasiswa;
use Carbon\Carbon;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Auth;

class SuratKeteranganController extends Controller
{
    // 1. Generate nomor surat otomatis
    public function generateNomor()
    {
        $tahun = date('Y');
        $suratTerakhir = SuratKeterangan::whereYear('created_at', $tahun)
                                        ->orderBy('nomor_urut', 'desc')
                                        ->first();

        $nomorUrut    = $suratTerakhir ? $suratTerakhir->nomor_urut + 1 : 1;
        $nomorUrutPad = str_pad($nomorUrut, 4, '0', STR_PAD_LEFT);
        $nomorSurat   = "{$nomorUrutPad}/PL17/KM/{$tahun}";

        // Kode dokumen anti-pemalsuan: FR-WMM-024-XXXX-YYYY
        $kodeDokumen = "FR-WMM-024-{$nomorUrutPad}-{$tahun}";

        return response()->json([
            'nomor_urut'   => $nomorUrut,
            'nomor_surat'  => $nomorSurat,
            'kode_dokumen' => $kodeDokumen,
        ]);
    }

    // 2. Ambil daftar prestasi milik mahasiswa (status disetujui)
    public function getPrestasi($mahasiswa_id)
    {
        $prestasi = Prestasi::where('mahasiswa_id', $mahasiswa_id)
                            ->where('status', 'disetujui')
                            ->with(['capaian', 'tingkat'])
                            ->get()
                            ->map(fn($p) => [
                                'id'                  => $p->id,
                                'nama_kompetisi'      => $p->nama_kompetisi,
                                'tanggal_pelaksanaan' => $p->tanggal_pelaksanaan,
                                'capaian'             => $p->capaian->nama_capaian ?? '-',
                                'tingkat'             => $p->tingkat->nama_tingkat ?? '-',
                            ]);

        return response()->json($prestasi);
    }

    // 3. Simpan riwayat cetak surat ke database
    public function store(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'prestasi_id'  => 'required|exists:prestasi,id',
            'nomor_surat'  => 'required|unique:surat_keterangans,nomor_surat',
            'kode_dokumen' => 'required|unique:surat_keterangans,kode_dokumen',
            'nomor_urut'   => 'required|integer',
            'keperluan'    => 'required|string|max:255',
        ]);

        $surat = SuratKeterangan::create([
            'nomor_surat'   => $request->nomor_surat,
            'kode_dokumen'  => $request->kode_dokumen,
            'nomor_urut'    => $request->nomor_urut,
            'mahasiswa_id'  => $request->mahasiswa_id,
            'prestasi_id'   => $request->prestasi_id,
            'admin_id'      => Auth::id(),
            'keperluan'     => $request->keperluan,
            'tanggal_cetak' => now()->toDateString(),
        ]);

        return response()->json([
            'success'  => true,
            'message'  => 'Surat berhasil digenerate',
            'surat_id' => $surat->id
        ]);
    }

    // 4. Generate & Download PDF
    public function cetakPdf($id)
    {
        $surat = SuratKeterangan::with([
            'mahasiswa.user',
            'prestasi.capaian',
            'prestasi.tingkat',
            'admin',
        ])->findOrFail($id);

        // Set locale Carbon ke Indonesia untuk translatedFormat
        Carbon::setLocale('id');

        $pdf = Pdf::loadView('admin.surat.template_pdf', compact('surat'))
                  ->setPaper('a4', 'portrait');

        $namaFile = 'SuratKeterangan_' . ($surat->mahasiswa->nim ?? $id) . '.pdf';

        return $pdf->download($namaFile);
    }
}