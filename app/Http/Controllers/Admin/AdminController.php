<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function getMahasiswaData()
    {
        try {
            $mahasiswa = \App\Models\Mahasiswa::with('user')
                ->orderBy('created_at', 'desc')
                ->get()
                ->map(function ($m) {
                    return [
                        'id'           => $m->id,
                        'nim'          => $m->nim,
                        'nama'         => $m->user->name ?? $m->nama ?? '-',
                        'email'        => $m->user->email ?? $m->email ?? '-',
                        'prodi'        => $m->prodi ?? $m->program_studi ?? '-',
                        'jurusan'      => $m->jurusan ?? '-',
                        'angkatan'     => $m->angkatan ?? '-',
                        'status'       => $m->status ?? 'Aktif',
                        'no_hp'        => $m->no_hp ?? $m->nomor_hp ?? $m->phone ?? '-',
                        'alamat'       => $m->alamat ?? '-',
                    ];
                });

            return response()->json($mahasiswa);
        } catch (\Exception $e) {
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    public function deleteMahasiswa($id)
    {
        try {
            $mahasiswa = \App\Models\Mahasiswa::findOrFail($id);
            $mahasiswa->delete();

            return response()->json([
                'success' => true,
                'message' => 'Data mahasiswa berhasil dihapus.'
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus: ' . $e->getMessage()
            ], 500);
        }
    }
}
