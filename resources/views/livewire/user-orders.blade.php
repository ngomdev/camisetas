<div class="max-w-5xl mx-auto px-4 sm:px-6">

    <nav class="flex text-[11px] font-semibold text-brand-black/45 uppercase tracking-[0.18em] gap-2 mb-6">
        <a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors">Inicio</a>
        <span>/</span>
        <a href="{{ route('dashboard') }}" class="hover:text-brand-gold transition-colors">Mi Cuenta</a>
        <span>/</span>
        <span class="text-brand-black">Mis Pedidos</span>
    </nav>

    <div class="flex flex-col sm:flex-row sm:items-end justify-between border-b border-brand-black/[0.08] pb-6 mb-10 gap-3">
        <div>
            <span class="text-[11px] font-bold tracking-[0.22em] text-brand-gold uppercase">Área Privada</span>
            <h1 class="font-serif text-4xl font-bold text-brand-black mt-1">Historial de Pedidos</h1>
        </div>
        <span class="text-xs font-bold uppercase tracking-[0.14em] bg-brand-black text-brand-gold px-4 py-1.5 rounded-full w-fit tabular-nums">
            {{ $orders->count() }} {{ $orders->count() === 1 ? 'pedido' : 'pedidos' }}
        </span>
    </div>

    @if($orders->count() > 0)
        <div class="space-y-6">
            @foreach($orders as $order)
                <article class="bg-white rounded-3xl border border-brand-black/[0.06] overflow-hidden shadow-xs hover:shadow-md transition-premium">
                    <div class="bg-brand-ivory/80 px-4 sm:px-6 py-4 sm:py-5 flex flex-col sm:flex-row sm:items-center justify-between gap-3.5 border-b border-brand-black/[0.06]">
                        <div class="grid grid-cols-2 sm:flex sm:gap-10 gap-3 text-xs">
                            <div class="col-span-2 sm:col-span-1">
                                <span class="text-brand-black/45 font-bold uppercase tracking-[0.14em] block text-[10px]">Pedido Nº</span>
                                <span class="font-mono font-bold text-brand-black mt-0.5 block break-all">{{ $order->order_number }}</span>
                            </div>
                            <div>
                                <span class="text-brand-black/45 font-bold uppercase tracking-[0.14em] block text-[10px]">Fecha</span>
                                <span class="text-brand-black/75 mt-0.5 block">{{ $order->created_at->format('d/m/Y') }}</span>
                            </div>
                            <div>
                                <span class="text-brand-black/45 font-bold uppercase tracking-[0.14em] block text-[10px]">Total</span>
                                <span class="font-serif text-base font-bold text-brand-black tabular-nums block">€{{ number_format((float) $order->total_amount, 2, ',', '.') }}</span>
                            </div>
                        </div>

                        <div class="flex items-center gap-3">
                            @if($order->status === 'paid')
                                <span class="bg-emerald-50 text-emerald-700 border border-emerald-200 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">Pagado</span>
                                <a href="{{ route('invoice.pdf', ['order_number' => $order->order_number]) }}" target="_blank"
                                   class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full bg-brand-black hover:bg-brand-gold text-white hover:text-brand-black text-[11px] font-bold transition-colors">
                                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M3 16.5v2.25A2.25 2.25 0 005.25 21h13.5A2.25 2.25 0 0021 18.75V16.5M16.5 12L12 16.5m0 0L7.5 12m4.5 4.5V3"/>
                                    </svg>
                                    Factura PDF
                                </a>
                            @elseif($order->status === 'pending')
                                <span class="bg-amber-50 text-amber-700 border border-amber-200 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">Pendiente</span>
                            @else
                                <span class="bg-brand-stone text-brand-black/50 text-[10px] font-bold px-3 py-1 rounded-full uppercase tracking-wider">Cancelado</span>
                            @endif
                        </div>
                    </div>

                    <div class="p-6 divide-y divide-brand-black/[0.06]">
                        @foreach($order->items as $item)
                            <div class="flex gap-5 py-4 first:pt-0 last:pb-0">
                                <div class="w-16 h-20 studio-frame rounded-xl overflow-hidden flex-none">
                                    <img src="{{ $item->product->cover_image }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                                </div>

                                <div class="flex-1 min-w-0 flex flex-col justify-center">
                                    <h4 class="text-sm font-bold text-brand-black hover:text-brand-gold transition-colors">
                                        <a href="{{ route('product', ['slug' => $item->product->slug]) }}">{{ $item->product->name }}</a>
                                    </h4>
                                    <div class="text-xs text-brand-black/55 mt-1 flex flex-wrap gap-3 tabular-nums">
                                        <span>Talla <strong>{{ $item->size }}</strong></span>
                                        <span>·</span>
                                        <span>Cantidad: {{ $item->quantity }}</span>
                                        <span>·</span>
                                        <span>€{{ number_format((float) $item->price, 2, ',', '.') }}</span>
                                    </div>
                                    @if($item->custom_name || $item->custom_number)
                                        <span class="inline-block text-[10px] bg-brand-gold/12 text-brand-gold border border-brand-gold/25 px-2 py-0.5 rounded mt-2 w-fit font-semibold">
                                            Flocado: {{ $item->custom_name ?? '-' }} #{{ $item->custom_number ?? '-' }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                        @endforeach
                    </div>
                </article>
            @endforeach
        </div>
    @else
        <div class="bg-white rounded-3xl border border-brand-black/[0.06] p-16 text-center shadow-xs">
            <h2 class="font-serif text-3xl font-bold text-brand-black">Aún no tienes pedidos</h2>
            <p class="text-sm text-brand-black/55 mt-2 max-w-md mx-auto">
                Explora nuestra colección de camisetas oficiales 2025/2026 con envío Express 24/48h.
            </p>
            <a href="{{ route('catalog') }}"
               class="inline-block mt-7 px-8 py-3.5 bg-brand-black hover:bg-brand-gold text-white hover:text-brand-black font-bold text-xs uppercase tracking-[0.18em] rounded-full transition-premium">
                Explorar Catálogo
            </a>
        </div>
    @endif
</div>
