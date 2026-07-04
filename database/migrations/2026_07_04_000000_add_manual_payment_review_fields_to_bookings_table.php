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
        Schema::table('bookings', function (Blueprint $table) {
            $table->timestamp('payment_proof_uploaded_at')->nullable()->after('payment_proof');
            $table->timestamp('payment_window_started_at')->nullable()->after('payment_proof_uploaded_at');
        });

        DB::table('bookings')
            ->whereNotNull('payment_proof')
            ->where('status', 'pending')
            ->where('payment_status', 'unpaid')
            ->update(['payment_proof_uploaded_at' => DB::raw('updated_at')]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('bookings', function (Blueprint $table) {
            $table->dropColumn(['payment_proof_uploaded_at', 'payment_window_started_at']);
        });
    }
};
