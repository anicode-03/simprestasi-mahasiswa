<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_keterangans', function (Blueprint $table) {
            $table->id();
            $table->string('nomor_surat')->unique();
            $table->string('kode_dokumen', 50)->nullable()->unique();
            $table->integer('nomor_urut');
            
            // Asumsi nama tabel Anda 'mahasiswas', 'prestasis', dan 'users' (untuk admin)
            $table->foreignId('mahasiswa_id')->constrained('mahasiswas')->onDelete('cascade');
            $table->foreignId('prestasi_id')->constrained('prestasi')->onDelete('cascade');
            $table->foreignId('admin_id')->constrained('users')->onDelete('restrict');
            
            $table->string('keperluan')->nullable(); // misal: Pengajuan Beasiswa
            $table->date('tanggal_cetak');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('surat_keterangans');
    }
};