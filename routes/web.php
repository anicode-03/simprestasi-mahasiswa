<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\TingkatPrestasiController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\VerifikasiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\Auth\PasswordResetLinkController;
use App\Http\Controllers\Auth\NewPasswordController;
use App\Http\Controllers\Admin\MahasiswaController;
use App\Http\Controllers\Admin\AdminController;
use App\Http\Controllers\SuratKeteranganController;


Route::get('/', [HomeController::class, 'index'])->name('welcome');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');

// API ROUTES
Route::get('/api/prestasi/all', function () {
    $prestasi = \App\Models\Prestasi::with([
        'mahasiswa.user',
        'kategori',
        'tingkat',
        'capaian',
        'buktis'
    ])->where('status', 'disetujui')
        ->latest()
        ->get()
        ->map(function ($item) {
            $firstImage = $item->buktis->firstWhere('tipe_file', 'foto') ?? $item->buktis->first();

            return [
                'id' => $item->id,
                'nama' => $item->mahasiswa->user->name ?? '-',
                'nim' => $item->mahasiswa->nim ?? '-',
                'jurusan' => $item->mahasiswa->jurusan ?? '-',
                'prodi' => $item->mahasiswa->prodi ?? $item->mahasiswa->jurusan ?? '-',
                'angkatan' => $item->mahasiswa->angkatan ?? '',
                'nama_kompetisi' => $item->nama_kompetisi,
                'penyelenggara' => $item->penyelenggara,
                'kategori' => $item->kategori->nama_kategori ?? '-',
                'tingkat' => $item->tingkat->nama_tingkat ?? '-',
                'capaian' => $item->capaian->nama_capaian ?? '-',
                'tahun' => $item->tanggal_pelaksanaan ? $item->tanggal_pelaksanaan->format('Y') : '-',
                'link_pendukung' => $item->link_pendukung ?? null,
                'images' => $item->buktis->map(function ($b) {
                    $ext = strtolower(pathinfo($b->file_path, PATHINFO_EXTENSION));
                    return [
                        'url' => asset('storage/' . str_replace('\\', '/', $b->file_path)),
                        'ext' => $ext,
                        'tipe_file' => $b->tipe_file,
                    ];
                }),
            ];
        });

    return response()->json($prestasi);
})->name('api.prestasi.all');

Route::get('/prestasi/{id}/detail-public', function ($id) {
    try {
        $prestasi = \App\Models\Prestasi::with(['mahasiswa.user', 'kategori', 'tingkat', 'capaian', 'buktis'])
            ->where('status', 'disetujui')
            ->findOrFail($id);

        return response()->json([
            'id'                  => $prestasi->id,
            'nama_kompetisi'      => $prestasi->nama_kompetisi,
            'penyelenggara'       => $prestasi->penyelenggara,
            'tanggal_pelaksanaan' => $prestasi->tanggal_pelaksanaan instanceof \Carbon\Carbon
                ? $prestasi->tanggal_pelaksanaan->translatedFormat('d F Y')
                : \Carbon\Carbon::parse($prestasi->tanggal_pelaksanaan)->translatedFormat('d F Y'),
            'lokasi'              => $prestasi->tempat ?? $prestasi->lokasi ?? '-',
            'dosen_pembimbing'    => $prestasi->dosen_pembimbing ?? '-',
            'deskripsi'           => $prestasi->deskripsi ?? '-',
            'link_pendukung'      => $prestasi->link_pendukung,
            'tingkat'             => $prestasi->tingkat->nama_tingkat ?? '-',
            'capaian'             => $prestasi->capaian->nama_capaian ?? '-',
            'kategori'            => $prestasi->kategori->nama_kategori ?? '-',
            'nama'                => $prestasi->mahasiswa->user->name ?? '-',
            'nim'                 => $prestasi->mahasiswa->nim ?? '-',
            'prodi'               => $prestasi->mahasiswa->prodi ?? '-',
            'jurusan'             => $prestasi->mahasiswa->jurusan ?? '-',
            'status_validasi'     => $prestasi->status,
            'buktis'              => $prestasi->buktis->map(fn($b) => [
                'file_path' => asset('storage/' . str_replace('\\', '/', $b->file_path)),
                'tipe_file' => $b->tipe_file,
            ]),
        ]);
    } catch (\Exception $e) {
        return response()->json(['error' => $e->getMessage()], 500);
    }
});

Route::get('/search-autocomplete', [HomeController::class, 'autocomplete'])->name('search.autocomplete');
Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori');
Route::get('/prestasi-semua', function () {
    return view('kategori');
})->name('prestasi.public');

// ROUTE PASSWORD RESET
Route::middleware('guest')->group(function () {
    Route::get('/forgot-password', [PasswordResetLinkController::class, 'create'])
        ->name('password.request');
    Route::post('/forgot-password', [PasswordResetLinkController::class, 'store'])
        ->name('password.email');
    Route::get('/reset-password/{token}', [NewPasswordController::class, 'create'])
        ->name('password.reset');
    Route::post('/reset-password', [NewPasswordController::class, 'store'])
        ->name('password.update');
});

Route::middleware('auth')->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
    // ─── ADMIN ───
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard-stats', [DashboardController::class, 'getStats'])->name('dashboard.stats');
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
        Route::get('/prestasi/export-excel', [PrestasiController::class, 'exportExcel'])->name('prestasi.export');
        Route::get('/mahasiswa/export-excel', [MahasiswaController::class, 'exportExcel'])->name('mahasiswa.export');
        Route::patch('/verifikasi/{id}', [VerifikasiController::class, 'update'])->name('verifikasi.update');
        Route::delete('/verifikasi/{id}', [VerifikasiController::class, 'destroy'])->name('verifikasi.destroy');
        Route::get('/verifikasi/data', [VerifikasiController::class, 'getPendingData'])->name('verifikasi.data');
        Route::get('/verifikasi/count', [VerifikasiController::class, 'getPendingCount'])->name('verifikasi.count');
        Route::get('/verifikasi/{id}/detail', [VerifikasiController::class, 'detail'])->name('verifikasi.detail');
        Route::post('/prestasi/{id}/approve', [PrestasiController::class, 'approve'])->name('prestasi.approve');
        Route::post('/prestasi/{id}/reject', [PrestasiController::class, 'reject'])->name('prestasi.reject');
        Route::post('/prestasi/{id}/revisi', [PrestasiController::class, 'revisi'])->name('prestasi.revisi');
        Route::get('/prestasi-data', [DashboardController::class, 'getPrestasiData'])->name('prestasi.data');
        Route::get('/mahasiswa-data', [AdminController::class, 'getMahasiswaData']);
        Route::delete('/mahasiswa/{id}', [AdminController::class, 'deleteMahasiswa']);
        Route::get('/surat/generate-nomor', [SuratKeteranganController::class, 'generateNomor']);
        Route::get('/surat/mahasiswa/{id}/prestasi', [SuratKeteranganController::class, 'getPrestasi']);
        Route::post('/surat/simpan', [SuratKeteranganController::class, 'store'])->name('surat-keterangan.store');
        Route::get('/surat/cetak-pdf/{id}', [SuratKeteranganController::class, 'cetakPdf']);
        // API Routes for Prestasi Data
        Route::get('/prestasi-data', [DashboardController::class, 'getPrestasiData'])->name('prestasi.data');
        Route::get('/prestasi/{id}/detail', [DashboardController::class, 'getPrestasiDetail'])->name('prestasi.detail');
        Route::post('/prestasi', [DashboardController::class, 'storePrestasi'])->name('prestasi.store');
        Route::put('/prestasi/{id}', [DashboardController::class, 'updatePrestasi'])->name('prestasi.update');
        Route::delete('/prestasi/{id}', [DashboardController::class, 'deletePrestasi'])->name('prestasi.delete');
    });

    // ─── MAHASISWA ───
    Route::middleware(['role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');
        Route::post('/prestasi', [PrestasiController::class, 'store'])->name('prestasi.store');
        Route::get('/prestasi/{id}', [PrestasiController::class, 'show'])->name('prestasi.show');
        Route::get('/prestasi/{id}/edit', [PrestasiController::class, 'edit'])->name('prestasi.edit');
        Route::put('/prestasi/{id}', [PrestasiController::class, 'update'])->name('prestasi.update');
        Route::delete('/prestasi/{id}', [PrestasiController::class, 'destroy'])->name('prestasi.destroy');
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
    });

    Route::get('/prestasi/{id}', [PrestasiController::class, 'show'])->name('prestasi.show');

    // PERBAIKAN: Route resource kategori hanya untuk method yang butuh auth (create, store, edit, update, destroy)
    // Method index dan show tetap publik (tidak butuh login)
    Route::resource('kategori', KategoriController::class)->only(['create', 'store', 'edit', 'update', 'destroy']);

    Route::resource('tingkat_prestasi', TingkatPrestasiController::class);
    Route::resource('prestasi', PrestasiController::class)->except(['store', 'show']);
});

require __DIR__ . '/auth.php';
