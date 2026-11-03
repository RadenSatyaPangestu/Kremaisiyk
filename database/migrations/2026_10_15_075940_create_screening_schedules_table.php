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
        Schema::create('screening_schedules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('film_id')->constrained('films')->cascadeOnDelete();
            $table->date('screening_date');
            $table->string('start_time'); // e.g. 13:30
            $table->string('end_time');   // e.g. 15:00
            $table->string('hall_location'); // e.g. Bioskop Mini ISI, Teater Arena
            $table->string('session_type')->default('Screening & QnA'); // Screening, Discussion, Opening
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('screening_schedules');
    }
};
