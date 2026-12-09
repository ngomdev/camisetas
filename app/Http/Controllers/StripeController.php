<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Stripe\Checkout\Session as StripeSession;
use Stripe\Stripe;

class StripeController extends Controller
{
    /**
     * Maneja el retorno exitoso de Stripe Checkout (redirección del cliente).
     */
    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (! $sessionId) {
            return redirect()->route('catalog');
        }

        try {
            Stripe::setApiKey(config('services.stripe.secret'));
            $session = StripeSession::retrieve($sessionId);

            $orderNumber = $session->metadata->order_number ?? null;

            if (! $orderNumber) {
                return redirect()->route('catalog');
            }

            $order = Order::where('order_number', $orderNumber)->firstOrFail();

            if ($session->payment_status === 'paid') {
                $this->processOrderPayment($order);
                app(CartService::class)->clear();
            }

            return redirect()->route('order.success', ['order_number' => $order->order_number]);

        } catch (\Exception $e) {
            Log::error('Stripe Success Redirect Error: ' . $e->getMessage());

            return redirect()->route('catalog')->with('error', 'Hubo un error al validar tu pago.');
        }
    }

    /**
     * Maneja la cancelación o error en el Checkout de Stripe.
     */
    public function cancel(Request $request)
    {
        $orderNumber = $request->query('order_number');

        if ($orderNumber) {
            $order = Order::where('order_number', $orderNumber)->first();
            if ($order && $order->status === 'pending') {
                $order->update(['status' => 'cancelled']);
            }
        }

        return redirect()->route('order.error', ['order_number' => $orderNumber]);
    }

    /**
     * Escucha las notificaciones Webhook de Stripe.
     */
    public function webhook(Request $request)
    {
        Stripe::setApiKey(config('services.stripe.secret'));

        $payload = $request->getContent();
        $sigHeader = $request->header('STRIPE_SIGNATURE');
        $webhookSecret = config('services.stripe.webhook_secret');

        try {
            $event = \Stripe\Webhook::constructEvent(
                $payload,
                $sigHeader,
                $webhookSecret
            );
        } catch (\UnexpectedValueException $e) {
            return response()->json(['error' => 'Payload no válido'], 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            return response()->json(['error' => 'Firma no válida'], 400);
        }

        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            $orderNumber = $session->metadata->order_number ?? null;

            if ($orderNumber) {
                $order = Order::where('order_number', $orderNumber)->first();
                if ($order) {
                    $this->processOrderPayment($order);
                }
            }
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Idempotent payment finalization with row-level lock to prevent double stock decrement.
     */
    protected function processOrderPayment(Order $order): void
    {
        DB::transaction(function () use ($order) {
            $lockedOrder = Order::with('items.product.sizes')
                ->whereKey($order->id)
                ->lockForUpdate()
                ->first();

            if (! $lockedOrder || $lockedOrder->status !== 'pending') {
                return;
            }

            $lockedOrder->update(['status' => 'paid']);

            foreach ($lockedOrder->items as $item) {
                $productSize = $item->product?->sizes()
                    ->where('size', $item->size)
                    ->lockForUpdate()
                    ->first();

                if ($productSize) {
                    $newStock = max(0, $productSize->stock - $item->quantity);
                    $productSize->update(['stock' => $newStock]);
                }
            }

            Log::info("Pedido {$lockedOrder->order_number} pagado y procesado con éxito.");
        });
    }

    /**
     * Genera y descarga la factura oficial en PDF.
     */
    public function downloadInvoice(string $order_number)
    {
        $order = Order::with('items.product')->where('order_number', $order_number)->firstOrFail();

        if (! auth()->check()) {
            abort(403);
        }

        $user = auth()->user();
        if ($order->user_id !== $user->id && ! $user->isAdmin()) {
            abort(403);
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', compact('order'));

        return $pdf->download('factura-' . $order->order_number . '.pdf');
    }
}
