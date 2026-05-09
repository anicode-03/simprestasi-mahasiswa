<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuktiPrestasi extends Model
{
    protected $table = 'bukti_prestasi';

    protected $fillable = [
        'prestasi_id',
        'file_path',
        'tipe_file'  // ← field yang ada di database
    ];

    protected $casts = [
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    /**
     * Accessor untuk mendapatkan nama file dari path
     */
    public function getNamaFileAttribute()
    {
        return basename($this->file_path);
    }

    /**
     * Accessor untuk mendapatkan ekstensi file
     */
    public function getEkstensiAttribute()
    {
        return strtolower(pathinfo($this->file_path, PATHINFO_EXTENSION));
    }

    /**
     * Accessor untuk mendapatkan URL file yang benar
     */
    public function getFileUrlAttribute()
    {
        $path = str_replace('\\', '/', $this->file_path);
        
        // Jika path sudah lengkap dengan storage
        if (str_starts_with($path, 'storage/')) {
            return asset($path);
        }
        
        // Jika path relatif
        return asset('storage/' . $path);
    }

    public function prestasi(): BelongsTo
    {
        return $this->belongsTo(Prestasi::class, 'prestasi_id', 'id');
    }
}