<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Prestasi extends Model
{
    protected $table = 'prestasi';
    protected $fillable = [
        'mahasiswa_id',
        'kategori_id',
        'tingkat_id',
        'capaian_id',
        'nama_kompetisi',
        'penyelenggara',
        'dosen_pembimbing',
        'lokasi',
        'tanggal_pelaksanaan',
        'link_pendukung',
        'deskripsi',          
        'status',
        'catatan_admin',
        'verified_by',
        'verified_at',
    ];

    protected $casts = [
        'tanggal_pelaksanaan' => 'date',
        'verified_at'         => 'datetime',
    ];

    // RELASI 

    public function mahasiswa()
    {
        return $this->belongsTo(Mahasiswa::class);
    }

    public function kategori(): BelongsTo
    {
        return $this->belongsTo(Kategori::class, 'kategori_id', 'id');
        return $this->belongsTo(Kategori::class, 'kategori_id');
    }

    public function tingkat()
    {
        return $this->belongsTo(Tingkat::class, 'tingkat_id', 'id');
        return $this->belongsTo(Tingkat::class, 'tingkat_id');
    }

    public function capaian()
    {
        return $this->belongsTo(Capaian::class);
    }

    public function buktiPrestasi()
    {
        return $this->hasMany(BuktiPrestasi::class);
        return $this->hasOne(DetailPengajuanPrestasi::class); // Sesuaikan dengan nama model detail Anda
    }

    public function verifiedBy()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function detailPengajuan()
    {
        return $this->hasOne(DetailPengajuanPrestasi::class);
    }


    //data pending
    public function scopePending($query) {
        return $query->where('status', 'pending');
    }

    // setujui
    public function scopeApproved($query) {
        return $query->where('status', 'disetujui');
    }

    //tolak
    public function scopeRejected($query) {
        return $query->where('status', 'ditolak');
    }

    //revisi
    public function scopeRevisi($query) {
        return $query->where('status', 'revisi');
    }

    //cek pending
    public function isPending(): bool {
        return $this->status === 'pending';
    }

    //cek setujui
    public function isApproved(): bool {
        return $this->status === 'disetujui';
    }

    //cek tolak
    public function isRejected(): bool {
        return $this->status === 'ditolak';
    }

    //edit
    public function canBeEdit(): bool {
        return in_array ($this->status, ['pending', 'revisi']);
    }

}