<?php

namespace App\Livewire\Checkout;

use App\Models\Course;
use App\Models\ManualPaymentMethod;
use App\Models\Plan;
use App\Models\Prompt;
use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\Transaction;
use App\Services\FileUploadService;
use App\Support\CurrencyManager;
use Illuminate\Support\Facades\Log;
use Livewire\Component;
use Livewire\WithFileUploads;

class ManualPaymentForm extends Component
{
    use WithFileUploads;

    public $methodId;

    public $itemType;

    public $itemId;

    public $planIndex;

    public $receipt;

    protected $rules = [
        'receipt' => 'required|image|max:5120', // Max 5MB
    ];

    public function processPayment(FileUploadService $fileUploadService)
    {
        $this->validate();

        if (! auth()->check()) {
            return redirect()->route('login')->with('info', 'Por favor, inicia sesión para continuar.');
        }

        try {
            $user = auth()->user();
            $method = ManualPaymentMethod::findOrFail($this->methodId);

            // Fetch the item to get price and seller
            $item = $this->getItem($this->itemType, $this->itemId);
            if (! $item) {
                session()->flash('error', 'El producto seleccionado no existe.');

                return;
            }

            // Calculate price
            $price = 0;
            if ($this->itemType === 'plan') {
                $cart = session('cart', []);
                $cartKey = 'plan_'.$this->itemId;
                $billingCycle = $cart[$cartKey]['billing_cycle'] ?? 'monthly';
                $price = $this->getPlanPriceForCycle($item, $billingCycle);
            } elseif ($this->itemType === 'course' && $item->pricing_type === 'plans' && $this->planIndex !== null) {
                $planIndex = (int) $this->planIndex;
                if (isset($item->plans[$planIndex])) {
                    $price = $item->plans[$planIndex]['price'] ?? 0;
                } else {
                    $price = $item->sale_price ?? $item->price ?? 0;
                }
            } else {
                $price = $item->sale_price ?? $item->price ?? 0;
            }

            $checkoutCurrency = CurrencyManager::activeCurrency();
            $chargeAmount = CurrencyManager::convert($price, CurrencyManager::baseCurrency(), $checkoutCurrency);

            // Add manual commission if any
            if ($method->commission_type === 'fixed') {
                $chargeAmount += $method->commission_value;
            } elseif ($method->commission_type === 'percentage') {
                $chargeAmount += ($chargeAmount * ($method->commission_value / 100));
            }

            // Upload receipt (optimized)
            $receiptPath = $fileUploadService->upload($this->receipt, 'receipts', true);

            // Get Seller
            $sellerId = null;
            if ($this->itemType === 'course' || $this->itemType === 'service' || $this->itemType === 'prompt' || $this->itemType === 'resource') {
                $sellerId = $item->author_id ?? $item->user_id ?? null;
            }

            $metadata = [];
            if ($this->planIndex !== null) {
                $metadata['plan_index'] = $this->planIndex;
            }

            // Record transaction as pending
            $transaction = Transaction::create([
                'user_id' => $user->id,
                'seller_id' => $sellerId,
                'type' => $this->itemType,
                'item_id' => $this->itemId,
                'item_type' => get_class($item),
                'amount' => $chargeAmount,
                'platform_fee' => 0,
                'seller_earnings' => 0,
                'currency' => strtoupper($checkoutCurrency),
                'status' => 'pending',
                'payment_method' => 'manual_'.$method->id,
                'payment_reference' => 'MANUAL-'.strtoupper(uniqid()),
                'receipt_path' => $receiptPath,
                'metadata' => $metadata,
            ]);

            // Clear cart
            session()->forget('cart');

            // Redirect to success
            return redirect()->route('payment.success', ['transaction' => $transaction->id])->with('success', 'Pago reportado correctamente');

        } catch (\Exception $e) {
            Log::error('Manual payment error: '.$e->getMessage());
            session()->flash('error', 'Ocurrió un error al procesar el pago. Por favor intenta de nuevo.');
        }
    }

    protected function getItem($type, $id)
    {
        return match ($type) {
            'course' => Course::where('status', 'published')->find($id),
            'service' => Service::find($id),
            'service_package' => ServicePackage::find($id),
            'prompt' => Prompt::find($id),
            'resource' => \App\Models\Resource::find($id),
            'plan' => Plan::find($id),
            default => null,
        };
    }

    protected function getPlanPriceForCycle($plan, $cycle)
    {
        return match ($cycle) {
            'quarterly' => $plan->price_quarterly,
            'semi_annual' => $plan->price_semi_annual,
            'yearly' => $plan->price_yearly,
            default => $plan->price_monthly,
        };
    }

    public function render()
    {
        return view('livewire.checkout.manual-payment-form');
    }
}
