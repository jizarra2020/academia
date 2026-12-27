<?php

namespace App\Livewire\Admin;

use App\Models\Setting;
use App\Services\FileUploadService;
use App\Services\FrankfurterService;
use Illuminate\Http\UploadedFile;
use Livewire\Component;
use Livewire\WithFileUploads;

class Settings extends Component
{
    use WithFileUploads;

    public $activeTab = 'general';

    // General
    public $site_name;

    public $site_description;

    public $site_keywords;

    public $site_author;

    public $timezone;

    public $language;

    // Email (SMTP)
    public $smtp_host;

    public $smtp_port;

    public $smtp_username;

    public $smtp_password;

    public $smtp_encryption;

    public $smtp_from_address;

    // Storage (Bunny)
    public $bunny_active = false;

    public $bunny_api_key;

    public $bunny_hostname;

    public $bunny_base_path;

    public $bunny_pull_zone;

    public $bunny_storage_zone;

    // Stream (Bunny)
    public $bunny_stream_library_id;

    public $bunny_stream_api_key;

    public $bunny_stream_hostname;

    // Payments
    public $paypal_active = false;

    public $paypal_client_id;

    public $paypal_secret;

    public $paypal_sandbox = false;

    public $paypal_supported_currencies;

    public $paypal_commission_type = 'none';

    public $paypal_commission_value = 0;

    public $mercadopago_active = false;

    public $mercadopago_access_token;

    public $mercadopago_public_key;

    public $mercadopago_supported_currencies;

    public $izipay_active = false;

    public $izipay_merchant_code;

    public $izipay_user;

    public $izipay_password;

    public $izipay_public_key;

    public $izipay_hash;

    public $izipay_test = false;

    public $izipay_supported_currencies;

    public $crypto_active = false;

    public $crypto_wallet;

    public $crypto_supported_currencies;

    // Multi-currency
    public $multicurrency_enabled = false;

    public $default_currency;

    public $supported_currencies;

    public array $currencies = [];

    public $currencyIcons = [];

    public $currency_symbol_position;

    public $currency_decimal_places = 2;

    public $currency_thousands_separator;

    public $currency_decimal_separator;

    public $currency_auto_detect = false;

    public $exchange_rate_provider;

    // Commission Rates (Platform fee percentages)
    public $commission_course = 20;

    public $commission_service = 15;

    public $commission_resource = 25;

    public $commission_prompt = 30;

    // File Uploads
    public $allowed_image_types;

    public $allowed_video_types;

    // Video Player
    public $youtube_default_quality = 'default';

    // Image Optimization
    public $image_optimization_enabled = true;

    public $image_optimization_quality = 70;

    // AI Integrations
    public $ai_provider = 'gemini';

    public $ai_gemini_api_key;

    public $ai_gemini_model = 'gemini-2.5-flash';

    public $ai_openai_api_key;

    public $ai_openai_model = 'gpt-5.5';

    public $ai_deepseek_api_key;

    public $ai_deepseek_model = 'deepseek-chat';

    public $ai_cloudcode_api_key;

    public $ai_cloudcode_endpoint;

    // CAPTCHA Integrations
    public $captcha_provider = 'none';

    public $cloudflare_turnstile_site_key;

    public $cloudflare_turnstile_secret_key;

    public $google_recaptcha_site_key;

    public $google_recaptcha_secret_key;

    public function mount()
    {
        // General
        $this->site_name = Setting::get('site_name', 'Elitmaster Academy');
        $this->site_description = Setting::get('site_description', 'Plataforma educativa líder en tecnología.');
        $this->site_keywords = Setting::get('site_keywords', '');
        $this->site_author = Setting::get('site_author', 'Elitmaster Team');
        $this->timezone = Setting::get('timezone', 'America/La_Paz');
        $this->language = Setting::get('language', 'es');

        // Email
        $this->smtp_host = Setting::get('smtp_host', '');
        $this->smtp_port = Setting::get('smtp_port', '587');
        $this->smtp_username = Setting::get('smtp_username', '');
        $this->smtp_password = Setting::get('smtp_password', '');
        $this->smtp_encryption = Setting::get('smtp_encryption', 'tls');
        $this->smtp_from_address = Setting::get('smtp_from_address', '');

        // Bunny Storage
        $this->bunny_active = (bool) Setting::get('bunny_active', false);
        $this->bunny_api_key = Setting::get('bunny_api_key', '');
        $this->bunny_hostname = Setting::get('bunny_hostname', 'storage.bunnycdn.com');
        $this->bunny_base_path = Setting::get('bunny_base_path', '/uploads/');
        $this->bunny_pull_zone = Setting::get('bunny_pull_zone', '');
        $this->bunny_storage_zone = Setting::get('bunny_storage_zone', '');

        // Bunny Stream
        $this->bunny_stream_library_id = Setting::get('bunny_stream_library_id', '');
        $this->bunny_stream_api_key = Setting::get('bunny_stream_api_key', '');
        $this->bunny_stream_hostname = Setting::get('bunny_stream_hostname', 'vz-1234.b-cdn.net');

        // Payments
        $this->paypal_active = (bool) Setting::get('paypal_active', false);
        $this->paypal_client_id = Setting::get('paypal_client_id', '');
        $this->paypal_secret = Setting::get('paypal_secret', '');
        $this->paypal_sandbox = (bool) Setting::get('paypal_sandbox', true);
        $this->paypal_supported_currencies = Setting::get('paypal_supported_currencies', 'USD,EUR');
        $this->paypal_commission_type = Setting::get('paypal_commission_type', 'none');
        $this->paypal_commission_value = (float) Setting::get('paypal_commission_value', 0);

        $this->mercadopago_active = (bool) Setting::get('mercadopago_active', false);
        $this->mercadopago_access_token = Setting::get('mercadopago_access_token', '');
        $this->mercadopago_public_key = Setting::get('mercadopago_public_key', '');
        $this->mercadopago_supported_currencies = Setting::get('mercadopago_supported_currencies', 'PEN');

        $this->izipay_active = (bool) Setting::get('izipay_active', false);
        $this->izipay_merchant_code = Setting::get('izipay_merchant_code', '');
        $this->izipay_user = Setting::get('izipay_user', '');
        $this->izipay_password = Setting::get('izipay_password', '');
        $this->izipay_public_key = Setting::get('izipay_public_key', '');
        $this->izipay_hash = Setting::get('izipay_hash', '');
        $this->izipay_test = (bool) Setting::get('izipay_test', true);
        $this->izipay_supported_currencies = Setting::get('izipay_supported_currencies', 'PEN,USD');

        $this->crypto_active = (bool) Setting::get('crypto_active', false);
        $this->crypto_wallet = Setting::get('crypto_wallet', '');
        $this->crypto_supported_currencies = Setting::get('crypto_supported_currencies', 'USD,PEN,EUR,BOB');

        // Multi-currency
        $this->multicurrency_enabled = (bool) Setting::get('multicurrency_enabled', false);
        $this->default_currency = Setting::get('default_currency', 'USD');
        $this->currencies = $this->loadCurrencies();
        $this->supported_currencies = collect($this->currencies)
            ->pluck('code')
            ->filter()
            ->implode(',');
        $this->currency_symbol_position = Setting::get('currency_symbol_position', 'prefix');
        $this->currency_decimal_places = (int) Setting::get('currency_decimal_places', 2);
        $this->currency_thousands_separator = Setting::get('currency_thousands_separator', ',');
        $this->currency_decimal_separator = Setting::get('currency_decimal_separator', '.');
        $this->currency_auto_detect = (bool) Setting::get('currency_auto_detect', false);
        $this->exchange_rate_provider = Setting::get('exchange_rate_provider', 'manual');

        // Commission Rates
        $this->commission_course = Setting::get('commission_course', 20);
        $this->commission_service = Setting::get('commission_service', 15);
        $this->commission_resource = Setting::get('commission_resource', 25);
        $this->commission_prompt = Setting::get('commission_prompt', 30);

        // File Uploads
        $this->allowed_image_types = Setting::get('allowed_image_types', 'jpg,jpeg,png,webp,gif,avif');
        $this->allowed_video_types = Setting::get('allowed_video_types', 'mp4,mov,avi,wmv,ts');

        // Video Player
        $this->youtube_default_quality = Setting::get('youtube_default_quality', 'default');

        // Image Optimization
        $this->image_optimization_enabled = (bool) Setting::get('image_optimization_enabled', true);
        $this->image_optimization_quality = (int) Setting::get('image_optimization_quality', 70);

        // AI Integrations
        $this->ai_provider = Setting::get('ai_provider', 'gemini');
        $this->ai_gemini_api_key = Setting::get('ai_gemini_api_key', '');
        $this->ai_gemini_model = Setting::get('ai_gemini_model', 'gemini-2.5-flash');
        $this->ai_openai_api_key = Setting::get('ai_openai_api_key', '');
        $this->ai_openai_model = Setting::get('ai_openai_model', 'gpt-5.5');
        $this->ai_deepseek_api_key = Setting::get('ai_deepseek_api_key', '');
        $this->ai_deepseek_model = Setting::get('ai_deepseek_model', 'deepseek-chat');
        $this->ai_cloudcode_api_key = Setting::get('ai_cloudcode_api_key', '');
        $this->ai_cloudcode_endpoint = Setting::get('ai_cloudcode_endpoint', '');

        // CAPTCHA Integrations
        $this->captcha_provider = Setting::get('captcha_provider', 'none');
        $this->cloudflare_turnstile_site_key = Setting::get('cloudflare_turnstile_site_key', '');
        $this->cloudflare_turnstile_secret_key = Setting::get('cloudflare_turnstile_secret_key', '');
        $this->google_recaptcha_site_key = Setting::get('google_recaptcha_site_key', '');
        $this->google_recaptcha_secret_key = Setting::get('google_recaptcha_secret_key', '');
    }

    public function switchTab($tab)
    {
        $this->activeTab = $tab;
    }

    public function updatedAiProvider()
    {
        // Este método se ejecuta automáticamente cuando cambia ai_provider
        // No hace nada, pero previene que se sobrescriban los valores
    }

    public function addCurrency(): void
    {
        $this->currencies[] = [
            'code' => '',
            'name' => '',
            'symbol' => '',
            'rate' => 1,
            'icon_path' => '',
        ];
    }

    public function updatedCurrencies(): void
    {
        $this->supported_currencies = collect($this->currencies)
            ->pluck('code')
            ->map(fn ($code) => strtoupper(trim((string) $code)))
            ->filter()
            ->implode(',');
    }

    public function removeCurrency(int $index): void
    {
        if (! isset($this->currencies[$index])) {
            return;
        }

        $iconPath = (string) ($this->currencies[$index]['icon_path'] ?? '');
        $removedCode = strtoupper((string) ($this->currencies[$index]['code'] ?? ''));

        if ($iconPath !== '') {
            app(FileUploadService::class)->delete($iconPath);
        }

        unset($this->currencies[$index]);
        unset($this->currencyIcons[$index]);

        $this->currencies = array_values($this->currencies);
        $this->currencyIcons = array_values($this->currencyIcons);
        $this->supported_currencies = collect($this->currencies)
            ->pluck('code')
            ->map(fn ($code) => strtoupper(trim((string) $code)))
            ->filter()
            ->implode(',');

        if ($removedCode !== '' && $this->default_currency === $removedCode) {
            $this->default_currency = $this->currencies[0]['code'] ?? 'USD';
        }
    }

    public function save()
    {
        $this->validate([
            'currencyIcons.*' => 'nullable|file|mimes:jpg,jpeg,png,webp,gif,avif,svg|max:2048',
        ]);

        $this->currencies = $this->prepareCurrenciesForStorage($this->currencies);

        if ($this->currencies === []) {
            $this->currencies = $this->defaultCurrencies();
        }

        if ($this->exchange_rate_provider === 'api') {
            try {
                $this->currencies = $this->syncCurrenciesFromFrankfurter($this->currencies);
            } catch (\Throwable) {
                $this->addError('exchange_rate_provider', 'No se pudieron sincronizar las tasas desde Frankfurter.');

                return;
            }
        }

        $this->supported_currencies = collect($this->currencies)
            ->pluck('code')
            ->filter()
            ->implode(',');

        if (! collect($this->currencies)->pluck('code')->contains($this->default_currency)) {
            $this->default_currency = $this->currencies[0]['code'] ?? 'USD';
        }

        // General
        Setting::set('site_name', $this->site_name, 'general');
        Setting::set('site_description', $this->site_description, 'general');
        Setting::set('site_keywords', $this->site_keywords, 'general');
        Setting::set('site_author', $this->site_author, 'general');
        Setting::set('timezone', $this->timezone, 'general');
        Setting::set('language', $this->language, 'general');

        // Email
        Setting::set('smtp_host', $this->smtp_host, 'email');
        Setting::set('smtp_port', $this->smtp_port, 'email');
        Setting::set('smtp_username', $this->smtp_username, 'email');
        Setting::set('smtp_password', $this->smtp_password, 'email');
        Setting::set('smtp_encryption', $this->smtp_encryption, 'email');
        Setting::set('smtp_from_address', $this->smtp_from_address, 'email');

        // Bunny Storage
        Setting::set('bunny_active', $this->bunny_active, 'storage', 'boolean');
        Setting::set('bunny_api_key', $this->bunny_api_key, 'storage');
        Setting::set('bunny_hostname', $this->bunny_hostname, 'storage');
        Setting::set('bunny_base_path', $this->bunny_base_path, 'storage');
        Setting::set('bunny_pull_zone', $this->bunny_pull_zone, 'storage');
        Setting::set('bunny_storage_zone', $this->bunny_storage_zone, 'storage');

        // Bunny Stream
        Setting::set('bunny_stream_library_id', $this->bunny_stream_library_id, 'storage');
        Setting::set('bunny_stream_api_key', $this->bunny_stream_api_key, 'storage');
        Setting::set('bunny_stream_hostname', $this->bunny_stream_hostname, 'storage');

        // Payments
        Setting::set('paypal_active', $this->paypal_active, 'payments', 'boolean');
        Setting::set('paypal_client_id', $this->paypal_client_id, 'payments');
        Setting::set('paypal_secret', $this->paypal_secret, 'payments');
        Setting::set('paypal_sandbox', $this->paypal_sandbox, 'payments', 'boolean');
        Setting::set('paypal_supported_currencies', $this->paypal_supported_currencies, 'payments');
        Setting::set('paypal_commission_type', $this->paypal_commission_type, 'payments');
        Setting::set('paypal_commission_value', $this->paypal_commission_value, 'payments');

        Setting::set('mercadopago_active', $this->mercadopago_active, 'payments', 'boolean');
        Setting::set('mercadopago_access_token', $this->mercadopago_access_token, 'payments');
        Setting::set('mercadopago_public_key', $this->mercadopago_public_key, 'payments');
        Setting::set('mercadopago_supported_currencies', $this->mercadopago_supported_currencies, 'payments');

        Setting::set('izipay_active', $this->izipay_active, 'payments', 'boolean');
        Setting::set('izipay_merchant_code', $this->izipay_merchant_code, 'payments');
        Setting::set('izipay_user', $this->izipay_user, 'payments');
        Setting::set('izipay_password', $this->izipay_password, 'payments');
        Setting::set('izipay_public_key', $this->izipay_public_key, 'payments');
        Setting::set('izipay_hash', $this->izipay_hash, 'payments');
        Setting::set('izipay_test', $this->izipay_test, 'payments', 'boolean');
        Setting::set('izipay_supported_currencies', $this->izipay_supported_currencies, 'payments');

        Setting::set('crypto_active', $this->crypto_active, 'payments', 'boolean');
        Setting::set('crypto_wallet', $this->crypto_wallet, 'payments');
        Setting::set('crypto_supported_currencies', $this->crypto_supported_currencies, 'payments');

        $this->persistMultiCurrencySettings();

        // Commission Rates
        Setting::set('commission_course', $this->commission_course, 'payments');
        Setting::set('commission_service', $this->commission_service, 'payments');
        Setting::set('commission_resource', $this->commission_resource, 'payments');
        Setting::set('commission_prompt', $this->commission_prompt, 'payments');

        // File Uploads
        Setting::set('allowed_image_types', $this->allowed_image_types, 'general');
        Setting::set('allowed_video_types', $this->allowed_video_types, 'general');

        // Video Player
        Setting::set('youtube_default_quality', $this->youtube_default_quality, 'general');

        // Image Optimization
        Setting::set('image_optimization_enabled', $this->image_optimization_enabled, 'storage', 'boolean');
        Setting::set('image_optimization_quality', $this->image_optimization_quality, 'storage');

        // AI Integrations - Guardar todos los proveedores
        Setting::set('ai_provider', $this->ai_provider, 'integrations');

        // Gemini
        Setting::set('ai_gemini_api_key', $this->ai_gemini_api_key, 'integrations');
        Setting::set('ai_gemini_model', $this->ai_gemini_model, 'integrations');

        // OpenAI
        Setting::set('ai_openai_api_key', $this->ai_openai_api_key, 'integrations');
        Setting::set('ai_openai_model', $this->ai_openai_model, 'integrations');

        // DeepSeek
        Setting::set('ai_deepseek_api_key', $this->ai_deepseek_api_key, 'integrations');
        Setting::set('ai_deepseek_model', $this->ai_deepseek_model, 'integrations');

        // CloudCode
        Setting::set('ai_cloudcode_api_key', $this->ai_cloudcode_api_key, 'integrations');
        Setting::set('ai_cloudcode_endpoint', $this->ai_cloudcode_endpoint, 'integrations');

        // CAPTCHA Integrations
        Setting::set('captcha_provider', $this->captcha_provider, 'integrations');
        Setting::set('cloudflare_turnstile_site_key', $this->cloudflare_turnstile_site_key, 'integrations');
        Setting::set('cloudflare_turnstile_secret_key', $this->cloudflare_turnstile_secret_key, 'integrations');
        Setting::set('google_recaptcha_site_key', $this->google_recaptcha_site_key, 'integrations');
        Setting::set('google_recaptcha_secret_key', $this->google_recaptcha_secret_key, 'integrations');

        $this->currencyIcons = [];

        session()->flash('message', 'Configuración guardada correctamente.');
    }

    public function syncExchangeRates(): void
    {
        $this->resetErrorBag('exchange_rate_provider');

        if ($this->currencies === []) {
            $this->currencies = $this->defaultCurrencies();
        }

        try {
            $this->currencies = $this->syncCurrenciesFromFrankfurter($this->currencies);
            $this->updatedCurrencies();
            if (! collect($this->currencies)->pluck('code')->contains($this->default_currency)) {
                $this->default_currency = $this->currencies[0]['code'] ?? 'USD';
            }
            $this->persistMultiCurrencySettings();
            session()->flash('message', 'Tasas sincronizadas correctamente desde Frankfurter.');
        } catch (\Throwable) {
            $this->addError('exchange_rate_provider', 'No se pudieron sincronizar las tasas desde Frankfurter.');
        }
    }

    public function currencyIconPreviewUrl(int $index): ?string
    {
        $uploadedIcon = $this->currencyIcons[$index] ?? null;

        if ($uploadedIcon instanceof UploadedFile && method_exists($uploadedIcon, 'temporaryUrl')) {
            return $uploadedIcon->temporaryUrl();
        }

        $iconPath = (string) ($this->currencies[$index]['icon_path'] ?? '');

        if ($iconPath === '') {
            return null;
        }

        return app(FileUploadService::class)->getUrl($iconPath);
    }

    public function removeCurrencyIcon(int $index): void
    {
        if (! isset($this->currencies[$index])) {
            return;
        }

        $iconPath = (string) ($this->currencies[$index]['icon_path'] ?? '');

        if ($iconPath !== '') {
            app(FileUploadService::class)->delete($iconPath);
        }

        $this->currencies[$index]['icon_path'] = '';
        $this->currencyIcons[$index] = null;
    }

    public function render()
    {
        return view('livewire.admin.settings');
    }

    protected function loadCurrencies(): array
    {
        $savedCurrencies = Setting::get('currencies');

        if (is_string($savedCurrencies) && $savedCurrencies !== '') {
            $decodedCurrencies = json_decode($savedCurrencies, true);

            if (is_array($decodedCurrencies) && $decodedCurrencies !== []) {
                return $this->normalizeCurrencies($decodedCurrencies);
            }
        }

        return $this->defaultCurrencies();
    }

    protected function normalizeCurrencies(array $currencies): array
    {
        return collect($currencies)
            ->map(function ($currency) {
                return [
                    'code' => strtoupper(trim((string) ($currency['code'] ?? ''))),
                    'name' => trim((string) ($currency['name'] ?? '')),
                    'symbol' => (string) ($currency['symbol'] ?? ''),
                    'rate' => (float) ($currency['rate'] ?? 1),
                    'icon_path' => (string) ($currency['icon_path'] ?? ''),
                ];
            })
            ->filter(fn ($currency) => $currency['code'] !== '')
            ->values()
            ->all();
    }

    protected function prepareCurrenciesForStorage(array $currencies): array
    {
        $fileUpload = app(FileUploadService::class);

        return collect($currencies)
            ->map(function ($currency, $index) use ($fileUpload) {
                $normalizedCurrency = [
                    'code' => strtoupper(trim((string) ($currency['code'] ?? ''))),
                    'name' => trim((string) ($currency['name'] ?? '')),
                    'symbol' => (string) ($currency['symbol'] ?? ''),
                    'rate' => (float) ($currency['rate'] ?? 1),
                    'icon_path' => (string) ($currency['icon_path'] ?? ''),
                ];

                if ($normalizedCurrency['code'] === '') {
                    return null;
                }

                $uploadedIcon = $this->currencyIcons[$index] ?? null;

                if ($uploadedIcon instanceof UploadedFile) {
                    $fileUpload->delete($normalizedCurrency['icon_path']);

                    $normalizedCurrency['icon_path'] = $fileUpload->upload(
                        $uploadedIcon,
                        'currencies/icons',
                        false
                    );
                }

                return $normalizedCurrency;
            })
            ->filter()
            ->values()
            ->all();
    }

    protected function defaultCurrencies(): array
    {
        return $this->normalizeCurrencies([
            [
                'code' => 'USD',
                'name' => 'Dólar estadounidense',
                'symbol' => '$',
                'rate' => (float) Setting::get('exchange_rate_usd', 1),
                'icon_path' => '',
            ],
            [
                'code' => 'PEN',
                'name' => 'Sol peruano',
                'symbol' => 'S/',
                'rate' => (float) Setting::get('exchange_rate_pen', 3.75),
                'icon_path' => '',
            ],
            [
                'code' => 'EUR',
                'name' => 'Euro',
                'symbol' => 'EUR ',
                'rate' => (float) Setting::get('exchange_rate_eur', 0.92),
                'icon_path' => '',
            ],
            [
                'code' => 'BOB',
                'name' => 'Boliviano',
                'symbol' => 'Bs ',
                'rate' => (float) Setting::get('exchange_rate_bob', 6.96),
                'icon_path' => '',
            ],
        ]);
    }

    protected function persistMultiCurrencySettings(): void
    {
        Setting::set('multicurrency_enabled', $this->multicurrency_enabled, 'multicurrency', 'boolean');
        Setting::set('default_currency', $this->default_currency, 'multicurrency');
        Setting::set('supported_currencies', $this->supported_currencies, 'multicurrency');
        Setting::set('currencies', json_encode($this->currencies, JSON_UNESCAPED_UNICODE), 'multicurrency', 'json');
        Setting::set('currency_symbol_position', $this->currency_symbol_position, 'multicurrency');
        Setting::set('currency_decimal_places', $this->currency_decimal_places, 'multicurrency', 'integer');
        Setting::set('currency_thousands_separator', $this->currency_thousands_separator, 'multicurrency');
        Setting::set('currency_decimal_separator', $this->currency_decimal_separator, 'multicurrency');
        Setting::set('currency_auto_detect', $this->currency_auto_detect, 'multicurrency', 'boolean');
        Setting::set('exchange_rate_provider', $this->exchange_rate_provider, 'multicurrency');
    }

    protected function syncCurrenciesFromFrankfurter(array $currencies): array
    {
        $frankfurter = app(FrankfurterService::class);
        $registry = $frankfurter->currencies();
        $codes = collect($currencies)
            ->pluck('code')
            ->map(fn ($code) => strtoupper(trim((string) $code)))
            ->filter()
            ->values()
            ->all();
        $rates = $frankfurter->latestRates('USD', array_values(array_diff($codes, ['USD'])));

        return collect($currencies)
            ->map(function (array $currency) use ($registry, $rates): array {
                $code = strtoupper(trim((string) ($currency['code'] ?? '')));

                return [
                    'code' => $code,
                    'name' => trim((string) ($registry[$code] ?? ($currency['name'] ?? $code))),
                    'symbol' => (string) ($currency['symbol'] ?? ''),
                    'rate' => $code === 'USD'
                        ? 1.0
                        : (float) ($rates[$code] ?? ($currency['rate'] ?? 1)),
                    'icon_path' => (string) ($currency['icon_path'] ?? ''),
                ];
            })
            ->filter(fn (array $currency) => $currency['code'] !== '')
            ->values()
            ->all();
    }
}
