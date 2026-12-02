<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->year('year')->nullable()->change();
            $table->string('color')->nullable()->change();
            $table->decimal('price_per_day', 10, 2)->nullable()->change();
        });
    }

    public function down(): void
    {
        Schema::table('cars', function (Blueprint $table) {
            $table->year('year')->nullable(false)->change();
            $table->string('color')->nullable(false)->change();
            $table->decimal('price_per_day', 10, 2)->nullable(false)->change();
        });
    }
};
