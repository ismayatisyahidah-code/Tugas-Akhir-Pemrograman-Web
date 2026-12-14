<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('laporan_dokumens', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('arsip_id')->constrained('arsips')->cascadeOnDelete();
            $table->enum('alasan', ['File Rusak', 'Tidak Sesuai Deskripsi', 'Tidak Relevan', 'Lainnya']);
            $table->text('keterangan')->nullable();
            $table->enum('status', ['pending', 'resolved'])->default('pending');
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('laporan_dokumens');
    }
};