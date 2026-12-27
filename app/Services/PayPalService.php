<?php

namespace App\Services;

use App\Models\Setting;
use Exception;
use Illuminate\Support\Facades\Config;
use Illuminate\Support\Facades\Log;
use Srmklive\PayPal\Services\PayPal as PayPalClient;

class PayPalService
{
    protected $client;

    public function __construct()
    {
        // PASO 1: Configurar Laravel GLOBALMENTE antes de instanciar nada.
        // Esto hace que la librería "crea" que los datos vienen del archivo .env
        $this->setupGlobalConfig();

        // PASO 2: Instanciar la clase (ahora leerá la configuración correcta automáticamente)
        $this->client = new PayPalClient;

        // PASO 3: Generar el token de acceso inicial
        try {
            $this->client->getAccessToken();
        } catch (Exception $e) {
            Log::error('PayPal Service - Error obteniendo Access Token: '.$e->getMessage());
            // No lanzamos excepción aquí para no romper toda la app si PayPal falla,
            // pero los métodos siguientes fallarán si no hay token.
        }
    }

    /**
     * Inyecta la configuración de la DB en la configuración en tiempo de ejecución de Laravel
     */
    protected function setupGlobalConfig()
    {
        // Obtener valores de la DB asegurando que no sean null
        $clientId = trim(Setting::get('paypal_client_id', ''));
        $clientSecret = trim(Setting::get('paypal_secret', ''));

        // Manejo robusto del booleano para sandbox
        $sandboxSetting = Setting::get('paypal_sandbox', 1);
        $isSandbox = filter_var($sandboxSetting, FILTER_VALIDATE_BOOLEAN) || $sandboxSetting === '1';

        $mode = $isSandbox ? 'sandbox' : 'live';

        // Configuración estructurada para srmklive/laravel-paypal v3
        $config = [
            'mode' => $mode,
            'sandbox' => [
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'app_id' => 'APP-80W284485P519543T', // ID genérico obligatorio para Sandbox
            ],
            'live' => [
                'client_id' => $clientId,
                'client_secret' => $clientSecret,
                'app_id' => '', // En live suele ir vacío
            ],
            'payment_action' => 'Sale',
            'currency' => 'USD',
            'notify_url' => route('webhooks.paypal'),
            'locale' => 'es_ES',
            'validate_ssl' => true,
        ];

        // INYECCIÓN MÁGICA: Sobrescribimos la config de Laravel en memoria
        Config::set('paypal', $config);

        // Log para depuración (Ocultando el secreto por seguridad)
        Log::info('PayPal Service Configurado dinámicamente', [
            'mode' => $mode,
            'client_id_loaded' => ! empty($clientId) ? 'SI (Termina en ...'.substr($clientId, -4).')' : 'NO (VACIO)',
            'is_sandbox' => $isSandbox,
        ]);
    }

    /**
     * Create PayPal order
     */
    public function createOrder($amount, $description, $itemType, $itemId, string $currency = 'USD')
    {
        try {
            $currency = strtoupper($currency);

            $response = $this->client->createOrder([
                'intent' => 'CAPTURE',
                'purchase_units' => [
                    [
                        'reference_id' => "{$itemType}_{$itemId}",
                        'amount' => [
                            'currency_code' => $currency,
                            'value' => number_format($amount, 2, '.', ''),
                        ],
                        'description' => substr($description, 0, 127), // PayPal limita descripciones largas
                    ],
                ],
                'application_context' => [
                    'cancel_url' => route('payment.cancel'),
                    'return_url' => route('payment.execute'),
                    'brand_name' => Setting::get('site_name', 'Elitmaster Academy'),
                    'locale' => 'es-ES',
                    'landing_page' => 'BILLING',
                    'user_action' => 'PAY_NOW',
                ],
            ]);

            return $response;

        } catch (Exception $e) {
            Log::error('PayPal CreateOrder Error: '.$e->getMessage());
            throw new Exception('Error al crear la orden de PayPal. Por favor intenta más tarde.');
        }
    }

    /**
     * Capture PayPal order
     */
    public function captureOrder($orderId)
    {
        try {
            return $this->client->capturePaymentOrder($orderId);
        } catch (Exception $e) {
            Log::error('PayPal CaptureOrder Error: '.$e->getMessage());
            throw new Exception('Error al procesar el cobro de PayPal.');
        }
    }

    /**
     * Verify webhook signature
     */
    public function verifyWebhook($headers, $body)
    {
        try {
            return $this->client->verifyWebHook($headers, $body);
        } catch (Exception $e) {
            Log::error('PayPal Webhook Error: '.$e->getMessage());

            return false;
        }
    }

    /**
     * Get order details
     */
    public function getOrderDetails($orderId)
    {
        try {
            return $this->client->showOrderDetails($orderId);
        } catch (Exception $e) {
            throw new Exception('Error obteniendo detalles: '.$e->getMessage());
        }
    }
}
