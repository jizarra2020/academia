<?php

namespace App\Livewire\Cart;

use App\Models\Course;
use App\Models\Plan;
use App\Models\Prompt;
use App\Models\Resource;
use App\Models\Service;
use App\Models\ServicePackage;
use Livewire\Attributes\On;
use Livewire\Component;

class CartTray extends Component
{
    public $items = [];

    public $total = 0;

    public $isOpen = false;

    public function mount()
    {
        $this->loadCart();
    }

    #[On('cart-updated')]
    public function loadCart()
    {
        $cart = session('cart', []);
        $this->items = [];
        $this->total = 0;
        foreach ($cart as $key => $cartItem) {
            $item = $this->getItem($cartItem['type'], $cartItem['id']);
            if ($item) {
                $priceInfo = $this->getItemPriceInfo($item, $cartItem);
                $this->items[] = [
                    'key' => $key,
                    'type' => $cartItem['type'],
                    'id' => $cartItem['id'],
                    'item' => $item,
                    'price' => $priceInfo['price'],
                    'original_price' => $priceInfo['original_price'],
                    'has_discount' => $priceInfo['has_discount'],
                    'title' => $this->getItemTitle($item, $cartItem),
                    'image' => $this->getItemImage($item, $cartItem),
                    'subtitle' => $this->getItemSubtitle($cartItem),
                ];
                $this->total += $priceInfo['price'];
            }
        }
    }

    public function removeItem($key)
    {
        $cart = session('cart', []);
        if (isset($cart[$key])) {
            unset($cart[$key]);
            session(['cart' => $cart]);
        }
        $this->loadCart();
        $this->dispatch('cart-updated', count: count($cart));
    }

    public function toggleCart()
    {
        $this->isOpen = ! $this->isOpen;
    }

    protected function getItem($type, $id)
    {
        return match ($type) {
            'course' => Course::where('status', 'published')->find($id),
            'service' => Service::find($id),
            'service_package' => ServicePackage::with('service')->find($id),
            'resource' => Resource::find($id),
            'prompt' => Prompt::find($id),
            'plan' => Plan::find($id),
            default => null,
        };
    }

    protected function getItemPriceInfo($item, $cartItem): array
    {
        $price = 0;
        $originalPrice = null;
        $hasDiscount = false;
        if ($cartItem['type'] === 'course' && $item->pricing_type === 'plans' && isset($cartItem['plan_index'])) {
            $planIndex = (int) $cartItem['plan_index'];
            if (isset($item->plans[$planIndex])) {
                $price = $item->plans[$planIndex]['price'] ?? 0;
            }
        } elseif ($cartItem['type'] === 'plan') {
            $regularPrice = $item->price ?? 0;
            $discountPrice = $item->discount_price ?? null;
            if ($discountPrice !== null && $discountPrice > 0 && $discountPrice < $regularPrice) {
                $price = $discountPrice;
                $originalPrice = $regularPrice;
                $hasDiscount = true;
            } else {
                $price = $regularPrice;
            }
        } else {
            if (isset($item->sale_price) && $item->sale_price > 0 && $item->sale_price < ($item->price ?? 0)) {
                $price = $item->sale_price;
                $originalPrice = $item->price;
                $hasDiscount = true;
            } else {
                $price = $item->price ?? 0;
            }
        }

        return [
            'price' => $price,
            'original_price' => $originalPrice,
            'has_discount' => $hasDiscount,
        ];
    }

    protected function getItemPrice($item, $cartItem)
    {
        return $this->getItemPriceInfo($item, $cartItem)['price'];
    }

    protected function getItemTitle($item, $cartItem)
    {
        if ($cartItem['type'] === 'service_package' && isset($item->service)) {
            return $item->service->title;
        }

        return $item->title ?? $item->name ?? 'Sin título';
    }

    protected function getItemImage($item, $cartItem)
    {
        $defaultImage = asset('assets/images/products/default.png');
        $image = match ($cartItem['type']) {
            'course' => $item->thumbnail_url ?? null,
            'service' => $item->image_url ?? null,
            'service_package' => $item->service->image_url ?? null,
            'resource' => $item->image_url ?? null,
            'prompt' => $item->image_path ? asset('storage/'.$item->image_path) : ($item->image_url ?? null),
            'plan' => null,
            default => $item->thumbnail_url ?? $item->image_path ?? $item->image_url ?? null,
        };

        return $image ?: $defaultImage;
    }

    protected function getItemSubtitle($cartItem)
    {
        return match ($cartItem['type']) {
            'course' => 'Curso',
            'service' => 'Servicio',
            'service_package' => 'Paquete de Servicio',
            'resource' => 'Recurso',
            'prompt' => 'Prompt',
            'plan' => 'Suscripción',
            default => 'Producto',
        };
    }

    public function render()
    {
        return view('livewire.cart.cart-tray');
    }
}
