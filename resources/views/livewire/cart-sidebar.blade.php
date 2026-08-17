<div class="h-full flex flex-col bg-brand-black text-white shadow-2xl border-l border-white/10">
    
    <!-- Cart Header -->
    <div class="p-6 border-b border-white/10 flex items-center justify-between">
        <h2 class="font-serif text-lg font-bold tracking-wider text-brand-gold uppercase flex items-center gap-2">
            <svg class="w-5 h-5 text-brand-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
            </svg>
            Mi Carrito
        </h2>
        <button @click="cartOpen = false" class="p-1 text-white/50 hover:text-white transition-colors duration-300">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Cart Items List -->
    <div class="flex-1 overflow-y-auto p-6 space-y-6">
        @php $items = $this->getItems(); @endphp
        
        @if(count($items) > 0)
            @foreach($items as $key => $item)
                <div class="flex gap-4 border-b border-white/5 pb-4">
                    
                    <!-- Cover image -->
                    <div class="w-20 h-20 bg-white/5 rounded-lg overflow-hidden flex-none">
                        <img src="{{ $item['cover_image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                    </div>

                    <!-- Details -->
                    <div class="flex-1 min-w-0 flex flex-col justify-between">
                        <div>
                            <h4 class="text-sm font-semibold truncate hover:text-brand-gold transition-colors duration-300">
                                <a href="{{ route('product', ['slug' => $item['slug']]) }}" @click="cartOpen = false">{{ $item['name'] }}</a>
                            </h4>
                            <div class="flex gap-4 mt-1 text-xs text-white/60">
                                <span>Talla: <strong class="text-brand-gold">{{ $item['size'] }}</strong></span>
                                <span>Precio: €{{ number_format($item['price'], 2, ',', '.') }}</span>
                            </div>
                            @if($item['custom_name'] || $item['custom_number'])
                                <div class="mt-1.5 inline-block text-[10px] bg-brand-gold/10 border border-brand-gold/20 text-brand-gold px-2 py-0.5 rounded-sm">
                                    Flocado: {{ $item['custom_name'] ?? '-' }} ({{ $item['custom_number'] ?? '-' }})
                                </div>
                            @endif
                        </div>

                        <!-- Quantity controls & Remove -->
                        <div class="flex items-center justify-between mt-2">
                            <div class="flex items-center border border-white/10 rounded-md overflow-hidden bg-white/5">
                                <button wire:click="decrement('{{ $key }}')" 
                                        class="px-2 py-1 text-white/60 hover:text-white hover:bg-white/5 text-xs transition-colors duration-300">-</button>
                                <span class="px-3 text-xs font-semibold">{{ $item['quantity'] }}</span>
                                <button wire:click="increment('{{ $key }}')" 
                                        class="px-2 py-1 text-white/60 hover:text-white hover:bg-white/5 text-xs transition-colors duration-300">+</button>
                            </div>

                            <button wire:click="remove('{{ $key }}')" class="text-xs text-brand-promo hover:underline transition-colors duration-300">
                                Eliminar
                            </button>
                        </div>

                    </div>

                </div>
            @endforeach
        @else
            <div class="h-full flex flex-col items-center justify-center text-center">
                <svg class="w-16 h-16 text-white/10 mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007zM8.625 10.5a.375.375 0 11-.75 0 .375.375 0 01.75 0zm7.5 0a.375.375 0 11-.75 0 .375.375 0 01.75 0z"/>
                </svg>
                <p class="text-white/60 text-sm font-medium">Tu carrito está vacío.</p>
                <a href="{{ route('catalog') }}" @click="cartOpen = false" 
                   class="mt-4 px-6 py-2 bg-brand-gold text-brand-black font-semibold text-xs rounded-md hover:bg-brand-gold/90 transition-colors duration-300">
                    Ver Catálogo
                </a>
            </div>
        @endif
    </div>

    <!-- Cart Footer summary -->
    @if(count($items) > 0)
        @php $totals = $this->getTotals(); @endphp
        <div class="p-6 border-t border-white/10 bg-white/5 space-y-4">
            
            <!-- Coupon Code Section -->
            <div class="border-b border-white/5 pb-4">
                @if($totals['coupon'])
                    <div class="flex items-center justify-between bg-brand-gold/10 border border-brand-gold/20 text-brand-gold text-xs px-3 py-2 rounded-md">
                        <span class="font-medium">Cupón Activo: {{ $totals['coupon']['code'] }} (-{{ $totals['coupon']['percent'] }}%)</span>
                        <button wire:click="removeCoupon" class="font-bold hover:text-white ml-2">×</button>
                    </div>
                @else
                    <form wire:submit.prevent="applyCoupon" class="flex gap-2">
                        <input type="text" wire:model="couponCode" placeholder="Código de descuento" 
                               class="flex-1 bg-brand-black border border-white/10 rounded-md px-3 py-1.5 text-xs text-white uppercase focus:outline-hidden focus:border-brand-gold">
                        <button type="submit" 
                                class="px-4 py-1.5 bg-brand-gold hover:bg-brand-gold/90 text-brand-black font-semibold text-xs rounded-md transition-colors duration-300">
                            Aplicar
                        </button>
                    </form>
                    @if($couponError) <p class="text-[10px] text-brand-promo mt-1">{{ $couponError }}</p> @endif
                @endif
            </div>

            <!-- Totals Calculations -->
            <div class="space-y-2 text-sm text-white/80">
                <div class="flex justify-between">
                    <span>Subtotal:</span>
                    <span>€{{ number_format($totals['subtotal'], 2, ',', '.') }}</span>
                </div>
                
                @if($totals['discount'] > 0)
                    <div class="flex justify-between text-brand-gold">
                        <span>Descuento:</span>
                        <span>-€{{ number_format($totals['discount'], 2, ',', '.') }}</span>
                    </div>
                @endif

                <div class="flex justify-between">
                    <span>Envío:</span>
                    @if($totals['shipping'] <= 0)
                        <span class="text-brand-success font-medium">Gratis</span>
                    @else
                        <span>€{{ number_format($totals['shipping'], 2, ',', '.') }}</span>
                    @endif
                </div>

                @if($totals['shipping'] > 0)
                    <p class="text-[10px] text-white/50 text-right">¡Envío gratis a partir de 60€!</p>
                @endif

                <div class="flex justify-between text-base font-bold text-white border-t border-white/5 pt-2 mt-2">
                    <span>Total estimado:</span>
                    <span class="text-brand-gold font-serif">€{{ number_format($totals['total'], 2, ',', '.') }}</span>
                </div>
            </div>

            <!-- CTA Stripe button -->
            <a href="{{ route('checkout') }}" @click="cartOpen = false"
               class="w-full flex items-center justify-center py-3 bg-brand-cta hover:bg-brand-cta/90 text-brand-black font-bold text-sm rounded-lg transition-colors duration-300 shadow-lg shadow-brand-cta/10">
                Tramitar Pedido (Stripe)
            </a>
            
        </div>
    @endif

</div>
