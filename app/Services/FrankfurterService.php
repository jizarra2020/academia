<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class FrankfurterService
{
    protected const BASE_URL = 'https://api.frankfurter.dev/v1';

    public function currencies(): array
    {
        return Cache::remember('frankfurter.currencies', now()->addDay(), function (): array {
            $response = Http::baseUrl(self::BASE_URL)
                ->timeout(5)
                ->acceptJson()
                ->get('/currencies')
                ->throw()
                ->json();

            return is_array($response) ? $response : [];
        });
    }

    public function latestRates(string $base = 'USD', array $symbols = []): array
    {
        $normalizedBase = strtoupper(trim($base));
        $normalizedSymbols = collect($symbols)
            ->map(fn ($symbol) => strtoupper(trim((string) $symbol)))
            ->filter()
            ->reject(fn ($symbol) => $symbol === $normalizedBase)
            ->unique()
            ->values()
            ->all();

        $cacheKey = 'frankfurter.rates.'.md5($normalizedBase.'|'.implode(',', $normalizedSymbols));

        return Cache::remember($cacheKey, now()->addHours(6), function () use ($normalizedBase, $normalizedSymbols): array {
            $query = ['base' => $normalizedBase];

            if ($normalizedSymbols !== []) {
                $query['symbols'] = implode(',', $normalizedSymbols);
            }

            $response = Http::baseUrl(self::BASE_URL)
                ->timeout(5)
                ->acceptJson()
                ->get('/latest', $query)
                ->throw()
                ->json();

            if (! is_array($response)) {
                throw new RuntimeException('Frankfurter devolvio una respuesta invalida.');
            }

            return is_array($response['rates'] ?? null) ? $response['rates'] : [];
        });
    }
}
