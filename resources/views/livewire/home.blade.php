@php
    $heroList = $heroProducts->values();
    $heroCount = max(1, $heroList->count());

    $editorialTitles = [
        0 => ['La Roja Reimagina', 'su Historia'],
        1 => ['Real Madrid', 'Edición Aurum'],
        2 => ['Orgullo Blaugrana', 'de Colección'],
    ];
@endphp

<div>
    <!-- =========================================================
         1. FULL-BLEED ASYMMETRIC EDITORIAL HERO (TOUCH SWIPEABLE)
    ========================================================== -->
    <section x-data="{
        activeSlide: 0,
        slidesCount: {{ $heroCount }},
        autoplayInterval: null,
        touchStartX: 0,
        init() {
            if (this.slidesCount > 1) {
                this.startAutoplay();
            }
        },
        startAutoplay() {
            this.autoplayInterval = setInterval(() => {
                this.activeSlide = (this.activeSlide + 1) % this.slidesCount;
            }, 6500);
        },
        prev() {
            this.activeSlide = (this.activeSlide - 1 + this.slidesCount) % this.slidesCount;
            this.resetAutoplay();
        },
        next() {
            this.activeSlide = (this.activeSlide + 1) % this.slidesCount;
            this.resetAutoplay();
        },
        setSlide(index) {
            this.activeSlide = index;
            this.resetAutoplay();
        },
        resetAutoplay() {
            clearInterval(this.autoplayInterval);
            if (this.slidesCount > 1) {
                this.startAutoplay();
            }
        },
        onTouchStart(e) {
            this.touchStartX = e.changedTouches[0].screenX;
        },
        onTouchEnd(e) {
            const diff = this.touchStartX - e.changedTouches[0].screenX;
            if (Math.abs(diff) > 45 && this.slidesCount > 1) {
                diff > 0 ? this.next() : this.prev();
            }
        }
    }"
    @touchstart.passive="onTouchStart($event)"
    @touchend.passive="onTouchEnd($event)"
    class="relative lg:min-h-[90vh] bg-brand-black text-white flex items-center overflow-hidden pt-24 pb-10 sm:pt-32 sm:pb-16 lg:pb-20">

        <!-- Ambient Luxury Studio Lighting -->
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute -top-24 right-1/4 w-[420px] sm:w-[620px] h-[420px] sm:h-[620px] bg-brand-gold/[0.09] rounded-full blur-[110px] sm:blur-[130px]"></div>
            <div class="absolute bottom-0 left-0 w-[300px] sm:w-[460px] h-[300px] sm:h-[460px] bg-brand-gold/[0.05] rounded-full blur-[100px]"></div>
            <div class="absolute inset-0 opacity-[0.04]" style="background-image: linear-gradient(to right, #ffffff 1px, transparent 1px), linear-gradient(to bottom, #ffffff 1px, transparent 1px); background-size: 72px 72px;"></div>
        </div>

        <div class="relative z-10 w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            @foreach($heroList as $index => $heroProduct)
                @php
                    $headline = $editorialTitles[$index] ?? [$heroProduct->team, 'Temporada ' . $heroProduct->season];
                    $discount = $heroProduct->discount_percentage;
                @endphp
                <div x-show="activeSlide === {{ $index }}"
                     x-transition:enter="transition ease-out duration-500"
                     x-transition:enter-start="opacity-0 translate-y-3"
                     x-transition:enter-end="opacity-100 translate-y-0"
                     @if($index > 0) style="display: none;" @endif
                     class="grid grid-cols-1 lg:grid-cols-12 gap-8 lg:gap-12 items-center">

                    <!-- Left Editorial Copy -->
                    <div class="lg:col-span-6 space-y-4 sm:space-y-6 text-left">
                        <div class="inline-flex items-center gap-2 px-3 py-1 sm:px-3.5 sm:py-1.5 rounded-full bg-white/[0.05] border border-white/12">
                            <span class="w-1.5 h-1.5 rounded-full bg-brand-gold"></span>
                            <span class="text-[10px] sm:text-[11px] font-semibold tracking-[0.18em] sm:tracking-[0.22em] text-brand-gold uppercase">
                                {{ $heroProduct->championship ?? 'Edición Oficial' }} · {{ $heroProduct->season }}
                            </span>
                        </div>

                        <h1 class="font-serif text-[38px] leading-[1.04] sm:text-6xl lg:text-[74px] font-semibold text-white tracking-[-0.02em]">
                            {{ $headline[0] }}
                            <span class="block text-brand-gold italic font-normal mt-0.5 sm:mt-1">{{ $headline[1] }}</span>
                        </h1>

                        <p class="text-white/65 text-sm sm:text-lg leading-relaxed max-w-xl font-light">
                            {{ $heroProduct->short_description ?: \Illuminate\Support\Str::limit(strip_tags($heroProduct->description), 140) }}
                        </p>

                        <!-- Price & Availability Row -->
                        <div class="flex flex-wrap items-center gap-3 sm:gap-5 pt-0.5 tabular-nums">
                            <div class="flex items-baseline gap-2.5 sm:gap-3">
                                <span class="font-serif text-3xl sm:text-4xl font-bold text-white">
                                    €{{ number_format((float) $heroProduct->price, 2, ',', '.') }}
                                </span>
                                @if($heroProduct->compare_at_price)
                                    <span class="text-sm sm:text-base text-white/35 line-through">
                                        €{{ number_format((float) $heroProduct->compare_at_price, 2, ',', '.') }}
                                    </span>
                                @endif
                            </div>
                            @if($discount)
                                <span class="px-2.5 py-0.5 sm:py-1 rounded-full bg-brand-promo/20 border border-brand-promo/40 text-red-300 text-[10px] sm:text-[11px] font-bold uppercase tracking-wider">
                                    -{{ $discount }}%
                                </span>
                            @endif
                            <span class="text-[11px] sm:text-xs text-white/45 uppercase tracking-[0.14em]">
                                {{ $heroProduct->brand }} · Flocado +15€
                            </span>
                        </div>

                        <!-- Mobile-Friendly CTAs -->
                        <div class="grid grid-cols-1 sm:flex sm:flex-wrap items-center gap-3 sm:gap-4 pt-1 sm:pt-2">
                            <a href="{{ route('product', ['slug' => $heroProduct->slug]) }}"
                               class="inline-flex items-center justify-center gap-2.5 px-7 sm:px-8 py-3.5 sm:py-4 bg-brand-gold hover:bg-brand-gold-light text-brand-black font-bold text-xs uppercase tracking-[0.18em] rounded-full transition-premium shadow-[0_12px_35px_rgba(201,162,75,0.28)]">
                                Comprar Equipación
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                                </svg>
                            </a>
                            <a href="{{ route('catalog') }}"
                               class="inline-flex items-center justify-center gap-2 px-7 py-3.5 sm:py-4 bg-white/[0.06] hover:bg-white/[0.12] border border-white/15 text-white font-semibold text-xs uppercase tracking-[0.18em] rounded-full transition-premium">
                                Explorar Catálogo
                            </a>
                        </div>
                    </div>

                    <!-- Right Studio Jersey Showcase -->
                    <div class="lg:col-span-6 flex justify-center lg:justify-end">
                        <div class="relative w-full max-w-[340px] sm:max-w-[440px] group">
                            <div class="hidden sm:block absolute -inset-3 rounded-[30px] border border-brand-gold/20 pointer-events-none"></div>

                            <div class="relative studio-frame rounded-3xl overflow-hidden border border-white/12 shadow-[0_24px_70px_rgba(0,0,0,0.75)]">
                                <a href="{{ route('product', ['slug' => $heroProduct->slug]) }}" class="block aspect-[4/5] overflow-hidden">
                                    <img src="{{ $heroProduct->cover_image }}"
                                         alt="{{ $heroProduct->name }}"
                                         class="w-full h-full object-cover object-center transform group-hover:scale-[1.04] transition-transform duration-700">
                                </a>

                                <!-- Top Floating Authenticity Tag -->
                                <div class="absolute top-3.5 left-3.5 right-3.5 sm:top-4 sm:left-4 sm:right-4 flex items-center justify-between pointer-events-none">
                                    <span class="px-2.5 sm:px-3 py-1 rounded-full bg-black/65 backdrop-blur-md border border-white/15 text-[9px] sm:text-[10px] font-bold tracking-[0.16em] uppercase text-brand-gold">
                                        {{ $heroProduct->brand }} Oficial
                                    </span>
                                    <span class="px-2.5 sm:px-3 py-1 rounded-full bg-black/65 backdrop-blur-md border border-white/15 text-[9px] sm:text-[10px] font-semibold tracking-wider text-white/80">
                                        Envío 24/48h
                                    </span>
                                </div>

                                <!-- Bottom Quick-Add Glass Strip -->
                                <div class="absolute inset-x-3 bottom-3 sm:inset-x-4 sm:bottom-4 bg-brand-black/88 backdrop-blur-xl border border-white/12 rounded-2xl p-3 sm:p-4">
                                    <div class="flex items-center justify-between gap-2 mb-2.5 sm:mb-3">
                                        <div class="min-w-0">
                                            <p class="text-[11px] sm:text-xs font-semibold text-white truncate">{{ $heroProduct->name }}</p>
                                            <p class="text-[10px] sm:text-[11px] text-white/50">Toca una talla para añadir</p>
                                        </div>
                                        <span class="font-serif text-base sm:text-lg font-bold text-brand-gold tabular-nums flex-none">
                                            €{{ number_format((float) $heroProduct->price, 2, ',', '.') }}
                                        </span>
                                    </div>
                                    <div class="grid grid-cols-5 gap-1.5">
                                        @foreach($heroProduct->sizes as $sizeRec)
                                            @if($sizeRec->stock > 0)
                                                <button type="button"
                                                        @click="Livewire.dispatch('quick-add-to-cart', { productId: {{ $heroProduct->id }}, size: '{{ $sizeRec->size }}' })"
                                                        class="py-2 sm:py-1.5 rounded-lg text-[11px] font-bold text-white bg-white/[0.08] hover:bg-brand-gold hover:text-brand-black active:bg-brand-gold active:text-brand-black border border-white/10 hover:border-brand-gold transition-colors cursor-pointer">
                                                    {{ $sizeRec->size }}
                                                </button>
                                            @else
                                                <span class="py-2 sm:py-1.5 rounded-lg text-[11px] text-white/25 bg-white/[0.03] border border-white/5 text-center line-through">
                                                    {{ $sizeRec->size }}
                                                </span>
                                            @endif
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach

            <!-- Bottom Slider Editorial Controls -->
            @if($heroCount > 1)
                <div class="mt-8 sm:mt-12 lg:mt-14 pt-5 sm:pt-6 border-t border-white/10 flex items-center justify-between gap-4">
                    <!-- Numbered Slide Tabs -->
                    <div class="flex items-center gap-3 sm:gap-6 flex-1 sm:flex-none">
                        @foreach($heroList as $index => $slideProd)
                            <button type="button"
                                    @click="setSlide({{ $index }})"
                                    class="group flex-1 sm:flex-none text-left space-y-1.5 sm:space-y-2 cursor-pointer focus:outline-hidden">
                                <div class="flex items-center gap-2 text-xs">
                                    <span class="font-mono font-bold transition-colors"
                                          :class="activeSlide === {{ $index }} ? 'text-brand-gold' : 'text-white/35 group-hover:text-white/70'">
                                        0{{ $index + 1 }}
                                    </span>
                                    <span class="hidden sm:inline font-medium tracking-wide transition-colors"
                                          :class="activeSlide === {{ $index }} ? 'text-white' : 'text-white/40 group-hover:text-white/70'">
                                        {{ $slideProd->team }}
                                    </span>
                                </div>
                                <div class="h-0.5 w-full sm:w-28 bg-white/15 rounded-full overflow-hidden">
                                    <div class="h-full bg-brand-gold transition-all duration-500"
                                         :class="activeSlide === {{ $index }} ? 'w-full' : 'w-0'"></div>
                                </div>
                            </button>
                        @endforeach
                    </div>

                    <!-- Prev / Next Arrows -->
                    <div class="flex items-center gap-2 flex-none">
                        <button type="button" @click="prev()"
                                class="w-10 h-10 sm:w-11 sm:h-11 rounded-full border border-white/15 bg-white/[0.04] hover:bg-brand-gold hover:border-brand-gold hover:text-brand-black text-white flex items-center justify-center transition-premium cursor-pointer"
                                aria-label="Equipación anterior">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5L8.25 12l7.5-7.5"/>
                            </svg>
                        </button>
                        <button type="button" @click="next()"
                                class="w-10 h-10 sm:w-11 sm:h-11 rounded-full border border-white/15 bg-white/[0.04] hover:bg-brand-gold hover:border-brand-gold hover:text-brand-black text-white flex items-center justify-center transition-premium cursor-pointer"
                                aria-label="Siguiente equipación">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                            </svg>
                        </button>
                    </div>
                </div>
            @endif
        </div>
    </section>

    <!-- =========================================================
         2. LUXURY BRANDS & GUARANTEES MARQUEE
    ========================================================== -->
    <div class="bg-brand-charcoal border-y border-white/[0.08] py-3.5 sm:py-4 overflow-hidden text-white/70">
        <div class="animate-marquee items-center gap-8 sm:gap-12 text-[11px] sm:text-xs font-semibold tracking-[0.22em] sm:tracking-[0.26em] uppercase whitespace-nowrap">
            @for($loop = 0; $loop < 2; $loop++)
                <span class="text-white font-serif text-sm sm:text-base tracking-[0.26em]">ADIDAS</span>
                <span class="text-brand-gold">◆</span>
                <span>Licencia 100% Oficial</span>
                <span class="text-brand-gold">◆</span>
                <span class="text-white font-serif text-sm sm:text-base tracking-[0.26em]">NIKE</span>
                <span class="text-brand-gold">◆</span>
                <span>Envío Express 24/48h España</span>
                <span class="text-brand-gold">◆</span>
                <span class="text-white font-serif text-sm sm:text-base tracking-[0.26em]">PUMA</span>
                <span class="text-brand-gold">◆</span>
                <span>Taller de Flocado Oficial</span>
                <span class="text-brand-gold">◆</span>
                <span>Envío Gratis +60€</span>
                <span class="text-brand-gold">◆</span>
            @endfor
        </div>
    </div>

    <!-- =========================================================
         3. CURATED PRODUCT SHELF (2-COL MOBILE GRID + FULL-WIDTH TABS)
    ========================================================== -->
    <section class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24"
             x-data="{ activeTab: 'featured' }">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 sm:gap-6 mb-8 sm:mb-12">
            <div>
                <span class="text-[10px] sm:text-[11px] font-bold tracking-[0.22em] text-brand-gold uppercase">Curación de Temporada</span>
                <h2 class="font-serif text-3xl sm:text-5xl font-bold text-brand-black mt-1.5 sm:mt-2 tracking-tight">
                    Equipaciones <span class="italic font-normal text-brand-gold">Icónicas</span>
                </h2>
            </div>

            <!-- Responsive Pill Tabs (Never overflows on 360px) -->
            <div class="grid grid-cols-3 sm:inline-flex p-1 sm:p-1.5 rounded-full bg-brand-stone/80 border border-brand-black/[0.06] w-full sm:w-fit">
                <button type="button"
                        @click="activeTab = 'featured'"
                        :class="activeTab === 'featured' ? 'bg-brand-black text-white shadow-sm' : 'text-brand-black/65 hover:text-brand-black'"
                        class="px-2 sm:px-5 py-2.5 sm:py-2 rounded-full text-[10px] sm:text-xs font-bold uppercase tracking-[0.1em] sm:tracking-[0.14em] transition-premium cursor-pointer truncate">
                    Destacados
                </button>
                <button type="button"
                        @click="activeTab = 'bestsellers'"
                        :class="activeTab === 'bestsellers' ? 'bg-brand-black text-white shadow-sm' : 'text-brand-black/65 hover:text-brand-black'"
                        class="px-2 sm:px-5 py-2.5 sm:py-2 rounded-full text-[10px] sm:text-xs font-bold uppercase tracking-[0.1em] sm:tracking-[0.14em] transition-premium cursor-pointer truncate">
                    Top Ventas
                </button>
                <button type="button"
                        @click="activeTab = 'new'"
                        :class="activeTab === 'new' ? 'bg-brand-black text-white shadow-sm' : 'text-brand-black/65 hover:text-brand-black'"
                        class="px-2 sm:px-5 py-2.5 sm:py-2 rounded-full text-[10px] sm:text-xs font-bold uppercase tracking-[0.1em] sm:tracking-[0.14em] transition-premium cursor-pointer truncate">
                    Novedades
                </button>
            </div>
        </div>

        <!-- Tab 1: Featured -->
        <div x-show="activeTab === 'featured'" x-transition.opacity.duration.300ms class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 lg:gap-7">
            @foreach($featuredProducts as $product)
                <x-store.product-card :product="$product" />
            @endforeach
        </div>

        <!-- Tab 2: Best Sellers -->
        <div x-show="activeTab === 'bestsellers'" x-transition.opacity.duration.300ms style="display: none;" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 lg:gap-7">
            @foreach($bestSellers as $product)
                <x-store.product-card :product="$product" />
            @endforeach
        </div>

        <!-- Tab 3: New Arrivals -->
        <div x-show="activeTab === 'new'" x-transition.opacity.duration.300ms style="display: none;" class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 lg:gap-7">
            @foreach($newProducts as $product)
                <x-store.product-card :product="$product" />
            @endforeach
        </div>

        <div class="mt-9 sm:mt-12 text-center">
            <a href="{{ route('catalog') }}"
               class="inline-flex items-center justify-center gap-2.5 w-full sm:w-auto px-8 py-4 rounded-full bg-brand-black hover:bg-brand-gold text-white hover:text-brand-black font-bold text-xs uppercase tracking-[0.18em] transition-premium">
                Ver Todo el Catálogo
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                </svg>
            </a>
        </div>
    </section>

    <!-- =========================================================
         4. EDITORIAL COLLECTIONS (2-COL MOBILE BENTO)
    ========================================================== -->
    <section class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 pb-14 sm:pb-20 lg:pb-24">
        <div class="flex flex-col sm:flex-row sm:items-end justify-between mb-7 sm:mb-10 gap-3">
            <div>
                <span class="text-[10px] sm:text-[11px] font-bold tracking-[0.22em] text-brand-gold uppercase">Explorar por Competición</span>
                <h2 class="font-serif text-3xl sm:text-5xl font-bold text-brand-black mt-1.5 tracking-tight">
                    Nuestras Colecciones
                </h2>
            </div>
            <a href="{{ route('catalog') }}" class="text-xs font-bold uppercase tracking-[0.16em] text-brand-black/70 hover:text-brand-gold inline-flex items-center gap-2 transition-colors">
                Ver todas las ligas
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6">
            @foreach($categories as $cat)
                <a href="{{ route('catalog', ['categoria' => $cat->slug]) }}"
                   class="group relative studio-frame h-[210px] sm:h-[300px] lg:h-[380px] rounded-2xl sm:rounded-3xl overflow-hidden border border-brand-black/10 shadow-md flex flex-col justify-between p-3.5 sm:p-6">
                    <img src="{{ $cat->image }}" alt="{{ $cat->name }}" loading="lazy"
                         class="absolute inset-0 w-full h-full object-cover object-center opacity-85 transform group-hover:scale-105 transition-transform duration-700">
                    <div class="absolute inset-0 bg-gradient-to-t from-black/95 via-black/35 to-black/20"></div>

                    <div class="relative z-10 flex items-center justify-between gap-2">
                        <span class="px-2 sm:px-3 py-0.5 sm:py-1 rounded-full bg-white/10 backdrop-blur-md border border-white/15 text-[9px] sm:text-[10px] font-semibold uppercase tracking-[0.12em] sm:tracking-[0.16em] text-white/85 truncate">
                            {{ $cat->products_count }} {{ $cat->products_count === 1 ? 'art.' : 'arts.' }}
                        </span>
                        <span class="w-7 h-7 sm:w-9 sm:h-9 rounded-full bg-white/10 backdrop-blur-md border border-white/15 flex items-center justify-center text-white group-hover:bg-brand-gold group-hover:text-brand-black group-hover:border-brand-gold transition-premium flex-none">
                            <svg class="w-3.5 h-3.5 sm:w-4 sm:h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M4.5 19.5l15-15m0 0H8.25m11.25 0v11.25"/>
                            </svg>
                        </span>
                    </div>

                    <div class="relative z-10 space-y-0.5 sm:space-y-1.5">
                        <span class="hidden sm:block text-[10px] text-brand-gold font-bold uppercase tracking-[0.22em]">Colección Oficial</span>
                        <h3 class="font-serif text-xl sm:text-3xl font-bold text-white group-hover:text-brand-gold-light transition-colors leading-tight">
                            {{ $cat->name }}
                        </h3>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- =========================================================
         5. ATELIER DE FLOCADO & PRIVILEGE CODE BANNER
    ========================================================== -->
    <section class="bg-brand-black text-white relative overflow-hidden">
        <div class="absolute inset-0 pointer-events-none">
            <div class="absolute top-0 right-0 w-[360px] sm:w-[520px] h-[360px] sm:h-[520px] bg-brand-gold/10 rounded-full blur-[110px]"></div>
            <div class="absolute bottom-0 left-1/4 w-[280px] sm:w-[380px] h-[280px] sm:h-[380px] bg-brand-gold/[0.06] rounded-full blur-[100px]"></div>
        </div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 lg:gap-12 items-center">
                <!-- Left Copy + Interactive Copy Coupon -->
                <div class="lg:col-span-7 space-y-5 sm:space-y-6" x-data="{ copied: false }">
                    <div class="inline-flex items-center gap-2 px-3 py-1.5 rounded-full bg-brand-gold/12 border border-brand-gold/30 text-brand-gold text-[10px] sm:text-[11px] font-bold uppercase tracking-[0.2em]">
                        Privilegio de Bienvenida
                    </div>
                    <h2 class="font-serif text-3xl sm:text-5xl lg:text-6xl font-bold leading-[1.08]">
                        Personaliza tu Dorsal & Ahorra <span class="text-brand-gold italic font-normal">10% Extra</span>
                    </h2>
                    <p class="text-white/65 text-sm sm:text-base leading-relaxed max-w-xl font-light">
                        Añade el nombre y número oficial de tus leyendas favoritas o tu propio dorsal en nuestro taller de estampación térmica profesional. Usa el código exclusivo y disfruta de envío gratis a partir de 60€.
                    </p>

                    <div class="flex flex-col sm:flex-row sm:flex-wrap items-stretch sm:items-center gap-3 sm:gap-4 pt-1">
                        <button type="button"
                                @click="navigator.clipboard?.writeText('ORO10'); copied = true; setTimeout(() => copied = false, 2500)"
                                class="inline-flex items-center justify-center gap-3 px-6 py-3.5 sm:py-4 rounded-full bg-white/[0.07] hover:bg-white/[0.12] border border-brand-gold/40 transition-premium cursor-pointer">
                            <span class="text-[11px] uppercase tracking-[0.18em] text-white/55">Código:</span>
                            <span class="font-mono text-base font-bold tracking-[0.22em] text-brand-gold">ORO10</span>
                            <span class="text-[11px] font-semibold px-2.5 py-0.5 rounded-full"
                                  :class="copied ? 'bg-emerald-500/20 text-emerald-300' : 'bg-brand-gold/20 text-brand-gold-light'"
                                  x-text="copied ? '¡Copiado!' : 'Copiar'"></span>
                        </button>

                        <a href="{{ route('catalog', ['rebajas' => 1]) }}"
                           class="inline-flex items-center justify-center gap-2 px-8 py-3.5 sm:py-4 rounded-full bg-brand-gold hover:bg-brand-gold-light text-brand-black font-bold text-xs uppercase tracking-[0.18em] transition-premium">
                            Ver Ofertas
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                            </svg>
                        </a>
                    </div>
                </div>

                <!-- Right Atelier Visual Card -->
                <div class="lg:col-span-5">
                    <div class="bg-brand-charcoal border border-white/12 rounded-3xl p-5 sm:p-8 relative overflow-hidden shadow-2xl">
                        <div class="flex items-center justify-between text-[10px] font-bold uppercase tracking-[0.2em] text-brand-gold mb-4 sm:mb-6">
                            <span>Atelier de Flocado Oficial</span>
                            <span class="text-white/45">+15,00 €</span>
                        </div>
                        <div class="rounded-2xl studio-frame border border-white/10 py-8 sm:py-10 px-4 sm:px-6 text-center space-y-1.5 sm:space-y-2 relative">
                            <span class="block text-[9px] sm:text-[10px] tracking-[0.3em] uppercase text-white/35">Estampación Oficial La Liga</span>
                            <p class="font-sans text-xl sm:text-3xl font-extrabold tracking-[0.22em] text-brand-gold-light uppercase">
                                CAMPEÓN
                            </p>
                            <p class="font-serif text-7xl sm:text-9xl font-bold leading-none text-white tracking-tight">
                                10
                            </p>
                            <div class="pt-3 sm:pt-4 flex items-center justify-center gap-3 text-[10px] sm:text-[11px] text-white/55">
                                <span>Tipografía Oficial</span>
                                <span class="text-brand-gold">•</span>
                                <span>Termosellado Pro</span>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- =========================================================
         6. CRAFTSMANSHIP & TRUST PILLARS (2x2 MOBILE GRID)
    ========================================================== -->
    <section class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 py-14 sm:py-20 border-b border-brand-black/[0.07]">
        <div class="grid grid-cols-2 lg:grid-cols-4 gap-3 sm:gap-6 lg:gap-8">
            <div class="bg-white rounded-2xl p-4 sm:p-6 border border-brand-black/[0.06] space-y-2.5 sm:space-y-3.5">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-brand-black text-brand-gold flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12.75L11.25 15 15 9.75m-3-7.036A11.959 11.959 0 013.598 6 11.99 11.99 0 003 9.749c0 5.592 3.824 10.29 9 11.623 5.176-1.332 9-6.03 9-11.622 0-1.31-.21-2.571-.598-3.751h-.152c-3.196 0-6.1-1.248-8.25-3.285z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-lg sm:text-xl font-bold text-brand-black">100% Oficial</h3>
                <p class="text-[11px] sm:text-xs text-brand-black/60 leading-relaxed">
                    Licencia auténtica Adidas, Nike y Puma con escudo en relieve.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-6 border border-brand-black/[0.06] space-y-2.5 sm:space-y-3.5">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-brand-black text-brand-gold flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 18.75a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h6m-9 0H3.375a1.125 1.125 0 01-1.125-1.125V14.25m17.25 4.5a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m3 0h1.125c.621 0 1.129-.504 1.09-1.124a17.902 17.902 0 00-3.213-9.193 2.056 2.056 0 00-1.58-.86H14.25M16.5 18.75h-2.25m0-11.177v-.958c0-.568-.422-1.048-.987-1.106a48.554 48.554 0 00-10.026 0 1.106 1.106 0 00-.987 1.106v7.635m12-6.677v6.677m0 4.5v-4.5m0 0h-12"/>
                    </svg>
                </div>
                <h3 class="font-serif text-lg sm:text-xl font-bold text-brand-black">Express 24/48h</h3>
                <p class="text-[11px] sm:text-xs text-brand-black/60 leading-relaxed">
                    Envío rápido desde Madrid con seguimiento y gratis desde 60€.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-6 border border-brand-black/[0.06] space-y-2.5 sm:space-y-3.5">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-brand-black text-brand-gold flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 18.75l-.813-2.846a4.5 4.5 0 00-3.09-3.09L2.25 12l2.846-.813a4.5 4.5 0 003.09-3.09L9 5.25l.813 2.846a4.5 4.5 0 003.09 3.09L15.75 12l-2.846.813a4.5 4.5 0 00-3.09 3.09z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-lg sm:text-xl font-bold text-brand-black">Flocado Pro</h3>
                <p class="text-[11px] sm:text-xs text-brand-black/60 leading-relaxed">
                    Estampación térmica oficial con nombre y número a medida.
                </p>
            </div>

            <div class="bg-white rounded-2xl p-4 sm:p-6 border border-brand-black/[0.06] space-y-2.5 sm:space-y-3.5">
                <div class="w-10 h-10 sm:w-11 sm:h-11 rounded-xl bg-brand-black text-brand-gold flex items-center justify-center">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M16.023 9.348h4.992v-.001M2.985 19.644v-4.992m0 0h4.992m-4.993 0l3.181 3.183a8.25 8.25 0 0013.803-3.7M4.031 9.865a8.25 8.25 0 0113.803-3.7l3.181 3.182m0-4.991v4.99"/>
                    </svg>
                </div>
                <h3 class="font-serif text-lg sm:text-xl font-bold text-brand-black">Cambios 14d</h3>
                <p class="text-[11px] sm:text-xs text-brand-black/60 leading-relaxed">
                    Cambios de talla sin complicaciones en prendas estándar.
                </p>
            </div>
        </div>
    </section>

    <!-- =========================================================
         7. VERIFIED FAN REVIEWS (SWIPEABLE SNAP CAROUSEL ON MOBILE)
    ========================================================== -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-14 sm:py-20 lg:py-24">
        <div class="flex flex-col md:flex-row md:items-end justify-between gap-5 mb-8 sm:mb-12">
            <div>
                <span class="text-[10px] sm:text-[11px] font-bold tracking-[0.22em] text-brand-gold uppercase">Comunidad Verificada</span>
                <h2 class="font-serif text-3xl sm:text-5xl font-bold text-brand-black mt-1.5 tracking-tight">
                    La Voz del Coleccionista
                </h2>
            </div>

            <!-- Aggregate Rating Summary -->
            <div class="inline-flex items-center gap-3.5 bg-white px-4 sm:px-5 py-3 sm:py-3.5 rounded-2xl border border-brand-black/[0.07] shadow-xs w-fit">
                <span class="font-serif text-2xl sm:text-3xl font-bold text-brand-black tabular-nums leading-none">{{ number_format($averageRating, 1, ',', '.') }}</span>
                <div class="space-y-0.5">
                    <x-store.star-rating :rating="$averageRating" size="w-3.5 h-3.5 sm:w-4 sm:h-4" />
                    <p class="text-[11px] text-brand-black/55">{{ $reviewsCount }} valoraciones verificadas</p>
                </div>
            </div>
        </div>

        <div class="flex overflow-x-auto snap-x snap-mandatory gap-4 -mx-4 px-4 pb-2 hide-scrollbar md:grid md:grid-cols-3 md:gap-7 md:mx-0 md:px-0 md:overflow-visible">
            @foreach($reviews as $rev)
                <article class="w-[84vw] max-w-[330px] flex-none snap-center md:w-auto md:max-w-none bg-white p-6 sm:p-7 rounded-3xl border border-brand-black/[0.06] shadow-[0_4px_20px_rgba(9,9,11,0.03)] flex flex-col justify-between gap-5 sm:gap-6">
                    <div class="space-y-4">
                        <div class="flex items-center justify-between gap-2">
                            <x-store.star-rating :rating="$rev->rating" size="w-4 h-4" />
                            <span class="inline-flex items-center gap-1 text-[10px] font-semibold uppercase tracking-wider text-emerald-700 bg-emerald-50 px-2.5 py-0.5 rounded-full">
                                <svg class="w-3 h-3" fill="currentColor" viewBox="0 0 20 20">
                                    <path fill-rule="evenodd" d="M16.704 4.153a.75.75 0 01.143 1.052l-8 10.5a.75.75 0 01-1.127.075l-4.5-4.5a.75.75 0 011.06-1.06l3.894 3.893 7.48-9.817a.75.75 0 011.05-.143z" clip-rule="evenodd"/>
                                </svg>
                                Verificada
                            </span>
                        </div>

                        <p class="text-sm text-brand-black/80 leading-relaxed font-normal">
                            “{{ $rev->comment }}”
                        </p>
                    </div>

                    <div class="pt-4 border-t border-brand-black/[0.06] flex items-center gap-3 min-w-0">
                        <div class="w-9 h-9 rounded-full bg-brand-black text-brand-gold flex items-center justify-center font-serif font-bold text-sm flex-none">
                            {{ mb_substr($rev->customer_name, 0, 1) }}
                        </div>
                        <div class="min-w-0">
                            <p class="text-sm font-bold text-brand-black truncate">{{ $rev->customer_name }}</p>
                            @if($rev->product)
                                <a href="{{ route('product', ['slug' => $rev->product->slug]) }}" class="text-[11px] text-brand-black/50 hover:text-brand-gold truncate block transition-colors">
                                    {{ $rev->product->team }} · {{ $rev->product->season }}
                                </a>
                            @endif
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
    </section>
</div>
