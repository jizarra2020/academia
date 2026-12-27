<?php

namespace App\Services;

use App\Models\Setting;
use Exception;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

class IzipayService
{
    protected $siteId;      // Shop ID

    protected $password;    // testPassword_ or prodPassword_

    protected $publicKey;   // For frontend JS

    protected $hashKey;     // HMAC key for frontend return

    protected $endpoint;

    protected $isTest;

    public function __construct()
    {
        // Site ID (Shop ID) - This is the username for Basic Auth
        $this->siteId = Setting::get('izipay_merchant_code') ?: Setting::get('izipay_user');
        $this->password = Setting::get('izipay_password');
        $this->publicKey = Setting::get('izipay_public_key');
        $this->hashKey = Setting::get('izipay_hash');
        $this->isTest = (bool) Setting::get('izipay_test', true);

        // Base endpoint (without /api-payment)
        $this->endpoint = 'https://api.micuentaweb.pe';
    }

    /**
     * Generate form token for embedded payment
     */
    public function createFormToken($amount, $currency, $orderId, $email, $firstName = null, $lastName = null)
    {
        try {
            // Amount must be in cents (integer)
            $amountInt = (int) round($amount * 100);

            $body = [
                'amount' => $amountInt,
                'currency' => $currency ?: 'USD',
                'orderId' => $orderId,
                'customer' => [
                    'email' => $email,
                    'billingDetails' => [
                        'firstName' => $firstName,
                        'lastName' => $lastName,
                    ],
                ],
            ];

            $targetUrl = $this->endpoint.'/api-payment/V4/Charge/CreatePayment';

            Log::info('Izipay CreatePayment Request', [
                'endpoint' => $targetUrl,
                'siteId' => $this->siteId,
                'body' => $body,
            ]);

            // Use cURL-style Basic Auth: siteId:password
            $response = Http::withBasicAuth($this->siteId, $this->password)
                ->withHeaders([
                    'Content-Type' => 'application/json',
                ])
                ->withOptions([
                    // Disable SSL verification for test mode (like the WP plugin does)
                    'verify' => ! $this->isTest || strpos($this->password, 'testpassword_') === false,
                ])
                ->post($targetUrl, $body);

            Log::info('Izipay CreatePayment Response', [
                'status' => $response->status(),
                'body' => $response->json(),
            ]);

            if ($response->successful()) {
                $data = $response->json();

                if (isset($data['status']) && $data['status'] === 'SUCCESS') {
                    return $data['answer']['formToken'];
                } else {
                    $errorMessage = $data['answer']['errorMessage'] ?? 'Unknown error';
                    $errorCode = $data['answer']['errorCode'] ?? '';
                    $detailedMessage = $data['answer']['detailedErrorMessage'] ?? '';

                    Log::error('Izipay API Error', [
                        'errorCode' => $errorCode,
                        'errorMessage' => $errorMessage,
                        'detailedErrorMessage' => $detailedMessage,
                    ]);

                    throw new Exception("Error Izipay ($errorCode): $errorMessage. $detailedMessage");
                }
            } else {
                Log::error('Izipay HTTP Error: '.$response->body());
                throw new Exception('Error de conexión con Izipay: HTTP '.$response->status());
            }

        } catch (Exception $e) {
            Log::error('Izipay Service Exception: '.$e->getMessage());
            throw $e;
        }
    }

    /**
     * Validate Frontend Return signature (uses HMAC Key)
     */
    public function validateFrontendSignature($params)
    {
        return $this->checkHash($params, $this->hashKey);
    }

    /**
     * Validate IPN signature (uses PASSWORD)
     */
    public function validateIPNSignature($params)
    {
        return $this->checkHash($params, $this->password);
    }

    /**
     * Generic hash check - Based on WordPress plugin implementation
     */
    protected function checkHash($params, $key)
    {
        $supportedAlgos = ['sha256_hmac'];

        // Check required fields exist
        if (! isset($params['kr-hash']) || ! isset($params['kr-hash-algorithm']) || ! isset($params['kr-answer'])) {
            Log::warning('Izipay checkHash: Missing required parameters', array_keys($params));

            return false;
        }

        // Check if algorithm is supported
        if (! in_array($params['kr-hash-algorithm'], $supportedAlgos)) {
            Log::warning('Izipay checkHash: Unsupported algorithm', ['algorithm' => $params['kr-hash-algorithm']]);

            return false;
        }

        // On some servers, / can be escaped - this is crucial!
        $krAnswer = str_replace('\\/', '/', $params['kr-answer']);
        $krHash = $params['kr-hash'];

        // Calculate hash
        $calculatedHash = hash_hmac('sha256', $krAnswer, $key);

        $isValid = ($calculatedHash === $krHash);

        if (! $isValid) {
            Log::warning('Izipay checkHash: Hash mismatch', [
                'expected' => $krHash,
                'calculated' => $calculatedHash,
            ]);
        }

        return $isValid;
    }

    /**
     * Get Public Key for frontend
     */
    public function getPublicKey()
    {
        return $this->publicKey;
    }

    /**
     * Check if service is configured
     */
    public function isConfigured()
    {
        return ! empty($this->siteId) && ! empty($this->password) && ! empty($this->publicKey);
    }

    /**
     * Check if in test mode
     */
    public function isTestMode()
    {
        return $this->isTest;
    }
}
