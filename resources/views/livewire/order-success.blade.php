<div class="max-w-3xl mx-auto px-4 py-16 text-center space-y-8">
    
    <!-- Success Badge icon -->
    <div class="w-20 h-20 bg-brand-success/10 border border-brand-success/20 rounded-full flex items-center justify-center mx-auto text-brand-success">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"/>
        </svg>
    </div>

    <!-- Title & Thank you -->
    <div class="space-y-2">
        <span class="text-xs font-semibold tracking-wider text-brand-gold uppercase">Pago Completado</span>
        <h1 class="font-serif text-4xl font-bold text-brand-black">¡Muchas gracias por tu compra!</h1>
        <p class="text-sm text-brand-black/60 font-light max-w-md mx-auto leading-relaxed">
            Tu pago se ha procesado correctamente. Hemos recibido tu pedido y nuestro equipo en España ya está preparando tu paquete.
        </p>
    </div>

    <!-- Order Details summary -->
    <div class="bg-white p-6 sm:p-8 rounded-3xl border border-brand-black/5 shadow-xs text-left space-y-6">
        
        <div class="flex flex-col sm:flex-row sm:items-center justify-between border-b border-brand-black/5 pb-4 gap-2">
            <div>
                <span class="text-[10px] font-bold text-brand-black/40 uppercase tracking-wider">Número de Pedido</span>
                <p class="text-base font-bold text-brand-black">{{ $order->order_number }}</p>
            </div>
            <div>
                <span class="text-[10px] font-bold text-brand-black/40 uppercase tracking-wider">Fecha del Pedido</span>
                <p class="text-sm text-brand-black/70">{{ $order->created_at->format('d/m/Y H:i') }}</p>
            </div>
        </div>

        <!-- Items -->
        <div class="space-y-4">
            <h3 class="text-xs font-bold text-brand-black uppercase tracking-wider">Artículos Comprados</h3>
            
            <div class="divide-y divide-brand-black/5">
                @foreach($order->items as $item)
                    <div class="flex gap-4 py-3 first:pt-0">
                        <div class="w-12 h-12 bg-brand-light-grey rounded-lg overflow-hidden flex-none p-1 flex items-center justify-center">
                            <img src="{{ $item->product->cover_image }}" alt="{{ $item->product->name }}" class="max-h-full max-w-full object-contain">
                        </div>

                        <div class="flex-1 min-w-0">
                            <h4 class="text-xs font-semibold truncate text-brand-black">{{ $item->product->name }}</h4>
                            <div class="text-[10px] text-brand-black/50">
                                <span>Talla: {{ $item->size }}</span> · <span>Cantidad: {{ $item->quantity }}</span>
                            </div>
                            @if($item->custom_name || $item->custom_number)
                                <div class="text-[9px] bg-brand-gold/10 text-brand-gold border border-brand-gold/20 px-1.5 py-0.5 rounded-xs mt-1 w-fit">
                                    Flocado: {{ $item->custom_name ?? '-' }} ({{ $item->custom_number ?? '-' }})
                                </div>
                            @endif
                        </div>

                        <div class="text-xs font-bold text-brand-black flex-none">
                            €{{ number_format($item->price * $item->quantity, 2, ',', '.') }}
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        <!-- Address & Total -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-6 border-t border-brand-black/5 pt-6">
            <div class="text-xs text-brand-black/75 space-y-1">
                <h4 class="font-bold text-brand-black uppercase tracking-wider text-[10px] mb-2">Enviar a:</h4>
                <p class="font-semibold">{{ $order->shipping_name }}</p>
                <p>{{ $order->shipping_address }}</p>
                <p>{{ $order->shipping_postal_code }} - {{ $order->shipping_city }}</p>
                <p>{{ $order->shipping_country }}</p>
                @if($order->shipping_phone) <p>Tel: {{ $order->shipping_phone }}</p> @endif
            </div>

            <div class="bg-brand-light-grey p-4 rounded-2xl flex flex-col justify-center space-y-2 text-xs text-brand-black/80">
                <div class="flex justify-between">
                    <span>Costo de Envío:</span>
                    @if($order->shipping_cost <= 0)
                        <span class="text-brand-success font-medium">Gratis</span>
                    @else
                        <span>€{{ number_format($order->shipping_cost, 2, ',', '.') }}</span>
                    @endif
                </div>
                <div class="flex justify-between text-sm font-bold text-brand-black border-t border-brand-black/5 pt-2 mt-2">
                    <span>Total pagado:</span>
                    <span class="text-brand-gold text-base font-serif">€{{ number_format($order->total_amount, 2, ',', '.') }}</span>
                </div>
            </div>
        </div>

    </div>

    <!-- Actions -->
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <a href="{{ route('catalog') }}" 
           class="px-8 py-3.5 bg-brand-black hover:bg-brand-gold hover:text-brand-black text-white font-semibold text-sm rounded-xl transition-all duration-300">
            Seguir Comprando
        </a>
        <a href="{{ route('home') }}" 
           class="px-8 py-3.5 bg-brand-light-grey hover:bg-brand-black/5 border border-brand-black/10 text-brand-black font-semibold text-sm rounded-xl transition-all duration-300">
            Ir al Inicio
        </a>
    </div>

</div>
