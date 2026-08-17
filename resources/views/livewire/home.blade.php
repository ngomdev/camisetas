<div class="space-y-24 -mt-24">
    
    <!-- Hero Section con Slider Dinámico -->
    <section x-data="{ 
        activeSlide: 0,
        slidesCount: 3,
        autoplayInterval: null,
        init() {
            this.autoplayInterval = setInterval(() => {
                this.activeSlide = (this.activeSlide + 1) % this.slidesCount;
            }, 6000);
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
            this.init();
        }
    }" class="relative min-h-screen bg-brand-black flex items-center justify-center overflow-hidden">
        
        <!-- Background Decoratives -->
        <div class="absolute inset-0 bg-radial-[circle_at_50%_120%] from-brand-gold/15 via-transparent to-transparent opacity-60"></div>
        <div class="absolute top-1/4 left-1/4 w-96 h-96 bg-brand-gold/5 rounded-full blur-3xl animate-pulse"></div>

        <!-- Slides Container -->
        <div class="w-full max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-32 relative z-10 min-h-[600px] flex items-center">
            
            <!-- Slide 1: España -->
            <div x-show="activeSlide === 0" 
                 x-transition:enter="transition ease-out duration-700 transform"
                 x-transition:enter-start="opacity-0 translate-x-8 scale-95"
                 x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                 x-transition:leave="transition ease-in duration-300 transform absolute inset-x-4 sm:inset-x-6 lg:inset-x-8"
                 x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                 x-transition:leave-end="opacity-0 -translate-x-8 scale-95"
                 class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center w-full">
                
                <!-- Text -->
                <div class="flex flex-col gap-6 text-left max-w-xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/5 border border-white/10 rounded-full w-fit">
                        <span class="w-2 h-2 bg-brand-gold rounded-full animate-ping"></span>
                        <span class="text-xs font-semibold tracking-wider text-brand-gold uppercase">Selección Nacional 2024/2026</span>
                    </div>
                    <h1 class="font-serif text-5xl sm:text-6xl lg:text-7xl font-bold text-white tracking-tight leading-[1.1]">
                        La Roja Reimagina su <span class="text-brand-gold font-normal italic">Historia</span>
                    </h1>
                    <p class="text-white/60 text-lg leading-relaxed font-light">
                        Viste la primera equipación de la Selección Española con acabados de coleccionista. Tejido ultra transpirable y escudo termosellado en relieve.
                    </p>
                    <div class="flex flex-wrap gap-4 mt-4">
                        <a href="{{ route('product', ['slug' => 'camiseta-espana-primera-equipacion-2024-2026']) }}" 
                           class="px-8 py-4 bg-brand-cta hover:bg-brand-cta/90 text-brand-black font-bold rounded-lg transition-premium shadow-lg shadow-brand-cta/15 hover:scale-[1.02] active:scale-[0.98]">
                            Comprar ahora
                        </a>
                        <a href="{{ route('catalog', ['category' => 'selecciones-nacionales']) }}" 
                           class="px-8 py-4 bg-white/5 hover:bg-white/10 border border-white/15 text-white font-semibold rounded-lg transition-premium hover:scale-[1.02]">
                            Ver selección
                        </a>
                    </div>
                </div>

                <!-- Image -->
                <div class="relative flex justify-center lg:justify-end">
                    <div class="relative w-full max-w-md group">
                        <div class="absolute inset-0 bg-white/5 backdrop-blur-md border border-white/10 rounded-3xl -rotate-6 scale-95 transition-transform group-hover:rotate-0 duration-700"></div>
                        <div class="absolute inset-0 bg-brand-gold/5 rounded-3xl rotate-3 scale-95 transition-transform group-hover:rotate-0 duration-700"></div>
                        
                        <div class="relative bg-brand-black/60 border border-white/10 p-6 rounded-3xl shadow-2xl overflow-hidden">
                            <img src="/images/products/espana.png" alt="Camiseta España" 
                                 class="w-full h-auto object-cover transform hover:scale-105 transition-transform duration-700">
                            
                            <div class="mt-4 flex items-center justify-between">
                                <div>
                                    <h3 class="text-white font-semibold text-sm">España Primera Equipación</h3>
                                    <span class="text-xs text-brand-gold">Euro 2024 Campeones</span>
                                </div>
                                <span class="text-white font-serif font-bold text-lg">€89,99</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Slide 2: Real Madrid -->
            <div x-show="activeSlide === 1" 
                 x-transition:enter="transition ease-out duration-700 transform"
                 x-transition:enter-start="opacity-0 translate-x-8 scale-95"
                 x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                 x-transition:leave="transition ease-in duration-300 transform absolute inset-x-4 sm:inset-x-6 lg:inset-x-8"
                 x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                 x-transition:leave-end="opacity-0 -translate-x-8 scale-95"
                 class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center w-full"
                 style="display: none;">
                
                <!-- Text -->
                <div class="flex flex-col gap-6 text-left max-w-xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/5 border border-white/10 rounded-full w-fit">
                        <span class="w-2 h-2 bg-brand-gold rounded-full animate-ping"></span>
                        <span class="text-xs font-semibold tracking-wider text-brand-gold uppercase">Edición Coleccionista 2025/2026</span>
                    </div>
                    <h1 class="font-serif text-5xl sm:text-6xl lg:text-7xl font-bold text-white tracking-tight leading-[1.1]">
                        Real Madrid Especial <span class="text-brand-gold font-normal italic">Aurum</span>
                    </h1>
                    <p class="text-white/60 text-lg leading-relaxed font-light">
                        La elegancia del club blanco fusionada con detalles metálicos en oro puro. Un diseño atemporal para los amantes de la historia madridista.
                    </p>
                    <div class="flex flex-wrap gap-4 mt-4">
                        <a href="{{ route('product', ['slug' => 'camiseta-real-madrid-edicion-especial-aurum-2025-2026']) }}" 
                           class="px-8 py-4 bg-brand-cta hover:bg-brand-cta/90 text-brand-black font-bold rounded-lg transition-premium shadow-lg shadow-brand-cta/15 hover:scale-[1.02] active:scale-[0.98]">
                            Comprar ahora
                        </a>
                        <a href="{{ route('catalog', ['category' => 'la-liga']) }}" 
                           class="px-8 py-4 bg-white/5 hover:bg-white/10 border border-white/15 text-white font-semibold rounded-lg transition-premium hover:scale-[1.02]">
                            Colección La Liga
                        </a>
                    </div>
                </div>

                <!-- Image -->
                <div class="relative flex justify-center lg:justify-end">
                    <div class="relative w-full max-w-md group">
                        <div class="absolute inset-0 bg-white/5 backdrop-blur-md border border-white/10 rounded-3xl -rotate-6 scale-95 transition-transform group-hover:rotate-0 duration-700"></div>
                        <div class="absolute inset-0 bg-brand-gold/5 rounded-3xl rotate-3 scale-95 transition-transform group-hover:rotate-0 duration-700"></div>
                        
                        <div class="relative bg-brand-black/60 border border-white/10 p-6 rounded-3xl shadow-2xl overflow-hidden">
                            <img src="/images/products/real_madrid.png" alt="Camiseta Real Madrid Aurum" 
                                 class="w-full h-auto object-cover transform hover:scale-105 transition-transform duration-700">
                            
                            <div class="mt-4 flex items-center justify-between">
                                <div>
                                    <h3 class="text-white font-semibold text-sm">Real Madrid Especial Aurum</h3>
                                    <span class="text-xs text-brand-gold">Edición Limitada</span>
                                </div>
                                <span class="text-white font-serif font-bold text-lg">€109,99</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

            <!-- Slide 3: FC Barcelona -->
            <div x-show="activeSlide === 2" 
                 x-transition:enter="transition ease-out duration-700 transform"
                 x-transition:enter-start="opacity-0 translate-x-8 scale-95"
                 x-transition:enter-end="opacity-100 translate-x-0 scale-100"
                 x-transition:leave="transition ease-in duration-300 transform absolute inset-x-4 sm:inset-x-6 lg:inset-x-8"
                 x-transition:leave-start="opacity-100 translate-x-0 scale-100"
                 x-transition:leave-end="opacity-0 -translate-x-8 scale-95"
                 class="grid grid-cols-1 lg:grid-cols-2 gap-16 items-center w-full"
                 style="display: none;">
                
                <!-- Text -->
                <div class="flex flex-col gap-6 text-left max-w-xl">
                    <div class="inline-flex items-center gap-2 px-3 py-1 bg-white/5 border border-white/10 rounded-full w-fit">
                        <span class="w-2 h-2 bg-brand-gold rounded-full animate-ping"></span>
                        <span class="text-xs font-semibold tracking-wider text-brand-gold uppercase">Nueva Temporada 2025/2026</span>
                    </div>
                    <h1 class="font-serif text-5xl sm:text-6xl lg:text-7xl font-bold text-white tracking-tight leading-[1.1]">
                        Orgullo Blaugrana de <span class="text-brand-gold font-normal italic">Lujo</span>
                    </h1>
                    <p class="text-white/60 text-lg leading-relaxed font-light">
                        El orgullo azulgrana reimaginado con ribetes dorados y tecnología textil avanzada. Cómodo, elegante e ideal para el juego o el coleccionismo.
                    </p>
                    <div class="flex flex-wrap gap-4 mt-4">
                        <a href="{{ route('product', ['slug' => 'camiseta-fc-barcelona-primera-equipacion-2025-2026']) }}" 
                           class="px-8 py-4 bg-brand-cta hover:bg-brand-cta/90 text-brand-black font-bold rounded-lg transition-premium shadow-lg shadow-brand-cta/15 hover:scale-[1.02] active:scale-[0.98]">
                            Comprar ahora
                        </a>
                        <a href="{{ route('catalog', ['category' => 'la-liga']) }}" 
                           class="px-8 py-4 bg-white/5 hover:bg-white/10 border border-white/15 text-white font-semibold rounded-lg transition-premium hover:scale-[1.02]">
                            Colección La Liga
                        </a>
                    </div>
                </div>

                <!-- Image -->
                <div class="relative flex justify-center lg:justify-end">
                    <div class="relative w-full max-w-md group">
                        <div class="absolute inset-0 bg-white/5 backdrop-blur-md border border-white/10 rounded-3xl -rotate-6 scale-95 transition-transform group-hover:rotate-0 duration-700"></div>
                        <div class="absolute inset-0 bg-brand-gold/5 rounded-3xl rotate-3 scale-95 transition-transform group-hover:rotate-0 duration-700"></div>
                        
                        <div class="relative bg-brand-black/60 border border-white/10 p-6 rounded-3xl shadow-2xl overflow-hidden">
                            <img src="/images/products/barcelona.png" alt="Camiseta Barcelona" 
                                 class="w-full h-auto object-cover transform hover:scale-105 transition-transform duration-700">
                            
                            <div class="mt-4 flex items-center justify-between">
                                <div>
                                    <h3 class="text-white font-semibold text-sm">FC Barcelona Primera Equipación</h3>
                                    <span class="text-xs text-brand-gold">Edición Especial</span>
                                </div>
                                <span class="text-white font-serif font-bold text-lg">€99,99</span>
                            </div>
                        </div>
                    </div>
                </div>

            </div>

        </div>

        <!-- Navigation Arrows -->
        <button @click="prev()" class="absolute left-4 top-1/2 -translate-y-1/2 z-20 p-3 rounded-full backdrop-blur-md bg-white/5 border border-white/10 text-white hover:bg-brand-gold hover:text-brand-black transition-premium focus:outline-hidden" aria-label="Anterior">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
        </button>
        <button @click="next()" class="absolute right-4 top-1/2 -translate-y-1/2 z-20 p-3 rounded-full backdrop-blur-md bg-white/5 border border-white/10 text-white hover:bg-brand-gold hover:text-brand-black transition-premium focus:outline-hidden" aria-label="Siguiente">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
            </svg>
        </button>

        <!-- Dots Indicators -->
        <div class="absolute bottom-8 left-1/2 -translate-x-1/2 z-20 flex gap-3">
            <template x-for="(slide, index) in slidesCount">
                <button @click="setSlide(index)" 
                        class="w-3.5 h-3.5 rounded-full border transition-all duration-300"
                        :class="activeSlide === index ? 'bg-brand-gold border-brand-gold scale-110 shadow-lg shadow-brand-gold/30' : 'bg-white/20 border-white/10 hover:bg-white/40'"></button>
            </template>
        </div>

    </section>

    <!-- Popular Brands -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center">
            <span class="text-xs font-semibold tracking-widest text-brand-gold uppercase">Distribuidor Oficial</span>
            <h2 class="font-serif text-2xl font-bold mt-2 text-brand-black">Marcas Populares</h2>
            
            <div class="mt-8 flex flex-wrap justify-center items-center gap-12 sm:gap-20 opacity-50 grayscale hover:grayscale-0 hover:opacity-80 transition-all duration-500">
                <span class="font-serif text-3xl font-bold tracking-widest text-brand-black">ADIDAS</span>
                <span class="font-serif text-3xl font-bold tracking-widest text-brand-black">NIKE</span>
                <span class="font-serif text-3xl font-bold tracking-widest text-brand-black">PUMA</span>
            </div>
        </div>
    </section>

    <!-- Categories Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="flex flex-col md:flex-row md:items-end justify-between mb-12">
            <div>
                <span class="text-xs font-semibold tracking-wider text-brand-gold uppercase">Explorar</span>
                <h2 class="font-serif text-3xl sm:text-4xl font-bold text-brand-black mt-2">Nuestras Categorías</h2>
            </div>
            <a href="{{ route('catalog') }}" class="text-sm font-semibold text-brand-gold hover:underline mt-4 md:mt-0 flex items-center gap-1">
                Ver todo el catálogo
                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                </svg>
            </a>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($categories as $cat)
                <a href="{{ route('catalog', ['category' => $cat->slug]) }}" 
                   class="group relative h-96 rounded-2xl overflow-hidden shadow-md flex items-end p-6">
                    <!-- Dark Gradient Overlay -->
                    <div class="absolute inset-0 bg-linear-to-t from-brand-black/90 via-brand-black/20 to-transparent z-10"></div>
                    <img src="{{ $cat->image }}" alt="{{ $cat->name }}" 
                         class="absolute inset-0 w-full h-full object-cover transform group-hover:scale-105 transition-transform duration-700">
                    
                    <div class="relative z-20 flex flex-col gap-1">
                        <span class="text-xs text-brand-gold font-semibold uppercase tracking-wider">Colección</span>
                        <h3 class="font-serif text-xl font-bold text-white group-hover:text-brand-gold transition-colors duration-300">{{ $cat->name }}</h3>
                    </div>
                </a>
            @endforeach
        </div>
    </section>

    <!-- Featured Products -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-xs font-semibold tracking-wider text-brand-gold uppercase">Selección Exclusiva</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-brand-black mt-2">Productos Destacados</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($featuredProducts as $product)
                <!-- Product Card Component -->
                <div class="group flex flex-col bg-white rounded-2xl overflow-hidden border border-brand-black/5 hover:shadow-xl transition-all duration-300 hover:scale-[1.01]">
                    
                    <!-- Cover Image & Badge -->
                    <div class="relative bg-brand-light-grey aspect-square overflow-hidden flex items-center justify-center p-6">
                        <!-- Badges -->
                        <div class="absolute top-4 left-4 z-10 flex flex-col gap-2">
                            @if($product->compare_at_price)
                                <span class="bg-brand-promo text-white text-[10px] font-bold tracking-wider px-2.5 py-1 rounded-sm uppercase shadow-sm">Oferta</span>
                            @endif
                            @if($product->is_best_seller)
                                <span class="bg-brand-black text-brand-gold text-[10px] font-bold tracking-wider px-2.5 py-1 rounded-sm uppercase shadow-sm">Más Vendido</span>
                            @endif
                        </div>

                        <!-- Image -->
                        <a href="{{ route('product', ['slug' => $product->slug]) }}" class="w-full h-full flex items-center justify-center">
                            <img src="{{ $product->cover_image }}" alt="{{ $product->name }}" 
                                 class="max-h-full max-w-full object-contain transform group-hover:scale-105 transition-transform duration-500">
                        </a>
                    </div>

                    <!-- Details -->
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-xs text-brand-black/55 uppercase font-medium">{{ $product->brand }} · {{ $product->team }}</span>
                            <h3 class="font-semibold text-brand-black hover:text-brand-gold transition-colors duration-300 text-sm mt-1">
                                <a href="{{ route('product', ['slug' => $product->slug]) }}">{{ $product->name }}</a>
                            </h3>
                        </div>

                        <div class="mt-4 pt-4 border-t border-brand-black/5 flex items-center justify-between">
                            <div class="flex items-baseline gap-2">
                                <span class="font-serif text-lg font-bold text-brand-black">€{{ number_format($product->price, 2, ',', '.') }}</span>
                                @if($product->compare_at_price)
                                    <span class="text-xs text-brand-black/40 line-through">€{{ number_format($product->compare_at_price, 2, ',', '.') }}</span>
                                @endif
                            </div>

                            <a href="{{ route('product', ['slug' => $product->slug]) }}" 
                               class="p-2.5 bg-brand-black hover:bg-brand-gold hover:text-brand-black text-white rounded-lg transition-colors duration-300" 
                               aria-label="Ver producto">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    </section>

    <!-- Promotional Section Banner -->
    <section class="bg-brand-black text-white py-20 relative overflow-hidden">
        <div class="absolute inset-0 bg-radial-[circle_at_20%_20%] from-brand-gold/10 via-transparent to-transparent opacity-60"></div>
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 relative z-10 flex flex-col md:flex-row items-center justify-between gap-12">
            
            <div class="max-w-xl text-left space-y-4">
                <span class="text-xs font-semibold tracking-wider text-brand-gold uppercase">Promoción Especial</span>
                <h2 class="font-serif text-4xl sm:text-5xl font-bold leading-tight">Ahorra 10% Extra con el código <span class="text-brand-gold">ORO10</span></h2>
                <p class="text-white/60 text-sm leading-relaxed font-light">
                    Introduce el código en tu carrito de compras y obtén un descuento inmediato. Envío gratuito en compras superiores a 60€.
                </p>
            </div>

            <a href="{{ route('catalog', ['on_sale' => 1]) }}" 
               class="px-8 py-4 bg-brand-gold hover:bg-brand-gold/90 text-brand-black font-bold rounded-lg transition-premium shadow-lg shadow-brand-gold/10 hover:scale-[1.02]">
                Ver camisetas rebajadas
            </a>

        </div>
    </section>

    <!-- New Arrivals Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
        <div class="text-center mb-12">
            <span class="text-xs font-semibold tracking-wider text-brand-gold uppercase font-semibold">Últimas Incorporaciones</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-brand-black mt-2">Novedades de la Temporada</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
            @foreach($newProducts as $product)
                <!-- Product Card Component -->
                <div class="group flex flex-col bg-white rounded-2xl overflow-hidden border border-brand-black/5 hover:shadow-xl transition-all duration-300 hover:scale-[1.01]">
                    
                    <!-- Cover Image & Badge -->
                    <div class="relative bg-brand-light-grey aspect-square overflow-hidden flex items-center justify-center p-6">
                        <!-- Badges -->
                        <div class="absolute top-4 left-4 z-10 flex flex-col gap-2">
                            <span class="bg-brand-gold text-brand-black text-[10px] font-bold tracking-wider px-2.5 py-1 rounded-sm uppercase shadow-sm">Nuevo</span>
                        </div>

                        <!-- Image -->
                        <a href="{{ route('product', ['slug' => $product->slug]) }}" class="w-full h-full flex items-center justify-center">
                            <img src="{{ $product->cover_image }}" alt="{{ $product->name }}" 
                                 class="max-h-full max-w-full object-contain transform group-hover:scale-105 transition-transform duration-500">
                        </a>
                    </div>

                    <!-- Details -->
                    <div class="p-5 flex-1 flex flex-col justify-between">
                        <div>
                            <span class="text-xs text-brand-black/55 uppercase font-medium">{{ $product->brand }} · {{ $product->team }}</span>
                            <h3 class="font-semibold text-brand-black hover:text-brand-gold transition-colors duration-300 text-sm mt-1">
                                <a href="{{ route('product', ['slug' => $product->slug]) }}">{{ $product->name }}</a>
                            </h3>
                        </div>

                        <div class="mt-4 pt-4 border-t border-brand-black/5 flex items-center justify-between">
                            <div class="flex items-baseline gap-2">
                                <span class="font-serif text-lg font-bold text-brand-black">€{{ number_format($product->price, 2, ',', '.') }}</span>
                            </div>

                            <a href="{{ route('product', ['slug' => $product->slug]) }}" 
                               class="p-2.5 bg-brand-black hover:bg-brand-gold hover:text-brand-black text-white rounded-lg transition-colors duration-300" 
                               aria-label="Ver producto">
                                <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 4.5v15m7.5-7.5h-15"/>
                                </svg>
                            </a>
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    </section>

    <!-- Why Choose Us / Trust signals -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 border-t border-brand-black/5 pt-20">
        <div class="grid grid-cols-1 md:grid-cols-3 gap-12 text-center">
            
            <div class="flex flex-col items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-brand-gold/10 flex items-center justify-center text-brand-gold">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-lg font-bold text-brand-black">Productos 100% Oficiales</h3>
                <p class="text-sm text-brand-black/60 leading-relaxed font-light px-4">
                    Licencia oficial de todas las ligas del mundo. Telas de tecnología profesional y logos termosellados.
                </p>
            </div>

            <div class="flex flex-col items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-brand-gold/10 flex items-center justify-center text-brand-gold">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13 10V3L4 14h7v7l9-11h-7z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-lg font-bold text-brand-black">Envío Urgente 24/48h</h3>
                <p class="text-sm text-brand-black/60 leading-relaxed font-light px-4">
                    Enviamos desde España de inmediato. Recibe tu pedido súper rápido con seguimiento integrado.
                </p>
            </div>

            <div class="flex flex-col items-center gap-4">
                <div class="w-16 h-16 rounded-full bg-brand-gold/10 flex items-center justify-center text-brand-gold">
                    <svg class="w-8 h-8" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z"/>
                    </svg>
                </div>
                <h3 class="font-serif text-lg font-bold text-brand-black">Flocado Personalizado</h3>
                <p class="text-sm text-brand-black/60 leading-relaxed font-light px-4">
                    Añade el nombre y número oficial de tus estrellas del fútbol o tu propio nombre y número personalizados.
                </p>
            </div>

        </div>
    </section>

    <!-- Reviews Section -->
    <section class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 border-t border-brand-black/5 pt-20 pb-12">
        <div class="text-center mb-12">
            <span class="text-xs font-semibold tracking-wider text-brand-gold uppercase">La Voz del Fanático</span>
            <h2 class="font-serif text-3xl sm:text-4xl font-bold text-brand-black mt-2">Valoraciones de Clientes</h2>
        </div>

        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            @foreach($reviews as $rev)
                <div class="bg-white p-6 rounded-2xl border border-brand-black/5 flex flex-col justify-between shadow-xs">
                    <div>
                        <!-- Stars -->
                        <div class="flex gap-1 text-brand-gold mb-4">
                            @for($i=1; $i<=5; $i++)
                                <svg class="w-4 h-4 fill-current" viewBox="0 0 20 20">
                                    <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                </svg>
                            @endfor
                        </div>
                        <p class="text-sm text-brand-black/80 font-light leading-relaxed mb-6 italic">
                            "{{ $rev->comment }}"
                        </p>
                    </div>
                    <div class="flex items-center gap-3">
                        <div class="w-8 h-8 rounded-full bg-brand-gold/20 flex items-center justify-center font-bold text-xs text-brand-black">
                            {{ substr($rev->customer_name, 0, 1) }}
                        </div>
                        <span class="text-sm font-semibold text-brand-black">{{ $rev->customer_name }}</span>
                    </div>
                </div>
            @endforeach
        </div>
    </section>

</div>
