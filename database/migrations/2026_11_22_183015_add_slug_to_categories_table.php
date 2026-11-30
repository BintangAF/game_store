<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Kolom slug sudah dibuat di create_categories_table. Migration ini dipertahankan agar daftar
     * migration sama dengan database MySQL, dan hanya menambah kolom bila belum ada.
     */
    public function up(): void
    {
        if (Schema::hasColumn('categories', 'slug')) {
            return;
        }

        Schema::table('categories', function (Blueprint $table) {
            $table->string('slug', 50)->nullable()->unique();
        });
    }

    public function down(): void
    {
        // sengaja kosong: kolom slug dimiliki oleh migration create_categories_table
    }
};
