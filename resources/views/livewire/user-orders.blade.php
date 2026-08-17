<div class="max-w-5xl mx-auto px-4 py-8">
    
    <!-- Breadcrumbs -->
    <nav class="flex text-xs text-brand-black/40 uppercase tracking-widest gap-2 mb-8">
        <a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors duration-300">Inicio</a>
        <span>/</span>
        <a href="{{ route('dashboard') }}" class="hover:text-brand-gold transition-colors duration-300">Mi Cuenta</a>
        <span>/</span>
        <span class="text-brand-black/70">Mis Pedidos</span>
    </nav>

    <div class="flex items-center justify-between border-b border-brand-black/5 pb-4 mb-8">
        <h1 class="font-serif text-3xl font-bold text-brand-black">Historial de Pedidos</h1>
        <span class="text-sm font-semibold bg-brand-gold/15 text-brand-gold px-3 py-1 rounded-full">{{ $orders->count() }} pedidos</span>
    </div>

    <!-- Orders Cards -->
    @if($orders->count() > 0)
        <div class="space-y-8">
            @foreach($orders as $order)
                <div class="bg-white rounded-3xl border border-brand-black/5 overflow-hidden shadow-xs hover:shadow-md transition-all duration-300">
                    
                    <!-- Header of Order Card -->
                    <div class="bg-brand-light-grey/40 p-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4 border-b border-brand-black/5">
                        <div class="grid grid-cols-2 sm:flex sm:gap-12 gap-4 text-xs">
                            <div>
                                <span class="text-brand-black/40 font-semibold uppercase tracking-wider block text-[9px] mb-0.5">Pedido Nº</span>
                                <span class="font-bold text-brand-black">{{ $order->order_number }}</span>
                            </div>
                            <div>
                                <span class="text-brand-black/40 font-semibold uppercase tracking-wider block text-[9px] mb-0.5">Realizado el</span>
                                <span class="text-brand-black/70">{{ $order->created_at->format('d/m/Y') }}</span>
                            </div>
                            <div>
                                <span class="text-brand-black/40 font-semibold uppercase tracking-wider block text-[9px] mb-0.5">Total</span>
                                <span class="font-bold text-brand-black">€{{ number_format($order->total_amount, 2, ',', '.') }}</span>
                            </div>
                        </div>

                        <!-- Status badge & Invoice -->
                        <div class="flex items-center gap-4">
                            @if($order->status === 'paid')
                                <span class="bg-brand-success/10 text-brand-success border border-brand-success/20 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">Pagado</span>
                                <a href="{{ route('invoice.pdf', ['order_number' => $order->order_number]) }}" target="_blank" 
                                   class="text-xs text-brand-gold hover:underline flex items-center gap-1 font-semibold">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"/>
                                    </svg>
                                    Factura PDF
                                </a>
                            @elseif($order->status === 'pending')
                                <span class="bg-amber-500/10 text-amber-600 border border-amber-500/20 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">Pendiente</span>
                            @else
                                <span class="bg-brand-black/5 text-brand-black/40 border border-brand-black/10 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">Cancelado</span>
                            @endif
                        </div>
                    </div>

                    <!-- Items List -->
                    <div class="p-6 divide-y divide-brand-black/5">
                        @foreach($order->items as $item)
                            <div class="flex gap-6 py-4 first:pt-0 last:pb-0">
                                
                                <div class="w-16 h-16 bg-brand-light-grey rounded-lg p-1 overflow-hidden flex-none flex items-center justify-center">
                                    <img src="{{ $item->product->cover_image }}" alt="{{ $item->product->name }}" class="max-h-full max-w-full object-contain">
                                </div>

                                <div class="flex-1 min-w-0">
                                    <h4 class="text-xs font-semibold text-brand-black hover:text-brand-gold transition-colors duration-300">
                                        <a href="{{ route('product', ['slug' => $item->product->slug]) }}">{{ $item->product->name }}</a>
                                    </h4>
                                    <div class="text-[10px] text-brand-black/50 mt-1 flex gap-4">
                                        <span>Talla: <strong>{{ $item->size }}</strong></span>
                                        <span>Cantidad: {{ $item->quantity }}</span>
                                        <span>Precio: €{{ number_format($item->price, 2, ',', '.') }}</span>
                                    </div>
                                    @if($item->custom_name || $item->custom_number)
                                        <div class="text-[9px] bg-brand-gold/10 text-brand-gold border border-brand-gold/20 px-1.5 py-0.5 rounded-xs mt-2 w-fit">
                                            Flocado: {{ $item->custom_name ?? '-' }} ({{ $item->custom_number ?? '-' }})
                                        </div>
                                    @endif
                                </div>

                            </div>
                        @endforeach
                    </div>

                </div>
            @endforeach
        </div>
    @else
        <!-- Empty Orders -->
        <div class="bg-white rounded-3xl border border-brand-black/5 p-16 text-center shadow-xs">
            <svg class="w-16 h-16 text-brand-black/10 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 3h1.386c.51 0 .955.343 1.087.835l.383 1.437M7.5 14.25a3 3 0 00-3 3h15.75m-12.75-3h11.218c1.121-2.3 2.1-4.684 2.924-7.138a60.114 60.114 0 00-16.536-1.84M7.5 14.25L5.106 5.272M6 20.25a.75.75 0 11-1.5 0 .75.75 0 011.5 0zm12.75 0a.75.75 0 11-1.5 0 .75.75 0 011.5 0z"/>
            </svg>
            <h2 class="text-xl font-bold text-brand-black">No tienes ningún pedido</h2>
            <p class="text-sm text-brand-black/50 mt-2">¿A qué esperas? Explora nuestra colección de camisetas de fútbol oficiales.</p>
            <a href="{{ route('catalog') }}" 
               class="inline-block mt-6 px-8 py-3 bg-brand-black hover:bg-brand-gold hover:text-brand-black text-white font-semibold text-sm rounded-xl transition-all duration-300">
                Ver Catálogo
            </a>
        </div>
    @endif

</div>
