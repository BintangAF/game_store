<?php

use App\Services\OrderFulfillment;
use Illuminate\Database\Migrations\Migration;

return new class extends Migration
{
    public function up(): void
    {
        OrderFulfillment::backfillLibraries();
    }

    public function down(): void
    {
    }
};
