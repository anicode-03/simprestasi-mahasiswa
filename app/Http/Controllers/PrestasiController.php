<?php

namespace App\Http\Controllers;

use App\Models\Prestasi;
use App\Models\Kategori;
use App\Models\Tingkat;
use App\Models\Capaian;
use App\Models\BuktiPrestasi;
use App\Mail\PrestasiStatusChanged;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Mail;


class PrestasiController extends Controller
{
    public function index()
    {
        $user     = Auth::user();
        $kategori = Kategori::all();
        $tingkat  = Tingkat::all();
        $capaian  = Capaian::all();

        $query = Prestasi::with([
            'mahasiswa.user',
            'kategori',
            'tingkat',
            'capaian',
            'verifier',
        ])->latest();

        if ($user->role === 'mahasiswa') {
            $query->where('mahasiswa_id', $user->mahasiswa->id);
        }

        $prestasi = $query->paginate(10);

        return view('mahasiswa.dashboard', compact('prestasi', 'kategori', 'tingkat', 'capaian'));
    }


    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'nama_kompetisi'    => 'required|string|max:255',
            'penyelenggara'     => 'required|string|max:255',
            'kategori_id'       => 'required|exists:kategoris,id',
            'tingkat_id'        => 'required|exists:tingkats,id',
            'capaian_id'        => 'required|exists:capaians,id',
            'tanggal'           => 'required|date',
            'dosen'             => 'nullable|string|max:255',
            'lokasi'            => 'nullable|string|max:255',
            'link_pendukung'    => 'nullable|url|max:255',
            'deskripsi'         => 'nullable|string|max:1000',
            'file_sertifikat.*' => 'nullable|file|mimes:pdf|max:5120',
            'file_foto.*'       => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        $prestasi = Prestasi::create([
            'mahasiswa_id'        => $user->mahasiswa->id,
            'kategori_id'         => $request->kategori_id,
            'tingkat_id'          => $request->tingkat_id,
            'capaian_id'          => $request->capaian_id,
            'nama_kompetisi'      => $request->nama_kompetisi,
            'penyelenggara'       => $request->penyelenggara,
            'dosen_pembimbing'    => $request->dosen,
            'lokasi'              => $request->lokasi,
            'tanggal_pelaksanaan' => $request->tanggal,
            'link_pendukung'      => $request->link_pendukung,
            'deskripsi'           => $request->deskripsi,
            'status'              => 'pending',
        ]);

        if ($request->hasFile('file_sertifikat')) {
            foreach ($request->file('file_sertifikat') as $file) {
                $path = $file->store('bukti/sertifikat', 'public');
                BuktiPrestasi::create([
                    'prestasi_id' => $prestasi->id,
                    'file_path'   => $path,
                    'tipe_file'   => 'sertifikat',
                ]);
            }
        }

        if ($request->hasFile('file_foto')) {
            foreach ($request->file('file_foto') as $file) {
                $path = $file->store('bukti/foto', 'public');
                BuktiPrestasi::create([
                    'prestasi_id' => $prestasi->id,
                    'file_path'   => $path,
                    'tipe_file'   => 'foto',
                ]);
            }
        }

        // ✅ Session key khusus pengajuan
        return redirect()->back()->with([
            'pengajuan_success' => 'Prestasi berhasil diajukan! Menunggu verifikasi admin.',
            'last_section' => 'pengajuan'
        ]);
    }




    public function show(int $id)
    {
        $prestasi = Prestasi::with([
            'mahasiswa.user',
            'kategori',
            'tingkat',
            'capaian',
            'buktis',
            'verifier',
        ])->findOrFail($id);

        $this->authorizeOwner($prestasi);

        return view('mahasiswa.prestasi.show', compact('prestasi'));
    }



    //mahasiswa
    public function update(Request $request, int $id) {
        
        $prestasi = Prestasi::findOrFail($id);

        $this->authorizeOwner($prestasi);

        if (!$prestasi->canBeEdit()) {
            return back()->with('error', 'Prestasi sudah diverifikasi dan tidak dapat diubah.');
        }

        $request->validate([
            'nama_kompetisi'    => 'required|string|max:255',
            'penyelenggara'     => 'required|string|max:255',
            'kategori_id'       => 'required|exists:kategoris,id',
            'tingkat_id'        => 'required|exists:tingkats,id',
            'capaian_id'        => 'required|exists:capaians,id',
            'tanggal'           => 'required|date',
            'dosen'             => 'nullable|string|max:255',
            'lokasi'            => 'nullable|string|max:255',
            'link_pendukung'    => 'nullable|url|max:255',
            'deskripsi'         => 'nullable|string|max:1000',
            'file_sertifikat.*' => 'nullable|file|mimes:pdf|max:5120',
            'file_foto.*'       => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
        ]);
        
        $prestasi->update([
            'kategori_id'         => $request->kategori_id,
            'tingkat_id'          => $request->tingkat_id,
            'capaian_id'          => $request->capaian_id,
            'nama_kompetisi'      => $request->nama_kompetisi,
            'penyelenggara'       => $request->penyelenggara,
            'dosen_pembimbing'    => $request->dosen,
            'lokasi'              => $request->lokasi,
            'tanggal_pelaksanaan' => $request->tanggal,
            'link_pendukung'      => $request->link_pendukung,
            'deskripsi'           => $request->deskripsi,
        ]);

        if ($request->hasFile('file_sertifikat')) {
            foreach ($request->file('file_sertifikat') as $file) {
                $path = $file->store('bukti/sertifikat', 'public');
                BuktiPrestasi::create([
                    'prestasi_id' => $prestasi->id,
                    'file_path' =>$path,
                    'tipe_file' => 'sertifikat',
                ]);
            }
        }

        if ($request->hasFile('file_foto')) {
            foreach ($request->file('file_foto') as $file) {
                $path = $file->store('bukti/foto', 'public');
                BuktiPrestasi::create([
                    'prestasi_id' => $prestasi->id,
                    'file_path' => $path,
                    'tipe_file' => 'foto',
                ]);
            }
        }
        return back()->with('success', 'Prestasi berhasil diperbarui.');
    }







    public function approve(int $id)
    {
        if (Auth::user()->role !== 'admin') {
            abort(403, 'Hanya admin yang dapat menyetujui prestasi.');
        }

        $prestasi = Prestasi::findOrFail($id);

        if ($prestasi->status != 'pending') {
            return back()->with('error', 'Prestasi sudah disetujui');
        }

        $prestasi->update([
            'status'      => 'disetujui',
            'verified_by' => Auth::id(),
            'verified_at' => now(),
        ]);

        return back()->with('verifikasi_success', 'Prestasi berhasil disetujui.');
    }




    public function reject(Request $request, int $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:500',
        ]);

        $prestasi = Prestasi::findOrFail($id);

        $prestasi->update([
            'status'        => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
            'verified_by'   => Auth::id(),
            'verified_at'   => now(),
        ]);

        return back()->with('verifikasi_success', 'Prestasi telah ditolak.');
    }




    public function revisi(Request $request, int $id)
    {
        $request->validate([
            'catatan_admin' => 'required|string|max:500',
        ]);

        $prestasi = Prestasi::findOrFail($id);

        $prestasi->update([
            'status'        => 'revisi',
            'catatan_admin' => $request->catatan_admin,
            'verified_by'   => Auth::id(),
            'verified_at'   => now(),
        ]);

        return back()->with('verifikasi_success', 'Prestasi dikembalikan untuk revisi.');
    }

    public function edit(int $id)
    {
        $prestasi = Prestasi::with(['kategori', 'tingkat', 'capaian', 'buktis'])->findOrFail($id);
        $this->authorizeOwner($prestasi);

        return response()->json($prestasi);
    }

    public function update(Request $request, int $id)
    {
        $prestasi = Prestasi::findOrFail($id);
        $this->authorizeOwner($prestasi);

        $request->validate([
            'nama_kompetisi'    => 'required|string|max:255',
            'penyelenggara'     => 'required|string|max:255',
            'kategori_id'       => 'required|exists:kategoris,id',
            'tingkat_id'        => 'required|exists:tingkats,id',
            'capaian_id'        => 'required|exists:capaians,id',
            'tanggal'           => 'required|date',
            'dosen'             => 'nullable|string|max:255',
            'lokasi'            => 'nullable|string|max:255',
            'link_pendukung'    => 'nullable|url|max:255',
            'deskripsi'         => 'nullable|string|max:1000',
            'file_sertifikat.*' => 'nullable|file|mimes:pdf|max:5120',
            'file_foto.*'       => 'nullable|file|mimes:jpg,jpeg,png,webp|max:5120',
        ]);

        // Update data prestasi
        $prestasi->update([
            'kategori_id'         => $request->kategori_id,
            'tingkat_id'          => $request->tingkat_id,
            'capaian_id'          => $request->capaian_id,
            'nama_kompetisi'      => $request->nama_kompetisi,
            'penyelenggara'       => $request->penyelenggara,
            'dosen_pembimbing'    => $request->dosen,
            'lokasi'              => $request->lokasi,
            'tanggal_pelaksanaan' => $request->tanggal,
            'link_pendukung'      => $request->link_pendukung,
            'deskripsi'           => $request->deskripsi,
            'status'              => 'pending',
        ]);

        // Handle file yang dihapus
        if ($request->has('delete_files')) {
            foreach ($request->delete_files as $fileId) {
                $bukti = BuktiPrestasi::find($fileId);
                if ($bukti) {
                    if (Storage::disk('public')->exists($bukti->file_path)) {
                        Storage::disk('public')->delete($bukti->file_path);
                    }
                    $bukti->delete();
                }
            }
        }

        // Upload file sertifikat baru
        if ($request->hasFile('file_sertifikat')) {
            foreach ($request->file('file_sertifikat') as $file) {
                $path = $file->store('bukti/sertifikat', 'public');
                BuktiPrestasi::create([
                    'prestasi_id' => $prestasi->id,
                    'file_path'   => $path,
                    'tipe_file'   => 'sertifikat',
                ]);
            }
        }

        // Upload file foto baru
        if ($request->hasFile('file_foto')) {
            foreach ($request->file('file_foto') as $file) {
                $path = $file->store('bukti/foto', 'public');
                BuktiPrestasi::create([
                    'prestasi_id' => $prestasi->id,
                    'file_path'   => $path,
                    'tipe_file'   => 'foto',
                ]);
            }
        }

        // ✅ Session key khusus pengajuan (history)
        return redirect()->route('mahasiswa.dashboard')->with([
            'pengajuan_success' => 'Data prestasi berhasil diperbarui!',
            'last_section' => 'pengajuan'
        ]);
    }

    public function destroy(int $id)
    {
        $prestasi = Prestasi::with('buktis')->findOrFail($id);
        $this->authorizeOwner($prestasi);

        // Hapus file fisik dari storage
        foreach ($prestasi->buktis as $bukti) {
            if (Storage::disk('public')->exists($bukti->file_path)) {
                Storage::disk('public')->delete($bukti->file_path);
            }
        }

        // Hapus data prestasi
        $prestasi->delete();

        // ✅ Session key khusus pengajuan (history)
        return redirect()->route('mahasiswa.dashboard')->with([
            'pengajuan_success' => 'Data prestasi berhasil dihapus!',
            'last_section' => 'pengajuan'
        ]);
    }




    private function authorizeOwner(Prestasi $prestasi)
    {
        $user = Auth::user();
        if ($user->role === 'mahasiswa' && $prestasi->mahasiswa_id !== $user->mahasiswa->id) {
            abort(403, 'Anda tidak memiliki akses ke data ini.');
        }
    }
}