<?php

namespace App\Support;

use App\Models\Setting;
use App\Services\FileUploadService;
use App\Services\FrankfurterService;
use Illuminate\Support\Collection;

class CurrencyManager
{
    protected const DEFAULT_CURRENCIES = [
        ['code' => 'USD', 'name' => 'Dólar estadounidense', 'symbol' => '$', 'rate' => 1, 'icon_path' => ''],
        ['code' => 'PEN', 'name' => 'Sol peruano', 'symbol' => 'S/', 'rate' => 3.75, 'icon_path' => ''],
        ['code' => 'EUR', 'name' => 'Euro', 'symbol' => 'EUR ', 'rate' => 0.92, 'icon_path' => ''],
        ['code' => 'BOB', 'name' => 'Boliviano', 'symbol' => 'Bs ', 'rate' => 6.96, 'icon_path' => ''],
    ];

    public static function baseCurrency(): string
    {
        return self::normalizeCurrency(Setting::get('default_currency', 'USD'));
    }

    public static function activeCurrency(?string $currency = null): string
    {
        return self::normalizeCurrency(
            $currency ?: session('selected_currency', self::defaultSupportedCurrency()),
            self::defaultSupportedCurrency()
        );
    }

    public static function convert(float|int|string|null $amount, ?string $fromCurrency = null, ?string $toCurrency = null): float
    {
        $value = (float) ($amount ?? 0);
        $sourceCurrency = self::normalizeCurrency($fromCurrency, self::baseCurrency());
        $targetCurrency = self::normalizeCurrency($toCurrency, self::activeCurrency());

        if ($sourceCurrency === $targetCurrency) {
            return round($value, self::decimalPlaces());
        }

        $sourceRate = self::rate($sourceCurrency);
        $targetRate = self::rate($targetCurrency);
        $amountInUsd = $value / $sourceRate;

        return round($amountInUsd * $targetRate, self::decimalPlaces());
    }

    public static function formatConverted(float|int|string|null $amount, ?string $targetCurrency = null, ?string $sourceCurrency = null): string
    {
        $currency = self::normalizeCurrency($targetCurrency, self::activeCurrency());
        $convertedAmount = self::convert($amount, $sourceCurrency, $currency);

        return self::formatRaw($convertedAmount, $currency);
    }

    public static function formatRaw(float|int|string|null $amount, ?string $currency = null): string
    {
        $resolvedCurrency = self::normalizeCurrency($currency, self::activeCurrency());
        $formattedAmount = number_format(
            (float) ($amount ?? 0),
            self::decimalPlaces(),
            self::decimalSeparator(),
            self::thousandsSeparator()
        );
        $symbol = self::symbol($resolvedCurrency);

        return Setting::get('currency_symbol_position', 'prefix') === 'suffix'
            ? "{$formattedAmount} {$symbol}"
            : "{$symbol}{$formattedAmount}";
    }

    public static function symbol(string $currency): string
    {
        $resolvedCurrency = self::normalizeCurrency($currency);
        $currencyData = self::availableCurrencies()->firstWhere('code', $resolvedCurrency);

        return (string) ($currencyData['symbol'] ?? ($resolvedCurrency.' '));
    }

    public static function availableCurrencies(): Collection
    {
        return self::currencies();
    }

    public static function iconUrl(string $currency): ?string
    {
        $resolvedCurrency = self::normalizeCurrency($currency);
        $currencyData = self::availableCurrencies()->firstWhere('code', $resolvedCurrency);

        return $currencyData['icon_url'] ?? null;
    }

    public static function isSupported(?string $currency): bool
    {
        $resolvedCurrency = self::normalizeCurrency($currency, '');

        if ($resolvedCurrency === '') {
            return false;
        }

        return self::availableCurrencies()
            ->pluck('code')
            ->contains($resolvedCurrency);
    }

    public static function defaultSupportedCurrency(): string
    {
        $baseCurrency = self::baseCurrency();

        if (self::isSupported($baseCurrency)) {
            return $baseCurrency;
        }

        return self::availableCurrencies()->pluck('code')->first() ?: 'USD';
    }

    public static function resolveAutoCurrency(?string $preferredLanguage = null, ?string $countryCode = null): string
    {
        $languageCurrency = self::currencyFromLocale($preferredLanguage);

        if ($languageCurrency !== null && self::isSupported($languageCurrency)) {
            return $languageCurrency;
        }

        $countryCurrency = self::currencyFromCountry($countryCode);

        if ($countryCurrency !== null && self::isSupported($countryCurrency)) {
            return $countryCurrency;
        }

        return self::defaultSupportedCurrency();
    }

    public static function isPaymentMethodAvailable(string $method, ?string $currency = null): bool
    {
        $resolvedMethod = strtolower(trim($method));
        $resolvedCurrency = self::normalizeCurrency($currency, self::activeCurrency());

        if (! in_array($resolvedMethod, ['paypal', 'izipay', 'mercadopago'], true)) {
            return false;
        }

        $isActive = (bool) Setting::get("{$resolvedMethod}_active", false);

        if (! $isActive) {
            return false;
        }

        return in_array(
            $resolvedCurrency,
            self::paymentMethodCurrencies($resolvedMethod),
            true
        );
    }

    public static function hasCompatiblePaymentMethod(?string $currency = null): bool
    {
        $resolvedCurrency = self::normalizeCurrency($currency, self::activeCurrency());

        return self::isPaymentMethodAvailable('paypal', $resolvedCurrency)
            || self::isPaymentMethodAvailable('izipay', $resolvedCurrency)
            || self::isPaymentMethodAvailable('mercadopago', $resolvedCurrency);
    }

    public static function fallbackCheckoutCurrency(?string $preferredCurrency = null): string
    {
        $resolvedCurrency = self::normalizeCurrency($preferredCurrency, self::activeCurrency());

        if (self::hasCompatiblePaymentMethod($resolvedCurrency)) {
            return $resolvedCurrency;
        }

        if (self::hasCompatiblePaymentMethod('USD')) {
            return 'USD';
        }

        if (self::hasCompatiblePaymentMethod(self::defaultSupportedCurrency())) {
            return self::defaultSupportedCurrency();
        }

        $firstPaymentCurrency = collect(['izipay', 'paypal', 'mercadopago'])
            ->flatMap(fn ($method) => self::paymentMethodCurrencies($method))
            ->first();

        return self::normalizeCurrency($firstPaymentCurrency, self::defaultSupportedCurrency());
    }

    protected static function rate(string $currency): float
    {
        $resolvedCurrency = self::normalizeCurrency($currency);
        $currencyData = self::availableCurrencies()->firstWhere('code', $resolvedCurrency);
        $rate = (float) ($currencyData['rate'] ?? 1.0);

        return $rate > 0 ? $rate : 1.0;
    }

    protected static function decimalPlaces(): int
    {
        return max(0, (int) Setting::get('currency_decimal_places', 2));
    }

    protected static function thousandsSeparator(): string
    {
        return (string) Setting::get('currency_thousands_separator', ',');
    }

    protected static function decimalSeparator(): string
    {
        return (string) Setting::get('currency_decimal_separator', '.');
    }

    protected static function normalizeCurrency(?string $currency, string $fallback = 'USD'): string
    {
        $normalizedCurrency = strtoupper(trim((string) $currency));

        return $normalizedCurrency !== '' ? $normalizedCurrency : strtoupper($fallback);
    }

    protected static function currencies()
    {
        $savedCurrencies = Setting::get('currencies');

        if (is_string($savedCurrencies) && $savedCurrencies !== '') {
            $decodedCurrencies = json_decode($savedCurrencies, true);

            if (is_array($decodedCurrencies) && $decodedCurrencies !== []) {
                return collect($decodedCurrencies)
                    ->map(function ($currency) {
                        $iconPath = (string) ($currency['icon_path'] ?? '');

                        return [
                            'code' => self::normalizeCurrency($currency['code'] ?? ''),
                            'name' => trim((string) ($currency['name'] ?? '')),
                            'symbol' => (string) ($currency['symbol'] ?? ''),
                            'rate' => (float) ($currency['rate'] ?? 1),
                            'icon_path' => $iconPath,
                            'icon_url' => $iconPath !== ''
                                ? app(FileUploadService::class)->getUrl($iconPath)
                                : null,
                        ];
                    })
                    ->filter(fn ($currency) => $currency['code'] !== '')
                    ->values();
            }
        }

        if (Setting::get('exchange_rate_provider', 'manual') === 'api') {
            return collect(self::apiFallbackCurrencies());
        }

        return collect(self::DEFAULT_CURRENCIES);
    }

    protected static function apiFallbackCurrencies(): array
    {
        try {
            $defaultCurrencies = collect(self::DEFAULT_CURRENCIES)->keyBy('code');
            $defaultCodes = $defaultCurrencies->keys()->all();
            $frankfurter = app(FrankfurterService::class);
            $registry = $frankfurter->currencies();
            $rates = $frankfurter->latestRates('USD', array_values(array_diff($defaultCodes, ['USD'])));

            return $defaultCurrencies
                ->map(function (array $currency) use ($registry, $rates): array {
                    $code = $currency['code'];

                    return [
                        'code' => $code,
                        'name' => trim((string) ($registry[$code] ?? $currency['name'])),
                        'symbol' => (string) $currency['symbol'],
                        'rate' => $code === 'USD'
                            ? 1.0
                            : (float) ($rates[$code] ?? $currency['rate']),
                        'icon_path' => (string) ($currency['icon_path'] ?? ''),
                        'icon_url' => null,
                    ];
                })
                ->values()
                ->all();
        } catch (\Throwable) {
            return self::DEFAULT_CURRENCIES;
        }
    }

    protected static function paymentMethodCurrencies(string $method): array
    {
        return collect(explode(',', strtoupper((string) Setting::get("{$method}_supported_currencies", 'USD'))))
            ->map(fn ($currency) => trim($currency))
            ->filter()
            ->values()
            ->all();
    }

    protected static function currencyFromLocale(?string $locale): ?string
    {
        $normalizedLocale = strtolower(str_replace('_', '-', trim((string) $locale)));

        if ($normalizedLocale === '') {
            return null;
        }

        foreach ([
            'en-us' => 'USD',
            'es-pe' => 'PEN',
            'es-bo' => 'BOB',
            'es-es' => 'EUR',
            'es-mx' => 'MXN',
            'pt-br' => 'BRL',
            'fr-fr' => 'EUR',
            'de-de' => 'EUR',
            'it-it' => 'EUR',
            'en-gb' => 'GBP',
        ] as $pattern => $currency) {
            if (str_starts_with($normalizedLocale, $pattern)) {
                return $currency;
            }
        }

        return match (substr($normalizedLocale, 0, 2)) {
            'en' => 'USD',
            'pt' => 'BRL',
            'fr', 'de', 'it', 'nl' => 'EUR',
            default => null,
        };
    }

    protected static function currencyFromCountry(?string $countryCode): ?string
    {
        return match (self::normalizeCurrency($countryCode, '')) {
            'US', 'EC', 'PA', 'SV' => 'USD',
            'PE' => 'PEN',
            'BO' => 'BOB',
            'ES', 'FR', 'DE', 'IT', 'NL', 'PT' => 'EUR',
            'MX' => 'MXN',
            'BR' => 'BRL',
            'GB' => 'GBP',
            'AR' => 'ARS',
            'CO' => 'COP',
            'CL' => 'CLP',
            'UY' => 'UYU',
            'PY' => 'PYG',
            default => null,
        };
    }
}
