<?php

// ============================================================
// FILE: database/migrations/2026_05_07_000001_add_midtrans_columns_to_sales.php
// Taruh di folder database/migrations/
// Lalu jalankan: php artisan migrate
// ============================================================

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            // Order ID unik untuk Midtrans
            $table->string('midtrans_order_id')->nullable()->after('payment_method');
            // Status: pending, paid, failed, cancelled
            $table->enum('payment_status', ['pending', 'paid', 'failed', 'cancelled'])
                  ->default('pending')->after('midtrans_order_id');
            // Snap token dari Midtrans
            $table->string('snap_token')->nullable()->after('payment_status');
            // Perbesar total_price supaya tidak out of range
            $table->bigInteger('total_price')->change();
        });
    }

    public function down(): void
    {
        Schema::table('sales', function (Blueprint $table) {
            $table->dropColumn(['midtrans_order_id', 'payment_status', 'snap_token']);
        });
    }
};
