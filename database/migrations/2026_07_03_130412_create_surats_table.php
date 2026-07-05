<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('surats', function (Blueprint $table) {
            $table->id();

            $table->string('nama_pemohon')->nullable();
            $table->string('nama_meninggal')->nullable();
            $table->string('nama_pelapor')->nullable();
            $table->string('alamat_domisili')->nullable();
            $table->string('nama_usaha')->nullable();
            $table->string('jenis_usaha')->nullable();
            $table->string('nama_lengkap')->nullable();
            $table->string('nama_alias')->nullable();
            
            // Relasi ke tabel users (Warga yang mengajukan surat)
            $table->foreignId('user_id')->constrained()->onDelete('cascade');

            // Pilihan jenis pelayanan e-surat
            $table->enum('jenis_surat', ['SKCK', 'Kematian', 'Usaha', 'Domisili', 'Satu Nama']);

            // Keperluan atau alasan warga membuat surat
            $table->text('keperluan');

            // Alur status dokumen (default: pending)
            $table->enum('status', ['pending', 'approved', 'rejected'])->default('pending');

            // Catatan dari pihak admin/staff jika ada revisi atau penolakan
            $table->text('catatan_admin')->nullable();

            // Nomor surat resmi (diisi oleh admin/staff saat mengubah status menjadi approved)
            $table->string('nomor_surat')->nullable();

            // Tempat menyimpan nama/path file PDF yang di-upload staff
            $table->string('file_pdf')->nullable();

            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('surats');
    }
};
