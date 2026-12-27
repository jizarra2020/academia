<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('resource_files', function (Blueprint $table) {
            $table->boolean('is_external')->default(false)->after('resource_id');
            $table->string('external_url')->nullable()->after('is_external');
            $table->string('file_path')->nullable()->change();
        });
    }

    public function down()
    {
        Schema::table('resource_files', function (Blueprint $table) {
            $table->dropColumn(['is_external', 'external_url']);
            $table->string('file_path')->nullable(false)->change();
        });
    }
};
