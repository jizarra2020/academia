<?php

namespace App\Livewire\Checkout;

use App\Models\Course;
use App\Models\CoursePackage;
use App\Models\ManualPaymentMethod;
use App\Models\Plan;
use App\Models\Prompt;
use App\Models\Resource;
use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\Setting;
use App\Support\CurrencyManager;
use Livewire\Component;

class Index extends Component
{
    public ?int $planId = null;

    public string $billingCycle = 'monthly';

    public function mount($id = null)
    {
        $this->planId = $id !== null ? (int) $id : null;
        $this->billingCycle = request('billing', 'monthly');

        $this->ensureCompatibleCheckoutCurrency();

        // Modo suscripción: /suscribirse/{id} reemplaza el carrito con el plan
        if ($this->planId) {
            $plan = Plan::findOrFail($this->planId);
            session(['cart' => [
                'plan_'.$plan->id => [
                    'type' => 'plan',
                    'id' => $plan->id,
                    'billing_cycle' => $this->billingCycle,
                ],
            ]]);
        }
    }

    protected function ensureCompatibleCheckoutCurrency(): void
    {
        $activeCurrency = CurrencyManager::activeCurrency();
        $resolvedCurrency = CurrencyManager::fallbackCheckoutCurrency($activeCurrency);

        if ($resolvedCurrency !== $activeCurrency) {
            session(['selected_currency' => $resolvedCurrency]);
        }
    }

    protected function buildCart(): array
    {
        $cart = session('cart', []);
        $items = [];
        $total = 0;
        $originalTotal = 0;

        foreach ($cart as $cartItem) {
            $item = $this->getItem($cartItem['type'], $cartItem['id']);
            if (! $item) {
                continue;
            }

            $price = 0;
            $originalPrice = null;

            if ($cartItem['type'] === 'plan') {
                $price = $this->getPlanPriceForCycle($item, $cartItem['billing_cycle'] ?? 'monthly');
            } elseif ($cartItem['type'] === 'course' && $item->pricing_type === 'plans' && isset($cartItem['plan_index'])) {
                $planIndex = (int) $cartItem['plan_index'];
                if (isset($item->plans[$planIndex])) {
                    $price = $item->plans[$planIndex]['price'] ?? 0;
                    $item->selected_plan_name = $item->plans[$planIndex]['name'] ?? 'Plan';
                }
            } else {
                $price = $item->sale_price ?? $item->price ?? 0;
                if ($item->sale_price !== null && (float) ($item->price ?? 0) > (float) $item->sale_price) {
                    $originalPrice = (float) $item->price;
                }
            }

            $items[] = [
                'type' => $cartItem['type'],
                'id' => $cartItem['id'],
                'item' => $item,
                'price' => $price,
                'original_price' => $originalPrice,
                'plan_index' => $cartItem['plan_index'] ?? null,
            ];
            $total += $price;
            $originalTotal += $originalPrice ?? $price;
        }

        return [$items, $total, $originalTotal];
    }

    protected function getItem($type, $id)
    {
        return match ($type) {
            'course' => Course::where('status', 'published')->find($id),
            'course_package' => CoursePackage::with('courses')->find($id),
            'service' => Service::find($id),
            'service_package' => ServicePackage::with('service')->find($id),
            'resource' => Resource::find($id),
            'prompt' => Prompt::find($id),
            'plan' => Plan::find($id),
            default => null,
        };
    }

    protected function getPlanPriceForCycle($plan, $billingCycle = 'monthly')
    {
        $pricing = $plan->metadata['pricing'] ?? [];
        foreach ($pricing as $priceVariant) {
            if (($priceVariant['cycle'] ?? '') === $billingCycle) {
                $discountPrice = $priceVariant['discount_price'] ?? null;
                if (! empty($discountPrice) && $discountPrice > 0) {
                    return (float) $discountPrice;
                }

                return (float) ($priceVariant['price'] ?? 0);
            }
        }
        if ($plan->discount_price && $plan->discount_price > 0 && $plan->discount_price < $plan->price) {
            return (float) $plan->discount_price;
        }

        return (float) $plan->price;
    }

    protected function assetUrl($path): string
    {
        if (! $path) {
            return '';
        }

        if (Setting::get('bunny_active')) {
            $pullZone = Setting::get('bunny_pull_zone');

            return rtrim($pullZone, '/').'/'.ltrim($path, '/');
        }

        return asset('storage/'.$path);
    }

    /**
     * Breadcrumb for the checkout header: shows the catalog section of the
     * purchased item type. Hidden when the cart mixes different types.
     */
    protected function resolveBreadcrumb(array $items): ?array
    {
        $types = collect($items)->pluck('type')->unique();

        if ($types->count() !== 1) {
            return null;
        }

        return match ($types->first()) {
            'course' => ['label' => 'Cursos', 'url' => route('courses.index')],
            'course_package' => ['label' => 'Paquetes', 'url' => route('packages.index')],
            'service', 'service_package' => ['label' => 'Servicios', 'url' => route('services.index')],
            'resource' => ['label' => 'Recursos', 'url' => route('recursos.index')],
            'prompt' => ['label' => 'Prompts', 'url' => route('prompts.index')],
            'plan' => ['label' => 'Membresías', 'url' => route('pricing')],
            default => null,
        };
    }

    public function render()
    {
        [$items, $total, $originalTotal] = $this->buildCart();

        $activeCurrency = CurrencyManager::activeCurrency();
        $izipayAvailable = CurrencyManager::isPaymentMethodAvailable('izipay', $activeCurrency);
        $paypalAvailable = CurrencyManager::isPaymentMethodAvailable('paypal', $activeCurrency);
        $mercadopagoAvailable = CurrencyManager::isPaymentMethodAvailable('mercadopago', $activeCurrency);

        $paypalCommissionLabel = null;
        $paypalCommissionType = Setting::get('paypal_commission_type', 'none');
        $paypalCommissionValue = (float) Setting::get('paypal_commission_value', 0);
        if ($paypalCommissionValue > 0 && $paypalCommissionType === 'percentage') {
            $paypalCommissionLabel = 'Comisión: +'.rtrim(rtrim(number_format($paypalCommissionValue, 2), '0'), '.').'%';
        } elseif ($paypalCommissionValue > 0 && $paypalCommissionType === 'fixed') {
            $paypalCommissionLabel = 'Comisión: +'.CurrencyManager::formatConverted($paypalCommissionValue);
        }

        $manualMethods = ManualPaymentMethod::where('is_active', true)
            ->where(function ($q) use ($activeCurrency) {
                $q->whereNull('currency')
                    ->orWhere('currency', '')
                    ->orWhere('currency', strtoupper($activeCurrency));
            })->get()
            ->each(function ($method) {
                $method->logo_url = $this->assetUrl($method->logo_path);
                $method->qr_url = $this->assetUrl($method->qr_path);
            });

        $defaultMethod = $izipayAvailable
            ? 'izipay'
            : ($paypalAvailable
                ? 'paypal'
                : ($mercadopagoAvailable
                    ? 'mercadopago'
                    : ($manualMethods->count() > 0 ? 'manual_'.$manualMethods->first()->id : null)));

        return view('livewire.checkout.index', [
            'items' => $items,
            'total' => $total,
            'originalTotal' => $originalTotal,
            'breadcrumb' => $this->resolveBreadcrumb($items),
            'requiresProfile' => auth()->check() && (empty(auth()->user()->country) || empty(auth()->user()->phone)),
            'activeCurrency' => $activeCurrency,
            'izipayAvailable' => $izipayAvailable,
            'izipayPublicKey' => Setting::get('izipay_public_key', ''),
            'paypalAvailable' => $paypalAvailable,
            'paypalClientId' => Setting::get('paypal_client_id', ''),
            'mercadopagoAvailable' => $mercadopagoAvailable,
            'paypalCommissionLabel' => $paypalCommissionLabel,
            'manualMethods' => $manualMethods,
            'defaultMethod' => $defaultMethod,
        ])->extends('layouts.app', ['title' => 'Finalizar Compra'])->section('content');
    }
}
