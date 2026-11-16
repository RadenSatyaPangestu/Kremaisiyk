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
        Schema::table('visitors', function (Blueprint $table) {
            $table->string('allocated_venue')->nullable()->after('checked_in_at');
            $table->string('seat_number')->nullable()->after('allocated_venue');
            $table->string('checkin_operator')->nullable()->after('seat_number');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('visitors', function (Blueprint $table) {
            $table->dropColumn(['allocated_venue', 'seat_number', 'checkin_operator']);
        });
    }
};
