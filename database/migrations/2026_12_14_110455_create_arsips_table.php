<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('arsips', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('mata_kuliah_id')->constrained('mata_kuliahs')->cascadeOnDelete();
            $table->string('judul');
            $table->enum('kategori', ['Materi', 'Catatan', 'Modul', 'Soal UTS', 'Soal UAS']);
            $table->string('tahun_ajaran');
            $table->enum('tipe_sumber', ['file_pdf', 'link_drive'])->default('file_pdf');
            $table->string('file_path')->nullable();
            $table->string('link_url')->nullable();
            $table->enum('status', ['pending', 'published', 'hidden'])->default('published');
            $table->boolean('is_verified_dosen')->default(false);
            $table->unsignedInteger('jumlah_download')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('arsips');
    }
};