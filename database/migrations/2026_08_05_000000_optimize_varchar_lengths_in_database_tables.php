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
        Schema::table('users', function (Blueprint $table) {
            $table->string('name', 100)->change();
            $table->string('email', 150)->change();
            $table->string('phone', 20)->nullable()->change();
        });

        Schema::table('cars', function (Blueprint $table) {
            $table->string('name', 100)->change();
            $table->string('brand', 50)->change();
            $table->string('type', 30)->change();
            $table->string('color', 30)->change();
            $table->string('plate_number', 15)->change();
        });

        Schema::table('drivers', function (Blueprint $table) {
            $table->string('license_number', 30)->change();
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->string('order_id', 100)->nullable()->change();
            $table->string('driver_type', 30)->nullable()->change();
            $table->string('payment_type', 30)->nullable()->change();
            $table->string('payment_channel', 30)->nullable()->change();
            $table->string('transaction_status', 30)->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('name', 255)->change();
            $table->string('email', 255)->change();
            $table->string('phone', 255)->nullable()->change();
        });

        Schema::table('cars', function (Blueprint $table) {
            $table->string('name', 255)->change();
            $table->string('brand', 255)->change();
            $table->string('type', 255)->change();
            $table->string('color', 255)->change();
            $table->string('plate_number', 255)->change();
        });

        Schema::table('drivers', function (Blueprint $table) {
            $table->string('license_number', 255)->change();
        });

        Schema::table('bookings', function (Blueprint $table) {
            $table->string('order_id', 255)->nullable()->change();
            $table->string('driver_type', 255)->nullable()->change();
            $table->string('payment_type', 255)->nullable()->change();
            $table->string('payment_channel', 255)->nullable()->change();
            $table->string('transaction_status', 255)->nullable()->change();
        });
    }
};
