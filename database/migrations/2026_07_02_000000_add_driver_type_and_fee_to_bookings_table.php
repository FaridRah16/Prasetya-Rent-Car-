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
        Schema::table('bookings', function (Blueprint $table) {
            // Jenis tarif driver bila customer memakai driver:
            // 'dalam_kota' (Rp 250rb/hari) atau 'luar_kota' (Rp 350rb/hari).
            // NULL bila booking tanpa driver.
            $table->string('driver_type')->nullable()->after('driver_id');
            // Total biaya driver = tarif per-hari (config business.driver_rates)
            // dikali jumlah hari sewa. Disimpan permanen agar tahan bila tarif
            // berubah di kemudian hari. 0 untuk booking tanpa driver.
            $table->decimal('driver_fee', 10, 2)->default(0)->after('driver_type');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['driver_type', 'driver_fee']);
        });
    }
};
