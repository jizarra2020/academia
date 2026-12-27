<?php

namespace App\Http\Controllers;

use App\Models\Course;
use App\Models\CoursePackage;
use App\Models\Plan;
use App\Models\Prompt;
use App\Models\Resource;
use App\Models\Service;
use App\Models\ServicePackage;
use App\Models\Setting;
use App\Models\Transaction;
use App\Models\User;
use App\Notifications\NewPurchaseNotification;
use App\Notifications\PaymentSuccess;
use App\Services\IzipayService;
use App\Services\MercadoPagoService;
use App\Services\PayPalService;
use App\Support\CurrencyManager;
use Exception;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class PaymentController extends Controller
{
    protected $paypal;

    protected $izipay;

    protected $mercadopago;

    protected function getPayPal()
    {
        if (! $this->paypal) {
            $this->paypal = app(PayPalService::class);
        }

        return $this->paypal;
    }

    protected function getMercadoPago()
    {
        if (! $this->mercadopago) {
            $this->mercadopago = app(MercadoPagoService::class);
        }

        return $this->mercadopago;
    }

    protected function getIzipay()
    {
        if (! $this->izipay) {
            $this->izipay = app(IzipayService::class);
        }

        return $this->izipay;
    }

    protected function getCheckoutCurrency(): string
    {
        return CurrencyManager::activeCurrency();
    }

    protected function ensureCompatibleCheckoutCurrency(): string
    {
        $resolvedCurrency = CurrencyManager::fallbackCheckoutCurrency($this->getCheckoutCurrency());

        if ($resolvedCurrency !== $this->getCheckoutCurrency()) {
            session(['selected_currency' => $resolvedCurrency]);
        }

        return $resolvedCurrency;
    }

    protected function getCheckoutChargeAmount(float|int|string|null $amount): float
    {
        return CurrencyManager::convert(
            $amount,
            CurrencyManager::baseCurrency(),
            $this->getCheckoutCurrency()
        );
    }

    /**
     * The buyer's contact data (country and phone) is required to purchase:
     * the country drives the currency and which gateways are shown.
     * Enforced server-side because the checkout UI block alone can be bypassed.
     */
    protected function buyerCountryMissing(): bool
    {
        return auth()->check() && (empty(auth()->user()->country) || empty(auth()->user()->phone));
    }

    /**
     * Add the configured PayPal surcharge to an amount already converted
     * to the checkout currency. Fixed commissions are stored in the base
     * currency and converted before being added.
     */
    protected function applyPaypalCommission(float $amount): float
    {
        $type = Setting::get('paypal_commission_type', 'none');
        $value = (float) Setting::get('paypal_commission_value', 0);

        if ($value <= 0) {
            return $amount;
        }

        if ($type === 'fixed') {
            return round($amount + $this->getCheckoutChargeAmount($value), 2);
        }

        if ($type === 'percentage') {
            return round($amount + ($amount * $value / 100), 2);
        }

        return $amount;
    }

    /**
     * Add item to cart (AJAX or Form POST)
     */
    public function addToCart(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string',
            'id' => 'required|integer',
            'plan_index' => 'nullable|integer',
        ]);
        $cart = session('cart', []);
        $key = $validated['type'].'_'.$validated['id'];
        $cart[$key] = [
            'type' => $validated['type'],
            'id' => $validated['id'],
            'plan_index' => $validated['plan_index'] ?? null,
        ];
        session(['cart' => $cart]);
        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Producto añadido al carrito',
                'cartCount' => count($cart),
            ]);
        }

        return redirect()->back()->with('success', 'Producto añadido al carrito');
    }

    /**
     * Add to cart and redirect to checkout
     * For free courses, enroll directly without going to checkout
     */
    public function buyNow(Request $request)
    {
        $validated = $request->validate([
            'type' => 'required|string',
            'id' => 'required|integer',
            'plan_index' => 'nullable|integer',
        ]);
        if ($validated['type'] === 'course') {
            $course = Course::where('status', 'published')->find($validated['id']);
            if ($course && $course->is_free) {
                if (auth()->check()) {
                    $user = auth()->user();
                    $existingEnrollment = $course->enrolledStudents()
                        ->where('user_id', $user->id)
                        ->first();
                    if ($existingEnrollment) {
                        return redirect()->route('courses.learn', $course->slug)
                            ->with('info', 'Ya estás inscrito en este curso.');
                    }
                    $course->enrolledStudents()->attach($user->id, [
                        'enrolled_at' => now(),
                        'purchased_plan_index' => null,
                        'access_origin' => 'free',
                        'granted_by' => null,
                        'manual_granted_at' => null,
                    ]);

                    // Incrementar contador de estudiantes
                    $course->increment('students_count');
                    session()->forget('cart');

                    return redirect()->route('courses.learn', $course->slug)
                        ->with('success', '¡Te has inscrito exitosamente en el curso!');
                } else {
                    return redirect()->route('login')
                        ->with('info', 'Inicia sesión para inscribirte en este curso gratuito.');
                }
            }
        }
        $cart = session('cart', []);
        $key = $validated['type'].'_'.$validated['id'];
        $cart[$key] = [
            'type' => $validated['type'],
            'id' => $validated['id'],
            'plan_index' => $validated['plan_index'] ?? null,
        ];
        session(['cart' => $cart]);

        return redirect()->route('checkout');
    }

    /**
     * Create PayPal payment
     */
    public function createPayment(Request $request)
    {
        if ($this->buyerCountryMissing()) {
            return response()->json(['error' => 'Registra tu país en tu información de contacto para continuar con la compra.'], 422);
        }

        $checkoutCurrency = $this->ensureCompatibleCheckoutCurrency();

        $validated = $request->validate([
            'item_type' => 'required|string',
            'item_id' => 'required|integer',
            'plan_index' => 'nullable|integer',
        ]);
        $item = $this->getItem($validated['item_type'], $validated['item_id']);
        if (! $item) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }
        if ($validated['item_type'] === 'plan') {
            $cart = session('cart', []);
            $cartKey = 'plan_'.$validated['item_id'];
            $billingCycle = $cart[$cartKey]['billing_cycle'] ?? 'monthly';
            $price = $this->getPlanPriceForCycle($item, $billingCycle);
        } elseif ($validated['item_type'] === 'course' && $item->pricing_type === 'plans' && isset($validated['plan_index'])) {
            $planIndex = (int) $validated['plan_index'];
            if (isset($item->plans[$planIndex])) {
                $price = $item->plans[$planIndex]['price'] ?? 0;
            } else {
                $price = $item->sale_price ?? $item->price ?? 0;
            }
        } else {
            $price = $item->sale_price ?? $item->price ?? 0;
        }
        try {
            $order = $this->getPayPal()->createOrder(
                $this->applyPaypalCommission($this->getCheckoutChargeAmount($price)),
                $this->getItemDescription($item, $validated['item_type']),
                $validated['item_type'],
                $validated['item_id'],
                $checkoutCurrency
            );
            if (isset($order['id'])) {
                Log::info('PayPal Order Created: '.$order['id']);
                session([
                    'paypal_order_id' => $order['id'],
                    'item_type' => $validated['item_type'],
                    'item_id' => $validated['item_id'],
                    'plan_index' => $validated['plan_index'] ?? null,
                ]);
                foreach ($order['links'] as $link) {
                    if ($link['rel'] === 'approve') {
                        return response()->json([
                            'success' => true,
                            'id' => $order['id'],
                            'approval_url' => $link['href'],
                        ]);
                    }
                }
            }

            return response()->json(['error' => 'No se pudo obtener el enlace de pago.'], 500);
        } catch (Exception $e) {
            Log::error('PayPal DIRECT Order Error: '.$e->getMessage());

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Execute payment after PayPal approval
     */
    public function executePayment(Request $request)
    {
        $orderId = session('paypal_order_id');
        $itemType = session('item_type');
        $itemId = session('item_id');
        if (! $orderId || ! $itemType || ! $itemId) {
            return redirect()->route('home')->with('error', 'Sesión de pago expirada');
        }
        try {
            $result = $this->getPayPal()->captureOrder($orderId);
            if (isset($result['status']) && $result['status'] === 'COMPLETED') {
                $item = $this->getItem($itemType, $itemId);
                $transaction = $this->createTransaction($result, $item, $itemType, $itemId);
                $planIndex = session('plan_index');
                $this->grantAccess($itemType, $itemId, auth()->id(), $planIndex);
                try {
                    $transaction->user->notify(new PaymentSuccess($transaction));
                    $transaction->user->notify(new NewPurchaseNotification($transaction));
                } catch (Exception $e) {
                    Log::error('Error sending payment email: '.$e->getMessage());
                }
                session()->forget(['paypal_order_id', 'item_type', 'item_id', 'plan_index']);
                session()->forget('cart');

                return redirect()->route('payment.success', ['transaction' => $transaction->id])
                    ->with('success', '¡Pago completado exitosamente!');
            }

            return redirect()->route('payment.cancel')
                ->with('error', 'El pago no pudo ser procesado');
        } catch (Exception $e) {
            return redirect()->route('payment.cancel')
                ->with('error', 'Error al procesar el pago: '.$e->getMessage());
        }
    }

    /**
     * Handle payment cancellation
     */
    public function cancelPayment()
    {
        session()->forget(['paypal_order_id', 'item_type', 'item_id']);

        return redirect()->route('home')->with('info', 'Pago cancelado');
    }

    /**
     * Get plan price for a specific billing cycle
     * Checks metadata pricing array for discount_price first, then regular price
     */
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

    /**
     * Get item by type and ID
     */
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

    /**
     * Get item description for PayPal
     */
    protected function getItemDescription($item, $type)
    {
        $typeName = match ($type) {
            'course' => 'Curso',
            'course_package' => 'Paquete de Cursos',
            'service' => 'Servicio',
            'service_package' => 'Paquete de Servicio',
            'resource' => 'Recurso',
            'prompt' => 'Prompt',
            'plan' => 'Plan',
            default => 'Producto',
        };

        return "{$typeName}: ".($item->title ?? $item->name ?? 'Sin título');
    }

    /**
     * Create transaction record
     */
    protected function createTransaction($paypalResult, $item, $itemType, $itemId)
    {
        $amount = $paypalResult['purchase_units'][0]['payments']['captures'][0]['amount']['value'];
        $sellerId = $item->user_id ?? null;
        $fees = $this->calculateFees($amount, $itemType, $sellerId);
        $transaction = Transaction::create([
            'user_id' => auth()->id(),
            'seller_id' => $sellerId,
            'type' => $itemType.'_purchase',
            'item_id' => $itemId,
            'item_type' => $this->getItemClass($itemType),
            'amount' => $amount,
            'platform_fee' => $fees['platform_fee'],
            'seller_earnings' => $fees['seller_earnings'],
            'currency' => $paypalResult['purchase_units'][0]['payments']['captures'][0]['amount']['currency_code'] ?? $this->getCheckoutCurrency(),
            'status' => 'completed',
            'payment_method' => 'paypal',
            'payment_reference' => $paypalResult['id'],
        ]);
        if ($fees['affiliate_commission'] > 0 && $fees['sponsor_id']) {
            Transaction::create([
                'user_id' => $fees['sponsor_id'],
                'seller_id' => $sellerId,
                'type' => 'affiliate_commission',
                'item_id' => $itemId,
                'item_type' => $this->getItemClass($itemType),
                'amount' => $fees['affiliate_commission'],
                'platform_fee' => 0,
                'seller_earnings' => $fees['affiliate_commission'],
                'currency' => $paypalResult['purchase_units'][0]['payments']['captures'][0]['amount']['currency_code'] ?? $this->getCheckoutCurrency(),
                'status' => 'completed',
                'payment_method' => 'paypal',
                'payment_reference' => $paypalResult['id'].'_affiliate',
                'metadata' => json_encode([
                    'original_transaction_id' => $transaction->id,
                    'buyer_id' => auth()->id(),
                    'original_amount' => $amount,
                ]),
            ]);
            $sponsor = User::find($fees['sponsor_id']);
            if ($sponsor) {
                $sponsor->increment('affiliate_balance', $fees['affiliate_commission']);
                Log::info('Affiliate commission created', [
                    'sponsor_id' => $fees['sponsor_id'],
                    'amount' => $fees['affiliate_commission'],
                    'original_transaction' => $transaction->id,
                ]);
            }
        }

        return $transaction;
    }

    /**
     * Calculate platform fees and seller earnings based on seller's plan
     *
     * Business Rules:
     * - Instructor plans: commission_percent is seller's earnings (e.g., 70% seller, 30% platform)
     * - VIP plans: Can customize commission per product type, 100% on subscription sales
     * - Subscription plans: 100% to platform (for content access, not for selling)
     * - Affiliate commission: Comes from SELLER's earnings, not platform fee
     */
    protected function calculateFees($amount, $itemType, $sellerId = null)
    {
        $platformPercent = 30;
        $sellerPercent = 70;
        $sellerPlanType = null;
        $affiliateCommission = 0;
        $sponsorId = null;
        if ($sellerId) {
            $seller = User::find($sellerId);
            if ($seller && $seller->currentPlan) {
                $plan = $seller->currentPlan;
                $metadata = $plan->metadata ?? [];
                $sellerPlanType = $plan->type;
                if ($plan->type === 'instructor') {
                    if (isset($metadata['commission_percent'])) {
                        $sellerPercent = $metadata['commission_percent'];
                        $platformPercent = 100 - $sellerPercent;
                    }
                } elseif ($plan->type === 'vip') {
                    if ($itemType === 'plan') {
                        $sellerPercent = 100;
                        $platformPercent = 0;
                    } else {
                        $commissionKey = 'commission_'.$itemType;
                        if (isset($metadata[$commissionKey])) {
                            $sellerPercent = (int) $metadata[$commissionKey];
                            $platformPercent = 100 - $sellerPercent;
                        } elseif (isset($metadata['commission_rates'][$itemType])) {
                            $sellerPercent = $metadata['commission_rates'][$itemType];
                            $platformPercent = 100 - $sellerPercent;
                        } else {
                            $sellerPercent = 100;
                            $platformPercent = 0;
                        }
                    }
                }
            }
        }
        if ($itemType === 'plan' && ! $sellerId) {
            $platformPercent = 100;
            $sellerPercent = 0;
        }
        $platformFee = round($amount * ($platformPercent / 100), 2);
        $sellerEarnings = round($amount * ($sellerPercent / 100), 2);
        $buyer = auth()->user();
        if ($buyer && $buyer->sponsor_id && $sellerEarnings > 0) {
            $sponsor = User::find($buyer->sponsor_id);
            if ($sponsor && $sponsor->affiliateLevel) {
                $affiliatePercent = $sponsor->affiliateLevel->commission_percent ?? 0;
                $affiliateCommission = round($sellerEarnings * ($affiliatePercent / 100), 2);
                $sellerEarnings -= $affiliateCommission;
                $sponsorId = $sponsor->id;
            }
        }

        return [
            'platform_fee' => $platformFee,
            'seller_earnings' => $sellerEarnings,
            'affiliate_commission' => $affiliateCommission,
            'sponsor_id' => $sponsorId,
        ];
    }

    /**
     * Get item class name
     */
    protected function getItemClass($type)
    {
        return match ($type) {
            'course' => 'App\\Models\\Course',
            'course_package' => 'App\\Models\\CoursePackage',
            'service' => 'App\\Models\\Service',
            'service_package' => 'App\\Models\\ServicePackage',
            'resource' => 'App\\Models\\Resource',
            'prompt' => 'App\\Models\\Prompt',
            'plan' => 'App\\Models\\Plan',
            default => null,
        };
    }

    /**
     * Grant access to purchased item
     *
     * @param  string  $itemType  Type of item purchased
     * @param  int  $itemId  ID of the item
     * @param  int  $userId  User ID
     * @param  int|null  $planIndex  Optional plan index for courses with plans pricing
     */
    protected function grantAccess($itemType, $itemId, $userId, $planIndex = null)
    {
        switch ($itemType) {
            case 'course':
                $course = Course::find($itemId);
                if ($course) {
                    $pivotData = [
                        'enrolled_at' => now(),
                        'access_origin' => 'purchase',
                        'granted_by' => null,
                        'manual_granted_at' => null,
                    ];
                    if ($planIndex !== null) {
                        $pivotData['purchased_plan_index'] = $planIndex;
                    }
                    // Verificar si es nueva inscripción antes de sincronizar
                    $isNewEnrollment = ! $course->enrolledStudents()->where('user_id', $userId)->exists();

                    $course->enrolledStudents()->syncWithoutDetaching([
                        $userId => $pivotData,
                    ]);

                    // Incrementar contador de estudiantes solo si es nueva inscripción
                    if ($isNewEnrollment) {
                        $course->increment('students_count');
                    }
                }
                break;
            case 'course_package':
                // Enroll user in every course inside the package with full access
                $package = CoursePackage::with('courses')->find($itemId);
                if ($package) {
                    foreach ($package->courses->where('status', 'published') as $course) {
                        $isNewEnrollment = ! $course->enrolledStudents()->where('user_id', $userId)->exists();
                        // purchased_plan_index = null grants full access regardless of course plan config
                        $course->enrolledStudents()->syncWithoutDetaching([
                            $userId => [
                                'enrolled_at' => now(),
                                'purchased_plan_index' => null,
                                'access_origin' => 'package',
                                'granted_by' => null,
                                'manual_granted_at' => null,
                            ],
                        ]);
                        if ($isNewEnrollment) {
                            $course->increment('students_count');
                        }
                    }
                }
                break;
            case 'plan':
                $user = User::find($userId);
                if ($user) {
                    $plan = Plan::find($itemId);
                    $user->plan_id = $itemId;
                    $user->save();
                    Log::info("Plan {$itemId} assigned to user {$userId}");
                    if ($plan && in_array($plan->type, ['instructor', 'vip'])) {
                        if (method_exists($user, 'assignRole') && ! $user->hasRole('partner')) {
                            $user->assignRole('partner');
                            Log::info("Partner role assigned to user {$userId} via plan purchase");
                        }
                    }
                } else {
                    Log::error("User {$userId} not found for plan assignment");
                }
                break;
            case 'resource':
            case 'prompt':
                break;
            case 'service':
            case 'service_package':
                break;
        }
    }

    /**
     * Create Izipay payment token
     */
    public function createIzipayPayment(Request $request)
    {
        if ($this->buyerCountryMissing()) {
            return response()->json(['error' => 'Registra tu país en tu información de contacto para continuar con la compra.'], 422);
        }

        $checkoutCurrency = $this->ensureCompatibleCheckoutCurrency();

        $validated = $request->validate([
            'item_type' => 'required|string',
            'item_id' => 'required|integer',
            'plan_index' => 'nullable|integer',
        ]);
        $item = $this->getItem($validated['item_type'], $validated['item_id']);
        if (! $item) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }
        if ($validated['item_type'] === 'plan') {
            $cart = session('cart', []);
            $cartKey = 'plan_'.$validated['item_id'];
            $billingCycle = $cart[$cartKey]['billing_cycle'] ?? 'monthly';
            $price = $this->getPlanPriceForCycle($item, $billingCycle);
        } elseif ($validated['item_type'] === 'course' && $item->pricing_type === 'plans' && isset($validated['plan_index'])) {
            $planIndex = (int) $validated['plan_index'];
            if (isset($item->plans[$planIndex])) {
                $price = $item->plans[$planIndex]['price'] ?? 0;
            } else {
                $price = $item->sale_price ?? $item->price ?? 0;
            }
        } else {
            $price = $item->sale_price ?? $item->price ?? 0;
        }
        $price = (float) $price;
        $user = auth()->user();
        $orderId = uniqid('ORD-'.time());
        $fullName = trim($user->name);
        $parts = explode(' ', $fullName);
        $firstName = array_shift($parts);
        $lastName = implode(' ', $parts);
        if (empty($lastName)) {
            $lastName = $firstName;
        }
        try {
            $formToken = $this->getIzipay()->createFormToken(
                $this->getCheckoutChargeAmount($price),
                $checkoutCurrency,
                $orderId,
                $user->email,
                $firstName,
                $lastName
            );
            session([
                'izipay_order_context' => [
                    'order_id' => $orderId,
                    'item_type' => $validated['item_type'],
                    'item_id' => $validated['item_id'],
                    'amount' => $price,
                    'plan_index' => $validated['plan_index'] ?? null,
                    'user_id' => auth()->id(),
                ],
            ]);

            return response()->json([
                'success' => true,
                'formToken' => $formToken,
                'publicKey' => $this->getIzipay()->getPublicKey(),
            ]);
        } catch (Exception $e) {
            Log::error('Izipay Token Error: '.$e->getMessage());

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Handle Izipay Callback (Success/Error from Frontend Form)
     */
    public function izipayCallback(Request $request)
    {
        if (! $this->getIzipay()->validateFrontendSignature($request->all())) {
            return redirect()->route('payment.cancel')->with('error', 'Firma de seguridad inválida');
        }
        $answer = json_decode($request->input('kr-answer'), true);
        if (! isset($answer['orderStatus']) || $answer['orderStatus'] !== 'PAID') {
            return redirect()->route('payment.cancel')->with('error', 'El pago no fue completado.');
        }
        $context = session('izipay_order_context');
        $orderId = $answer['orderDetails']['orderId'] ?? null;
        $transaction = Transaction::where('payment_reference', $orderId)->first();
        if ($transaction) {
            return redirect()->route('payment.success', ['transaction' => $transaction->id]);
        }
        try {
            $itemType = $context['item_type'] ?? null;
            $itemId = $context['item_id'] ?? null;
            $userId = $context['user_id'] ?? auth()->id();
            if (! $itemType || ! $userId) {
                Log::error('Izipay Callback: Missing context data', [
                    'order_id' => $orderId,
                    'context' => $context,
                    'has_item_type' => ! empty($itemType),
                    'has_user_id' => ! empty($userId),
                ]);

                return redirect()->route('home')->with('error', 'Sesión expirada. Tu pago fue procesado, contacta soporte.');
            }
            if (! auth()->check()) {
                auth()->loginUsingId($userId);
            }
            $item = $this->getItem($itemType, $itemId);
            $paypalResultSimulated = [
                'id' => $orderId,
                'purchase_units' => [[
                    'payments' => ['captures' => [[
                        'amount' => ['value' => $answer['orderDetails']['orderTotalAmount'] / 100],
                    ]]],
                ]],
            ];
            $transaction = $this->createTransaction($paypalResultSimulated, $item, $itemType, $itemId);
            $transaction->payment_method = 'izipay';
            $transaction->save();
            $planIndex = $context['plan_index'] ?? null;
            $this->grantAccess($itemType, $itemId, $userId, $planIndex);
            try {
                $transaction->user->notify(new PaymentSuccess($transaction));
                $transaction->user->notify(new NewPurchaseNotification($transaction));
            } catch (Exception $e) {
            }
            session()->forget('izipay_order_context');
            session()->forget('cart');

            return redirect()->route('payment.success', ['transaction' => $transaction->id]);
        } catch (Exception $e) {
            Log::error('Izipay Callback Processing Error: '.$e->getMessage());

            return redirect()->route('payment.cancel')->with('error', 'Error procesando el pago.');
        }
    }

    /**
     * Create Mercado Pago Checkout Pro preference.
     * A pending transaction is stored up-front so both the return URL and the
     * webhook can complete it without depending on the session.
     */
    public function createMercadoPagoPayment(Request $request)
    {
        if ($this->buyerCountryMissing()) {
            return response()->json(['error' => 'Registra tu país en tu información de contacto para continuar con la compra.'], 422);
        }

        $checkoutCurrency = $this->ensureCompatibleCheckoutCurrency();

        $validated = $request->validate([
            'item_type' => 'required|string',
            'item_id' => 'required|integer',
            'plan_index' => 'nullable|integer',
        ]);
        $item = $this->getItem($validated['item_type'], $validated['item_id']);
        if (! $item) {
            return response()->json(['error' => 'Producto no encontrado'], 404);
        }
        if ($validated['item_type'] === 'plan') {
            $cart = session('cart', []);
            $cartKey = 'plan_'.$validated['item_id'];
            $billingCycle = $cart[$cartKey]['billing_cycle'] ?? 'monthly';
            $price = $this->getPlanPriceForCycle($item, $billingCycle);
        } elseif ($validated['item_type'] === 'course' && $item->pricing_type === 'plans' && isset($validated['plan_index'])) {
            $planIndex = (int) $validated['plan_index'];
            if (isset($item->plans[$planIndex])) {
                $price = $item->plans[$planIndex]['price'] ?? 0;
            } else {
                $price = $item->sale_price ?? $item->price ?? 0;
            }
        } else {
            $price = $item->sale_price ?? $item->price ?? 0;
        }

        $user = auth()->user();
        $chargeAmount = $this->getCheckoutChargeAmount((float) $price);
        $orderId = 'MP-'.strtoupper(uniqid());
        $sellerId = $item->user_id ?? null;
        $fees = $this->calculateFees($chargeAmount, $validated['item_type'], $sellerId);

        try {
            $preference = $this->getMercadoPago()->createPreference([
                'item_id' => $validated['item_id'],
                'title' => $this->getItemDescription($item, $validated['item_type']),
                'amount' => $chargeAmount,
                'currency' => $checkoutCurrency,
                'email' => $user->email,
                'external_reference' => $orderId,
            ]);

            Transaction::create([
                'user_id' => $user->id,
                'seller_id' => $sellerId,
                'type' => $validated['item_type'].'_purchase',
                'item_id' => $validated['item_id'],
                'item_type' => $this->getItemClass($validated['item_type']),
                'amount' => $chargeAmount,
                'platform_fee' => $fees['platform_fee'],
                'seller_earnings' => $fees['seller_earnings'],
                'currency' => strtoupper($checkoutCurrency),
                'status' => 'pending',
                'payment_method' => 'mercadopago',
                'payment_reference' => $orderId,
                'metadata' => [
                    'item_simple_type' => $validated['item_type'],
                    'plan_index' => $validated['plan_index'] ?? null,
                    'affiliate_commission' => $fees['affiliate_commission'],
                    'sponsor_id' => $fees['sponsor_id'],
                ],
            ]);

            return response()->json([
                'success' => true,
                'init_point' => $preference['init_point'],
            ]);
        } catch (Exception $e) {
            Log::error('MercadoPago Create Error: '.$e->getMessage());

            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Handle the buyer returning from Mercado Pago (back_urls)
     */
    public function mercadoPagoReturn(Request $request)
    {
        $orderId = $request->query('external_reference');
        $paymentId = $request->query('payment_id') ?: $request->query('collection_id');
        $status = $request->query('status') ?: $request->query('collection_status');

        $transaction = Transaction::where('payment_reference', $orderId)
            ->where('payment_method', 'mercadopago')
            ->first();

        if (! $transaction) {
            return redirect()->route('home')->with('error', 'No se encontró la orden de pago.');
        }

        if ($status === 'approved' && $paymentId && $paymentId !== 'null') {
            try {
                $payment = $this->getMercadoPago()->getPayment($paymentId);
                if (($payment['status'] ?? null) === 'approved' && ($payment['external_reference'] ?? null) === $orderId) {
                    $this->completeMercadoPagoTransaction($transaction, (string) $paymentId);
                    session()->forget('cart');

                    if (! auth()->check()) {
                        return redirect()->route('login')->with('success', 'Pago completado. Inicia sesión para ver tu compra.');
                    }

                    return redirect()->route('payment.success', ['transaction' => $transaction->id])
                        ->with('success', '¡Pago completado exitosamente!');
                }
            } catch (Exception $e) {
                Log::error('MercadoPago Return Error: '.$e->getMessage());
            }
        }

        if (in_array($status, ['pending', 'in_process'], true)) {
            session()->forget('cart');

            return redirect()->route('account.purchases')
                ->with('info', 'Tu pago está pendiente de confirmación. Te avisaremos cuando se acredite.');
        }

        return redirect()->route('payment.cancel')->with('error', 'El pago no fue completado.');
    }

    /**
     * Complete a pending Mercado Pago transaction (idempotent).
     * Called from the return URL and from the webhook.
     */
    public function completeMercadoPagoTransaction(Transaction $transaction, string $paymentId): void
    {
        if ($transaction->status === 'completed') {
            return;
        }

        $metadata = $transaction->metadata ?? [];
        $metadata['mp_payment_id'] = $paymentId;

        $transaction->status = 'completed';
        $transaction->metadata = $metadata;
        $transaction->save();

        $affiliateCommission = (float) ($metadata['affiliate_commission'] ?? 0);
        $sponsorId = $metadata['sponsor_id'] ?? null;
        if ($affiliateCommission > 0 && $sponsorId) {
            Transaction::create([
                'user_id' => $sponsorId,
                'seller_id' => $transaction->seller_id,
                'type' => 'affiliate_commission',
                'item_id' => $transaction->item_id,
                'item_type' => $transaction->item_type,
                'amount' => $affiliateCommission,
                'platform_fee' => 0,
                'seller_earnings' => $affiliateCommission,
                'currency' => $transaction->currency,
                'status' => 'completed',
                'payment_method' => 'mercadopago',
                'payment_reference' => $transaction->payment_reference.'_affiliate',
                'metadata' => [
                    'original_transaction_id' => $transaction->id,
                    'buyer_id' => $transaction->user_id,
                    'original_amount' => $transaction->amount,
                ],
            ]);
            $sponsor = User::find($sponsorId);
            if ($sponsor) {
                $sponsor->increment('affiliate_balance', $affiliateCommission);
            }
        }

        $itemSimpleType = $metadata['item_simple_type'] ?? null;
        if ($itemSimpleType) {
            $this->grantAccess($itemSimpleType, $transaction->item_id, $transaction->user_id, $metadata['plan_index'] ?? null);
        }

        try {
            $transaction->user->notify(new PaymentSuccess($transaction));
            $transaction->user->notify(new NewPurchaseNotification($transaction));
        } catch (Exception $e) {
            Log::error('Error sending Mercado Pago payment email: '.$e->getMessage());
        }
    }

    /**
     * Process free order - grants access without payment
     */
    public function processFreeOrder(Request $request)
    {
        if (! auth()->check()) {
            return redirect()->route('login')->with('error', 'Debes iniciar sesión para completar tu pedido.');
        }
        if ($this->buyerCountryMissing()) {
            return redirect()->route('checkout')->with('error', 'Registra tu país en tu información de contacto para continuar con la compra.');
        }
        $cart = session('cart', []);
        if (empty($cart)) {
            return redirect()->route('checkout')->with('error', 'Tu carrito está vacío.');
        }
        $userId = auth()->id();
        $processedItems = [];
        foreach ($cart as $cartItem) {
            $item = $this->getItem($cartItem['type'], $cartItem['id']);
            if (! $item) {
                continue;
            }
            $price = 0;
            if ($cartItem['type'] === 'course' && $item->pricing_type === 'plans' && isset($cartItem['plan_index'])) {
                $planIndex = (int) $cartItem['plan_index'];
                if (isset($item->plans[$planIndex])) {
                    $price = $item->plans[$planIndex]['price'] ?? 0;
                }
            } else {
                $price = $item->sale_price ?? $item->price ?? 0;
            }
            if ($price == 0) {
                $transaction = Transaction::create([
                    'user_id' => $userId,
                    'seller_id' => $item->user_id ?? null,
                    'type' => $cartItem['type'].'_purchase',
                    'item_type' => $this->getItemClass($cartItem['type']),
                    'item_id' => $cartItem['id'],
                    'amount' => 0,
                    'platform_fee' => 0,
                    'seller_earnings' => 0,
                    'status' => 'completed',
                    'payment_method' => 'free',
                    'payment_reference' => 'FREE_'.uniqid(),
                    'currency' => $this->getCheckoutCurrency(),
                ]);
                $planIndex = $cartItem['plan_index'] ?? null;
                $this->grantAccess($cartItem['type'], $cartItem['id'], $userId, $planIndex);
                $processedItems[] = [
                    'type' => $cartItem['type'],
                    'item' => $item,
                    'transaction' => $transaction,
                ];
            }
        }
        session()->forget('cart');
        if (empty($processedItems)) {
            return redirect()->route('checkout')->with('error', 'No se pudo procesar el pedido.');
        }
        $firstTransaction = $processedItems[0]['transaction'];

        return redirect()->route('payment.success', ['transaction' => $firstTransaction->id])
            ->with('success', '¡Pedido procesado exitosamente!');
    }
}
