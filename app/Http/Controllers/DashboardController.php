<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Tingkat;
use App\Models\Capaian;
use App\Models\Prestasi;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    /*Halaman utama dashboard (role-based)*/
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin' || (method_exists($user, 'isAdmin') && $user->isAdmin())) {
            return $this->adminDashboard();
        }

        if ($user && ($user->role === 'mahasiswa' || (method_exists($user, 'isMahasiswa') && $user->isMahasiswa()))) {
            return $this->mahasiswaDashboard();
        }

        return view('dashboard');
    }

    // Dashboard Admin
    private function adminDashboard()
    {
        $totalPrestasi = Prestasi::count();
        $totalMahasiswa = Mahasiswa::count();
        $prestasiDisetujui = Prestasi::where('status', 'disetujui')->count();
        $prestasiInternasional = Prestasi::whereHas('tingkat', function ($q) {
            $q->where('nama_tingkat', 'Internasional');
        })->count();

        // TAMBAHKAN buktiPrestasis di sini juga
        $prestasiPending = Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat', 'capaian', 'buktiPrestasi'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $prestasiPerJurusan = Mahasiswa::selectRaw('jurusan, count(*) as total')
            ->join('prestasi', 'mahasiswas.id', '=', 'prestasi.mahasiswa_id')
            ->where('prestasi.status', 'disetujui')
            ->groupBy('jurusan')
            ->get();

        $topMahasiswa = Mahasiswa::withCount(['prestasi as total_prestasi' => function ($q) {
            $q->where('status', 'disetujui');
        }])
            ->orderBy('total_prestasi', 'desc')
            ->limit(10)
            ->get();

        return view('admin.dashboard', compact(
            'totalPrestasi',
            'totalMahasiswa',
            'prestasiDisetujui',
            'prestasiInternasional',
            'prestasiPending',
            'prestasiPerJurusan',
            'topMahasiswa'
        ));
    }

    // Dashboard Mahasiswa
    private function mahasiswaDashboard()
    {
        $user = Auth::user()->load('mahasiswa');
        $kategori = Kategori::all();
        $tingkat  = Tingkat::all();
        $capaian  = Capaian::all();

        if (!$user->mahasiswa) {
            return redirect()->route('profile.edit')->with('error', 'Lengkapi data mahasiswa terlebih dahulu');
        }

        
        $query = Prestasi::with(['kategori', 'tingkat', 'capaian', 'buktiPrestasi'])
            ->where('mahasiswa_id', $user->mahasiswa->id)
            ->latest();

        $prestasiDashboard = (clone $query)
        ->where('status', 'disetujui')
        ->limit(5)
        ->get();

        $prestasi = (clone $query)->paginate(10);

        $totalPrestasi = Prestasi::where('mahasiswa_id', $user->mahasiswa->id)->count();
        $prestasiDisetujui = Prestasi::where('mahasiswa_id', $user->mahasiswa->id)
            ->where('status', 'disetujui')
            ->count();
        $prestasiPending = Prestasi::where('mahasiswa_id', $user->mahasiswa->id)
            ->where('status', 'pending')
            ->count();

        return view('mahasiswa.dashboard', compact(
            'user',
            'prestasi',
            'prestasiDashboard',
            'kategori',
            'tingkat',
            'capaian',
            'totalPrestasi',
            'prestasiDisetujui',
            'prestasiPending'
        ));
    }

    /* Update profil user & mahasiswa*/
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

        return back()->with('pengaturan_success', 'Profil berhasil diperbarui');
    }
}

