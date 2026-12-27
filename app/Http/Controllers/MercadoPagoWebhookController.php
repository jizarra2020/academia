<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\MercadoPagoService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class MercadoPagoWebhookController extends Controller
{
    protected $mercadopago;

    public function __construct(MercadoPagoService $mercadopago)
    {
        $this->mercadopago = $mercadopago;
    }

    /**
     * Handle Mercado Pago IPN / Webhook notifications.
     * The payment is always re-fetched from the API with the access token,
     * so a forged notification cannot mark a transaction as paid.
     */
    public function handle(Request $request)
    {
        try {
            $type = $request->input('type') ?: $request->input('topic');
            $paymentId = $request->input('data.id')
                ?: $request->query('data_id')
                ?: $request->query('id');

            if ($type !== 'payment' || ! $paymentId) {
                return response('Ignored', 200);
            }

            $payment = $this->mercadopago->getPayment($paymentId);
            $orderId = $payment['external_reference'] ?? null;
            $status = $payment['status'] ?? null;

            Log::info("MercadoPago IPN received for payment $paymentId. Order: $orderId. Status: $status");

            if (! $orderId) {
                return response('No reference', 200);
            }

            $transaction = Transaction::where('payment_reference', $orderId)
                ->where('payment_method', 'mercadopago')
                ->first();

            if (! $transaction) {
                Log::warning("MercadoPago IPN: Transaction not found for $orderId");

                return response('Not found', 200);
            }

            if ($status === 'approved') {
                app(PaymentController::class)->completeMercadoPagoTransaction($transaction, (string) $paymentId);
            } elseif (in_array($status, ['rejected', 'cancelled', 'refunded', 'charged_back'], true)) {
                if ($transaction->status === 'pending') {
                    $transaction->status = 'failed';
                    $transaction->save();
                }
            }

            return response('OK', 200);
        } catch (\Exception $e) {
            Log::error('MercadoPago IPN Error: '.$e->getMessage());

            return response('Error processing IPN', 500);
        }
    }
}
