<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('course_package_course', function (Blueprint $table) {
            $table->id();
            $table->foreignId('course_package_id')->constrained()->cascadeOnDelete();
            $table->foreignId('course_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('position')->default(0);
            $table->unique(['course_package_id', 'course_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('course_package_course');
    }
};
