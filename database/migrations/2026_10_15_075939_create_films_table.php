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
        Schema::create('films', function (Blueprint $table) {
            $table->id();
            $table->foreignId('category_id')->constrained('categories')->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('synopsis');
            $table->string('director_name');
            $table->text('director_note')->nullable();
            $table->text('crew_info')->nullable(); // Producer, DOP, Screenwriter, Editor, Cast
            $table->string('batch_year')->default('Angkatan 2023 · Film & Televisi ISI');
            $table->unsignedInteger('duration_minutes')->default(15);
            $table->string('age_rating')->default('13+');
            $table->string('poster_url')->nullable();
            $table->string('backdrop_url')->nullable();
            $table->string('trailer_url')->nullable();
            $table->string('award_badges')->nullable(); // Official Selection, Winner, etc.
            $table->boolean('is_featured')->default(false);
            $table->string('status')->default('published');
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('films');
    }
};
