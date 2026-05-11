<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $prestasiTerbaru = Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat', 'capaian', 'buktiPrestasi'])
            ->where('status', 'disetujui')
            ->latest()
            ->limit(8)
            ->get();

        return view('welcome', compact('prestasiTerbaru'));
    }
}