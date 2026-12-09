<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8" x-data="{ mobileSummaryOpen: false }">

    <!-- 3-Step Checkout Progress Bar -->
    <div class="mb-6 sm:mb-10 pb-6 sm:pb-8 border-b border-brand-black/[0.08]">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4 sm:gap-6">
            <div>
                <span class="text-[10px] sm:text-[11px] font-bold tracking-[0.22em] text-brand-gold uppercase">Compra 100% Segura</span>
                <h1 class="font-serif text-3xl sm:text-5xl font-bold text-brand-black mt-1">Finalizar Pedido</h1>
            </div>

            <ol class="flex items-center gap-2 sm:gap-5 text-[11px] sm:text-xs">
                <li class="flex items-center gap-1.5 text-brand-black/50">
                    <span class="w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-emerald-600 text-white flex items-center justify-center text-[10px] font-bold">✓</span>
                    <span class="font-medium">Bolsa</span>
                </li>
                <span class="w-4 sm:w-6 h-px bg-brand-black/15"></span>
                <li class="flex items-center gap-1.5 text-brand-black font-bold">
                    <span class="w-5 h-5 sm:w-6 sm:h-6 rounded-full bg-brand-black text-brand-gold flex items-center justify-center text-[10px] font-bold">2</span>
                    <span>Envío</span>
                </li>
                <span class="w-4 sm:w-6 h-px bg-brand-black/15"></span>
                <li class="flex items-center gap-1.5 text-brand-black/40">
                    <span class="w-5 h-5 sm:w-6 sm:h-6 rounded-full border border-brand-black/20 flex items-center justify-center text-[10px] font-bold">3</span>
                    <span>Pago</span>
                </li>
            </ol>
        </div>
    </div>

    <!-- Mobile Collapsible Order Summary Accordion (Shopify-style Mobile UX) -->
    <div class="lg:hidden mb-6 bg-brand-black text-white rounded-2xl border border-white/10 overflow-hidden shadow-lg">
        <button type="button"
                @click="mobileSummaryOpen = !mobileSummaryOpen"
                class="w-full px-4 py-4 flex items-center justify-between text-left">
            <div class="flex items-center gap-2 text-xs font-semibold text-brand-gold">
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                </svg>
                <span x-text="mobileSummaryOpen ? 'Ocultar resumen' : 'Ver resumen del pedido'"></span>
                <svg class="w-3.5 h-3.5 transition-transform duration-200" :class="mobileSummaryOpen ? 'rotate-180' : ''" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                </svg>
            </div>
            <span class="font-serif text-xl font-bold text-white tabular-nums">€{{ number_format($total, 2, ',', '.') }}</span>
        </button>

        <div x-show="mobileSummaryOpen" x-collapse style="display: none;" class="px-4 pb-4 border-t border-white/10 space-y-4">
            <div class="space-y-3 pt-3 divide-y divide-white/[0.08]">
                @foreach($cartItems as $item)
                    <div class="flex gap-3 pt-3 first:pt-0">
                        <div class="w-12 h-15 studio-frame rounded-lg overflow-hidden flex-none border border-white/10">
                            <img src="{{ $item['cover_image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                        </div>
                        <div class="flex-1 min-w-0">
                            <p class="text-xs font-semibold text-white truncate">{{ $item['name'] }}</p>
                            <p class="text-[11px] text-white/55">Talla {{ $item['size'] }} · x{{ $item['quantity'] }}</p>
                        </div>
                        <span class="font-serif text-sm font-bold text-white tabular-nums">€{{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }}</span>
                    </div>
                @endforeach
            </div>
            <div class="border-t border-white/10 pt-3 space-y-1.5 text-xs text-white/70 tabular-nums">
                <div class="flex justify-between"><span>Subtotal</span><span>€{{ number_format($subtotal, 2, ',', '.') }}</span></div>
                @if($discount > 0 && $coupon)
                    <div class="flex justify-between text-brand-gold"><span>Cupón {{ $coupon['code'] }}</span><span>-€{{ number_format($discount, 2, ',', '.') }}</span></div>
                @endif
                <div class="flex justify-between">
                    <span>Envío</span>
                    <span class="{{ $shipping <= 0 ? 'text-emerald-400 font-bold' : '' }}">{{ $shipping <= 0 ? 'GRATIS' : '€' . number_format($shipping, 2, ',', '.') }}</span>
                </div>
            </div>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-10 items-start">

        <!-- Left: Shipping Details Form -->
        <form wire:submit.prevent="pay" class="lg:col-span-7 bg-white p-5 sm:p-9 rounded-3xl border border-brand-black/[0.06] shadow-[0_6px_28px_rgba(9,9,11,0.04)] space-y-5 sm:space-y-6">
            <div class="border-b border-brand-black/[0.07] pb-4">
                <h2 class="font-serif text-2xl font-bold text-brand-black">Dirección de Entrega Express</h2>
                <p class="text-xs text-brand-black/55 mt-1">Entrega en 24/48h laborables en España Peninsular con seguimiento.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                <div class="space-y-1.5">
                    <label class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-black/60">Nombre Completo</label>
                    <input type="text" wire:model="shipping_name" autocomplete="name" placeholder="ej. Juan Pérez"
                           class="w-full bg-brand-ivory border border-brand-black/12 rounded-xl px-4 py-3 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
                    @error('shipping_name') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-black/60">Teléfono (Mensajería)</label>
                    <input type="tel" wire:model="shipping_phone" autocomplete="tel" placeholder="ej. 600 000 000"
                           class="w-full bg-brand-ivory border border-brand-black/12 rounded-xl px-4 py-3 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
                    @error('shipping_phone') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-black/60">Dirección Completa</label>
                <input type="text" wire:model="shipping_address" autocomplete="street-address" placeholder="Calle, número, piso y puerta"
                       class="w-full bg-brand-ivory border border-brand-black/12 rounded-xl px-4 py-3 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
                @error('shipping_address') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 sm:gap-5">
                <div class="space-y-1.5">
                    <label class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-black/60">Ciudad / Provincia</label>
                    <input type="text" wire:model="shipping_city" autocomplete="address-level2" placeholder="ej. Madrid"
                           class="w-full bg-brand-ivory border border-brand-black/12 rounded-xl px-4 py-3 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
                    @error('shipping_city') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-black/60">Código Postal</label>
                    <input type="text" wire:model="shipping_postal_code" autocomplete="postal-code" inputmode="numeric" placeholder="ej. 28001"
                           class="w-full bg-brand-ivory border border-brand-black/12 rounded-xl px-4 py-3 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
                    @error('shipping_postal_code') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
                </div>
            </div>

            <div class="space-y-1.5">
                <label class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-black/60">País / Zona de Envío</label>
                <input type="text" value="España (Península)" disabled
                       class="w-full bg-brand-stone/60 border border-brand-black/[0.06] text-brand-black/50 rounded-xl px-4 py-3 text-sm cursor-not-allowed">
            </div>

            @error('stripe')
                <div class="p-4 bg-brand-promo/10 border border-brand-promo/25 text-brand-promo text-xs font-medium rounded-xl">
                    {{ $message }}
                </div>
            @enderror

            <button type="submit"
                    wire:loading.attr="disabled"
                    class="w-full py-4 bg-brand-black hover:bg-brand-gold text-white hover:text-brand-black font-bold text-xs uppercase tracking-[0.16em] rounded-xl transition-premium shadow-lg shadow-brand-black/15 flex items-center justify-center gap-2.5 cursor-pointer">
                <span wire:loading.remove class="inline-flex items-center gap-2">
                    Pagar €{{ number_format($total, 2, ',', '.') }} · Stripe
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </span>
                <span wire:loading class="inline-flex items-center gap-2">
                    <svg class="animate-spin h-4 w-4" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Conectando con Stripe...
                </span>
            </button>

            <div class="flex flex-wrap items-center justify-center gap-3 text-[10px] font-semibold tracking-[0.14em] uppercase text-brand-black/45 pt-3 border-t border-brand-black/[0.06]">
                <span class="inline-flex items-center gap-1">
                    <svg class="w-4 h-4 text-emerald-600" fill="currentColor" viewBox="0 0 20 20">
                        <path fill-rule="evenodd" d="M10 1a4.5 4.5 0 00-4.5 4.5V9H5a2 2 0 00-2 2v6a2 2 0 002 2h10a2 2 0 002-2v-6a2 2 0 00-2-2h-.5V5.5A4.5 4.5 0 0010 1zm3 8V5.5a3 3 0 10-6 0V9h6z" clip-rule="evenodd"/>
                    </svg>
                    SSL 256-Bit
                </span>
                <span>·</span>
                <span>Stripe Verified</span>
            </div>
        </form>

        <!-- Right: Desktop Sticky Order Summary -->
        <aside class="hidden lg:block lg:col-span-5 lg:sticky lg:top-32">
            <div class="bg-brand-black text-white p-8 rounded-3xl border border-white/10 shadow-2xl space-y-6">
                <div class="flex items-center justify-between border-b border-white/10 pb-4">
                    <h2 class="font-serif text-2xl font-bold text-white">Resumen del Pedido</h2>
                    <button type="button" @click="cartOpen = true" class="text-xs font-semibold text-brand-gold hover:underline cursor-pointer">
                        Editar bolsa
                    </button>
                </div>

                <div class="space-y-4 divide-y divide-white/[0.08] max-h-[320px] overflow-y-auto pr-1">
                    @foreach($cartItems as $item)
                        <div class="flex gap-4 pt-4 first:pt-0">
                            <div class="w-16 h-20 studio-frame rounded-xl overflow-hidden flex-none border border-white/10">
                                <img src="{{ $item['cover_image'] }}" alt="{{ $item['name'] }}" class="w-full h-full object-cover">
                            </div>

                            <div class="flex-1 min-w-0">
                                <h4 class="text-xs font-semibold text-white line-clamp-2">{{ $item['name'] }}</h4>
                                <p class="text-[11px] text-white/50 mt-1">
                                    Talla <strong class="text-white">{{ $item['size'] }}</strong> · Cant. {{ $item['quantity'] }}
                                </p>
                                @if($item['custom_name'] || $item['custom_number'])
                                    <span class="inline-block text-[10px] bg-brand-gold/15 text-brand-gold border border-brand-gold/25 px-2 py-0.5 rounded mt-1.5 font-semibold">
                                        Flocado: {{ $item['custom_name'] ?? '-' }} #{{ $item['custom_number'] ?? '-' }}
                                    </span>
                                @endif
                            </div>

                            <div class="text-sm font-serif font-bold text-white tabular-nums flex-none">
                                €{{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <div class="border-t border-white/10 pt-5 space-y-2.5 text-xs text-white/70 tabular-nums">
                    <div class="flex justify-between">
                        <span>Subtotal</span>
                        <span class="text-white">€{{ number_format($subtotal, 2, ',', '.') }}</span>
                    </div>

                    @if($discount > 0 && $coupon)
                        <div class="flex justify-between text-brand-gold font-semibold">
                            <span>Cupón {{ $coupon['code'] }} (-{{ $coupon['percent'] }}%)</span>
                            <span>-€{{ number_format($discount, 2, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="flex justify-between">
                        <span>Envío Express 24/48h</span>
                        @if($shipping <= 0)
                            <span class="text-emerald-400 font-bold">GRATIS</span>
                        @else
                            <span class="text-white">€{{ number_format($shipping, 2, ',', '.') }}</span>
                        @endif
                    </div>

                    <div class="flex justify-between items-baseline border-t border-white/10 pt-4 mt-2">
                        <span class="text-xs font-bold uppercase tracking-[0.16em] text-white/60">Total a Pagar</span>
                        <span class="font-serif text-3xl font-bold text-brand-gold">€{{ number_format($total, 2, ',', '.') }}</span>
                    </div>
                </div>
            </div>
        </aside>
    </div>
</div>
