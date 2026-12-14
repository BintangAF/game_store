<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Kolom pembayaran di orders: order_id Midtrans (payment_ref), snap token, dan waktu dibayar.
 * Aman dijalankan bila sebagian kolom sudah ada.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            if (! Schema::hasColumn('orders', 'payment_ref')) {
                $table->string('payment_ref', 64)->nullable();
            }
            if (! Schema::hasColumn('orders', 'snap_token')) {
                $table->string('snap_token', 100)->nullable();
            }
            if (! Schema::hasColumn('orders', 'paid_at')) {
                $table->timestamp('paid_at')->nullable();
            }
        });
    }

    public function down(): void
    {
        Schema::table('orders', function (Blueprint $table) {
            foreach (['payment_ref', 'snap_token', 'paid_at'] as $column) {
                if (Schema::hasColumn('orders', $column)) {
                    $table->dropColumn($column);
                }
            }
        });
    }
};
