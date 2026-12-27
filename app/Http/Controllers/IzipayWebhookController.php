<?php

namespace App\Http\Controllers;

use App\Models\Transaction;
use App\Services\IzipayService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class IzipayWebhookController extends Controller
{
    protected $izipay;

    public function __construct(IzipayService $izipay)
    {
        $this->izipay = $izipay;
    }

    /**
     * Handle Izipay IPN (Instant Payment Notification)
     */
    public function handle(Request $request)
    {
        try {
            if (! $this->izipay->validateIPNSignature($request->all())) {
                Log::warning('Izipay IPN Invalid Signature', $request->all());

                return response('Invalid Signature', 400);
            }
            $rawAnswer = $request->input('kr-answer');
            $answer = json_decode($rawAnswer, true);
            $orderStatus = $answer['orderStatus'] ?? null;
            $orderId = $answer['orderDetails']['orderId'] ?? null;
            $transactionUuid = $answer['transactions'][0]['uuid'] ?? null;
            if (! $orderId) {
                return response('Missing Order ID', 400);
            }
            Log::info("Izipay IPN received for Order $orderId. Status: $orderStatus");
            if ($orderStatus === 'PAID') {
                $this->processPaidOrder($orderId, $answer);
            } else {
            }

            return response("OK! OrderStatus is $orderStatus");
        } catch (\Exception $e) {
            Log::error('Izipay IPN Error: '.$e->getMessage());

            return response('Error processing IPN', 500);
        }
    }

    protected function processPaidOrder($orderId, $answer)
    {
        $transaction = Transaction::where('payment_reference', $orderId)->first();
        if ($transaction) {
            if ($transaction->status !== 'completed') {
                $transaction->status = 'completed';
                $transaction->save();
                Log::info("Izipay Transaction $orderId updated to completed via IPN");
            }

            return;
        }
        Log::warning("Izipay IPN: Transaction not found for $orderId. Creation handled by browser callback.");
    }
}
