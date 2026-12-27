<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // Insertar configuraciones de integraciones de IA
        DB::table('settings')->insert([
            [
                'key' => 'ai_provider',
                'value' => 'gemini',
                'group' => 'integrations',
                'type' => 'string',
                'is_public' => false,
            ],
            [
                'key' => 'ai_gemini_api_key',
                'value' => '',
                'group' => 'integrations',
                'type' => 'string',
                'is_public' => false,
            ],
            [
                'key' => 'ai_gemini_model',
                'value' => 'gemini-2.5-flash',
                'group' => 'integrations',
                'type' => 'string',
                'is_public' => false,
            ],
            [
                'key' => 'ai_openai_api_key',
                'value' => '',
                'group' => 'integrations',
                'type' => 'string',
                'is_public' => false,
            ],
            [
                'key' => 'ai_openai_model',
                'value' => 'gpt-5.5',
                'group' => 'integrations',
                'type' => 'string',
                'is_public' => false,
            ],
            [
                'key' => 'ai_deepseek_api_key',
                'value' => '',
                'group' => 'integrations',
                'type' => 'string',
                'is_public' => false,
            ],
            [
                'key' => 'ai_deepseek_model',
                'value' => 'deepseek-v4-flash',
                'group' => 'integrations',
                'type' => 'string',
                'is_public' => false,
            ],
            [
                'key' => 'ai_cloudcode_api_key',
                'value' => '',
                'group' => 'integrations',
                'type' => 'string',
                'is_public' => false,
            ],
            [
                'key' => 'ai_cloudcode_endpoint',
                'value' => '',
                'group' => 'integrations',
                'type' => 'string',
                'is_public' => false,
            ],
        ]);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        // Eliminar configuraciones de integraciones de IA
        DB::table('settings')->whereIn('key', [
            'ai_provider',
            'ai_gemini_api_key',
            'ai_gemini_model',
            'ai_openai_api_key',
            'ai_openai_model',
            'ai_deepseek_api_key',
            'ai_deepseek_model',
            'ai_cloudcode_api_key',
            'ai_cloudcode_endpoint',
        ])->delete();
    }
};
