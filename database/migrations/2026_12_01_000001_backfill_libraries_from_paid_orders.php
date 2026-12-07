<?php

use App\Services\OrderFulfillment;
use Illuminate\Database\Migrations\Migration;

/**
 * Isi tabel libraries dari order berstatus paid yang sudah ada, supaya Koleksi dan menu Library di admin
 * langsung terisi untuk data lama. Aman dijalankan berulang (insertOrIgnore + unique user_id+game_id).
 */
return new class extends Migration
{
    public function up(): void
    {
        OrderFulfillment::backfillLibraries();
    }

    public function down(): void
    {
        // data library tidak dihapus saat rollback
    }
};
