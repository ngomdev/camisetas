@props([
    'product',
    'showNewBadge' => true,
])

@php
    $sizes = $product->relationLoaded('sizes') ? $product->sizes : collect();
    $discount = $product->discount_percentage;
@endphp

<article x-data="{ quickOpen: false }"
         @click.outside="quickOpen = false"
         class="group relative flex flex-col bg-white rounded-2xl overflow-hidden border border-brand-black/[0.06] hover:border-brand-gold/40 shadow-[0_2px_12px_rgba(9,9,11,0.03)] hover:shadow-[0_20px_45px_rgba(9,9,11,0.10)] transition-premium">
    <!-- Full-Bleed Dark Studio Image Frame -->
    <div class="relative studio-frame aspect-[4/5] overflow-hidden">
        <!-- Editorial Badges -->
        <div class="absolute top-2.5 left-2.5 sm:top-3.5 sm:left-3.5 z-20 flex flex-wrap gap-1 sm:gap-1.5 pointer-events-none">
            @if($discount)
                <span class="bg-brand-promo text-white text-[9px] sm:text-[10px] font-bold tracking-[0.12em] px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full uppercase shadow-sm">
                    -{{ $discount }}%
                </span>
            @endif
            @if($showNewBadge && $product->is_new)
                <span class="bg-brand-gold text-brand-black text-[9px] sm:text-[10px] font-bold tracking-[0.12em] px-2 sm:px-2.5 py-0.5 sm:py-1 rounded-full uppercase shadow-sm">
                    Nuevo
                </span>
            @endif
            @if($product->is_best_seller && !$discount)
                <span class="hidden sm:inline-block bg-white/10 backdrop-blur-md border border-white/15 text-brand-gold-light text-[10px] font-semibold tracking-[0.14em] px-2.5 py-1 rounded-full uppercase">
                    Top Ventas
                </span>
            @endif
        </div>

        <!-- Season Pill (desktop/tablet) -->
        @if($product->season)
            <span class="hidden sm:inline-block absolute top-3.5 right-3.5 z-20 text-[10px] font-medium tracking-[0.12em] text-white/60 bg-black/50 backdrop-blur-sm border border-white/10 px-2 py-0.5 rounded-full pointer-events-none">
                {{ $product->season }}
            </span>
        @endif

        <!-- Jersey Photograph (Edge-to-Edge Studio Look) -->
        <a href="{{ route('product', ['slug' => $product->slug]) }}" class="block w-full h-full">
            <img src="{{ $product->cover_image }}"
                 alt="{{ $product->name }}"
                 loading="lazy"
                 class="w-full h-full object-cover object-center transform group-hover:scale-[1.06] transition-transform duration-700 ease-out">
            <div class="absolute inset-x-0 bottom-0 h-24 sm:h-28 bg-gradient-to-t from-black/85 via-black/30 to-transparent opacity-65 group-hover:opacity-100 transition-opacity duration-300 pointer-events-none"></div>
        </a>

        <!-- Mobile Touch Quick-Add Trigger (+) -->
        @if($sizes->count() > 0)
            <button type="button"
                    @click.prevent.stop="quickOpen = !quickOpen"
                    class="sm:hidden absolute bottom-2.5 right-2.5 z-20 w-9 h-9 rounded-full bg-brand-black/85 backdrop-blur-md border border-white/20 text-brand-gold flex items-center justify-center shadow-lg active:scale-95 transition-transform"
                    aria-label="Selección rápida de talla">
                <svg x-show="!quickOpen" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                </svg>
                <svg x-show="quickOpen" style="display: none;" class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.4" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                </svg>
            </button>

            <!-- Mobile Tap Quick-Size Tray -->
            <div x-show="quickOpen"
                 x-transition:enter="transition ease-out duration-200"
                 x-transition:enter-start="opacity-0 translate-y-2"
                 x-transition:enter-end="opacity-100 translate-y-0"
                 x-transition:leave="transition ease-in duration-150"
                 x-transition:leave-start="opacity-100 translate-y-0"
                 x-transition:leave-end="opacity-0 translate-y-2"
                 style="display: none;"
                 class="sm:hidden absolute inset-x-2 bottom-13 z-30">
                <div class="bg-brand-black/95 backdrop-blur-xl border border-white/15 rounded-xl p-2 shadow-2xl">
                    <p class="text-[8px] font-bold tracking-[0.16em] uppercase text-brand-gold text-center mb-1.5">
                        Elige talla
                    </p>
                    <div class="grid grid-cols-5 gap-1">
                        @foreach($sizes as $sizeRec)
                            @if($sizeRec->stock > 0)
                                <button type="button"
                                        @click.prevent.stop="quickOpen = false; Livewire.dispatch('quick-add-to-cart', { productId: {{ $product->id }}, size: '{{ $sizeRec->size }}' })"
                                        class="py-1.5 rounded-md text-[10px] font-bold text-white bg-white/10 active:bg-brand-gold active:text-brand-black border border-white/10">
                                    {{ $sizeRec->size }}
                                </button>
                            @else
                                <span class="py-1.5 rounded-md text-[10px] text-white/25 bg-white/[0.03] text-center line-through">
                                    {{ $sizeRec->size }}
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>

            <!-- Desktop Hover Quick-Size Bar -->
            <div class="absolute inset-x-3 bottom-3 z-20 translate-y-2 opacity-0 group-hover:translate-y-0 group-hover:opacity-100 transition-all duration-300 hidden sm:block">
                <div class="bg-brand-black/85 backdrop-blur-md border border-white/12 rounded-xl p-2.5 shadow-xl">
                    <p class="text-[9px] font-semibold tracking-[0.18em] uppercase text-white/60 text-center mb-2">
                        Añadir rápido · Selecciona talla
                    </p>
                    <div class="grid grid-cols-5 gap-1.5">
                        @foreach($sizes as $sizeRec)
                            @if($sizeRec->stock > 0)
                                <button type="button"
                                        @click.prevent.stop="Livewire.dispatch('quick-add-to-cart', { productId: {{ $product->id }}, size: '{{ $sizeRec->size }}' })"
                                        class="py-1.5 rounded-lg text-[11px] font-bold text-white bg-white/8 hover:bg-brand-gold hover:text-brand-black border border-white/10 hover:border-brand-gold transition-colors duration-200 cursor-pointer">
                                    {{ $sizeRec->size }}
                                </button>
                            @else
                                <span class="py-1.5 rounded-lg text-[11px] font-medium text-white/25 bg-white/[0.03] border border-white/5 text-center line-through cursor-not-allowed">
                                    {{ $sizeRec->size }}
                                </span>
                            @endif
                        @endforeach
                    </div>
                </div>
            </div>
        @endif
    </div>

    <!-- Product Metadata & Pricing -->
    <div class="p-3 sm:p-5 flex-1 flex flex-col justify-between gap-2.5 sm:gap-3.5">
        <div class="space-y-1 sm:space-y-1.5">
            <div class="flex items-center justify-between gap-1.5 text-[9px] sm:text-[10px] tracking-[0.14em] uppercase text-brand-black/50 font-semibold">
                <span class="truncate">{{ $product->brand }} · {{ $product->team }}</span>
                @if($product->championship)
                    <span class="hidden lg:inline text-brand-gold/90 truncate">{{ $product->championship }}</span>
                @endif
            </div>
            <h3 class="font-semibold text-brand-black text-[12.5px] sm:text-[14px] leading-snug line-clamp-2 group-hover:text-brand-gold transition-colors duration-300">
                <a href="{{ route('product', ['slug' => $product->slug]) }}" class="focus:outline-hidden">
                    {{ $product->name }}
                </a>
            </h3>
        </div>

        <div class="pt-2.5 sm:pt-3 border-t border-brand-black/[0.06] flex items-center justify-between gap-1.5">
            <div class="flex flex-wrap items-baseline gap-x-1.5 gap-y-0.5 tabular-nums min-w-0">
                <span class="font-serif text-[17px] sm:text-[21px] font-bold text-brand-black leading-none">
                    €{{ number_format((float) $product->price, 2, ',', '.') }}
                </span>
                @if($product->compare_at_price)
                    <span class="text-[10px] sm:text-xs text-brand-black/40 line-through">
                        €{{ number_format((float) $product->compare_at_price, 2, ',', '.') }}
                    </span>
                @endif
            </div>

            <a href="{{ route('product', ['slug' => $product->slug]) }}"
               class="inline-flex items-center justify-center w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-brand-black text-white group-hover:bg-brand-gold group-hover:text-brand-black transition-premium flex-none"
               aria-label="Ver detalles de {{ $product->name }}">
                <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4 transform group-hover:translate-x-0.5 transition-transform duration-300" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                </svg>
            </a>
        </div>
    </div>
</article>
