<?php

namespace App\Http\Middleware;

use App\Models\Setting;
use App\Services\GeoLocationService;
use App\Support\CurrencyManager;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class ResolveCurrency
{
    public function __construct(protected GeoLocationService $geoLocationService) {}

    public function handle(Request $request, Closure $next): Response
    {
        $request->session()->put('selected_currency', $this->resolveCurrency($request));

        return $next($request);
    }

    protected function resolveCurrency(Request $request): string
    {
        $selectedCurrency = (string) $request->session()->get('selected_currency', '');

        if (CurrencyManager::isSupported($selectedCurrency)) {
            return strtoupper($selectedCurrency);
        }

        if (! (bool) Setting::get('multicurrency_enabled', false)) {
            return CurrencyManager::defaultSupportedCurrency();
        }

        if (! (bool) Setting::get('currency_auto_detect', false)) {
            return CurrencyManager::defaultSupportedCurrency();
        }

        $detectedCountry = $this->geoLocationService->detectCountry();

        return CurrencyManager::resolveAutoCurrency(
            $request->getPreferredLanguage(),
            $detectedCountry['code'] ?? null
        );
    }
}
