<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    public function index()
    {
        $prestasiTerbaru = Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat', 'capaian', 'buktis'])
            ->where('status', 'disetujui')
            ->latest()
            ->limit(8)
            ->get();

        return view('welcome', compact('prestasiTerbaru'));
    }

    public function autocomplete(Request $request)
    {
        $q = trim($request->query('q', ''));

        if (strlen($q) < 2) {
            return response()->json([]);
        }

        $results = \App\Models\Prestasi::with([
            'mahasiswa.user',
            'mahasiswa',
            'tingkat',
            'capaian',
            'buktis',
        ])
            ->where('status', 'disetujui')
            ->where(function ($query) use ($q) {
                $query->where('nama_kompetisi', 'like', "%{$q}%")
                    ->orWhereHas('mahasiswa', function ($mq) use ($q) {
                        $mq->where('nim', 'like', "%{$q}%")
                            ->orWhere('jurusan', 'like', "%{$q}%")
                            ->orWhere('prodi', 'like', "%{$q}%");
                    })
                    ->orWhereHas('mahasiswa.user', function ($uq) use ($q) {
                        $uq->where('name', 'like', "%{$q}%");
                    });
            })
            ->orderByDesc('tanggal_pelaksanaan')
            ->limit(8)
            ->get()
            ->map(function ($p) {
                // Ambil foto pertama sebagai thumbnail
                $firstFoto = $p->buktis->firstWhere('tipe_file', 'foto') ?? null;
                $thumbnail  = null;
                if ($firstFoto) {
                    $ext = strtolower(pathinfo($firstFoto->file_path, PATHINFO_EXTENSION));
                    if (in_array($ext, ['jpg', 'jpeg', 'png', 'gif', 'webp'])) {
                        $thumbnail = asset('storage/' . str_replace('\\', '/', $firstFoto->file_path));
                    }
                }

                return [
                    'id'             => $p->id,
                    'nama_kompetisi' => $p->nama_kompetisi,
                    'nama_mahasiswa' => $p->mahasiswa->user->name ?? '-',
                    'nim'            => $p->mahasiswa->nim ?? '-',
                    'prodi'          => $p->mahasiswa->prodi ?? null,
                    'jurusan'        => $p->mahasiswa->jurusan ?? null,
                    'angkatan'       => $p->mahasiswa->angkatan ?? null,
                    'capaian'        => $p->capaian->nama_capaian ?? null,
                    'tingkat'        => $p->tingkat->nama_tingkat ?? null,
                    'thumbnail'      => $thumbnail,
                ];
            });

        return response()->json($results);
    }
}
