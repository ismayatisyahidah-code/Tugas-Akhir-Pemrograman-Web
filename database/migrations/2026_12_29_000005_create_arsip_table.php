<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsip', function (Blueprint $table) {
            $table->id();
            $table->string('judul', 200);
            $table->text('deskripsi')->nullable();
            $table->string('nama_file');
            $table->string('path_file', 500);
            $table->enum('tipe_file', ['pdf', 'doc', 'docx']);
            $table->foreignId('kategori_id')->constrained('kategori_arsip');
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliah');
            $table->enum('semester', ['ganjil', 'genap']);
            $table->unsignedSmallInteger('tahun');
            $table->foreignId('pengunggah_id')->constrained('users');
            $table->enum('status_publikasi', ['dipublikasikan', 'disembunyikan'])->default('dipublikasikan');
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->index('judul');
            $table->index(['mata_kuliah_id', 'kategori_id', 'tahun', 'semester'], 'idx_arsip_filter');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsip');
    }
};
