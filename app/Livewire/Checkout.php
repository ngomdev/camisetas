<?php

namespace App\Livewire;

use App\Models\Order;
use App\Models\OrderItem;
use App\Services\CartService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Livewire\Component;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Coupon as StripeCoupon;
use Stripe\Stripe;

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

        if (empty($cartItems)) {
            return redirect()->route('catalog');
        }

        // Verify live stock before initiating checkout
        $stockErrors = $cart->validateStock();
        if (! empty($stockErrors)) {
            $this->addError('stripe', implode(' ', $stockErrors));

            return null;
        }

        // 1. Create pending Order + OrderItems atomically
        $order = DB::transaction(function () use ($cart, $cartItems) {
            $order = Order::create([
                'user_id' => auth()->id(),
                'order_number' => 'PED-' . strtoupper(Str::random(10)),
                'status' => 'pending',
                'total_amount' => $cart->getTotal(),
                'shipping_name' => $this->shipping_name,
                'shipping_address' => $this->shipping_address,
                'shipping_city' => $this->shipping_city,
                'shipping_postal_code' => $this->shipping_postal_code,
                'shipping_country' => 'España',
                'shipping_phone' => $this->shipping_phone,
                'shipping_cost' => $cart->getShippingCost(),
                'coupon_code' => $cart->getCoupon() ? $cart->getCoupon()['code'] : null,
            ]);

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

            return $order;
        });

        // 2. Create Stripe Checkout Session (keep cart intact until payment succeeds)
        try {
            Stripe::setApiKey(config('services.stripe.secret'));

            $lineItems = [];
            foreach ($cartItems as $item) {
                $description = 'Talla: ' . $item['size'];
                if ($item['custom_name'] || $item['custom_number']) {
                    $description .= ' | Flocado: ' . ($item['custom_name'] ?: '-') . ' (' . ($item['custom_number'] ?: '-') . ')';
                }

                $lineItems[] = [
                    'price_data' => [
                        'currency' => 'eur',
                        'product_data' => [
                            'name' => $item['name'],
                            'description' => $description,
                        ],
                        'unit_amount' => (int) round($item['price'] * 100),
                    ],
                    'quantity' => $item['quantity'],
                ];
            }

            $shippingCost = $cart->getShippingCost();

            $sessionParams = [
                'payment_method_types' => ['card'],
                'line_items' => $lineItems,
                'shipping_options' => [
                    [
                        'shipping_rate_data' => [
                            'type' => 'fixed_amount',
                            'fixed_amount' => [
                                'amount' => (int) round($shippingCost * 100),
                                'currency' => 'eur',
                            ],
                            'display_name' => $shippingCost <= 0
                                ? 'Envío Express Gratis (24/48h)'
                                : 'Envío Express España Peninsular (24/48h)',
                        ],
                    ],
                ],
                'mode' => 'payment',
                'success_url' => route('stripe.success') . '?session_id={CHECKOUT_SESSION_ID}',
                'cancel_url' => route('stripe.cancel') . '?order_number=' . $order->order_number,
                'metadata' => [
                    'order_id' => $order->id,
                    'order_number' => $order->order_number,
                ],
            ];

            // Coupon discounts products only (shipping is passed via shipping_options)
            if ($coupon = $cart->getCoupon()) {
                $stripeCoupon = StripeCoupon::create([
                    'percent_off' => $coupon['percent'],
                    'duration' => 'once',
                    'name' => 'Cupón ' . $coupon['code'],
                ]);
                $sessionParams['discounts'] = [
                    ['coupon' => $stripeCoupon->id],
                ];
            }

            $session = StripeSession::create($sessionParams);
            $order->update(['stripe_session_id' => $session->id]);

            return redirect($session->url);

        } catch (\Exception $e) {
            $order->update(['status' => 'cancelled']);
            $this->addError('stripe', 'No pudimos conectar con Stripe en este momento. Verifica la configuración o inténtalo de nuevo.');

            return null;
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
        ])->layout('layouts.store', [
            'title' => 'Finalizar Compra Segura - Camisetas de Fútbol',
        ]);
    }
}
