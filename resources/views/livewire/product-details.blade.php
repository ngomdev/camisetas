<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Breadcrumbs -->
    <nav class="flex text-xs text-brand-black/40 uppercase tracking-widest gap-2 mb-8">
        <a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors duration-300">Inicio</a>
        <span>/</span>
        <a href="{{ route('catalog') }}" class="hover:text-brand-gold transition-colors duration-300">Catálogo</a>
        <span>/</span>
        <span class="text-brand-black/70 truncate">{{ $product->name }}</span>
    </nav>

    <!-- Main Grid -->
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-12 lg:gap-16 items-start">
        
        <!-- Left: Image Gallery -->
        <div class="flex flex-col gap-4 sticky top-28">
            <!-- Main Display -->
            <div class="bg-white rounded-3xl p-8 border border-brand-black/5 aspect-square flex items-center justify-center relative overflow-hidden shadow-xs">
                <img src="{{ $activeImage }}" alt="{{ $product->name }}" 
                     class="max-h-full max-w-full object-contain transition-all duration-500 hover:scale-[1.03]">
            </div>

            <!-- Gallery Thumbnails -->
            @php $gallery = json_decode($product->images, true) ?? []; @endphp
            @if(count($gallery) > 1)
                <div class="flex gap-4 overflow-x-auto py-1">
                    @foreach($gallery as $img)
                        <button wire:click="selectImage('{{ $img }}')" 
                                class="w-20 h-20 bg-white rounded-lg p-2 border overflow-hidden flex items-center justify-center flex-none transition-all duration-300 
                                       {{ $activeImage === $img ? 'border-brand-gold ring-1 ring-brand-gold' : 'border-brand-black/10 opacity-70 hover:opacity-100' }}">
                            <img src="{{ $img }}" alt="Galería" class="max-h-full max-w-full object-contain">
                        </button>
                    @endforeach
                </div>
            @endif
        </div>

        <!-- Right: Purchase Panel -->
        <div class="space-y-6">
            
            <!-- Badges & Identity -->
            <div class="space-y-2">
                <div class="flex flex-wrap gap-2">
                    @if($product->compare_at_price)
                        <span class="bg-brand-promo text-white text-[10px] font-bold tracking-wider px-2.5 py-1 rounded-sm uppercase shadow-sm">Oferta</span>
                    @endif
                    @if($product->is_new)
                        <span class="bg-brand-gold text-brand-black text-[10px] font-bold tracking-wider px-2.5 py-1 rounded-sm uppercase shadow-sm">Nuevo</span>
                    @endif
                    @if($product->is_best_seller)
                        <span class="bg-brand-black text-brand-gold text-[10px] font-bold tracking-wider px-2.5 py-1 rounded-sm uppercase shadow-sm">Más Vendido</span>
                    @endif
                    @if($product->total_stock <= 5 && $product->total_stock > 0)
                        <span class="bg-orange-500 text-white text-[10px] font-bold tracking-wider px-2.5 py-1 rounded-sm uppercase shadow-sm">Stock Limitado</span>
                    @endif
                </div>
                <span class="text-sm text-brand-black/55 uppercase font-medium">{{ $product->brand }} · {{ $product->team }} · Temporada {{ $product->season }}</span>
                <h1 class="font-serif text-3xl sm:text-4xl font-bold text-brand-black leading-tight">{{ $product->name }}</h1>
            </div>

            <!-- Price -->
            <div class="flex items-baseline gap-4 py-4 border-y border-brand-black/5">
                <span class="font-serif text-3xl font-bold text-brand-black">€{{ number_format($product->price, 2, ',', '.') }}</span>
                @if($product->compare_at_price)
                    <span class="text-lg text-brand-black/40 line-through">€{{ number_format($product->compare_at_price, 2, ',', '.') }}</span>
                    @php $discount = round((($product->compare_at_price - $product->price) / $product->compare_at_price) * 100); @endphp
                    <span class="bg-brand-promo/10 text-brand-promo text-xs font-bold px-2.5 py-1 rounded-sm">AHORRA {{ $discount }}%</span>
                @endif
            </div>

            <!-- Sizes Selection -->
            <div class="space-y-3">
                <div class="flex justify-between items-center">
                    <h3 class="text-sm font-bold text-brand-black">Selecciona tu Talla</h3>
                    <span class="text-xs text-brand-black/45 hover:text-brand-gold cursor-pointer transition-colors duration-300 underline">Guía de tallas</span>
                </div>
                
                <div class="flex flex-wrap gap-3">
                    @foreach($product->sizes as $sizeRecord)
                        @php $hasStock = $sizeRecord->stock > 0; @endphp
                        <button wire:click="{{ $hasStock ? "selectSize('".$sizeRecord->size."')" : '' }}" 
                                @if(!$hasStock) disabled @endif
                                class="w-12 h-12 border rounded-xl text-xs font-bold transition-all duration-300 relative flex items-center justify-center
                                       {{ !$hasStock ? 'border-brand-black/5 text-brand-black/25 cursor-not-allowed bg-brand-light-grey line-through' : '' }}
                                       {{ $selectedSize === $sizeRecord->size ? 'bg-brand-black border-brand-black text-brand-gold ring-1 ring-brand-black' : 'border-brand-black/10 text-brand-black/70 hover:border-brand-gold hover:text-brand-gold' }}">
                            {{ $sizeRecord->size }}
                        </button>
                    @endforeach
                </div>
                @error('selectedSize') 
                    <p class="text-xs text-brand-promo font-medium mt-1">{{ $message }}</p> 
                @enderror
            </div>

            <!-- Personalization (Flocado) -->
            <div class="bg-white p-5 rounded-2xl border border-brand-black/5 shadow-xs space-y-4">
                <label class="flex items-center gap-3 cursor-pointer">
                    <input type="checkbox" wire:model.live="isPersonalized" class="accent-brand-gold w-4 h-4">
                    <span class="text-sm font-semibold text-brand-black flex items-center gap-1.5">
                        Añadir Flocado Oficial <strong class="text-brand-gold">(+15,00 €)</strong>
                    </span>
                </label>

                <div x-show="$wire.isPersonalized" x-collapse class="grid grid-cols-2 gap-4 pt-2">
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-brand-black/50 uppercase tracking-wider">Nombre</label>
                        <input type="text" wire:model.live="customName" placeholder="ej. MESSI" 
                               class="w-full bg-brand-light-grey border border-brand-black/10 rounded-lg px-3 py-2 text-xs uppercase focus:outline-hidden focus:border-brand-gold">
                    </div>
                    <div class="space-y-1">
                        <label class="text-[10px] font-bold text-brand-black/50 uppercase tracking-wider">Número</label>
                        <input type="number" wire:model.live="customNumber" placeholder="ej. 10" min="1" max="99" 
                               class="w-full bg-brand-light-grey border border-brand-black/10 rounded-lg px-3 py-2 text-xs focus:outline-hidden focus:border-brand-gold">
                    </div>
                </div>
            </div>

            <!-- Actions buttons -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 py-4">
                <button wire:click="addToCart" 
                        class="py-4 bg-brand-black hover:bg-brand-black/90 text-white font-bold text-sm rounded-xl transition-premium hover:scale-[1.01]">
                    Añadir al carrito
                </button>
                <button wire:click="buyNow" 
                        class="py-4 bg-brand-cta hover:bg-brand-cta/90 text-brand-black font-bold text-sm rounded-xl transition-premium hover:scale-[1.01] shadow-lg shadow-brand-cta/10">
                    Comprar ahora
                </button>
            </div>

            <!-- Messages Alert -->
            @if($successMessage)
                <div class="bg-brand-success/10 border border-brand-success/20 text-brand-success text-sm px-4 py-3 rounded-lg flex items-center justify-between">
                    <span>{{ $successMessage }}</span>
                    <button @click="cartOpen = true" class="underline font-semibold hover:text-brand-black ml-2 text-xs uppercase">Ver carrito</button>
                </div>
            @endif

            <!-- Shipping Estimate Info -->
            <div class="flex items-center gap-3 bg-brand-light-grey p-4 rounded-xl border border-brand-black/5 text-xs text-brand-black/70">
                <svg class="w-5 h-5 text-brand-gold flex-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M5 8h14M5 8a2 2 0 110-4h14a2 2 0 110 4M5 8v10a2 2 0 002 2h10a2 2 0 002-2V8m-9 4h4"/>
                </svg>
                <p>
                    Envío Express prioritario a toda España Peninsular en 24/48 horas laborables. 
                    <strong>Envío GRATIS</strong> a partir de 60 €.
                </p>
            </div>

        </div>

    </div>

    <!-- Details Tabs / Accordion -->
    <div class="mt-20 border-t border-brand-black/5 pt-12">
        <h2 class="font-serif text-2xl font-bold text-brand-black mb-6">Detalles del Producto</h2>
        <div class="prose max-w-none text-sm text-brand-black/75 leading-relaxed font-light">
            {!! $product->description !!}
        </div>
    </div>

    <!-- Product Reviews (Opiniones) -->
    <div class="mt-24 border-t border-brand-black/5 pt-12">
        <h2 class="font-serif text-2xl font-bold text-brand-black mb-8">Opiniones de Clientes</h2>
        
        @if($product->reviews->count() > 0)
            <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
                @foreach($product->reviews as $rev)
                    <div class="bg-white p-6 rounded-2xl border border-brand-black/5 shadow-xs space-y-3">
                        <div class="flex justify-between items-center">
                            <span class="text-sm font-semibold text-brand-black">{{ $rev->customer_name }}</span>
                            <div class="flex gap-0.5 text-brand-gold">
                                @for($i=1; $i<=5; $i++)
                                    <svg class="w-3.5 h-3.5 fill-current" viewBox="0 0 20 20">
                                        <path d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z"/>
                                    </svg>
                                @endfor
                            </div>
                        </div>
                        <p class="text-xs text-brand-black/70 font-light leading-relaxed">
                            "{{ $rev->comment }}"
                        </p>
                    </div>
                @endforeach
            </div>
        @else
            <p class="text-sm text-brand-black/50">Aún no hay opiniones escritas sobre esta camiseta. ¡Sé el primero en comprarla y valorarla!</p>
        @endif
    </div>

    <!-- Similar Products Recommendations -->
    @if($similarProducts->count() > 0)
        <div class="mt-24 border-t border-brand-black/5 pt-12">
            <h2 class="font-serif text-2xl font-bold text-brand-black mb-8">Productos Similares</h2>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-8">
                @foreach($similarProducts as $prod)
                    <div class="group flex flex-col bg-white rounded-2xl overflow-hidden border border-brand-black/5 hover:shadow-xl transition-all duration-300 hover:scale-[1.01]">
                        
                        <div class="relative bg-brand-light-grey aspect-square overflow-hidden flex items-center justify-center p-6">
                            <a href="{{ route('product', ['slug' => $prod->slug]) }}" class="w-full h-full flex items-center justify-center">
                                <img src="{{ $prod->cover_image }}" alt="{{ $prod->name }}" 
                                     class="max-h-full max-w-full object-contain transform group-hover:scale-105 transition-transform duration-500">
                            </a>
                        </div>

                        <div class="p-5 flex-1 flex flex-col justify-between">
                            <div>
                                <span class="text-xs text-brand-black/55 uppercase font-medium">{{ $prod->brand }} · {{ $prod->team }}</span>
                                <h3 class="font-semibold text-brand-black hover:text-brand-gold transition-colors duration-300 text-sm mt-1">
                                    <a href="{{ route('product', ['slug' => $prod->slug]) }}">{{ $prod->name }}</a>
                                </h3>
                            </div>

                            <div class="mt-4 pt-4 border-t border-brand-black/5 flex items-center justify-between">
                                <div class="flex items-baseline gap-2">
                                    <span class="font-serif text-lg font-bold text-brand-black">€{{ number_format($prod->price, 2, ',', '.') }}</span>
                                </div>

                                <a href="{{ route('product', ['slug' => $prod->slug]) }}" 
                                   class="p-2 bg-brand-black hover:bg-brand-gold hover:text-brand-black text-white rounded-lg transition-colors duration-300"
                                   aria-label="Ver producto">
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </div>
                        </div>

                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
