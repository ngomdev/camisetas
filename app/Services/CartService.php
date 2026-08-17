<?php

namespace App\Services;

use App\Models\Product;
use App\Models\Coupon;
use Illuminate\Support\Facades\Session;

class CartService
{
    protected const SESSION_KEY = 'cart';
    protected const COUPON_KEY = 'applied_coupon';

    public function get(): array
    {
        return Session::get(self::SESSION_KEY, []);
    }

    public function add(int $productId, string $size, int $quantity = 1, ?string $customName = null, ?int $customNumber = null): void
    {
        $cart = $this->get();
        $product = Product::find($productId);

        if (!$product) {
            return;
        }

        // Generate a unique key for the cart item based on product, size and custom personalization
        $key = md5(implode('-', [
            $productId,
            $size,
            strtolower($customName ?? ''),
            $customNumber ?? ''
        ]));

        // Calculate unit price including custom personalization cost (+15€) if personalizing
        $unitPrice = (float) $product->price;
        if ($customName || $customNumber) {
            $unitPrice += 15.00;
        }

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $quantity;
        } else {
            $cart[$key] = [
                'product_id' => $productId,
                'name' => $product->name,
                'slug' => $product->slug,
                'cover_image' => $product->cover_image,
                'size' => $size,
                'quantity' => $quantity,
                'price' => $unitPrice,
                'custom_name' => $customName,
                'custom_number' => $customNumber,
            ];
        }

        Session::put(self::SESSION_KEY, $cart);
    }

    public function update(string $key, int $quantity): void
    {
        $cart = $this->get();

        if (isset($cart[$key])) {
            if ($quantity <= 0) {
                $this->remove($key);
                return;
            }
            $cart[$key]['quantity'] = $quantity;
            Session::put(self::SESSION_KEY, $cart);
        }
    }

    public function remove(string $key): void
    {
        $cart = $this->get();

        if (isset($cart[$key])) {
            unset($cart[$key]);
            Session::put(self::SESSION_KEY, $cart);
        }

        if (empty($cart)) {
            $this->clearCoupon();
        }
    }

    public function clear(): void
    {
        Session::forget(self::SESSION_KEY);
        $this->clearCoupon();
    }

    public function getSubtotal(): float
    {
        $subtotal = 0.0;
        foreach ($this->get() as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }
        return $subtotal;
    }

    public function applyCoupon(string $code): bool
    {
        $coupon = Coupon::active()->where('code', strtoupper($code))->first();

        if ($coupon && $coupon->isValid()) {
            Session::put(self::COUPON_KEY, [
                'code' => $coupon->code,
                'percent' => $coupon->discount_percent,
            ]);
            return true;
        }

        return false;
    }

    public function getCoupon(): ?array
    {
        return Session::get(self::COUPON_KEY);
    }

    public function clearCoupon(): void
    {
        Session::forget(self::COUPON_KEY);
    }

    public function getDiscountAmount(): float
    {
        $coupon = $this->getCoupon();
        if (!$coupon) {
            return 0.0;
        }

        return round($this->getSubtotal() * ($coupon['percent'] / 100), 2);
    }

    public function getShippingCost(): float
    {
        $subtotal = $this->getSubtotal() - $this->getDiscountAmount();
        
        // Free shipping for orders above 60€
        if ($subtotal >= 60.00 || $subtotal <= 0) {
            return 0.00;
        }

        return 4.99;
    }

    public function getTotal(): float
    {
        $subtotal = $this->getSubtotal();
        $discount = $this->getDiscountAmount();
        $shipping = $this->getShippingCost();

        return max(0.00, ($subtotal - $discount) + $shipping);
    }

    public function getItemsCount(): int
    {
        $count = 0;
        foreach ($this->get() as $item) {
            $count += $item['quantity'];
        }
        return $count;
    }
}
