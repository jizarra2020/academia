<?php

namespace App\Services;

use App\Models\Setting;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class MercadoPagoService
{
    protected string $accessToken;

    protected string $endpoint = 'https://api.mercadopago.com';

    public function __construct()
    {
        $this->accessToken = trim((string) Setting::get('mercadopago_access_token', ''));
    }

    public function isConfigured(): bool
    {
        return $this->accessToken !== '';
    }

    /**
     * Create a Checkout Pro preference and return its data (init_point, id, ...)
     */
    public function createPreference(array $data): array
    {
        $body = [
            'items' => [[
                'id' => (string) $data['item_id'],
                'title' => mb_substr($data['title'], 0, 250),
                'quantity' => 1,
                'currency_id' => strtoupper($data['currency']),
                'unit_price' => round((float) $data['amount'], 2),
            ]],
            'payer' => [
                'email' => $data['email'],
            ],
            'external_reference' => $data['external_reference'],
            'back_urls' => [
                'success' => route('payment.mercadopago.return'),
                'failure' => route('payment.mercadopago.return'),
                'pending' => route('payment.mercadopago.return'),
            ],
            'auto_return' => 'approved',
            'notification_url' => route('webhooks.mercadopago'),
            'statement_descriptor' => mb_substr((string) Setting::get('site_name', 'Elitmaster Academy'), 0, 22),
        ];

        Log::info('MercadoPago CreatePreference Request', [
            'external_reference' => $data['external_reference'],
            'amount' => $body['items'][0]['unit_price'],
            'currency' => $body['items'][0]['currency_id'],
        ]);

        $response = Http::withToken($this->accessToken)
            ->withHeaders(['X-Idempotency-Key' => $data['external_reference']])
            ->post($this->endpoint.'/checkout/preferences', $body);

        if (! $response->successful()) {
            Log::error('MercadoPago CreatePreference Error', [
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            $message = $response->json('message') ?: 'HTTP '.$response->status();
            throw new Exception('Error al crear la preferencia de Mercado Pago: '.$message);
        }

        $result = $response->json();

        if (empty($result['init_point'])) {
            throw new Exception('Mercado Pago no devolvió el enlace de pago.');
        }

        return $result;
    }

    /**
     * Fetch a payment by ID (used by the webhook and the return URL to verify status)
     */
    public function getPayment(string|int $paymentId): array
    {
        $response = Http::withToken($this->accessToken)
            ->get($this->endpoint.'/v1/payments/'.$paymentId);

        if (! $response->successful()) {
            Log::error('MercadoPago GetPayment Error', [
                'payment_id' => $paymentId,
                'status' => $response->status(),
                'body' => $response->body(),
            ]);
            throw new Exception('Error consultando el pago en Mercado Pago: HTTP '.$response->status());
        }

        return $response->json();
    }
}
