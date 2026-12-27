<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // MySQL: use raw MODIFY; SQLite: use Schema change
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE course_lessons MODIFY access_level VARCHAR(255) DEFAULT 'basic'");
        } else {
            Schema::table('course_lessons', function (Blueprint $table) {
                $table->string('access_level')->default('basic')->change();
            });
        }
    }

    public function down(): void
    {
        $driver = DB::getDriverName();

        if ($driver === 'mysql') {
            DB::statement("ALTER TABLE course_lessons MODIFY access_level ENUM('free', 'basic', 'premium') DEFAULT 'premium'");
        } else {
            Schema::table('course_lessons', function (Blueprint $table) {
                $table->string('access_level')->default('premium')->change();
            });
        }
    }
};
