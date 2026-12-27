<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\Plan;
use App\Models\Transaction;
use App\Models\User;
use App\Services\PayPalService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PayPalWebhookController extends Controller
{
    protected $paypal;

    public function __construct(PayPalService $paypal)
    {
        $this->paypal = $paypal;
    }

    /**
     * Handle PayPal webhook notifications
     */
    public function handle(Request $request)
    {
        // Verify webhook signature
        if (! $this->paypal->verifyWebhook($request->headers->all(), $request->getContent())) {
            Log::warning('Invalid PayPal webhook signature');

            return response()->json(['error' => 'Invalid signature'], 401);
        }

        $event = $request->all();
        $eventType = $event['event_type'] ?? null;

        Log::info('PayPal Webhook Received', ['event_type' => $eventType]);

        try {
            switch ($eventType) {
                case 'PAYMENT.CAPTURE.COMPLETED':
                    $this->handlePaymentCompleted($event);
                    break;

                case 'PAYMENT.CAPTURE.DENIED':
                case 'PAYMENT.CAPTURE.DECLINED':
                    $this->handlePaymentFailed($event);
                    break;

                case 'PAYMENT.CAPTURE.REFUNDED':
                    $this->handlePaymentRefunded($event);
                    break;

                default:
                    Log::info('Unhandled PayPal webhook event', ['event_type' => $eventType]);
            }

            return response()->json(['status' => 'success']);
        } catch (\Exception $e) {
            Log::error('PayPal Webhook Error', [
                'event_type' => $eventType,
                'error' => $e->getMessage(),
            ]);

            return response()->json(['error' => 'Processing failed'], 500);
        }
    }

    /**
     * Handle payment completed event
     */
    protected function handlePaymentCompleted($event)
    {
        $orderId = $event['resource']['supplementary_data']['related_ids']['order_id'] ?? null;

        if (! $orderId) {
            return;
        }

        $transaction = Transaction::where('payment_reference', $orderId)->first();

        if ($transaction && $transaction->status !== 'completed') {
            $transaction->update(['status' => 'completed']);
            Log::info('Transaction marked as completed', ['transaction_id' => $transaction->id]);
        }
    }

    /**
     * Handle payment failed event
     */
    protected function handlePaymentFailed($event)
    {
        $orderId = $event['resource']['supplementary_data']['related_ids']['order_id'] ?? null;

        if (! $orderId) {
            return;
        }

        $transaction = Transaction::where('payment_reference', $orderId)->first();

        if ($transaction) {
            $transaction->update(['status' => 'failed']);
            Log::info('Transaction marked as failed', ['transaction_id' => $transaction->id]);
        }
    }

    /**
     * Handle payment refunded event
     */
    protected function handlePaymentRefunded($event)
    {
        $orderId = $event['resource']['supplementary_data']['related_ids']['order_id'] ?? null;

        if (! $orderId) {
            return;
        }

        $transaction = Transaction::where('payment_reference', $orderId)->first();

        if ($transaction) {
            $transaction->update(['status' => 'refunded']);

            // Revoke access to purchased item
            $this->revokeAccess($transaction);

            // Revert affiliate commission if applicable
            $this->revertAffiliateCommission($transaction);

            Log::info('Transaction refunded and access revoked', ['transaction_id' => $transaction->id]);
        }
    }

    /**
     * Revoke access to purchased item
     */
    protected function revokeAccess(Transaction $transaction)
    {
        $userId = $transaction->user_id;
        $itemType = $transaction->type;
        $itemId = $transaction->item_id;

        try {
            switch ($itemType) {
                case 'course_purchase':
                    // Remove user from course
                    $course = Course::find($itemId);
                    if ($course) {
                        $course->students()->detach($userId);
                        Log::info('User removed from course', ['user_id' => $userId, 'course_id' => $itemId]);
                    }
                    break;

                case 'plan_purchase':
                    // Revert user's plan to free
                    $user = User::find($userId);
                    if ($user) {
                        $freePlan = Plan::where('price', 0)->first();
                        $user->plan_id = $freePlan ? $freePlan->id : null;
                        $user->save();
                        Log::info('User plan reverted to free', ['user_id' => $userId]);
                    }
                    break;

                    // For resources, prompts, services - access is checked via transaction status
                    // So marking as 'refunded' automatically revokes access
                default:
                    Log::info('Access revoked via transaction status', [
                        'user_id' => $userId,
                        'item_type' => $itemType,
                        'item_id' => $itemId,
                    ]);
            }
        } catch (\Exception $e) {
            Log::error('Error revoking access', [
                'transaction_id' => $transaction->id,
                'error' => $e->getMessage(),
            ]);
        }
    }

    /**
     * Revert affiliate commission if exists
     */
    protected function revertAffiliateCommission(Transaction $transaction)
    {
        // Find related affiliate commission
        $affiliateTransaction = Transaction::where('payment_reference', $transaction->payment_reference.'_affiliate')
            ->where('type', 'affiliate_commission')
            ->where('status', 'completed')
            ->first();

        if ($affiliateTransaction) {
            // Deduct from sponsor's balance
            $sponsor = User::find($affiliateTransaction->user_id);
            if ($sponsor && $sponsor->affiliate_balance >= $affiliateTransaction->amount) {
                $sponsor->decrement('affiliate_balance', $affiliateTransaction->amount);
            }

            // Mark affiliate transaction as refunded
            $affiliateTransaction->update(['status' => 'refunded']);

            Log::info('Affiliate commission reverted', [
                'affiliate_transaction_id' => $affiliateTransaction->id,
                'sponsor_id' => $affiliateTransaction->user_id,
                'amount' => $affiliateTransaction->amount,
            ]);
        }
    }
}
