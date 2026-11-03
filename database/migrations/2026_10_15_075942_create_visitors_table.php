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
        Schema::create('visitors', function (Blueprint $table) {
            $table->id();
            $table->string('ticket_code')->unique(); // e.g. KREMA-26-8812
            $table->string('full_name');
            $table->string('email');
            $table->string('phone')->nullable();
            $table->string('institution')->default('Umum'); // Kampus / Asal Lembaga
            $table->string('visitor_type')->default('Pengunjung Umum'); // Mahasiswa ISI, Umum, Media/Pers, VIP
            $table->string('photo_url')->nullable(); // Foto profil untuk kartu ID
            $table->string('qr_code_token')->unique(); // Token verifikasi QR
            $table->boolean('is_checked_in')->default(false);
            $table->timestamp('checked_in_at')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('visitors');
    }
};
