<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('riwayat_unduhan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('arsip_id')->constrained('arsip')->cascadeOnDelete();
            $table->timestamp('waktu_unduh')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('riwayat_unduhan');
    }
};
