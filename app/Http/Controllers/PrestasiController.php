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

        $prestasi = Prestasi::with(['kategori', 'tingkat', 'capaian', 'buktiPrestasi'])
        ->where('mahasiswa_id', $user->mahasiswa->id)
        ->latest()
        ->paginate(10)
        ->through(function ($p) {
            
            return $p->only([
                'id', 'status', 'nama_kompetisi', 'penyelenggara', 
                'tanggal_pelaksanaan', 'kategori_id', 'tingkat_id', 
                'capaian_id', 'dosen_pembimbing', 'lokasi', 
                'link_pendukung', 'deskripsi', 'buktiPrestasi'
            ]);
        });

        return view('mahasiswa.prestasi.index', compact('user','prestasi', 'kategori', 'tingkat', 'capaian'));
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
            'buktiPrestasi',
            'verifier',
        ])->findOrFail($id);

        $this->authorizeOwner($prestasi);

        return view('mahasiswa.prestasi.show', compact('prestasi'));
    }


    public function edit(int $id)
    {
        $prestasi = Prestasi::with(['kategori', 'tingkat', 'capaian', 'buktiPrestasi'])->findOrFail($id);
        $this->authorizeOwner($prestasi);

        return response()->json($prestasi);
    }



    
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


    public function resubmit(Request $request, int $id) {
        $prestasi = Prestasi::findOrFail($id);

        if (Auth::user()->role !== 'mahasiswa' || 
            Auth::user()->mahasiswa->id !== $prestasi->mahasiswa_id) {
            abort(403, 'Unauthorized action.');
        }

        if ($prestasi->status !== 'revisi') {
            return back()->with('error', 'Pengajuan ini tidak dalam status revisi.');
        }

        $prestasi->update([
            'status'        => 'pending',
            'catatan_admin' => null,
            'verified_by'   => null,
            'verified_at'   => null,
            'updated_at'    => now(),
        ]);

        if (method_exists($prestasi, 'detailPengajuan') && $prestasi->detailPengajuan) {
            $prestasi->detailPengajuan->update([
                'status'        => 'Diajukan',
                'reviewer_id'   => null,
                'catatan_admin' => null,
            ]);
        }

        return redirect()->route('mahasiswa.prestasi.index')
            ->with('success', 'Pengajuan berhasil dikirim ulang! Menunggu verifikasi admin.');
    }



    public function destroy(int $id)
    {
        $prestasi = Prestasi::with('buktiPrestasi')->findOrFail($id);
        $this->authorizeOwner($prestasi);

        
        foreach ($prestasi->buktiPrestasi as $bukti) {
            if (Storage::disk('public')->exists($bukti->file_path)) {
                Storage::disk('public')->delete($bukti->file_path);
            }
        }

        // Hapus data prestasi
        $prestasi->delete();

        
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