@php
    $discount = $product->discount_percentage;
@endphp

<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 pb-24 lg:pb-8"
     x-data="{ sizeGuideOpen: false, lightboxOpen: false, activeInfoTab: 'desc' }"
     x-effect="document.body.classList.toggle('overflow-hidden', sizeGuideOpen || lightboxOpen)">

    <!-- Breadcrumbs -->
    <nav class="flex items-center text-[10px] sm:text-[11px] font-semibold text-brand-black/45 uppercase tracking-[0.16em] gap-1.5 sm:gap-2 mb-4 sm:mb-8 overflow-x-auto hide-scrollbar whitespace-nowrap">
        <a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors">Inicio</a>
        <span>/</span>
        <a href="{{ route('catalog') }}" class="hover:text-brand-gold transition-colors">Catálogo</a>
        @if($product->category)
            <span>/</span>
            <a href="{{ route('catalog', ['categoria' => $product->category->slug]) }}" class="hover:text-brand-gold transition-colors">
                {{ $product->category->name }}
            </a>
        @endif
        <span>/</span>
        <span class="text-brand-black truncate">{{ $product->team }}</span>
    </nav>

    <!-- Main Two-Column Luxury Showcase -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-7 sm:gap-10 lg:gap-14 items-start">

        <!-- LEFT: Dark Studio Gallery (Full-Bleed on Mobile!) -->
        <div class="lg:col-span-7 flex flex-col gap-3 sm:gap-4 lg:sticky lg:top-32">
            <div class="relative studio-frame -mx-4 sm:mx-0 sm:rounded-3xl overflow-hidden sm:border sm:border-brand-black/10 aspect-[4/5] sm:aspect-square shadow-[0_16px_50px_rgba(9,9,11,0.12)] group cursor-zoom-in"
                 @click="lightboxOpen = true">
                <img src="{{ $activeImage }}"
                     alt="{{ $product->name }}"
                     class="w-full h-full object-cover object-center transform group-hover:scale-[1.04] transition-transform duration-700">

                <!-- Top Badges -->
                <div class="absolute top-4 left-4 sm:top-5 sm:left-5 flex flex-wrap gap-1.5 sm:gap-2 pointer-events-none">
                    @if($discount)
                        <span class="bg-brand-promo text-white text-[10px] font-bold tracking-[0.14em] px-2.5 sm:px-3 py-1 rounded-full uppercase shadow-md">
                            -{{ $discount }}%
                        </span>
                    @endif
                    @if($product->is_new)
                        <span class="bg-brand-gold text-brand-black text-[10px] font-bold tracking-[0.14em] px-2.5 sm:px-3 py-1 rounded-full uppercase shadow-md">
                            Nueva Temporada
                        </span>
                    @endif
                    @if($product->is_best_seller)
                        <span class="bg-black/65 backdrop-blur-md border border-white/15 text-brand-gold-light text-[10px] font-semibold tracking-[0.14em] px-2.5 sm:px-3 py-1 rounded-full uppercase">
                            Más Vendido
                        </span>
                    @endif
                </div>

                <!-- Zoom Hint -->
                <span class="absolute bottom-4 right-4 sm:bottom-5 sm:right-5 inline-flex items-center gap-1.5 px-3 py-1.5 sm:px-3.5 sm:py-2 rounded-full bg-black/65 backdrop-blur-md border border-white/15 text-white/85 text-[11px] font-medium pointer-events-none">
                    <svg class="w-4 h-4 text-brand-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607zM10.5 7.5v6m3-3h-6"/>
                    </svg>
                    Ampliar
                </span>
            </div>

            <!-- Thumbnails Strip -->
            @if(count($gallery) > 1)
                <div class="flex gap-2.5 sm:gap-3 overflow-x-auto hide-scrollbar pb-1">
                    @foreach($gallery as $img)
                        <button type="button"
                                wire:click="selectImage('{{ $img }}')"
                                class="w-16 h-20 sm:w-20 sm:h-24 studio-frame rounded-xl sm:rounded-2xl overflow-hidden flex-none border-2 transition-premium cursor-pointer {{ $activeImage === $img ? 'border-brand-gold shadow-md' : 'border-transparent opacity-65 hover:opacity-100' }}">
                            <img src="{{ $img }}" alt="Vista del producto" class="w-full h-full object-cover">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- RIGHT: Purchase & Atelier Panel -->
        <div class="lg:col-span-5 space-y-5 sm:space-y-6">

            <!-- Identity & Reviews Anchor -->
            <div class="space-y-2.5 sm:space-y-3">
                <div class="flex flex-wrap items-center justify-between gap-2">
                    <span class="text-[10px] sm:text-[11px] font-bold tracking-[0.18em] uppercase text-brand-gold">
                        {{ $product->brand }} · {{ $product->championship ?? $product->team }} · {{ $product->season }}
                    </span>
                    @if($reviewsCount > 0)
                        <a href="#opiniones" class="inline-flex items-center gap-1.5 text-xs text-brand-black/65 hover:text-brand-black transition-colors">
                            <x-store.star-rating :rating="$averageRating" size="w-3.5 h-3.5" />
                            <span class="font-semibold tabular-nums">({{ $reviewsCount }})</span>
                        </a>
                    @endif
                </div>

                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-brand-black leading-[1.1]">
                    {{ $product->name }}
                </h1>

                @if($product->short_description)
                    <p class="text-xs sm:text-sm text-brand-black/65 leading-relaxed">
                        {{ $product->short_description }}
                    </p>
                @endif
            </div>

            <!-- Dynamic Price Display -->
            <div class="py-4 sm:py-5 border-y border-brand-black/[0.08] flex flex-wrap items-baseline justify-between gap-3 tabular-nums">
                <div class="flex flex-wrap items-baseline gap-2.5 sm:gap-3">
                    <span class="font-serif text-3xl sm:text-4xl font-bold text-brand-black">
                        €{{ number_format($unitPrice, 2, ',', '.') }}
                    </span>
                    @if($product->compare_at_price && !$isPersonalized)
                        <span class="text-base sm:text-lg text-brand-black/35 line-through">
                            €{{ number_format((float) $product->compare_at_price, 2, ',', '.') }}
                        </span>
                    @endif
                    @if($isPersonalized)
                        <span class="text-[11px] font-semibold text-brand-gold bg-brand-gold/10 px-2.5 py-0.5 rounded-full">
                            Incl. Flocado (+{{ number_format($personalizationFee, 2, ',', '.') }} €)
                        </span>
                    @endif
                </div>

                <span class="text-[10px] sm:text-[11px] text-brand-black/45 uppercase tracking-wider">IVA incluido</span>
            </div>

            <!-- Size Selector + Real Stock Indicator + Size Guide Trigger -->
            <div class="space-y-3">
                <div class="flex items-center justify-between gap-2">
                    <div class="flex flex-wrap items-center gap-2">
                        <h3 class="text-xs font-bold uppercase tracking-[0.16em] text-brand-black">Talla</h3>
                        @if($selectedSize !== '')
                            @if($selectedSizeStock !== null && $selectedSizeStock <= 5 && $selectedSizeStock > 0)
                                <span class="inline-flex items-center gap-1 text-[10px] sm:text-[11px] font-semibold text-amber-700 bg-amber-100 px-2 py-0.5 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-amber-500 animate-pulse"></span>
                                    ¡Solo {{ $selectedSizeStock }} uds!
                                </span>
                            @elseif($selectedSizeStock !== null && $selectedSizeStock > 5)
                                <span class="inline-flex items-center gap-1 text-[10px] sm:text-[11px] font-semibold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded-full">
                                    <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span>
                                    En stock · 24/48h
                                </span>
                            @endif
                        @endif
                    </div>

                    <button type="button"
                            @click="sizeGuideOpen = true"
                            class="inline-flex items-center gap-1 text-xs font-semibold text-brand-black/65 hover:text-brand-gold transition-colors underline underline-offset-4 cursor-pointer flex-none">
                        <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 3.75v4.5m0-4.5h4.5m-4.5 0L9 9M3.75 20.25v-4.5m0 4.5h4.5m-4.5 0L9 15M20.25 3.75h-4.5m4.5 0v4.5m0-4.5L15 9m5.25 11.25h-4.5m4.5 0v-4.5m0 4.5L15 15"/>
                        </svg>
                        Guía de tallas
                    </button>
                </div>

                <div class="grid grid-cols-5 gap-2 sm:gap-2.5">
                    @foreach($product->sizes as $sizeRecord)
                        @php $hasStock = $sizeRecord->stock > 0; @endphp
                        <button type="button"
                                wire:click="{{ $hasStock ? "selectSize('" . $sizeRecord->size . "')" : '' }}"
                                @if(!$hasStock) disabled @endif
                                class="h-12 rounded-xl text-xs font-bold border transition-premium flex items-center justify-center {{ !$hasStock
                                    ? 'border-brand-black/[0.06] text-brand-black/25 bg-brand-stone/50 line-through cursor-not-allowed'
                                    : ($selectedSize === $sizeRecord->size
                                        ? 'bg-brand-black border-brand-black text-brand-gold shadow-md ring-2 ring-brand-gold/40 cursor-pointer'
                                        : 'bg-white border-brand-black/12 text-brand-black hover:border-brand-gold cursor-pointer') }}">
                            {{ $sizeRecord->size }}
                        </button>
                    @endforeach
                </div>
                @error('selectedSize')
                    <p class="text-xs text-brand-promo font-semibold">{{ $message }}</p>
                @enderror
            </div>

            <!-- Atelier Flocado Personalization + LIVE Back Preview -->
            <div class="bg-white rounded-2xl sm:rounded-3xl border border-brand-black/[0.07] p-4 sm:p-5 shadow-xs space-y-4">
                <label class="flex items-center justify-between gap-3 cursor-pointer">
                    <div class="flex items-center gap-3 min-w-0">
                        <input type="checkbox" wire:model.live="isPersonalized" class="accent-brand-gold w-5 h-5 rounded flex-none">
                        <div class="min-w-0">
                            <span class="text-xs sm:text-sm font-bold text-brand-black block">Personalizar con Flocado</span>
                            <span class="text-[11px] text-brand-black/50 block truncate">Tipografía oficial del club</span>
                        </div>
                    </div>
                    <span class="text-[11px] sm:text-xs font-bold text-brand-gold bg-brand-gold/10 px-2.5 py-1 rounded-full whitespace-nowrap flex-none">
                        +{{ number_format($personalizationFee, 2, ',', '.') }} €
                    </span>
                </label>

                <div x-show="$wire.isPersonalized" x-collapse class="space-y-4 pt-3 border-t border-brand-black/[0.07]">
                    <div class="grid grid-cols-12 gap-2.5 sm:gap-3">
                        <div class="col-span-8 space-y-1.5">
                            <label class="text-[10px] font-bold uppercase tracking-[0.14em] text-brand-black/55">Nombre espalda</label>
                            <input type="text" wire:model.live="customName" maxlength="16" placeholder="ej. BELLINGHAM"
                                   class="w-full bg-brand-ivory border border-brand-black/12 rounded-xl px-3 py-2.5 text-sm font-bold uppercase tracking-wider text-brand-black focus:outline-hidden focus:border-brand-gold">
                            @error('customName') <span class="text-[11px] text-brand-promo">{{ $message }}</span> @enderror
                        </div>
                        <div class="col-span-4 space-y-1.5">
                            <label class="text-[10px] font-bold uppercase tracking-[0.14em] text-brand-black/55">Dorsal</label>
                            <input type="number" wire:model.live="customNumber" placeholder="10" min="1" max="99"
                                   class="w-full bg-brand-ivory border border-brand-black/12 rounded-xl px-2.5 py-2.5 text-sm font-bold text-center text-brand-black focus:outline-hidden focus:border-brand-gold">
                            @error('customNumber') <span class="text-[11px] text-brand-promo">{{ $message }}</span> @enderror
                        </div>
                    </div>

                    <!-- Live Back-of-Jersey Visual Preview -->
                    <div class="studio-frame rounded-2xl p-4 sm:p-5 text-center border border-white/10 relative overflow-hidden">
                        <span class="block text-[9px] font-bold uppercase tracking-[0.26em] text-brand-gold/75 mb-1.5">
                            Vista previa · Espalda
                        </span>
                        <p class="font-sans text-base sm:text-lg font-extrabold uppercase tracking-[0.22em] text-brand-gold-light min-h-[24px] truncate"
                           x-text="($wire.customName || 'TU NOMBRE').toUpperCase()"></p>
                        <p class="font-serif text-5xl sm:text-6xl font-bold text-white leading-none mt-1 tabular-nums"
                           x-text="$wire.customNumber || '10'"></p>
                        <p class="text-[10px] text-white/40 mt-2.5">
                            Las prendas personalizadas no admiten devolución salvo defecto.
                        </p>
                    </div>
                </div>
            </div>

            <!-- Quantity + Action Buttons -->
            <div class="space-y-3 pt-1">
                <div class="flex items-stretch gap-2.5 sm:gap-3">
                    <div class="inline-flex items-center bg-white border border-brand-black/12 rounded-xl overflow-hidden flex-none">
                        <button type="button" wire:click="decrementQuantity"
                                class="w-11 h-12 sm:h-auto flex items-center justify-center text-brand-black/70 hover:bg-brand-ivory text-lg font-bold transition-colors cursor-pointer"
                                aria-label="Disminuir cantidad">−</button>
                        <span class="w-9 text-center text-sm font-bold text-brand-black tabular-nums">{{ $quantity }}</span>
                        <button type="button" wire:click="incrementQuantity"
                                class="w-11 h-12 sm:h-auto flex items-center justify-center text-brand-black/70 hover:bg-brand-ivory text-lg font-bold transition-colors cursor-pointer"
                                aria-label="Aumentar cantidad">+</button>
                    </div>

                    <button type="button"
                            wire:click="addToCart"
                            wire:loading.attr="disabled"
                            class="flex-1 py-3.5 sm:py-4 px-4 sm:px-6 bg-brand-black hover:bg-brand-charcoal text-white font-bold text-xs uppercase tracking-[0.16em] rounded-xl transition-premium shadow-lg shadow-brand-black/15 cursor-pointer flex items-center justify-center gap-2">
                        <svg class="w-4 h-4 text-brand-gold flex-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                        </svg>
                        <span>Añadir</span>
                    </button>
                </div>

                <button type="button"
                        wire:click="buyNow"
                        wire:loading.attr="disabled"
                        class="w-full py-3.5 sm:py-4 bg-brand-gold hover:bg-brand-gold-light text-brand-black font-bold text-xs uppercase tracking-[0.16em] rounded-xl transition-premium shadow-md shadow-brand-gold/15 cursor-pointer">
                    Comprar Ahora · Pago Express Stripe
                </button>
            </div>

            @if($successMessage)
                <div class="bg-emerald-50 border border-emerald-200 text-emerald-800 text-xs font-medium px-4 py-3 rounded-xl flex items-center justify-between gap-2">
                    <span>{{ $successMessage }}</span>
                    <button type="button" @click="cartOpen = true" class="underline font-bold uppercase tracking-wider cursor-pointer flex-none">
                        Ver bolsa
                    </button>
                </div>
            @endif

            <!-- Express Trust Strip -->
            <div class="grid grid-cols-3 gap-2 pt-1">
                <div class="bg-white rounded-2xl p-2.5 sm:p-3 border border-brand-black/[0.06] text-center space-y-0.5">
                    <p class="text-[11px] font-bold text-brand-black">24/48h</p>
                    <p class="text-[9px] sm:text-[10px] text-brand-black/50">Envío Express</p>
                </div>
                <div class="bg-white rounded-2xl p-2.5 sm:p-3 border border-brand-black/[0.06] text-center space-y-0.5">
                    <p class="text-[11px] font-bold text-brand-black">Gratis +60€</p>
                    <p class="text-[9px] sm:text-[10px] text-brand-black/50">Sin sorpresas</p>
                </div>
                <div class="bg-white rounded-2xl p-2.5 sm:p-3 border border-brand-black/[0.06] text-center space-y-0.5">
                    <p class="text-[11px] font-bold text-brand-black">14 Días</p>
                    <p class="text-[9px] sm:text-[10px] text-brand-black/50">Cambios</p>
                </div>
            </div>

            <!-- Structured Info Accordions -->
            <div class="border-t border-brand-black/[0.08] divide-y divide-brand-black/[0.08] pt-1">
                <div class="py-4">
                    <button type="button" @click="activeInfoTab = activeInfoTab === 'desc' ? null : 'desc'"
                            class="w-full flex items-center justify-between text-xs font-bold uppercase tracking-[0.16em] text-brand-black cursor-pointer">
                        <span>Descripción & Historia</span>
                        <span class="text-brand-gold text-base" x-text="activeInfoTab === 'desc' ? '−' : '+'"></span>
                    </button>
                    <div x-show="activeInfoTab === 'desc'" x-collapse class="pt-3 text-sm text-brand-black/70 leading-relaxed prose prose-sm max-w-none">
                        {!! $product->description !!}
                    </div>
                </div>

                <div class="py-4">
                    <button type="button" @click="activeInfoTab = activeInfoTab === 'tech' ? null : 'tech'"
                            class="w-full flex items-center justify-between text-xs font-bold uppercase tracking-[0.16em] text-brand-black cursor-pointer">
                        <span>Detalles Técnicos & Cuidados</span>
                        <span class="text-brand-gold text-base" x-text="activeInfoTab === 'tech' ? '−' : '+'"></span>
                    </button>
                    <div x-show="activeInfoTab === 'tech'" x-collapse style="display: none;" class="pt-3 text-xs text-brand-black/70 space-y-2 leading-relaxed">
                        <p>• <strong>Referencia SKU:</strong> {{ $product->sku }}</p>
                        <p>• <strong>Tejido:</strong> 100% poliéster técnico reciclado de alta transpirabilidad.</p>
                        <p>• <strong>Cuidado:</strong> Lavar del revés en agua fría (máx. 30°C). No usar secadora ni planchar sobre el escudo o el flocado.</p>
                    </div>
                </div>

                <div class="py-4">
                    <button type="button" @click="activeInfoTab = activeInfoTab === 'ship' ? null : 'ship'"
                            class="w-full flex items-center justify-between text-xs font-bold uppercase tracking-[0.16em] text-brand-black cursor-pointer">
                        <span>Envíos & Devoluciones</span>
                        <span class="text-brand-gold text-base" x-text="activeInfoTab === 'ship' ? '−' : '+'"></span>
                    </button>
                    <div x-show="activeInfoTab === 'ship'" x-collapse style="display: none;" class="pt-3 text-xs text-brand-black/70 space-y-2 leading-relaxed">
                        <p>• Envío Express a toda España Peninsular en <strong>24/48 horas laborables</strong>.</p>
                        <p>• <strong>Envío gratuito</strong> a partir de 60 € (4,99 € en pedidos inferiores).</p>
                        <p>• Devoluciones y cambios de talla disponibles durante 14 días naturales en prendas sin flocado personalizado.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Reviews Section -->
    <section id="opiniones" class="mt-14 sm:mt-20 pt-10 sm:pt-14 border-t border-brand-black/[0.08]">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-4 mb-8 sm:mb-10">
            <div>
                <span class="text-[10px] sm:text-[11px] font-bold tracking-[0.22em] text-brand-gold uppercase">Valoraciones Verificadas</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-brand-black mt-1">Opiniones de Clientes</h2>
            </div>

            @if($reviewsCount > 0)
                <div class="inline-flex items-center gap-3 bg-white px-4 py-2.5 rounded-2xl border border-brand-black/[0.07] w-fit">
                    <span class="font-serif text-2xl font-bold text-brand-black tabular-nums">{{ number_format($averageRating, 1, ',', '.') }}</span>
                    <x-store.star-rating :rating="$averageRating" size="w-4 h-4" />
                    <span class="text-xs text-brand-black/50">{{ $reviewsCount }} {{ $reviewsCount === 1 ? 'opinión' : 'opiniones' }}</span>
                </div>
            @endif
        </div>

        @if($reviewsCount > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-4 sm:gap-6">
                @foreach($product->reviews as $rev)
                    <div class="bg-white p-5 sm:p-6 rounded-2xl sm:rounded-3xl border border-brand-black/[0.06] shadow-xs space-y-3">
                        <div class="flex justify-between items-center gap-2">
                            <div class="flex items-center gap-2.5">
                                <span class="w-8 h-8 rounded-full bg-brand-black text-brand-gold font-serif font-bold text-xs flex items-center justify-center">
                                    {{ mb_substr($rev->customer_name, 0, 1) }}
                                </span>
                                <span class="text-sm font-bold text-brand-black">{{ $rev->customer_name }}</span>
                            </div>
                            <x-store.star-rating :rating="$rev->rating" size="w-3.5 h-3.5" />
                        </div>
                        <p class="text-sm text-brand-black/75 leading-relaxed">
                            “{{ $rev->comment }}”
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <div class="bg-white rounded-3xl border border-brand-black/[0.06] p-8 sm:p-10 text-center">
                <p class="text-sm text-brand-black/55">Aún no hay valoraciones para esta camiseta. Sé el primero en estrenarla.</p>
            </div>
        @endif
    </section>

    <!-- Similar Products (2-col on Mobile!) -->
    @if($similarProducts->count() > 0)
        <section class="mt-14 sm:mt-20 pt-10 sm:pt-14 border-t border-brand-black/[0.08]">
            <div class="flex items-end justify-between gap-4 mb-7 sm:mb-10">
                <div>
                    <span class="text-[10px] sm:text-[11px] font-bold tracking-[0.22em] text-brand-gold uppercase">También te puede interesar</span>
                    <h2 class="font-serif text-3xl sm:text-4xl font-bold text-brand-black mt-1">Similares</h2>
                </div>
                <a href="{{ route('catalog') }}" class="text-xs font-bold uppercase tracking-[0.14em] text-brand-black/65 hover:text-brand-gold transition-colors flex-none">
                    Ver todo →
                </a>
            </div>

            <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
                @foreach($similarProducts as $prod)
                    <x-store.product-card :product="$prod" />
                @endforeach
            </div>
        </section>
    @endif

    <!-- Mobile Sticky Bottom Purchase Bar (With iOS Safe Area) -->
    <div class="fixed bottom-0 inset-x-0 z-30 lg:hidden bg-brand-black/95 backdrop-blur-xl border-t border-white/10 px-4 pt-3 safe-pb flex items-center justify-between gap-3 shadow-[0_-10px_30px_rgba(0,0,0,0.25)]">
        <div class="tabular-nums min-w-0">
            <p class="text-[10px] uppercase tracking-wider text-white/55 truncate">
                {{ $selectedSize ? 'Talla ' . $selectedSize : 'Selecciona talla' }}
            </p>
            <p class="font-serif text-2xl font-bold text-brand-gold leading-none">€{{ number_format($unitPrice, 2, ',', '.') }}</p>
        </div>
        <button type="button" wire:click="addToCart"
                class="flex-1 max-w-[220px] py-3.5 px-4 bg-brand-gold active:bg-brand-gold-light text-brand-black font-bold text-xs uppercase tracking-[0.16em] rounded-xl cursor-pointer">
            Añadir a la Bolsa
        </button>
    </div>

    <!-- Interactive Size Guide Modal -->
    <div class="fixed inset-0 z-50 flex items-end sm:items-center justify-center sm:p-4"
         x-show="sizeGuideOpen"
         x-transition.opacity.duration.200ms
         style="display: none;">
        <div class="fixed inset-0 bg-brand-black/75 backdrop-blur-xs" @click="sizeGuideOpen = false"></div>
        <div class="relative z-10 w-full sm:max-w-lg bg-white rounded-t-3xl sm:rounded-3xl p-5 sm:p-8 shadow-2xl border border-brand-black/10 space-y-5 max-h-[88vh] overflow-y-auto safe-pb">
            <div class="flex items-center justify-between border-b border-brand-black/[0.08] pb-4">
                <div>
                    <span class="text-[10px] font-bold uppercase tracking-[0.2em] text-brand-gold">Medidas Oficiales (cm)</span>
                    <h3 class="font-serif text-2xl font-bold text-brand-black">Guía de Tallas</h3>
                </div>
                <button type="button" @click="sizeGuideOpen = false" class="w-10 h-10 -mr-2 rounded-full flex items-center justify-center text-brand-black/60 active:bg-brand-ivory cursor-pointer">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-xs text-left tabular-nums">
                    <thead>
                        <tr class="border-b border-brand-black/10 text-[10px] uppercase tracking-wider text-brand-black/50">
                            <th class="py-2.5 pr-3">Talla</th>
                            <th class="py-2.5 px-2">Pecho (cm)</th>
                            <th class="py-2.5 px-2">Largo (cm)</th>
                            <th class="py-2.5 pl-2">Altura rec.</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-brand-black/[0.06] text-brand-black/80">
                        <tr><td class="py-2.5 pr-3 font-bold">S</td><td class="py-2.5 px-2">88 – 96</td><td class="py-2.5 px-2">70</td><td class="py-2.5 pl-2">165 – 173 cm</td></tr>
                        <tr><td class="py-2.5 pr-3 font-bold">M</td><td class="py-2.5 px-2">96 – 104</td><td class="py-2.5 px-2">72</td><td class="py-2.5 pl-2">173 – 180 cm</td></tr>
                        <tr><td class="py-2.5 pr-3 font-bold">L</td><td class="py-2.5 px-2">104 – 112</td><td class="py-2.5 px-2">75</td><td class="py-2.5 pl-2">180 – 186 cm</td></tr>
                        <tr><td class="py-2.5 pr-3 font-bold">XL</td><td class="py-2.5 px-2">112 – 122</td><td class="py-2.5 px-2">78</td><td class="py-2.5 pl-2">186 – 192 cm</td></tr>
                        <tr><td class="py-2.5 pr-3 font-bold">XXL</td><td class="py-2.5 px-2">122 – 132</td><td class="py-2.5 px-2">81</td><td class="py-2.5 pl-2">192+ cm</td></tr>
                    </tbody>
                </table>
            </div>

            <p class="text-xs text-brand-black/60 bg-brand-ivory p-3.5 rounded-xl leading-relaxed">
                <strong>Consejo de ajuste:</strong> Corte atlético oficial. Si estás entre dos tallas, elige la superior.
            </p>
        </div>
    </div>

    <!-- Image Zoom Lightbox Modal -->
    <div class="fixed inset-0 z-50 flex items-center justify-center p-3 sm:p-4"
         x-show="lightboxOpen"
         x-transition.opacity.duration.200ms
         @keydown.escape.window="lightboxOpen = false"
         style="display: none;">
        <div class="fixed inset-0 bg-brand-black/95 backdrop-blur-md" @click="lightboxOpen = false"></div>
        <button type="button" @click="lightboxOpen = false"
                class="fixed top-4 right-4 sm:top-6 sm:right-6 z-20 w-11 h-11 rounded-full bg-white/15 hover:bg-brand-gold text-white hover:text-brand-black flex items-center justify-center transition-colors cursor-pointer"
                aria-label="Cerrar zoom">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
            </svg>
        </button>
        <div class="relative z-10 max-w-3xl w-full max-h-[85vh] studio-frame rounded-2xl sm:rounded-3xl overflow-hidden border border-white/15 shadow-2xl">
            <img src="{{ $activeImage }}" alt="{{ $product->name }}" class="w-full h-full max-h-[85vh] object-contain">
        </div>
    </div>
</div>
