<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Tingkat;
use App\Models\Capaian;
use App\Models\Prestasi;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /**
     * Halaman utama dashboard (role-based)
     */
    public function index()
    {
        $user = Auth::user();

        // Tambahkan pengPecekan jika user tidak null
        if ($user && ($user->role === 'admin' || (method_exists($user, 'isAdmin') && $user->isAdmin()))) {
            return $this->adminDashboard();
        }

        if ($user && ($user->role === 'mahasiswa' || (method_exists($user, 'isMahasiswa') && $user->isMahasiswa()))) {
            return $this->mahasiswaDashboard();
        }

        return view('dashboard');
    }

    /**
     * Dashboard Admin
     */
    private function adminDashboard()
    {
        // Menambahkan data statistik agar dashboard tidak kosong/error
        $stats = [
            'total_prestasi' => Prestasi::count(),
            'pending'        => Prestasi::where('status', 'pending')->count(),
            'disetujui'      => Prestasi::where('status', 'disetujui')->count(),
            'ditolak'        => Prestasi::where('status', 'ditolak')->count(),
            'revisi'         => Prestasi::where('status', 'revisi')->count(),
        ];

        return view('admin.dashboard', compact('stats'));
    }

    /**
     * Dashboard Mahasiswa
     */
    private function mahasiswaDashboard()
    {
        $user     = Auth::user()->load('mahasiswa');

        // Cek apakah relasi mahasiswa ada untuk mencegah error 'id on null'
        if (!$user->mahasiswa) {
            return view('dashboard')->with('error', 'Profil mahasiswa belum dibuat. Silakan hubungi admin atau lengkapi profil.');
        }

        $kategori = Kategori::all();
        $tingkat  = Tingkat::all();
        $capaian  = Capaian::all();

        $query = Prestasi::with(['kategori', 'tingkat', 'capaian'])
            ->where('mahasiswa_id', $user->mahasiswa->id)
            ->latest();

        // Dashboard: ambil 5 terbaru saja (tanpa pagination)
        $prestasiDashboard = (clone $query)->limit(5)->get();

        // History tab: paginate penuh
        $prestasi = (clone $query)->paginate(10);

        return view('mahasiswa.dashboard', compact(
            'user',
            'prestasi',
            'prestasiDashboard',
            'kategori',
            'tingkat',
            'capaian'
        ));
    }

    /**
     * Update profil user & mahasiswa
     */
    public function updateProfil(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'email'        => 'required|email|unique:users,email,' . $user->id,
            'no_hp'        => 'nullable|string|max:20',
            'alamat'       => 'nullable|string|max:500',
            'avatar_url'   => 'nullable|url',
            'new_password' => 'nullable|min:8|confirmed',
        ]);

        $user->update([
            'email' => $request->email,
        ]);

        if ($request->filled('new_password')) {
            $user->update([
                'password' => bcrypt($request->new_password)
            ]);
        }

        if ($user->mahasiswa) {
            $user->mahasiswa->update([
                'no_hp'      => $request->no_hp,
                'alamat'     => $request->alamat,
                'avatar_url' => $request->avatar_url ?? $user->mahasiswa->avatar_url,
            ]);
        }

        return back()->with('success', 'Profil berhasil diperbarui');
    }
}
