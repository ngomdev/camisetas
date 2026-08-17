<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Component;
use Livewire\Attributes\On;

class CartSidebar extends Component
{
    public string $couponCode = '';
    public string $couponError = '';
    public string $couponSuccess = '';

    #[On('cart-updated')]
    public function refreshCart()
    {
        // Re-renders the component when cart state changes
    }

    public function getItems(): array
    {
        return app(CartService::class)->get();
    }

    public function increment(string $key)
    {
        $cart = app(CartService::class);
        $items = $cart->get();
        if (isset($items[$key])) {
            $cart->update($key, $items[$key]['quantity'] + 1);
        }
        $this->dispatch('cart-updated');
    }

    public function decrement(string $key)
    {
        $cart = app(CartService::class);
        $items = $cart->get();
        if (isset($items[$key])) {
            $cart->update($key, $items[$key]['quantity'] - 1);
        }
        $this->dispatch('cart-updated');
    }

    public function remove(string $key)
    {
        app(CartService::class)->remove($key);
        $this->dispatch('cart-updated');
    }

    public function applyCoupon()
    {
        $this->couponError = '';
        $this->couponSuccess = '';

        if (empty($this->couponCode)) {
            $this->couponError = 'Ingresa un código de cupón.';
            return;
        }

        $success = app(CartService::class)->applyCoupon($this->couponCode);

        if ($success) {
            $this->couponSuccess = '¡Cupón aplicado!';
            $this->couponCode = '';
        } else {
            $this->couponError = 'Cupón no válido o vencido.';
        }
        $this->dispatch('cart-updated');
    }

    public function removeCoupon()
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
            'coupon' => $cart->getCoupon()
        ];
    }

    public function render()
    {
        return view('livewire.cart-sidebar');
    }
}
