<?php

namespace App\Http\Controllers;

use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Stripe\Stripe;
use Stripe\Checkout\Session as StripeSession;

class StripeController extends Controller
{
    /**
     * Maneja el retorno exitoso de Stripe Checkout (redirección del cliente).
     */
    public function success(Request $request)
    {
        $sessionId = $request->query('session_id');

        if (!$sessionId) {
            return redirect()->route('catalog');
        }

        try {
            Stripe::setApiKey(config('services.stripe.secret'));
            $session = StripeSession::retrieve($sessionId);

            $orderNumber = $session->metadata->order_number ?? null;

            if (!$orderNumber) {
                return redirect()->route('catalog');
            }

            $order = Order::where('order_number', $orderNumber)->firstOrFail();

            // Procesar el pago si aún está pendiente
            if ($order->status === 'pending') {
                $this->processOrderPayment($order);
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
                $payload, $sigHeader, $webhookSecret
            );
        } catch (\UnexpectedValueException $e) {
            // Payload no válido
            return response()->json(['error' => 'Payload no válido'], 400);
        } catch (\Stripe\Exception\SignatureVerificationException $e) {
            // Firma no válida
            return response()->json(['error' => 'Firma no válida'], 400);
        }

        // Manejar el evento
        if ($event->type === 'checkout.session.completed') {
            $session = $event->data->object;
            $orderNumber = $session->metadata->order_number ?? null;

            if ($orderNumber) {
                $order = Order::where('order_number', $orderNumber)->first();
                if ($order && $order->status === 'pending') {
                    $this->processOrderPayment($order);
                }
            }
        }

        return response()->json(['status' => 'success']);
    }

    /**
     * Método compartido para actualizar estado del pedido y reducir stock por talla.
     */
    protected function processOrderPayment(Order $order)
    {
        $order->update(['status' => 'paid']);

        // Decrementar el stock de cada producto por la talla comprada
        foreach ($order->items as $item) {
            $productSize = $item->product->sizes()->where('size', $item->size)->first();
            if ($productSize) {
                $productSize->decrement('stock', $item->quantity);
            }
        }

        Log::info("Pedido {$order->order_number} pagado y procesado con éxito.");

        // Aquí se puede lanzar un Job o Evento para enviar correos electrónicos de confirmación
        // event(new \App\Events\OrderPaid($order));
    }

    /**
     * Genera y descarga la factura oficial en PDF.
     */
    public function downloadInvoice(string $order_number)
    {
        $order = Order::where('order_number', $order_number)->firstOrFail();

        // Seguridad de acceso: Solo el cliente propietario o un administrador pueden verla
        if (!auth()->check()) {
            abort(403);
        }

        $user = auth()->user();
        if ($order->user_id !== $user->id && !$user->isAdmin()) {
            abort(403);
        }

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadView('pdf.invoice', compact('order'));

        return $pdf->download('factura-' . $order->order_number . '.pdf');
    }
}
