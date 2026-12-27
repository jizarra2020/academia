<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('courses', function (Blueprint $table) {
            $table->enum('status', ['published', 'pending', 'draft', 'rejected', 'closed'])
                ->default('draft')
                ->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        DB::table('courses')->where('status', 'closed')->update(['status' => 'draft']);

        Schema::table('courses', function (Blueprint $table) {
            $table->enum('status', ['published', 'pending', 'draft', 'rejected'])
                ->default('draft')
                ->change();
        });
    }
};
