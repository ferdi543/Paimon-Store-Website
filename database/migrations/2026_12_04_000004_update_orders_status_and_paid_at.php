<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            $table->timestamp('paid_at')->nullable()->after('status');
            $table->timestamp('queued_at')->nullable()->after('paid_at');
        });

        // Map status lama 'proses' -> 'paid' sebelum enum diperbarui.
        DB::table('orders')
            ->where('status', 'proses')
            ->update([
                'status' => 'paid',
                'paid_at' => DB::raw('COALESCE(paid_at, updated_at, created_at)'),
            ]);

        // Backfill paid_at untuk pesanan lama yang sudah dikerjakan atau selesai.
        DB::table('orders')
            ->whereIn('status', ['dikerjakan', 'selesai'])
            ->whereNull('paid_at')
            ->update([
                'paid_at' => DB::raw('COALESCE(started_at, completed_at, updated_at, created_at)'),
            ]);

        Schema::table('orders', function (Blueprint $table) {
            $table->enum('status', ['unpaid', 'paid', 'antrian', 'dikerjakan', 'selesai'])
                ->default('unpaid')
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('orders')
            ->whereIn('status', ['paid', 'antrian'])
            ->update(['status' => 'proses']);

        Schema::table('orders', function (Blueprint $table) {
            $table->enum('status', ['unpaid', 'proses', 'dikerjakan', 'selesai'])
                ->default('unpaid')
                ->change();
        });

        Schema::table('orders', function (Blueprint $table) {
            $table->dropColumn(['paid_at', 'queued_at']);
        });
    }
};
