<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pengajuan_arsip', function (Blueprint $table) {
            $table->id();
            $table->foreignId('pengaju_id')->constrained('users');
            $table->string('judul', 200);
            $table->text('deskripsi')->nullable();
            $table->string('nama_file');
            $table->string('path_file', 500);
            $table->enum('tipe_file', ['pdf', 'doc', 'docx']);
            $table->foreignId('kategori_id')->constrained('kategori_arsip');
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliah');
            $table->enum('semester', ['ganjil', 'genap']);
            $table->unsignedSmallInteger('tahun');
            $table->enum('status', ['menunggu', 'disetujui', 'ditolak'])->default('menunggu');
            $table->text('catatan_verifikasi')->nullable();
            $table->foreignId('verifikator_id')->nullable()->constrained('users')->nullOnDelete();
            $table->foreignId('arsip_id')->nullable()->unique()->constrained('arsip')->nullOnDelete();
            $table->timestamp('tanggal_pengajuan')->useCurrent();
            $table->dateTime('tanggal_verifikasi')->nullable();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pengajuan_arsip');
    }
};
