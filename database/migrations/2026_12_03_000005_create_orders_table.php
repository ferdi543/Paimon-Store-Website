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
        Schema::create('orders', function (Blueprint $table) {
            $table->id();
            $table->string('invoice', 40)->unique();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->foreignId('booster_id')->nullable()->constrained('boosters')->nullOnDelete();
            $table->string('login_via', 60);
            $table->string('account_email', 150);
            $table->text('account_password');
            $table->string('server', 40);
            $table->text('catatan')->nullable();
            $table->string('whatsapp', 25);
            $table->string('metode_bayar', 50);
            $table->unsignedInteger('subtotal');
            $table->unsignedInteger('biaya');
            $table->unsignedInteger('total');
            $table->unsignedInteger('total_estimasi_jam')->default(0);
            $table->enum('status', ['unpaid', 'proses', 'selesai'])->default('unpaid')->index();
            $table->timestamp('expires_at');
            $table->timestamp('started_at')->nullable();
            $table->timestamp('estimated_finish_at')->nullable();
            $table->timestamp('completed_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('orders');
    }
};
