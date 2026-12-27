<?php

namespace App\Services;

use App\Models\Setting;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class AIContentService
{
    protected string $provider;

    protected ?string $apiKey;

    protected ?string $model;

    protected ?string $endpoint;

    public function __construct()
    {
        $this->provider = Setting::get('ai_provider', 'gemini');
        $this->apiKey = Setting::get('ai_'.$this->provider.'_api_key');
        $this->model = Setting::get('ai_'.$this->provider.'_model');
        $this->endpoint = Setting::get('ai_'.$this->provider.'_endpoint');
    }

    /**
     * Generate short description based on title and full description.
     */
    public function generateShortDescription(string $title, string $description): ?string
    {
        $prompt = "Basándote en el siguiente título y descripción completa, genera una descripción corta (meta description) de máximo 160 caracteres que sea atractiva, clara y optimizada para SEO.\n\nTítulo: {$title}\n\nDescripción completa: {$description}\n\nResponde SOLO con la descripción corta, sin comillas ni explicaciones adicionales.";

        return $this->callAI($prompt);
    }

    /**
     * Generate tags based on title and description.
     */
    public function generateTags(string $title, string $description): ?string
    {
        $prompt = "Basándote en el siguiente título y descripción, genera etiquetas (tags) relevantes separadas por comas. Incluye tecnologías, plataformas, categorías y palabras clave importantes. Máximo 10 etiquetas.\n\nTítulo: {$title}\n\nDescripción: {$description}\n\nResponde SOLO con las etiquetas separadas por comas, sin comillas ni explicaciones adicionales.";

        return $this->callAI($prompt);
    }

    /**
     * Call AI API based on provider.
     */
    protected function callAI(string $prompt): ?string
    {
        if (! $this->apiKey) {
            Log::warning('AI API key not configured for provider: '.$this->provider);

            return null;
        }

        try {
            $result = match ($this->provider) {
                'gemini' => $this->callGemini($prompt),
                'openai' => $this->callOpenAI($prompt),
                'deepseek' => $this->callDeepSeek($prompt),
                'cloudcode' => $this->callCloudCode($prompt),
                default => null,
            };

            if (! $result) {
                Log::warning('AI provider returned empty result', [
                    'provider' => $this->provider,
                    'model' => $this->model,
                ]);
            }

            return $result;
        } catch (Exception $e) {
            Log::error('AI generation error: '.$e->getMessage(), [
                'provider' => $this->provider,
                'model' => $this->model,
                'trace' => $e->getTraceAsString(),
            ]);

            return null;
        }
    }

    /**
     * Call Google Gemini API.
     */
    protected function callGemini(string $prompt): ?string
    {
        $response = Http::timeout(30)
            ->post("https://generativelanguage.googleapis.com/v1beta/models/{$this->model}:generateContent?key={$this->apiKey}", [
                'contents' => [
                    [
                        'parts' => [
                            ['text' => $prompt],
                        ],
                    ],
                ],
                'generationConfig' => [
                    'temperature' => 0.7,
                    'maxOutputTokens' => 1000,
                ],
            ]);

        if ($response->successful()) {
            $data = $response->json();

            return $data['candidates'][0]['content']['parts'][0]['text'] ?? null;
        }

        Log::error('Gemini API error', [
            'status' => $response->status(),
            'body' => $response->body(),
        ]);

        return null;
    }

    /**
     * Call OpenAI API.
     */
    protected function callOpenAI(string $prompt): ?string
    {
        $response = Http::timeout(30)
            ->withHeaders([
                'Authorization' => 'Bearer '.$this->apiKey,
                'Content-Type' => 'application/json',
            ])
            ->post('https://api.openai.com/v1/chat/completions', [
                'model' => $this->model ?? 'gpt-4',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.7,
                'max_tokens' => 1000,
            ]);

        if ($response->successful()) {
            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? null;

            if (! $content) {
                Log::warning('OpenAI API returned successful but content is empty', [
                    'data' => $data,
                ]);
            }

            return $content;
        }

        Log::error('OpenAI API error', [
            'status' => $response->status(),
            'body' => $response->body(),
            'model' => $this->model,
        ]);

        return null;
    }

    /**
     * Call DeepSeek API.
     */
    protected function callDeepSeek(string $prompt): ?string
    {
        $response = Http::timeout(30)
            ->withHeaders([
                'Authorization' => 'Bearer '.$this->apiKey,
                'Content-Type' => 'application/json',
            ])
            ->post('https://api.deepseek.com/v1/chat/completions', [
                'model' => $this->model ?? 'deepseek-chat',
                'messages' => [
                    [
                        'role' => 'user',
                        'content' => $prompt,
                    ],
                ],
                'temperature' => 0.7,
                'max_tokens' => 1000,
            ]);

        if ($response->successful()) {
            $data = $response->json();
            $content = $data['choices'][0]['message']['content'] ?? null;

            if (! $content) {
                Log::warning('DeepSeek API returned successful but content is empty', [
                    'data' => $data,
                ]);
            }

            return $content;
        }

        Log::error('DeepSeek API error', [
            'status' => $response->status(),
            'body' => $response->body(),
            'model' => $this->model,
        ]);

        return null;
    }

    /**
     * Call CloudCode API.
     */
    protected function callCloudCode(string $prompt): ?string
    {
        if (! $this->endpoint) {
            Log::warning('CloudCode endpoint not configured');

            return null;
        }

        $response = Http::timeout(30)
            ->withHeaders([
                'Authorization' => 'Bearer '.$this->apiKey,
                'Content-Type' => 'application/json',
            ])
            ->post($this->endpoint.'/generate', [
                'prompt' => $prompt,
                'temperature' => 0.7,
                'max_tokens' => 1000,
            ]);

        if ($response->successful()) {
            $data = $response->json();
            $content = $data['content'] ?? $data['text'] ?? null;

            if (! $content) {
                Log::warning('CloudCode API returned successful but content is empty', [
                    'data' => $data,
                ]);
            }

            return $content;
        }

        Log::error('CloudCode API error', [
            'status' => $response->status(),
            'body' => $response->body(),
            'endpoint' => $this->endpoint,
        ]);

        return null;
    }
}
