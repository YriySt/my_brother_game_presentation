<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('screenshots', function (Blueprint $table) {
            $table->id();
            $table->foreignId('game_id')->constrained()->cascadeOnDelete();
            $table->string('path');
            // Stored so the page can reserve space for images (no layout shift).
            $table->unsignedSmallInteger('width');
            $table->unsignedSmallInteger('height');
            $table->json('alt')->nullable();
            $table->unsignedInteger('position');
            $table->timestamps();

            $table->index(['game_id', 'position']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('screenshots');
    }
};
