<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id();
            // Translatable fields are stored as {"en": "...", "ru": "..."}.
            $table->json('title');
            $table->json('tagline')->nullable();
            $table->json('description')->nullable();
            $table->string('trailer_youtube_id', 11)->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
