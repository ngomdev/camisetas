@php
    $items = $this->getItems();
    $totals = $this->getTotals();
@endphp

<div class="h-full flex flex-col bg-brand-black text-white shadow-2xl border-l border-white/10">

    <!-- Header -->
    <div class="px-6 py-5 border-b border-white/10 flex items-center justify-between">
        <div>
            <h2 class="font-serif text-xl font-bold tracking-wide text-white flex items-center gap-2.5">
                Tu Bolsa
                <span class="inline-flex items-center justify-center px-2 py-0.5 text-[11px] font-sans font-bold rounded-full bg-brand-gold/15 text-brand-gold border border-brand-gold/25 tabular-nums">
                    {{ $totals['items_count'] }}
                </span>
            </h2>
            <p class="text-[11px] text-white/45 mt-0.5">Envío urgente desde España en 24/48h</p>
        </div>
        <button type="button" @click="cartOpen = false" class="p-2 rounded-full text-white/50 hover:text-white hover:bg-white/[0.06] transition-colors cursor-pointer" aria-label="Cerrar carrito">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
    </div>

    <!-- Free Shipping Conversion Progress Bar -->
    @if(count($items) > 0)
        <div class="px-6 py-3.5 bg-white/[0.03] border-b border-white/[0.07]">
            @if($totals['remaining_for_free_shipping'] <= 0)
                <div class="flex items-center gap-2 text-xs text-emerald-400 font-medium">
                    <svg class="w-4 h-4 flex-none" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                    </svg>
                    <span>¡Has desbloqueado el <strong>Envío Express GRATIS</strong>!</span>
                </div>
            @else
                <p class="text-xs text-white/75 tabular-nums">
                    Añade <strong class="text-brand-gold">€{{ number_format($totals['remaining_for_free_shipping'], 2, ',', '.') }}</strong> más para <strong class="text-white">Envío Express GRATIS</strong>
                </p>
            @endif
            <div class="mt-2 h-1.5 w-full bg-white/10 rounded-full overflow-hidden">
                <div class="h-full rounded-full transition-all duration-500 {{ $totals['remaining_for_free_shipping'] <= 0 ? 'bg-emerald-400' : 'bg-brand-gold' }}"
                     style="width: {{ $totals['free_shipping_progress'] }}%"></div>
            </div>
        </div>
    @endif

    <!-- Stock Feedback Alert -->
    @if($stockWarning)
        <div class="mx-6 mt-4 px-3.5 py-2.5 rounded-xl bg-brand-promo/15 border border-brand-promo/30 text-xs text-red-300">
            {{ $stockWarning }}
        </div>
    @endif

    <!-- Cart Items List -->
    <div class="flex-1 overflow-y-auto px-6 py-5 space-y-5">
        @if(count($items) > 0)
            @foreach($items as $key => $item)
                <div class="flex gap-4 pb-5 border-b border-white/[0.07] last:border-b-0">
                    <!-- Studio Thumbnail -->
                    <a href="{{ route('product', ['slug' => $item['slug']]) }}" @click="cartOpen = false"
                       class="w-20 h-24 studio-frame rounded-xl overflow-hidden flex-none border border-white/10">
                        <img src="{{ $item['cover_image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                    </a>

                    <!-- Details -->
                    <div class="flex-1 min-w-0 flex flex-col justify-between">
                        <div>
                            <div class="flex items-start justify-between gap-2">
                                <h4 class="text-sm font-semibold text-white leading-snug line-clamp-2 hover:text-brand-gold transition-colors">
                                    <a href="{{ route('product', ['slug' => $item['slug']]) }}" @click="cartOpen = false">{{ $item['name'] }}</a>
                                </h4>
                                <button type="button" wire:click="remove('{{ $key }}')"
                                        class="p-1 text-white/35 hover:text-red-400 transition-colors flex-none cursor-pointer"
                                        aria-label="Eliminar artículo">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M14.74 9l-.346 9m-4.788 0L9.26 9m9.968-3.21c.342.052.682.107 1.022.166m-1.022-.165L18.16 19.673a2.25 2.25 0 01-2.244 2.077H8.084a2.25 2.25 0 01-2.244-2.077L4.772 5.79m14.456 0a48.108 48.108 0 00-3.478-.397m-12 .562c.34-.059.68-.114 1.022-.165m0 0a48.11 48.11 0 013.478-.397m7.5 0v-.916c0-1.18-.91-2.164-2.09-2.201a51.964 51.964 0 00-3.32 0c-1.18.037-2.09 1.022-2.09 2.201v.916m7.5 0a48.667 48.667 0 00-7.5 0"/>
                                    </svg>
                                </button>
                            </div>

                            <div class="flex items-center gap-3 mt-1.5 text-xs text-white/55">
                                <span class="px-2 py-0.5 rounded bg-white/[0.06] border border-white/10 text-white font-semibold text-[10px]">
                                    Talla {{ $item['size'] }}
                                </span>
                                @if($item['custom_name'] || $item['custom_number'])
                                    <span class="px-2 py-0.5 rounded bg-brand-gold/15 border border-brand-gold/25 text-brand-gold font-semibold text-[10px] truncate">
                                        {{ $item['custom_name'] ?? '' }}{{ ($item['custom_name'] && $item['custom_number']) ? ' #' : ($item['custom_number'] ? '#' : '') }}{{ $item['custom_number'] ?? '' }}
                                    </span>
                                @endif
                            </div>
                        </div>

                        <!-- Stepper & Line Total -->
                        <div class="flex items-center justify-between mt-3">
                            <div class="inline-flex items-center border border-white/12 rounded-lg overflow-hidden bg-white/[0.04]">
                                <button type="button" wire:click="decrement('{{ $key }}')"
                                        class="w-7 h-7 flex items-center justify-center text-white/70 hover:text-white hover:bg-white/10 text-sm transition-colors cursor-pointer">−</button>
                                <span class="w-8 text-center text-xs font-bold tabular-nums">{{ $item['quantity'] }}</span>
                                <button type="button" wire:click="increment('{{ $key }}')"
                                        class="w-7 h-7 flex items-center justify-center text-white/70 hover:text-white hover:bg-white/10 text-sm transition-colors cursor-pointer">+</button>
                            </div>

                            <span class="font-serif text-base font-bold text-white tabular-nums">
                                €{{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }}
                            </span>
                        </div>
                    </div>
                </div>
            @endforeach
        @else
            <div class="h-full flex flex-col items-center justify-center text-center px-6 py-12">
                <div class="w-16 h-16 rounded-full bg-white/[0.04] border border-white/10 flex items-center justify-center text-brand-gold/70 mb-5">
                    <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-2xl font-semibold text-white">Tu bolsa está vacía</h3>
                <p class="text-white/50 text-sm mt-2 leading-relaxed">
                    Descubre las nuevas equipaciones 2025/2026 con personalización oficial y envío en 24/48h.
                </p>
                <a href="{{ route('catalog') }}" @click="cartOpen = false"
                   class="mt-6 px-7 py-3 bg-brand-gold hover:bg-brand-gold-light text-brand-black font-bold text-xs uppercase tracking-[0.16em] rounded-full transition-premium">
                    Explorar Catálogo
                </a>
            </div>
        @endif
    </div>

    <!-- Cart Summary Footer -->
    @if(count($items) > 0)
        <div class="p-6 border-t border-white/10 bg-brand-charcoal space-y-4">
            <!-- Promo Code -->
            <div>
                @if($totals['coupon'])
                    <div class="flex items-center justify-between bg-brand-gold/12 border border-brand-gold/30 text-brand-gold-light text-xs px-3.5 py-2.5 rounded-xl">
                        <span class="font-semibold flex items-center gap-2">
                            <svg class="w-4 h-4 text-brand-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9.568 3H5.25A2.25 2.25 0 003 5.25v4.318c0 .597.237 1.17.659 1.591l9.581 9.581c.699.699 1.78.872 2.607.33a18.095 18.095 0 005.223-5.223c.542-.827.369-1.908-.33-2.607L11.16 3.66A2.25 2.25 0 009.568 3z"/>
                            </svg>
                            {{ $totals['coupon']['code'] }} (-{{ $totals['coupon']['percent'] }}%)
                        </span>
                        <button type="button" wire:click="removeCoupon" class="text-white/60 hover:text-white font-bold cursor-pointer" aria-label="Quitar cupón">×</button>
                    </div>
                @else
                    <form wire:submit.prevent="applyCoupon" class="flex gap-2">
                        <input type="text" wire:model="couponCode" placeholder="Código promocional (ej. ORO10)"
                               class="flex-1 bg-brand-black border border-white/12 rounded-xl px-3.5 py-2.5 text-xs text-white placeholder-white/35 uppercase tracking-wider focus:outline-hidden focus:border-brand-gold">
                        <button type="submit"
                                class="px-4 py-2.5 bg-white/10 hover:bg-brand-gold text-white hover:text-brand-black font-bold text-xs uppercase tracking-wider rounded-xl transition-colors cursor-pointer">
                            Aplicar
                        </button>
                    </form>
                    @if($couponError)
                        <p class="text-[11px] text-red-400 mt-1.5">{{ $couponError }}</p>
                    @endif
                @endif
            </div>

            <!-- Totals -->
            <div class="space-y-2 text-xs text-white/70 tabular-nums pt-1">
                <div class="flex justify-between">
                    <span>Subtotal</span>
                    <span class="text-white">€{{ number_format($totals['subtotal'], 2, ',', '.') }}</span>
                </div>

                @if($totals['discount'] > 0)
                    <div class="flex justify-between text-brand-gold">
                        <span>Descuento</span>
                        <span>-€{{ number_format($totals['discount'], 2, ',', '.') }}</span>
                    </div>
                @endif

                <div class="flex justify-between">
                    <span>Envío Express 24/48h</span>
                    @if($totals['shipping'] <= 0)
                        <span class="text-emerald-400 font-semibold">GRATIS</span>
                    @else
                        <span class="text-white">€{{ number_format($totals['shipping'], 2, ',', '.') }}</span>
                    @endif
                </div>

                <div class="flex justify-between items-baseline text-sm font-bold text-white border-t border-white/10 pt-3 mt-2">
                    <span class="uppercase tracking-[0.14em] text-xs text-white/60">Total IVA inc.</span>
                    <span class="font-serif text-2xl text-brand-gold">€{{ number_format($totals['total'], 2, ',', '.') }}</span>
                </div>
            </div>

            <!-- Checkout CTA -->
            <a href="{{ route('checkout') }}" @click="cartOpen = false"
               class="w-full flex items-center justify-center gap-2 py-4 bg-brand-gold hover:bg-brand-gold-light text-brand-black font-bold text-xs uppercase tracking-[0.18em] rounded-xl transition-premium shadow-lg shadow-brand-gold/15">
                Finalizar Compra Segura
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                </svg>
            </a>

            <div class="flex items-center justify-center gap-2 text-[10px] text-white/40 uppercase tracking-widest">
                <svg class="w-3.5 h-3.5 text-emerald-400" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd"/>
                </svg>
                Pago 100% encriptado vía Stripe
            </div>
        </div>
    @endif
</div>
