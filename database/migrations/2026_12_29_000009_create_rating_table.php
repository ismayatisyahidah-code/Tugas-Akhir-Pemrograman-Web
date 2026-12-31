<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('rating', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained('users')->cascadeOnDelete();
            $table->foreignId('arsip_id')->constrained('arsip')->cascadeOnDelete();
            $table->unsignedTinyInteger('bintang');
            $table->text('komentar')->nullable();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();
            $table->unique(['user_id', 'arsip_id'], 'uq_rating_user_arsip');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                'ALTER TABLE rating ADD CONSTRAINT chk_rating_bintang CHECK (bintang BETWEEN 1 AND 5)'
            );
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('rating');
    }
};