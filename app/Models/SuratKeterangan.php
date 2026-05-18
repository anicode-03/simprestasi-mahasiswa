<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratKeterangan extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_surat', 'kode_dokumen', 'nomor_urut', 'mahasiswa_id', 
        'prestasi_id', 'admin_id', 'keperluan', 'tanggal_cetak'
    ];

    public function mahasiswa() {
        return $this->belongsTo(Mahasiswa::class);
    }
    public function prestasi() {
        return $this->belongsTo(Prestasi::class);
    }
    public function admin() {
        return $this->belongsTo(User::class, 'admin_id');
    }
}