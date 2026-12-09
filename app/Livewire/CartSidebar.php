<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Attributes\On;
use Livewire\Component;

class CartSidebar extends Component
{
    public string $couponCode = '';

    public string $couponError = '';

    public string $couponSuccess = '';

    public string $stockWarning = '';

    #[On('cart-updated')]
    public function refreshCart(): void
    {
        // Re-renders the component when cart state changes
    }

    #[On('quick-add-to-cart')]
    public function quickAdd(int $productId, string $size): void
    {
        $this->stockWarning = '';
        $result = app(CartService::class)->add($productId, $size, 1);

        $this->dispatch('cart-updated');

        if ($result['ok']) {
            $this->dispatch('open-cart-drawer');
            $this->dispatch('notify', message: $result['message'], type: 'success');
        } else {
            $this->stockWarning = $result['message'];
            $this->dispatch('notify', message: $result['message'], type: 'error');
        }
    }

    public function getItems(): array
    {
        return app(CartService::class)->get();
    }

    public function increment(string $key): void
    {
        $this->stockWarning = '';
        $cart = app(CartService::class);
        $items = $cart->get();

        if (isset($items[$key])) {
            $result = $cart->update($key, $items[$key]['quantity'] + 1);
            if (! $result['ok']) {
                $this->stockWarning = $result['message'];
            }
        }

        $this->dispatch('cart-updated');
    }

    public function decrement(string $key): void
    {
        $this->stockWarning = '';
        $cart = app(CartService::class);
        $items = $cart->get();

        if (isset($items[$key])) {
            $cart->update($key, $items[$key]['quantity'] - 1);
        }

        $this->dispatch('cart-updated');
    }

    public function remove(string $key): void
    {
        $this->stockWarning = '';
        app(CartService::class)->remove($key);
        $this->dispatch('cart-updated');
    }

    public function applyCoupon(): void
    {
        $this->couponError = '';
        $this->couponSuccess = '';

        if (trim($this->couponCode) === '') {
            $this->couponError = 'Ingresa un código de cupón.';

            return;
        }

        $success = app(CartService::class)->applyCoupon($this->couponCode);

        if ($success) {
            $this->couponSuccess = '¡Cupón aplicado con éxito!';
            $this->couponCode = '';
        } else {
            $this->couponError = 'Cupón no válido o vencido.';
        }

        $this->dispatch('cart-updated');
    }

    public function removeCoupon(): void
    {
        app(CartService::class)->clearCoupon();
        $this->couponSuccess = '';
        $this->couponError = '';
        $this->dispatch('cart-updated');
    }

    public function getTotals(): array
    {
        $cart = app(CartService::class);

        return [
            'subtotal' => $cart->getSubtotal(),
            'discount' => $cart->getDiscountAmount(),
            'shipping' => $cart->getShippingCost(),
            'total' => $cart->getTotal(),
            'coupon' => $cart->getCoupon(),
            'items_count' => $cart->getItemsCount(),
            'free_shipping_threshold' => CartService::FREE_SHIPPING_THRESHOLD,
            'remaining_for_free_shipping' => $cart->getRemainingForFreeShipping(),
            'free_shipping_progress' => $cart->getFreeShippingProgress(),
        ];
    }

    public function render()
    {
        return view('livewire.cart-sidebar');
    }
}
