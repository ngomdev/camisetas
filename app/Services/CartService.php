<?php

namespace App\Services;

use App\Models\Coupon;
use App\Models\Product;
use Illuminate\Support\Facades\Session;

class CartService
{
    public const FREE_SHIPPING_THRESHOLD = 60.00;

    public const STANDARD_SHIPPING_COST = 4.99;

    public const PERSONALIZATION_PRICE = 15.00;

    protected const SESSION_KEY = 'cart';

    protected const COUPON_KEY = 'applied_coupon';

    public function get(): array
    {
        return Session::get(self::SESSION_KEY, []);
    }

    /**
     * Add an item to the cart with stock verification.
     *
     * @return array{ok: bool, message: string, key?: string}
     */
    public function add(
        int $productId,
        string $size,
        int $quantity = 1,
        ?string $customName = null,
        ?int $customNumber = null
    ): array {
        $quantity = max(1, $quantity);
        $cart = $this->get();
        $product = Product::published()->with('sizes')->find($productId);

        if (! $product) {
            return ['ok' => false, 'message' => 'Producto no disponible actualmente.'];
        }

        $sizeRecord = $product->sizes->firstWhere('size', $size);
        if (! $sizeRecord || $sizeRecord->stock < 1) {
            return ['ok' => false, 'message' => "La talla {$size} está agotada temporalmente."];
        }

        $normalizedName = ($customName !== null && trim($customName) !== '')
            ? mb_strtoupper(trim($customName))
            : null;

        $normalizedNumber = ($customNumber !== null && $customNumber >= 1 && $customNumber <= 99)
            ? $customNumber
            : null;

        $key = md5(implode('-', [
            $productId,
            $size,
            mb_strtolower($normalizedName ?? ''),
            $normalizedNumber ?? '',
        ]));

        // Sum existing quantity across cart entries for the same product + size
        $existingSizeQty = $this->getQuantityForProductSize($productId, $size);
        if (($existingSizeQty + $quantity) > $sizeRecord->stock) {
            return [
                'ok' => false,
                'message' => "Solo quedan {$sizeRecord->stock} unidades en talla {$size}.",
            ];
        }

        $unitPrice = (float) $product->price;
        if ($normalizedName !== null || $normalizedNumber !== null) {
            $unitPrice += self::PERSONALIZATION_PRICE;
        }

        if (isset($cart[$key])) {
            $cart[$key]['quantity'] += $quantity;
        } else {
            $cart[$key] = [
                'product_id' => $productId,
                'name' => $product->name,
                'team' => $product->team,
                'brand' => $product->brand,
                'slug' => $product->slug,
                'cover_image' => $product->cover_image,
                'size' => $size,
                'quantity' => $quantity,
                'price' => $unitPrice,
                'base_price' => (float) $product->price,
                'custom_name' => $normalizedName,
                'custom_number' => $normalizedNumber,
            ];
        }

        Session::put(self::SESSION_KEY, $cart);

        return [
            'ok' => true,
            'message' => "{$product->team} (Talla {$size}) añadida al carrito.",
            'key' => $key,
        ];
    }

    /**
     * Update an existing cart item quantity with stock verification.
     *
     * @return array{ok: bool, message: string}
     */
    public function update(string $key, int $quantity): array
    {
        $cart = $this->get();

        if (! isset($cart[$key])) {
            return ['ok' => false, 'message' => 'Artículo no encontrado en el carrito.'];
        }

        if ($quantity <= 0) {
            $this->remove($key);

            return ['ok' => true, 'message' => 'Artículo eliminado del carrito.'];
        }

        $item = $cart[$key];
        $product = Product::with('sizes')->find($item['product_id']);
        $sizeRecord = $product?->sizes->firstWhere('size', $item['size']);

        if (! $sizeRecord || $sizeRecord->stock < 1) {
            return ['ok' => false, 'message' => "Talla {$item['size']} agotada."];
        }

        $otherEntriesQty = $this->getQuantityForProductSize($item['product_id'], $item['size'], $key);
        if (($otherEntriesQty + $quantity) > $sizeRecord->stock) {
            return [
                'ok' => false,
                'message' => "Stock máximo alcanzado ({$sizeRecord->stock} uds en talla {$item['size']}).",
            ];
        }

        $cart[$key]['quantity'] = $quantity;
        Session::put(self::SESSION_KEY, $cart);

        return ['ok' => true, 'message' => 'Cantidad actualizada.'];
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

    /**
     * Validate current stock for all items in the cart before checkout.
     *
     * @return array<int, string>
     */
    public function validateStock(): array
    {
        $errors = [];
        $grouped = [];

        foreach ($this->get() as $item) {
            $groupKey = $item['product_id'] . ':' . $item['size'];
            if (! isset($grouped[$groupKey])) {
                $grouped[$groupKey] = [
                    'product_id' => $item['product_id'],
                    'name' => $item['name'],
                    'size' => $item['size'],
                    'quantity' => 0,
                ];
            }
            $grouped[$groupKey]['quantity'] += $item['quantity'];
        }

        foreach ($grouped as $entry) {
            $product = Product::published()->with('sizes')->find($entry['product_id']);
            $sizeRecord = $product?->sizes->firstWhere('size', $entry['size']);

            if (! $product || ! $sizeRecord || $sizeRecord->stock < $entry['quantity']) {
                $available = $sizeRecord?->stock ?? 0;
                $errors[] = "{$entry['name']} (Talla {$entry['size']}): solo hay {$available} unidad(es) disponible(s).";
            }
        }

        return $errors;
    }

    public function getSubtotal(): float
    {
        $subtotal = 0.0;
        foreach ($this->get() as $item) {
            $subtotal += $item['price'] * $item['quantity'];
        }

        return round($subtotal, 2);
    }

    public function applyCoupon(string $code): bool
    {
        $coupon = Coupon::active()->where('code', mb_strtoupper(trim($code)))->first();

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
        if (! $coupon) {
            return 0.0;
        }

        return round($this->getSubtotal() * ($coupon['percent'] / 100), 2);
    }

    public function getDiscountedSubtotal(): float
    {
        return max(0.00, round($this->getSubtotal() - $this->getDiscountAmount(), 2));
    }

    public function getRemainingForFreeShipping(): float
    {
        $net = $this->getDiscountedSubtotal();
        if ($net <= 0 || $net >= self::FREE_SHIPPING_THRESHOLD) {
            return 0.00;
        }

        return round(self::FREE_SHIPPING_THRESHOLD - $net, 2);
    }

    public function getFreeShippingProgress(): int
    {
        $net = $this->getDiscountedSubtotal();
        if ($net <= 0) {
            return 0;
        }

        return (int) min(100, round(($net / self::FREE_SHIPPING_THRESHOLD) * 100));
    }

    public function getShippingCost(): float
    {
        $subtotal = $this->getDiscountedSubtotal();

        if ($subtotal >= self::FREE_SHIPPING_THRESHOLD || $subtotal <= 0) {
            return 0.00;
        }

        return self::STANDARD_SHIPPING_COST;
    }

    public function getTotal(): float
    {
        $subtotal = $this->getSubtotal();
        $discount = $this->getDiscountAmount();
        $shipping = $this->getShippingCost();

        return max(0.00, round(($subtotal - $discount) + $shipping, 2));
    }

    public function getItemsCount(): int
    {
        $count = 0;
        foreach ($this->get() as $item) {
            $count += $item['quantity'];
        }

        return $count;
    }

    protected function getQuantityForProductSize(int $productId, string $size, ?string $excludeKey = null): int
    {
        $qty = 0;
        foreach ($this->get() as $key => $item) {
            if ($excludeKey !== null && $key === $excludeKey) {
                continue;
            }
            if ((int) $item['product_id'] === $productId && $item['size'] === $size) {
                $qty += (int) $item['quantity'];
            }
        }

        return $qty;
    }
}
