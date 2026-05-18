<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\DB;

class PrestasiController extends Controller
{
    public function getData()
    {
        $prestasi = DB::table('prestasi')
            ->join('mahasiswas', 'prestasi.mahasiswa_id', '=', 'mahasiswas.id')
            ->join('users', 'mahasiswas.user_id', '=', 'users.id')
            ->join('kategoris', 'prestasi.kategori_id', '=', 'kategoris.id')
            ->join('tingkats', 'prestasi.tingkat_id', '=', 'tingkats.id')
            ->join('capaians', 'prestasi.capaian_id', '=', 'capaians.id')
            ->select(
                'prestasi.id',
                'mahasiswas.nim',
                'users.name as nama',
                'mahasiswas.jurusan',
                'capaians.nama_capaian as prestasi',
                'prestasi.nama_kompetisi as lomba',
                'kategoris.nama_kategori as kategori',
                'tingkats.nama_tingkat as tingkat',
                DB::raw("YEAR(prestasi.tanggal_pelaksanaan) as tahun"),
                'prestasi.status'
            )
            ->orderBy('prestasi.created_at', 'desc')
            ->get();

        return response()->json($prestasi);
    }
}