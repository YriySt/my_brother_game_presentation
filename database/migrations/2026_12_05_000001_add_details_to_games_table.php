<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('games', function (Blueprint $table) {
            // Translatable: {"en": "...", "ru": "..."}.
            $table->json('genre')->nullable()->after('tagline');
            $table->json('release_info')->nullable()->after('genre');
            $table->json('requirements_minimum')->nullable()->after('description');
            $table->json('requirements_recommended')->nullable()->after('requirements_minimum');

            // Keys from config/site.php: ["windows", "linux", ...].
            $table->json('platforms')->nullable()->after('release_info');

            // Store pages, social networks and the press email: {"steam": "https://...", ...}.
            $table->json('links')->nullable()->after('trailer_youtube_id');
        });
    }

    public function down(): void
    {
        Schema::table('games', function (Blueprint $table) {
            $table->dropColumn(['genre', 'release_info', 'platforms', 'requirements_minimum', 'requirements_recommended', 'links']);
        });
    }
};
