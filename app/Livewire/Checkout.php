<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use Livewire\Component;
use Illuminate\Support\Str;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Coupon as StripeCoupon;

class Checkout extends Component
{
    public string $shipping_name = '';
    public string $shipping_address = '';
    public string $shipping_city = '';
    public string $shipping_postal_code = '';
    public string $shipping_phone = '';

    public function mount()
    {
        $cart = app(CartService::class);
        if ($cart->getItemsCount() === 0) {
            return redirect()->route('catalog');
        }

        if (auth()->check()) {
            $this->shipping_name = auth()->user()->name;
        }
    }

    public function pay()
    {
        $this->validate([
            'shipping_name' => 'required|string|max:100',
            'shipping_address' => 'required|string|max:200',
            'shipping_city' => 'required|string|max:100',
            'shipping_postal_code' => 'required|string|max:10',
            'shipping_phone' => 'nullable|string|max:20',
        ], [
            'shipping_name.required' => 'El nombre del destinatario es obligatorio.',
            'shipping_address.required' => 'La dirección de envío es obligatoria.',
            'shipping_city.required' => 'La ciudad es obligatoria.',
            'shipping_postal_code.required' => 'El código postal es obligatorio.',
        ]);

        $cart = app(CartService::class);
        $cartItems = $cart->get();

        // 1. Crear el Pedido en estado Pendiente
        $order = Order::create([
            'user_id' => auth()->id(),
            'order_number' => 'PED-' . strtoupper(Str::random(10)),
            'status' => 'pending',
            'total_amount' => $cart->getTotal(),
            'shipping_name' => $this->shipping_name,
            'shipping_address' => $this->shipping_address,
            'shipping_city' => $this->shipping_city,
            'shipping_postal_code' => $this->shipping_postal_code,
            'shipping_phone' => $this->shipping_phone,
            'shipping_cost' => $cart->getShippingCost(),
            'coupon_code' => $cart->getCoupon() ? $cart->getCoupon()['code'] : null,
        ]);

        // 2. Crear los ítems del pedido
        foreach ($cartItems as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['product_id'],
                'size' => $item['size'],
                'quantity' => $item['quantity'],
                'price' => $item['price'],
                'custom_name' => $item['custom_name'],
                'custom_number' => $item['custom_number'],
            ]);
        }

        // 3. Crear Sesión de Stripe Checkout
        try {
            Stripe::setApiKey(config('services.stripe.secret'));

            $lineItems = [];
            foreach ($cartItems as $item) {
                $description = 'Talla: ' . $item['size'];
                if ($item['custom_name'] || $item['custom_number']) {
                    $description .= ' | Personalización: ' . ($item['custom_name'] ?: '-') . ' (' . ($item['custom_number'] ?: '-') . ')';
                }

                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => $item['name'],
                            'description' => $description,
                        ],
                        'unit_amount' => (int) ($item['price'] * 100), // En céntimos
                    ],
                    'quantity' => $item['quantity'],
                ];
            }

            // Añadir gastos de envío
            $shippingCost = $cart->getShippingCost();
            if ($shippingCost > 0) {
                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => 'Gastos de Envío Express (España Peninsular)',
                        ],
                        'unit_amount' => (int) ($shippingCost * 100),
                    ],
                    'quantity' => 1,
                ];
            }

            $sessionParams = [
                'payment_method_types' => ['card'],
                'line_items' => $lineItems,
                'mode' => 'payment',
                'success_url' => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('stripe.cancel') . '?order_number=' . $order->order_number,
                'metadata' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                ],
            ];

            // Aplicar descuento por cupón si existe en la sesión
            if ($coupon = $cart->getCoupon()) {
                try {
                    $stripeCoupon = StripeCoupon::create([
                        'percent_off' => $coupon['percent'],
                        'duration' => 'once',
                    ]);
                    $sessionParams['discounts'] = [
                        ['coupon' => $stripeCoupon->id]
                    ];
                } catch (\Exception $e) {
                    // Si el cupón de Stripe falla, continuamos sin él (el precio unitario ya incluye el descuento)
                }
            }

            $session = StripeSession::create($sessionParams);

            // Actualizar Stripe Session ID del pedido
            $order->update(['stripe_session_id' => $session->id]);

            // Vaciar el carrito en local ya que se procede al pago en Stripe
            $cart->clear();
            $this->dispatch('cart-updated');

            return redirect($session->url);

        } catch (\Exception $e) {
            $this->addError('stripe', 'Error al comunicar con la pasarela de Stripe: ' . $e->getMessage());
        }
    }

    public function render()
    {
        $cart = app(CartService::class);
        return view('livewire.checkout', [
            'cartItems' => $cart->get(),
            'subtotal' => $cart->getSubtotal(),
            'discount' => $cart->getDiscountAmount(),
            'shipping' => $cart->getShippingCost(),
            'total' => $cart->getTotal(),
            'coupon' => $cart->getCoupon(),
        ])->layout('layouts.store');
    }
}
