<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->string('promo_video_url')->nullable()->after('image_path');
            $table->string('promo_video_path')->nullable()->after('promo_video_url');
            $table->string('demo_url')->nullable()->after('promo_video_path');
        });
    }

    public function down(): void
    {
        Schema::table('services', function (Blueprint $table) {
            $table->dropColumn([
                'promo_video_url',
                'promo_video_path',
                'demo_url',
            ]);
        });
    }
};
