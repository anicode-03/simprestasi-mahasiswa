<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Prestasi;
use App\Models\DetailPengajuanPrestasi;
use App\Notifications\StatusPrestasiNotification;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;

class VerifikasiController extends Controller
{
    
    public function index(Request $request)
    {
        $query = Prestasi::with([
            'mahasiswa.user',
            'kategori',
            'tingkat',
            'capaian',
            'buktiPrestasi',
            'detailPengajuan',
            'verifiedBy',
        ]);

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by kategori
        if ($request->filled('kategori_id')) {
            $query->where('kategori_id', $request->kategori_id);
        }

        // Search by nama kompetisi / mahasiswa
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('nama_kompetisi', 'like', "%{$search}%")
                    ->orWhereHas('mahasiswa.user', function ($q2) use ($search) {
                        $q2->where('name', 'like', "%{$search}%");
                    });
            });
        }

        $prestasis = $query->latest()->paginate(10)->withQueryString();

        
        $statusCount = [
            'pending'   => Prestasi::where('status', 'pending')->count(),
            'disetujui' => Prestasi::where('status', 'disetujui')->count(),
            'ditolak'   => Prestasi::where('status', 'ditolak')->count(),
            'revisi'    => Prestasi::where('status', 'revisi')->count(),
        ];

        return view('admin.verifikasi.index', compact('prestasis', 'statusCount'));
    }

    /**
     * Detail pengajuan prestasi tertentu.
     */
    public function show(Prestasi $prestasi)
    {
        $prestasi->load([
            'mahasiswa.user',
            'kategori',
            'tingkat',
            'capaian',
            'buktiPrestasi',
            'detailPengajuan',
            'verifiedBy',
        ]);

        return view('admin.verifikasi.show', compact('prestasi'));
    }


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
     * Setujui pengajuan prestasi.
     */
    public function setujui(Request $request, Prestasi $prestasi)
    {
        $request->validate([
            'catatan_admin' => 'nullable|string|max:1000',
        ]);

        
        if (!in_array($prestasi->status, ['pending', 'revisi'])) {
            return back()->with('error', 'Pengajuan ini tidak dapat disetujui karena statusnya sudah ' . $prestasi->status . '.');
        }

        DB::transaction(function () use ($request, $prestasi) {
            $now = now();
            $adminId = Auth::id();

            // Update tabel prestasi
            $prestasi->update([
                'status'        => 'disetujui',
                'catatan_admin' => $request->catatan_admin,
                'verified_by'   => $adminId,
                'verified_at'   => $now,
            ]);

            // Update tabel detail_pengajuan (sync bersamaan)
            if ($prestasi->detailPengajuan) {
                $prestasi->detailPengajuan->update([
                    'status'        => 'Disetujui',
                    'reviewer_id'   => $adminId,
                    'catatan_admin' => $request->catatan_admin,
                    'updated_at'    => $now,
                ]);
            }

            // Kirim notifikasi ke mahasiswa
            $prestasi->mahasiswa->user->notify(
                new StatusPrestasiNotification($prestasi, 'disetujui')
            );
        });

        return redirect()->route('admin.verifikasi.index')
            ->with('success', 'Pengajuan prestasi berhasil disetujui.');
    }

    /**
     * Tolak pengajuan prestasi.
     */
    public function tolak(Request $request, Prestasi $prestasi)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:1000',
        ], [
            'catatan_admin.required' => 'Catatan alasan penolakan wajib diisi.',
        ]);

        if (!in_array($prestasi->status, ['pending', 'revisi'])) {
            return back()->with('error', 'Pengajuan ini tidak dapat ditolak karena statusnya sudah ' . $prestasi->status . '.');
        }

        DB::transaction(function () use ($request, $prestasi) {
            
            $now = now();
            $adminId = Auth::id();

            $prestasi->update([
                'status'        => 'ditolak',
                'catatan_admin' => $request->catatan_admin,
                'verified_by'   => $adminId,
                'verified_at'   => $now,
            ]);

            if ($prestasi->detailPengajuan) {
                $prestasi->detailPengajuan->update([
                    'status'        => 'Ditolak',
                    'reviewer_id'   => $adminId,
                    'catatan_admin' => $request->catatan_admin,
                    'updated_at'    => $now,
                ]);
            }
        });

        return redirect()->route('admin.verifikasi.index')
            ->with('success', 'Pengajuan prestasi telah ditolak dan data dihapus dari sistem.');
    }

    /**
     * Minta revisi pengajuan prestasi.
     * Mahasiswa harus edit & resubmit setelah ini.
     */
    public function revisi(Request $request, Prestasi $prestasi)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:1000',
        ], [
            'catatan_admin.required' => 'Catatan revisi wajib diisi agar mahasiswa tahu apa yang perlu diperbaiki.',
        ]);

        if (!in_array($prestasi->status, ['pending'])) {
            return back()->with('error', 'Pengajuan ini tidak dapat diminta revisi karena statusnya sudah ' . $prestasi->status . '.');
        }

        DB::transaction(function () use ($request, $prestasi) {
            $now = now();
            $adminId = Auth::id();

            $prestasi->update([
                'status'        => 'revisi',
                'catatan_admin' => $request->catatan_admin,
                'verified_by'   => $adminId,
                'verified_at'   => null, 
            ]);

            if ($prestasi->detailPengajuan) {
                $prestasi->detailPengajuan->update([
                    'status'        => 'Revisi',
                    'reviewer_id'   => $adminId,
                    'catatan_admin' => $request->catatan_admin,
                    'updated_at'    => $now,
                ]);
            }

            // Notifikasi: mahasiswa harus revisi & resubmit
            if (method_exists($prestasi->mahasiswa->user, 'notify')) {
                $prestasi->mahasiswa->user->notify(
                    new StatusPrestasiNotification($prestasi, 'revisi')
                );
            }
        });

        return redirect()->route('admin.verifikasi.index')
            ->with('success', 'Permintaan revisi berhasil dikirim ke mahasiswa.');
    }



    public function getPendingCount()
    {
        $count = Prestasi::where('status', 'pending')->count();

        return response()->json([
            'success' => true,
            'count' => $count,
        ]);
    }


    public function detail(int $id)
    {
        $prestasi = Prestasi::with([
            'mahasiswa.user',
            'kategori',
            'tingkat',
            'capaian',
            'buktiPrestasi',
            'detailPengajuan',
            'verifiedBy',
        ])->findOrFail($id);

        return response()->json([
            'success' => true,
            'data' => $prestasi,
        ]);
    }
}