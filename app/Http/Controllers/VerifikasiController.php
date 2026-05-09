<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class VerifikasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $prestasiPending = Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat', 'capaian', 'buktis'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return view('admin.verifikasi.index', compact('prestasiPending'));
    }

    /**
     * Update status verifikasi
     */
    public function update(Request $request, $id)
    {
        $request->validate([
            'status' => 'required|in:disetujui,ditolak,revisi',
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        $prestasi = Prestasi::findOrFail($id);
        
        $prestasi->update([
            'status' => $request->status,
            'verified_by' => Auth::id(),
            'verified_at' => now(),
            'catatan_admin' => $request->catatan_admin ?? null,
        ]);

        $statusMessages = [
            'disetujui' => 'Prestasi berhasil disetujui.',
            'ditolak' => 'Prestasi telah ditolak.',
            'revisi' => 'Prestasi dikirim untuk revisi.',
        ];

        return response()->json([
            'success' => true,
            'message' => $statusMessages[$request->status] ?? 'Status berhasil diupdate.'
        ]);
    }

    /**
     * Get pending data for AJAX
     */
    public function getPendingData()
    {
        $prestasiPending = Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat', 'capaian', 'buktis'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        return response()->json($prestasiPending);
    }

    /**
     * Get pending count for AJAX
     */
    public function getPendingCount()
    {
        $count = Prestasi::where('status', 'pending')->count();
        return response()->json(['count' => $count]);
    }

    /**
     * Get prestasi detail
     */
    public function detail($id)
    {
        $prestasi = Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat', 'capaian', 'buktis'])
            ->findOrFail($id);

        return response()->json($prestasi);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        $prestasi = Prestasi::findOrFail($id);
        $prestasi->delete();

        return response()->json([
            'success' => true,
            'message' => 'Data prestasi berhasil dihapus.'
        ]);
    }
}