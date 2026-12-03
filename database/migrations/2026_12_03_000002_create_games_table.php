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
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            $table->string('nama_game', 100);
            $table->string('slug', 120)->unique();
            $table->string('developer', 100)->nullable();
            $table->text('deskripsi');
            $table->string('gambar')->nullable();
            $table->string('icon', 60)->nullable();
            $table->string('theme', 20)->nullable()->default('gi');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
