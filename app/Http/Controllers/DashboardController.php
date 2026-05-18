<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\Tingkat;
use App\Models\Capaian;
use App\Models\Prestasi;
use App\Models\Mahasiswa;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class DashboardController extends Controller
{
    /* Halaman utama dashboard (role-based) */
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'admin' || (method_exists($user, 'isAdmin') && $user->isAdmin())) {
            return $this->adminDashboard();
        }

        if ($user->role === 'mahasiswa' || (method_exists($user, 'isMahasiswa') && $user->isMahasiswa())) {
            return $this->mahasiswaDashboard();
        }

        return view('dashboard');
    }

    // Dashboard Admin View
    private function adminDashboard()
    {
        $totalPrestasi = Prestasi::where('status', 'disetujui')->count();
        $totalMahasiswa = Mahasiswa::count();
        $prestasiDisetujui = Prestasi::where('status', 'disetujui')->count();
        $prestasiInternasional = Prestasi::whereHas('tingkat', function ($q) {
            $q->where('nama_tingkat', 'LIKE', '%Internasional%');
        })->where('status', 'disetujui')->count();

        $prestasiPending = Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat', 'capaian', 'buktis'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->get();

        $prestasiPerJurusan = Mahasiswa::select('jurusan', DB::raw('COUNT(prestasi.id) as total'))
            ->leftJoin('prestasi', 'mahasiswas.id', '=', 'prestasi.mahasiswa_id')
            ->where('prestasi.status', 'disetujui')
            ->groupBy('jurusan')
            ->get();

        $topMahasiswa = Mahasiswa::with(['user'])
            ->withCount(['prestasi as total_prestasi' => function ($q) {
                $q->where('status', 'disetujui');
            }])
            ->orderBy('total_prestasi', 'desc')
            ->limit(10)
            ->get();

        $trendData = $this->getTrendData();
        $jurusanData = $this->getJurusanData();
        $logActivities = $this->getLogActivities();

        // Persentase perubahan
        $bulanIni = Prestasi::whereMonth('created_at', date('m'))->whereYear('created_at', date('Y'))->count();
        $bulanLalu = Prestasi::whereMonth('created_at', date('m', strtotime('-1 month')))->whereYear('created_at', date('Y'))->count();
        $percentChange = $bulanLalu > 0 ? round((($bulanIni - $bulanLalu) / $bulanLalu) * 100) : 0;

        return view('admin.dashboard', compact(
            'totalPrestasi',
            'totalMahasiswa',
            'prestasiDisetujui',
            'prestasiInternasional',
            'prestasiPending',
            'prestasiPerJurusan',
            'topMahasiswa',
            'trendData',
            'jurusanData',
            'logActivities',
            'percentChange'
        ));
    }

    // =========================================================================
    // API UTAMA: UNTUK MENYUPLAI DATA ASLI DASHBOARD & CHARTS (REAL-TIME JS)
    // =========================================================================
    public function getStats(Request $request)
    {
        // 1. Data untuk Card Statistik Utama
        $totalPrestasi = Prestasi::where('status', 'disetujui')->count();
        $totalVerif = Prestasi::where('status', 'pending')->count(); 
        $totalMahasiswa = Mahasiswa::count();
        $totalRevisi = Prestasi::where('status', 'revisi')->count(); 

        // 2. Tren Pertumbuhan Bulanan untuk Grafik Line Chart
        $year = $request->get('year', date('Y'));
        $trendData = [];
        for ($i = 1; $i <= 12; $i++) {
            $trendData[] = Prestasi::where('status', 'disetujui')
                ->whereMonth('tanggal_pelaksanaan', $i)
                ->whereYear('tanggal_pelaksanaan', $year)
                ->count();
        }

        // 3. Performa Kuantitas Jurusan (Kuantitas Berkas, Bukan Poin)
        $jurusanStats = Mahasiswa::select('jurusan', DB::raw('COUNT(prestasi.id) as total'))
            ->leftJoin('prestasi', 'mahasiswas.id', '=', 'prestasi.mahasiswa_id')
            ->where('prestasi.status', 'disetujui')
            ->groupBy('jurusan')
            ->orderBy('total', 'desc')
            ->get();

        // 4. Peringkat Mahasiswa Berdasarkan Kuantitas Prestasi Terbanyak
        $topMahasiswaData = Mahasiswa::with(['user'])
            ->withCount(['prestasi as jumlah_prestasi' => function ($q) {
                $q->where('status', 'disetujui');
            }])
            ->orderBy('jumlah_prestasi', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($mhs) {
                return [
                    'nama' => $mhs->user->name ?? '-',
                    'prodi' => $mhs->prodi ?? $mhs->jurusan ?? '-',
                    'jumlah_prestasi' => $mhs->jumlah_prestasi
                ];
            });

        // 5. Log Aktivitas Riil Perubahan Status Berkas oleh Admin
        $activityLogs = Prestasi::whereIn('status', ['disetujui', 'revisi', 'ditolak'])
            ->orderBy('updated_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($item) {
                $action = 'APPROVED';
                $statusText = 'Menyetujui';
                
                if ($item->status === 'revisi') {
                    $action = 'REVISION';
                    $statusText = 'Meminta Revisi';
                } elseif ($item->status === 'ditolak') {
                    $action = 'REJECTED';
                    $statusText = 'Menolak';
                }

                return [
                    'action' => $action,
                    'description' => "Admin " . $statusText . " pengajuan \"" . $item->nama_kompetisi . "\"",
                    'admin_name' => 'Tim Admin',
                    'time_ago' => $item->updated_at ? Carbon::parse($item->updated_at)->diffForHumans() : '-'
                ];
            });

        return response()->json([
            'total_prestasi' => $totalPrestasi,
            'total_verif'     => $totalVerif,
            'total_mahasiswa' => $totalMahasiswa,
            'total_revisi'    => $totalRevisi,
            'trend_data'      => $trendData,
            'jurusan_labels'  => $jurusanStats->pluck('jurusan')->toArray(),
            'jurusan_data'    => $jurusanStats->pluck('total')->toArray(),
            'top_mahasiswa'   => $topMahasiswaData,
            'activity_logs'   => $activityLogs
        ]);
    }

    // Get Trend Data (Internal Method)
    private function getTrendData()
    {
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $data = [];

        for ($i = 1; $i <= 12; $i++) {
            $count = Prestasi::where('status', 'disetujui')
                ->whereMonth('tanggal_pelaksanaan', $i)
                ->whereYear('tanggal_pelaksanaan', date('Y'))
                ->count();
            $data[] = $count;
        }

        return [
            'labels' => $months,
            'values' => $data
        ];
    }

    // Get Jurusan Data (Internal Method)
    private function getJurusanData()
    {
        $jurusanStats = Mahasiswa::select('jurusan', DB::raw('COUNT(prestasi.id) as total'))
            ->leftJoin('prestasi', 'mahasiswas.id', '=', 'prestasi.mahasiswa_id')
            ->where('prestasi.status', 'disetujui')
            ->groupBy('jurusan')
            ->orderBy('total', 'desc')
            ->get();

        return [
            'labels' => $jurusanStats->pluck('jurusan')->toArray(),
            'values' => $jurusanStats->pluck('total')->toArray()
        ];
    }

    // API Route untuk /api/prestasi/all
    public function getAllPrestasiPublic()
    {
        $prestasi = Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat', 'capaian', 'buktis'])
            ->where('status', 'disetujui')
            ->get();

        return response()->json($prestasi->map(function ($item) {
            return [
                'id' => $item->id,
                'nama' => $item->mahasiswa->user->name ?? '-',
                'nim' => $item->mahasiswa->nim ?? '-',
                'prodi' => $item->mahasiswa->prodi ?? '-',
                'jurusan' => $item->mahasiswa->jurusan ?? '-',
                'nama_kompetisi' => $item->nama_kompetisi,
                'kategori' => $item->kategori->nama_kategori ?? '-',
                'tingkat' => $item->tingkat->nama_tingkat ?? '-',
                'capaian' => $item->capaian->nama_capaian ?? '-',
                'penyelenggara' => $item->penyelenggara,
                'tahun' => $item->tanggal_pelaksanaan ? Carbon::parse($item->tanggal_pelaksanaan)->format('Y') : '-',
                'images' => $item->buktis->map(function ($bukti) {
                    return [
                        'url' => asset('storage/' . $bukti->file_path),
                        'ext' => pathinfo($bukti->file_path, PATHINFO_EXTENSION),
                        'tipe_file' => $bukti->tipe_file
                    ];
                })
            ];
        }));
    }

    // API Route untuk /prestasi/{id}/detail-public
    public function getDetailPublic($id)
    {
        $prestasi = Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat', 'capaian', 'buktis'])->find($id);

        if (!$prestasi) {
            return response()->json(['message' => 'Data tidak ditemukan'], 404);
        }

        return response()->json([
            'nama_kompetisi' => $prestasi->nama_kompetisi,
            'capaian' => $prestasi->capaian->nama_capaian ?? '-',
            'tingkat' => $prestasi->tingkat->nama_tingkat ?? '-',
            'nama' => $prestasi->mahasiswa->user->name ?? '-',
            'nim' => $prestasi->mahasiswa->nim ?? '-',
            'prodi' => $prestasi->mahasiswa->prodi ?? '-',
            'jurusan' => $prestasi->mahasiswa->jurusan ?? '-',
            'dosen_pembimbing' => $prestasi->dosen_pembimbing ?? '-',
            'penyelenggara' => $prestasi->penyelenggara,
            'tanggal_pelaksanaan' => $prestasi->tanggal_pelaksanaan ? Carbon::parse($prestasi->tanggal_pelaksanaan)->format('d M Y') : '-',
            'lokasi' => $prestasi->tempat ?? '-',
            'link_pendukung' => $prestasi->link_pendukung,
            'deskripsi' => $prestasi->deskripsi ?? '-',
            'status_validasi' => $prestasi->status,
            'buktis' => $prestasi->buktis->map(function ($b) {
                return [
                    'file_path' => asset('storage/' . $b->file_path),
                    'tipe_file' => $b->tipe_file
                ];
            })
        ]);
    }

    // Log Activities Internal Method
    private function getLogActivities()
    {
        $approved = Prestasi::with(['mahasiswa.user'])
            ->where('status', 'disetujui')
            ->whereNotNull('verified_at')
            ->orderBy('verified_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'type' => 'success',
                    'icon' => 'fa-check',
                    'icon_class' => 'bg-emerald-100 text-emerald-600',
                    'message' => "Prestasi \"{$item->nama_kompetisi}\" Disetujui",
                    'detail' => "Oleh Admin • " . ($item->verified_at ? Carbon::parse($item->verified_at)->diffForHumans() : '-')
                ];
            });

        $pending = Prestasi::with(['mahasiswa.user'])
            ->where('status', 'pending')
            ->orderBy('created_at', 'desc')
            ->limit(3)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'type' => 'warning',
                    'icon' => 'fa-file-import',
                    'icon_class' => 'bg-amber-100 text-amber-600',
                    'message' => "Pengajuan Baru: {$item->mahasiswa->user->name}",
                    'detail' => "{$item->nama_kompetisi} • " . ($item->created_at ? Carbon::parse($item->created_at)->diffForHumans() : '-')
                ];
            });

        $rejected = Prestasi::with(['mahasiswa.user'])
            ->where('status', 'ditolak')
            ->orderBy('updated_at', 'desc')
            ->limit(2)
            ->get()
            ->map(function ($item) {
                return (object) [
                    'type' => 'danger',
                    'icon' => 'fa-times',
                    'icon_class' => 'bg-rose-100 text-rose-600',
                    'message' => "Prestasi \"{$item->nama_kompetisi}\" Ditolak",
                    'detail' => $item->catatan_revisi ?? "Data tidak valid • " . ($item->updated_at ? Carbon::parse($item->updated_at)->diffForHumans() : '-')
                ];
            });

        return $approved->concat($pending)->concat($rejected)->sortByDesc(function ($item) {
            return $item->detail;
        })->take(5);
    }

    // Dashboard Mahasiswa View
    private function mahasiswaDashboard()
    {
        $user = Auth::user()->load('mahasiswa');
        $kategori = Kategori::all();
        $tingkat = Tingkat::all();
        $capaian = Capaian::all();

        if (!$user->mahasiswa) {
            return redirect()->route('profile.edit')->with('error', 'Lengkapi data mahasiswa terlebih dahulu');
        }

        $query = Prestasi::with(['kategori', 'tingkat', 'capaian', 'buktis'])
            ->where('mahasiswa_id', $user->mahasiswa->id)
            ->latest();

        $prestasiDashboard = (clone $query)->limit(5)->get();
        $prestasi = (clone $query)->paginate(10);

        $totalPrestasi = Prestasi::where('mahasiswa_id', $user->mahasiswa->id)->where('status', 'disetujui')->count();
        $prestasiDisetujui = Prestasi::where('mahasiswa_id', $user->mahasiswa->id)->where('status', 'disetujui')->count();
        $prestasiPending = Prestasi::where('mahasiswa_id', $user->mahasiswa->id)->where('status', 'pending')->count();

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

    /* Update profil user & mahasiswa */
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

    // API untuk mendapatkan data prestasi (SEMUA STATUS, untuk manajemen admin)
    public function getPrestasiData(Request $request)
    {
        $query = Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat', 'capaian']);

        if ($request->search) {
            $query->where(function ($q) use ($request) {
                $q->where('nama_kompetisi', 'like', '%' . $request->search . '%')
                    ->orWhereHas('mahasiswa.user', function ($sub) use ($request) {
                        $sub->where('name', 'like', '%' . $request->search . '%');
                    })
                    ->orWhereHas('mahasiswa', function ($sub) use ($request) {
                        $sub->where('nim', 'like', '%' . $request->search . '%');
                    });
            });
        }

        if ($request->jurusan) {
            $query->whereHas('mahasiswa', function ($q) use ($request) {
                $q->where('jurusan', $request->jurusan);
            });
        }

        if ($request->kategori) {
            $query->whereHas('kategori', function ($q) use ($request) {
                $q->where('nama_kategori', $request->kategori);
            });
        }

        if ($request->tingkat) {
            $query->whereHas('tingkat', function ($q) use ($request) {
                $q->where('nama_tingkat', $request->tingkat);
            });
        }

        if ($request->tahun) {
            $query->whereYear('tanggal_pelaksanaan', $request->tahun);
        }

        $prestasi = $query->orderBy('created_at', 'desc')->get();

        return response()->json($prestasi->map(function ($item) {
            return [
                'id'                  => $item->id,
                'nim'                 => $item->mahasiswa->nim ?? '-',
                'nama'                => $item->mahasiswa->user->name ?? '-',
                'jurusan'             => $item->mahasiswa->jurusan ?? '-',
                'nama_kompetisi'      => $item->nama_kompetisi,
                'penyelenggara'       => $item->penyelenggara ?? '-',
                'kategori'            => $item->kategori->nama_kategori ?? '-',
                'tingkat'             => $item->tingkat->nama_tingkat ?? '-',
                'capaian'             => $item->capaian->nama_capaian ?? '-',
                'tanggal_pelaksanaan' => $item->tanggal_pelaksanaan ? Carbon::parse($item->tanggal_pelaksanaan)->format('Y-m-d') : null,
                'tahun'               => $item->tanggal_pelaksanaan ? Carbon::parse($item->tanggal_pelaksanaan)->format('Y') : '-',
                'lokasi'              => $item->lokasi ?? '-',
                'link_pendukung'      => $item->link_pendukung ?? null,
                'status'              => $item->status,
                'buktis'              => $item->buktis->map(fn($b) => [
                    'file_path' => asset('storage/' . str_replace('\\', '/', $b->file_path)),
                    'tipe_file' => $b->tipe_file,
                ]),
            ];
        }));
    }

    // Get single prestasi data for edit
    public function getPrestasiDetail($id)
    {
        $prestasi = Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat', 'capaian', 'buktis'])->findOrFail($id);

        return response()->json([
            'id' => $prestasi->id,
            'mahasiswa_id' => $prestasi->mahasiswa_id,
            'nama_kompetisi' => $prestasi->nama_kompetisi,
            'penyelenggara' => $prestasi->penyelenggara,
            'tanggal_pelaksanaan' => $prestasi->tanggal_pelaksanaan ? Carbon::parse($prestasi->tanggal_pelaksanaan)->format('Y-m-d') : null,
            'tempat' => $prestasi->tempat,
            'deskripsi' => $prestasi->deskripsi,
            'link_pendukung' => $prestasi->link_pendukung,
            'dosen_pembimbing' => $prestasi->dosen_pembimbing,
            'kategori_id' => $prestasi->kategori_id,
            'tingkat_id' => $prestasi->tingkat_id,
            'capaian_id' => $prestasi->capaian_id,
        ]);
    }

    // Store new prestasi
    public function storePrestasi(Request $request)
    {
        $request->validate([
            'mahasiswa_id' => 'required|exists:mahasiswas,id',
            'nama_kompetisi' => 'required|string|max:255',
            'penyelenggara' => 'required|string|max:255',
            'tanggal_pelaksanaan' => 'required|date',
            'kategori_id' => 'required|exists:kategoris,id',
            'tingkat_id' => 'required|exists:tingkats,id',
            'capaian_id' => 'required|exists:capaian,id',
        ]);

        $prestasi = Prestasi::create([
            'mahasiswa_id' => $request->mahasiswa_id,
            'nama_kompetisi' => $request->nama_kompetisi,
            'penyelenggara' => $request->penyelenggara,
            'tanggal_pelaksanaan' => $request->tanggal_pelaksanaan,
            'tempat' => $request->tempat,
            'deskripsi' => $request->deskripsi,
            'link_pendukung' => $request->link_pendukung,
            'dosen_pembimbing' => $request->dosen_pembimbing,
            'kategori_id' => $request->kategori_id,
            'tingkat_id' => $request->tingkat_id,
            'capaian_id' => $request->capaian_id,
            'status' => 'pending',
        ]);

        return response()->json(['success' => true, 'message' => 'Prestasi berhasil ditambahkan', 'data' => $prestasi]);
    }

    // Update prestasi
    public function updatePrestasi(Request $request, $id)
    {
        $prestasi = Prestasi::findOrFail($id);

        $request->validate([
            'nama_kompetisi' => 'required|string|max:255',
            'penyelenggara' => 'required|string|max:255',
            'tanggal_pelaksanaan' => 'required|date',
            'kategori_id' => 'required|exists:kategoris,id',
            'tingkat_id' => 'required|exists:tingkats,id',
            'capaian_id' => 'required|exists:capaian,id',
        ]);

        $prestasi->update([
            'nama_kompetisi' => $request->nama_kompetisi,
            'penyelenggara' => $request->penyelenggara,
            'tanggal_pelaksanaan' => $request->tanggal_pelaksanaan,
            'tempat' => $request->tempat,
            'deskripsi' => $request->deskripsi,
            'link_pendukung' => $request->link_pendukung,
            'dosen_pembimbing' => $request->dosen_pembimbing,
            'kategori_id' => $request->kategori_id,
            'tingkat_id' => $request->tingkat_id,
            'capaian_id' => $request->capaian_id,
        ]);

        return response()->json(['success' => true, 'message' => 'Prestasi berhasil diupdate']);
    }

    // Delete prestasi
    public function deletePrestasi($id)
    {
        $prestasi = Prestasi::findOrFail($id);
        $prestasi->delete();

        return response()->json(['success' => true, 'message' => 'Prestasi berhasil dihapus']);
    }

    // API untuk Trend Data per Tahun
    public function getTrendDataByYear(Request $request)
    {
        $year = $request->get('year', date('Y'));
        $months = ['Jan', 'Feb', 'Mar', 'Apr', 'Mei', 'Jun', 'Jul', 'Agu', 'Sep', 'Okt', 'Nov', 'Des'];
        $data = [];

        for ($i = 1; $i <= 12; $i++) {
            $count = Prestasi::where('status', 'disetujui')
                ->whereMonth('tanggal_pelaksanaan', $i)
                ->whereYear('tanggal_pelaksanaan', $year)
                ->count();
            $data[] = $count;
        }

        return response()->json([
            'labels' => $months,
            'values' => $data
        ]);
    }

    // API untuk Log Activities lama
    public function getLogActivitiesApi()
    {
        $approved = Prestasi::with(['mahasiswa.user'])
            ->where('status', 'disetujui')
            ->whereNotNull('verified_at')
            ->orderBy('verified_at', 'desc')
            ->limit(10)
            ->get()
            ->map(function ($item) {
                return [
                    'type' => 'success',
                    'icon' => 'fa-check',
                    'icon_class' => 'bg-emerald-100 text-emerald-600',
                    'message' => "Prestasi \"{$item->nama_kompetisi}\" Disetujui",
                    'detail' => "Oleh Admin • " . ($item->verified_at ? Carbon::parse($item->verified_at)->diffForHumans() : '-')
                ];
            });

        return response()->json($approved);
    }
}