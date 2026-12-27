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
        Schema::table('resource_videos', function (Blueprint $table) {
            $table->string('url')->nullable()->after('title'); // URL externa (YouTube, Vimeo, etc.)
            $table->string('video_id')->nullable()->change();   // Hacer nullable
            $table->string('library_id')->nullable()->change(); // Hacer nullable
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('resource_videos', function (Blueprint $table) {
            $table->dropColumn('url');
        });
    }
};
