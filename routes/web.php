<?php

use App\Models\User;
use App\Http\Controllers\NotificationController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\KategoriController;
use App\Http\Controllers\KontakController;
use App\Http\Controllers\TingkatPrestasiController;
use App\Http\Controllers\PrestasiController;
use App\Http\Controllers\Admin\VerifikasiController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\HomeController;

Route::get('/', [HomeController::class, 'index'])->name('welcome');
Route::get('/kontak', [KontakController::class, 'index'])->name('kontak.index');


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
            'prodi' => $item->mahasiswa->prodi ?? $item->mahasiswa->jurusan ?? '-',
            'angkatan' => $item->mahasiswa->angkatan ?? '',
            'nama_kompetisi' => $item->nama_kompetisi,
            'penyelenggara' => $item->penyelenggara,
            'kategori' => $item->kategori->nama_kategori ?? '-',
            'tingkat' => $item->tingkat->nama_tingkat ?? '-',
            'capaian' => $item->capaian->nama_capaian ?? '-',
            'tahun' => $item->tanggal_pelaksanaan ? $item->tanggal_pelaksanaan->format('Y') : '-',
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
    $prestasi = \App\Models\Prestasi::with([
        'mahasiswa.user',
        'kategori',
        'tingkat',
        'capaian',
        'buktis'
    ])->where('status', 'disetujui')->findOrFail($id);

    return response()->json([
        'id'                 => $prestasi->id,
        'nama_kompetisi'     => $prestasi->nama_kompetisi,
        'penyelenggara'      => $prestasi->penyelenggara,
        'tanggal_pelaksanaan' => optional($prestasi->tanggal_pelaksanaan)->format('d F Y'),
        'lokasi'             => $prestasi->lokasi ?? '-',
        'dosen_pembimbing'   => $prestasi->dosen_pembimbing ?? '-',
        'deskripsi'          => $prestasi->deskripsi ?? '-',
        'tingkat'            => $prestasi->tingkat->nama_tingkat ?? '-',
        'capaian'            => $prestasi->capaian->nama_capaian ?? '-',
        'kategori'           => $prestasi->kategori->nama_kategori ?? '-',
        'nama'               => $prestasi->mahasiswa->user->name ?? '-',
        'nim'                => $prestasi->mahasiswa->nim ?? '-',
        'prodi'              => $prestasi->mahasiswa->prodi ?? $prestasi->mahasiswa->jurusan ?? '-',
        'buktis'             => $prestasi->buktis->map(fn($b) => [
            'file_path' => asset('storage/' . str_replace('\\', '/', $b->file_path)),
            'tipe_file' => $b->tipe_file,
        ]),
    ]);
})->name('prestasi.detail.public');

// ✅ KATEGORI ROUTE
Route::get('/kategori', [KategoriController::class, 'index'])->name('kategori');

Route::middleware('auth')->group(function () {
    //notification
    Route::get('/check-new-notifications', function() {
        $user = auth()->user();
        $newNotifs = $user->notifications()
            ->whereNull('read_at')
            ->where('created_at', '>', now()->subMinutes(1))
            ->get();

        return response()->json($newNotifs->map(fn($n) => [
            'id' => $n->id,
            'title' => $n->data['title'],
            'message' => $n->data['message'],
            'status' => $n->data['status'],
        ]));
    });


    Route::get('/latest-notifications', function() {
        $notifs = auth()->user()->notifications()->latest()->take(20)->get();
        return response()->json($notifs->map(fn($n) => [
            'id' => $n->id,
            'data' => $n->data,
            'read_at' => $n->read_at,
            'created_at' => $n->created_at->diffForHumans(),
        ]));
    });

    Route::post('/mark-notification-read/{id}', function($id) {
        $notif = auth()->user()->notifications()->where('id', $id)->first();
        if ($notif) $notif->markAsRead();
        return response()->json(['succes' => true]);
    });

    Route::post('/mark-all-notifications-read', function() {
        auth()->user()->notifications()->markAsRead();
        return response()->json(['success' => true]);
    });


    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // ─── ADMIN ───
    Route::middleware(['role:admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/verifikasi', [VerifikasiController::class, 'index'])->name('verifikasi.index');
        Route::get('/verifikasi/{id}', [VerifikasiController::class, 'show'])->name('verifikasi.show');
        Route::patch('/verifikasi/{id}', [VerifikasiController::class, 'update'])->name('verifikasi.update');
        Route::delete('/verifikasi/{id}', [VerifikasiController::class, 'destroy'])->name('verifikasi.destroy');
        Route::get('/verifikasi/data', [VerifikasiController::class, 'getPendingData'])->name('verifikasi.data');
        Route::get('/verifikasi/count', [VerifikasiController::class, 'getPendingCount'])->name('verifikasi.count');
        Route::get('/verifikasi/{id}/detail', [VerifikasiController::class, 'detail'])->name('verifikasi.detail');
        
        
        Route::post('/prestasi/{id}/setujui', [VerifikasiController::class, 'setujui'])->name('prestasi.approve');
        Route::post('/prestasi/{id}/tolak', [VerifikasiController::class, 'tolak'])->name('prestasi.reject');
        Route::post('/prestasi/{id}/revisi', [VerifikasiController::class, 'revisi'])->name('prestasi.revisi');
    });

    // ─── MAHASISWA ───
    Route::middleware(['role:mahasiswa'])->prefix('mahasiswa')->name('mahasiswa.')->group(function () {
        Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

        Route::get('/prestasi', [PrestasiController::class, 'index'])->name('prestasi.index');
        Route::post('/prestasi', [PrestasiController::class, 'store'])->name('prestasi.store');
        Route::get('/prestasi/{id}', [PrestasiController::class, 'show'])->name('prestasi.show');
        Route::get('/prestasi/{id}/edit', [PrestasiController::class, 'edit'])->name('prestasi.edit');
        Route::put('/prestasi/{id}', [PrestasiController::class, 'update'])->name('prestasi.update');
        Route::delete('/prestasi/{id}', [PrestasiController::class, 'destroy'])->name('prestasi.destroy');
        Route::post('/prestasi/{id}/resubmit', [PrestasiController::class, 'resubmit'])->name('prestasi.resubmit');
        
        Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
        Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');

        Route::get('/notifications', [NotificationController::class, 'index'])->name('notifications.index');
        Route::patch('/notifications/read', [NotificationController::class, 'markAsRead'])->name('notifications.markRead');

    });
});

require __DIR__ . '/auth.php';