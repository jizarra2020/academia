<?php

namespace App\Services;

use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class GeoLocationService
{
    /**
     * Detect country from IP address using free API
     * Caches result for 24 hours to avoid repeated calls
     */
    public function detectCountry(?string $ip = null): array
    {
        $ip = $ip ?? request()->ip();

        // Return default for localhost/private IPs
        if ($this->isPrivateIP($ip)) {
            return $this->getDefaultCountry();
        }

        $cacheKey = 'geo_country_'.md5($ip);

        return Cache::remember($cacheKey, 86400, function () use ($ip) {
            return $this->fetchCountryFromAPI($ip);
        });
    }

    /**
     * Fetch country data from free IP geolocation API
     */
    protected function fetchCountryFromAPI(string $ip): array
    {
        try {
            // Using ip-api.com (free, no API key required, 45 requests/min)
            $response = Http::timeout(3)->get("http://ip-api.com/json/{$ip}?fields=status,countryCode,country");

            if ($response->successful() && $response->json('status') === 'success') {
                $countryCode = $response->json('countryCode');
                $countries = config('countries.countries');

                if (isset($countries[$countryCode])) {
                    return [
                        'code' => $countryCode,
                        'name' => $countries[$countryCode]['name'],
                        'phone_code' => $countries[$countryCode]['phone_code'],
                        'flag' => $countries[$countryCode]['flag'],
                        'detected' => true,
                    ];
                }
            }
        } catch (\Exception $e) {
            Log::debug('GeoLocation detection failed: '.$e->getMessage());
        }

        return $this->getDefaultCountry();
    }

    /**
     * Check if IP is private/localhost
     */
    protected function isPrivateIP(string $ip): bool
    {
        return in_array($ip, ['127.0.0.1', '::1', 'localhost']) ||
               preg_match('/^(10\.|172\.(1[6-9]|2[0-9]|3[01])\.|192\.168\.)/', $ip);
    }

    /**
     * Get default country configuration
     */
    protected function getDefaultCountry(): array
    {
        $defaultCode = config('countries.default', 'PE');
        $countries = config('countries.countries');

        return [
            'code' => $defaultCode,
            'name' => $countries[$defaultCode]['name'] ?? 'Perú',
            'phone_code' => $countries[$defaultCode]['phone_code'] ?? '+51',
            'flag' => $countries[$defaultCode]['flag'] ?? '🇵🇪',
            'detected' => false,
        ];
    }

    /**
     * Get all countries for dropdown, with priority countries first
     */
    public function getCountriesForSelect(): array
    {
        $countries = config('countries.countries');
        $priority = config('countries.priority', []);

        $prioritized = [];
        $others = [];

        foreach ($countries as $code => $data) {
            $item = [
                'code' => $code,
                'name' => $data['name'],
                'phone_code' => $data['phone_code'],
                'flag' => $data['flag'],
            ];

            if (in_array($code, $priority)) {
                $prioritized[$code] = $item;
            } else {
                $others[$code] = $item;
            }
        }

        // Sort priority by their order in config
        $sortedPriority = [];
        foreach ($priority as $code) {
            if (isset($prioritized[$code])) {
                $sortedPriority[$code] = $prioritized[$code];
            }
        }

        // Sort others alphabetically
        uasort($others, fn ($a, $b) => strcmp($a['name'], $b['name']));

        return array_merge($sortedPriority, $others);
    }
}
