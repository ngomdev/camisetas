<div class="max-w-3xl mx-auto px-4 sm:px-6 text-center space-y-8">

    <div class="w-20 h-20 bg-emerald-50 border border-emerald-200 rounded-full flex items-center justify-center mx-auto text-emerald-600">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
    </div>

    <div class="space-y-2.5">
        <span class="text-[11px] font-bold tracking-[0.24em] text-brand-gold uppercase">Pedido Confirmado</span>
        <h1 class="font-serif text-4xl sm:text-5xl font-bold text-brand-black">¡Gracias por tu compra!</h1>
        <p class="text-sm text-brand-black/60 max-w-md mx-auto leading-relaxed">
            Hemos recibido tu pago correctamente. Nuestro equipo en Madrid ya está preparando tu equipación para el envío Express 24/48h.
        </p>
    </div>

    <div class="bg-white p-6 sm:p-9 rounded-3xl border border-brand-black/[0.06] shadow-[0_6px_28px_rgba(9,9,11,0.04)] text-left space-y-6">
        <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-brand-black/[0.07] pb-5 gap-4">
            <div>
                <span class="text-[10px] font-bold text-brand-black/45 uppercase tracking-[0.18em]">Número de Pedido</span>
                <p class="text-lg font-mono font-bold text-brand-black mt-0.5">{{ $order->order_number }}</p>
            </div>
            <div class="sm:text-right">
                <span class="text-[10px] font-bold text-brand-black/45 uppercase tracking-[0.18em]">Fecha</span>
                <p class="text-sm font-medium text-brand-black/75 mt-0.5">{{ $order->created_at->format('d/m/Y · H:i') }}</p>
            </div>
        </div>

        <div class="space-y-4">
            <h3 class="text-[10px] font-bold text-brand-black/50 uppercase tracking-[0.18em]">Artículos Adquiridos</h3>
            <div class="divide-y divide-brand-black/[0.06]">
                @foreach($order->items as $item)
                    <div class="flex gap-4 py-3.5 first:pt-0">
                        <div class="w-14 h-16 studio-frame rounded-xl overflow-hidden flex-none">
                            <img src="{{ $item->product->cover_image }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                        </div>

                        <div class="flex-1 min-w-0">
                            <h4 class="text-sm font-semibold text-brand-black truncate">{{ $item->product->name }}</h4>
                            <p class="text-xs text-brand-black/55 mt-0.5">
                                Talla <strong>{{ $item->size }}</strong> · Cantidad: {{ $item->quantity }}
                            </p>
                            @if($item->custom_name || $item->custom_number)
                                <span class="inline-block text-[10px] bg-brand-gold/12 text-brand-gold border border-brand-gold/25 px-2 py-0.5 rounded mt-1 font-semibold">
                                    Flocado: {{ $item->custom_name ?? '-' }} #{{ $item->custom_number ?? '-' }}
                                </span>
                            @endif
                        </div>

                        <div class="font-serif text-base font-bold text-brand-black tabular-nums flex-none">
                            €{{ number_format($item->price * $item->quantity, 2, ',', '.') }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-brand-black/[0.07] pt-6">
            <div class="text-xs text-brand-black/75 space-y-1">
                <h4 class="font-bold text-brand-black uppercase tracking-[0.18em] text-[10px] mb-2">Enviar a</h4>
                <p class="font-bold text-sm text-brand-black">{{ $order->shipping_name }}</p>
                <p>{{ $order->shipping_address }}</p>
                <p>{{ $order->shipping_postal_code }} · {{ $order->shipping_city }}</p>
                <p>{{ $order->shipping_country ?: 'España' }}</p>
                @if($order->shipping_phone) <p>Tel: {{ $order->shipping_phone }}</p> @endif
            </div>

            <div class="bg-brand-ivory p-5 rounded-2xl flex flex-col justify-center space-y-2 text-xs text-brand-black/75 tabular-nums">
                <div class="flex justify-between">
                    <span>Envío Express</span>
                    @if($order->shipping_cost <= 0)
                        <span class="text-emerald-700 font-bold">GRATIS</span>
                    @else
                        <span>€{{ number_format((float) $order->shipping_cost, 2, ',', '.') }}</span>
                    @endif
                </div>
                <div class="flex justify-between items-baseline border-t border-brand-black/[0.08] pt-3 mt-1">
                    <span class="font-bold uppercase tracking-wider text-[11px]">Total Pagado</span>
                    <span class="font-serif text-2xl font-bold text-brand-black">€{{ number_format((float) $order->total_amount, 2, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="flex flex-wrap gap-3 justify-center">
        @auth
            @if($order->user_id === auth()->id() || auth()->user()->isAdmin())
                <a href="{{ route('invoice.pdf', ['order_number' => $order->order_number]) }}" target="_blank"
                   class="inline-flex items-center gap-2 px-7 py-3.5 bg-brand-gold hover:bg-brand-gold-light text-brand-black font-bold text-xs uppercase tracking-[0.16em] rounded-full transition-premium">
                    Descargar Factura PDF
                </a>
            @endif
        @endauth
        <a href="{{ route('catalog') }}"
           class="px-7 py-3.5 bg-brand-black hover:bg-brand-charcoal text-white font-bold text-xs uppercase tracking-[0.16em] rounded-full transition-premium">
            Seguir Explorando
        </a>
        <a href="{{ route('home') }}"
           class="px-7 py-3.5 bg-white hover:bg-brand-stone border border-brand-black/12 text-brand-black font-bold text-xs uppercase tracking-[0.16em] rounded-full transition-premium">
            Ir al Inicio
        </a>
    </div>
</div>
