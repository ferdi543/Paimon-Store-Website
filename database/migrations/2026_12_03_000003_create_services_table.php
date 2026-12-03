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
        Schema::create('services', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->string('kategori', 50);
            $table->string('nama_layanan', 150);
            $table->unsignedInteger('harga');
            $table->unsignedSmallInteger('estimasi_hari')->default(1);
            $table->unsignedSmallInteger('estimasi_jam')->default(24);
            $table->boolean('is_active')->default(true);
            $table->timestamps();

            $table->index(['game_id', 'kategori']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('services');
    }
};
