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
        Schema::table('courses', function (Blueprint $table) {
            $table->string('duration')->nullable()->after('description'); // "13 horas", "2h 30m"
            $table->enum('level', ['beginner', 'intermediate', 'advanced'])->default('beginner')->after('duration');
            $table->string('language')->default('Español')->after('level');
            $table->json('requirements')->nullable()->after('language'); // Requisitos previos
            $table->json('includes')->nullable()->after('faqs'); // Lo que incluye el curso
            $table->timestamp('last_updated_content')->nullable()->after('updated_at'); // Última actualización de contenido
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->dropColumn([
                'duration',
                'level',
                'language',
                'requirements',
                'includes',
                'last_updated_content',
            ]);
        });
    }
};
