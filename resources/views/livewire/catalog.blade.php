<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8" x-data="{ mobileFiltersOpen: false }">
    
    <!-- Breadcrumbs & Header -->
    <div class="mb-8">
        <nav class="flex text-xs text-brand-black/40 uppercase tracking-widest gap-2">
            <a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors duration-300">Inicio</a>
            <span>/</span>
            <span class="text-brand-black/70">Catálogo</span>
        </nav>
        <h1 class="font-serif text-4xl sm:text-5xl font-bold text-brand-black mt-2">Catálogo de Camisetas</h1>
    </div>

    <!-- Mobile Filters Trigger Button -->
    <div class="flex items-center justify-between md:hidden bg-white p-4 rounded-xl border border-brand-black/5 mb-6">
        <button @click="mobileFiltersOpen = true" class="flex items-center gap-2 text-sm font-semibold text-brand-black">
            <svg class="w-5 h-5 text-brand-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 6V4m0 2a2 2 0 100 4m0-4a2 2 0 110 4m-6 8a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4m6 6v10m6-2a2 2 0 100-4m0 4a2 2 0 110-4m0 4v2m0-6V4"/>
            </svg>
            Filtrar y Ordenar
        </button>
        <span class="text-xs text-brand-black/50">{{ $products->total() }} artículos</span>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        
        <!-- Desktop Filters Sidebar -->
        <aside class="hidden md:flex flex-col gap-8 bg-white p-6 rounded-2xl border border-brand-black/5 h-fit shadow-xs">
            
            <!-- Header -->
            <div class="flex items-center justify-between pb-4 border-b border-brand-black/5">
                <h2 class="font-serif text-lg font-bold text-brand-black">Filtros</h2>
                <button wire:click="resetFilters" class="text-xs text-brand-gold hover:underline">Limpiar</button>
            </div>

            <!-- Search Input -->
            <div class="space-y-2">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-brand-black/50">Buscar</h3>
                <input type="text" wire:model.live.debounce.300ms="search" placeholder="Buscar camiseta..." 
                       class="w-full bg-brand-light-grey border border-brand-black/10 rounded-lg px-3 py-2 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
            </div>

            <!-- Categories -->
            <div class="space-y-2">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-brand-black/50">Categoría</h3>
                <div class="flex flex-col gap-1.5 text-sm">
                    <button wire:click="$set('category', '')" 
                            class="text-left py-1 hover:text-brand-gold transition-colors duration-300 {{ $category === '' ? 'text-brand-gold font-semibold' : 'text-brand-black/70' }}">
                        Todas las Categorías
                    </button>
                    @foreach($categoriesList as $cat)
                        <button wire:click="$set('category', '{{ $cat->slug }}')" 
                                class="text-left py-1 hover:text-brand-gold transition-colors duration-300 {{ $category === $cat->slug ? 'text-brand-gold font-semibold' : 'text-brand-black/70' }}">
                            {{ $cat->name }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Championships / Ligas -->
            <div class="space-y-2">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-brand-black/50">Competición</h3>
                <select wire:model.live="championship" 
                        class="w-full bg-brand-light-grey border border-brand-black/10 rounded-lg px-3 py-2 text-sm text-brand-black focus:outline-hidden">
                    <option value="">Todas las ligas</option>
                    @foreach($championshipsList as $champ)
                        <option value="{{ $champ }}">{{ $champ }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Brands -->
            <div class="space-y-2">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-brand-black/50">Marca</h3>
                <div class="flex flex-col gap-1.5 text-sm">
                    @foreach($brandsList as $b)
                        <label class="flex items-center gap-2 cursor-pointer text-brand-black/70 hover:text-brand-black">
                            <input type="radio" name="brand" value="{{ $b }}" wire:model.live="brand" class="accent-brand-gold">
                            <span>{{ $b }}</span>
                        </label>
                    @endforeach
                    @if($brand)
                        <button wire:click="$set('brand', '')" class="text-left text-xs text-brand-gold hover:underline mt-1">Quitar filtro de marca</button>
                    @endif
                </div>
            </div>

            <!-- Sizes -->
            <div class="space-y-2">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-brand-black/50">Talla</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($sizesList as $s)
                        <button wire:click="$set('size', '{{ $s }}')" 
                                class="w-10 h-10 border rounded-lg text-xs font-semibold transition-all duration-300 hover:border-brand-gold hover:text-brand-gold 
                                       {{ $size === $s ? 'bg-brand-black border-brand-black text-brand-gold' : 'border-brand-black/10 text-brand-black/70' }}">
                            {{ $s }}
                        </button>
                    @endforeach
                </div>
                @if($size)
                    <button wire:click="$set('size', '')" class="text-xs text-brand-gold hover:underline mt-1">Todas las tallas</button>
                @endif
            </div>

            <!-- Price Range -->
            <div class="space-y-2">
                <h3 class="text-xs font-semibold uppercase tracking-wider text-brand-black/50">Rango de Precio</h3>
                <div class="flex gap-2">
                    <input type="number" wire:model.live.debounce.500ms="minPrice" placeholder="Mín (€)" 
                           class="w-1/2 bg-brand-light-grey border border-brand-black/10 rounded-lg px-2.5 py-1.5 text-xs text-brand-black focus:outline-hidden">
                    <input type="number" wire:model.live.debounce.500ms="maxPrice" placeholder="Máx (€)" 
                           class="w-1/2 bg-brand-light-grey border border-brand-black/10 rounded-lg px-2.5 py-1.5 text-xs text-brand-black focus:outline-hidden">
                </div>
            </div>

            <!-- Quick Filters (Sale, New) -->
            <div class="space-y-3 border-t border-brand-black/5 pt-4">
                <label class="flex items-center gap-2 cursor-pointer text-sm text-brand-black/70 hover:text-brand-black">
                    <input type="checkbox" wire:model.live="onSale" class="accent-brand-gold">
                    <span>Solo Rebajas / Promos</span>
                </label>
                <label class="flex items-center gap-2 cursor-pointer text-sm text-brand-black/70 hover:text-brand-black">
                    <input type="checkbox" wire:model.live="isNew" class="accent-brand-gold">
                    <span>Solo Novedades</span>
                </label>
            </div>

        </aside>

        <!-- Product Grid & Toolbar Column -->
        <section class="md:col-span-3 space-y-6">
            
            <!-- Desktop Toolbar header -->
            <div class="hidden md:flex items-center justify-between bg-white p-4 rounded-xl border border-brand-black/5 shadow-xs">
                <span class="text-sm text-brand-black/60">Mostrando {{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }} de {{ $products->total() }} artículos</span>
                
                <div class="flex items-center gap-2">
                    <span class="text-xs text-brand-black/50 font-medium">Ordenar por:</span>
                    <select wire:model.live="sortBy" class="bg-brand-light-grey border border-brand-black/10 rounded-lg px-3 py-1.5 text-xs text-brand-black focus:outline-hidden focus:border-brand-gold">
                        <option value="popular">Más Popular / Top</option>
                        <option value="price_asc">Precio: de Menor a Mayor</option>
                        <option value="price_desc">Precio: de Mayor a Menor</option>
                        <option value="new">Novedades Primero</option>
                    </select>
                </div>
            </div>

            <!-- Skeleton Loaders during query -->
            <div wire:loading class="w-full">
                <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                    @for($i = 0; $i < 6; $i++)
                        <div class="bg-white rounded-2xl border border-brand-black/5 p-5 space-y-4 animate-pulse">
                            <div class="bg-brand-light-grey rounded-xl aspect-square w-full"></div>
                            <div class="h-4 bg-brand-light-grey rounded-sm w-2/3"></div>
                            <div class="h-3 bg-brand-light-grey rounded-sm w-1/2"></div>
                            <div class="h-6 bg-brand-light-grey rounded-sm w-1/3 mt-4"></div>
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Main Product Grid -->
            <div wire:loading.remove>
                @if($products->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-8">
                        @foreach($products as $product)
                            <!-- Product Card -->
                            <div class="group flex flex-col bg-white rounded-2xl overflow-hidden border border-brand-black/5 hover:shadow-xl transition-all duration-300 hover:scale-[1.01]">
                                
                                <!-- Cover image & Badges -->
                                <div class="relative bg-brand-light-grey aspect-square overflow-hidden flex items-center justify-center p-6">
                                    <div class="absolute top-4 left-4 z-10 flex flex-col gap-2">
                                        @if($product->compare_at_price)
                                            <span class="bg-brand-promo text-white text-[10px] font-bold tracking-wider px-2.5 py-1 rounded-sm uppercase shadow-sm">Oferta</span>
                                        @endif
                                        @if($product->is_new)
                                            <span class="bg-brand-gold text-brand-black text-[10px] font-bold tracking-wider px-2.5 py-1 rounded-sm uppercase shadow-sm">Nuevo</span>
                                        @endif
                                        @if($product->is_best_seller)
                                            <span class="bg-brand-black text-brand-gold text-[10px] font-bold tracking-wider px-2.5 py-1 rounded-sm uppercase shadow-sm">Más Vendido</span>
                                        @endif
                                    </div>

                                    <a href="{{ route('product', ['slug' => $product->slug]) }}" class="w-full h-full flex items-center justify-center">
                                        <img src="{{ $product->cover_image }}" alt="{{ $product->name }}" loading="lazy" 
                                             class="max-h-full max-w-full object-contain transform group-hover:scale-105 transition-transform duration-500">
                                    </a>
                                </div>

                                <!-- Description & Price -->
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

                    <!-- Custom Pagination links -->
                    <div class="mt-12 pt-8 border-t border-brand-black/5">
                        {{ $products->links() }}
                    </div>

                @else
                    <!-- Empty State -->
                    <div class="bg-white rounded-2xl border border-brand-black/5 p-16 text-center shadow-xs">
                        <svg class="w-16 h-16 text-brand-black/10 mx-auto mb-4" fill="none" stroke="currentColor" stroke-width="1.5" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M9.813 15.904L9 21m0 0l-.813-5.096M9 21h3m-3.375-10.125h.008v.008H8.625v-.008zm6 0h.008v.008h-.008v-.008zM6 10.5h12M9 16.5h.008v.008H9v-.008zm3 0h.008v.008H12v-.008zm3 0h.008v.008h-.008v-.008zM9.75 1.5h4.5a2.25 2.25 0 012.25 2.25v15a2.25 2.25 0 01-2.25 2.25h-4.5A2.25 2.25 0 017.5 18.75v-15A2.25 2.25 0 019.75 1.5z"/>
                        </svg>
                        <h2 class="text-xl font-bold text-brand-black">No se encontraron camisetas</h2>
                        <p class="text-sm text-brand-black/50 mt-2">Prueba cambiando tus filtros o buscando otro término.</p>
                        <button wire:click="resetFilters" 
                                class="mt-6 px-6 py-2 bg-brand-gold text-brand-black font-semibold text-xs rounded-md hover:bg-brand-gold/90 transition-colors duration-300">
                            Mostrar Todo el Catálogo
                        </button>
                    </div>
                @endif
            </div>

        </section>

    </div>

    <!-- Mobile Slide-over Filter Panel (AlpineJS) -->
    <div class="fixed inset-0 z-50 overflow-hidden md:hidden" x-show="mobileFiltersOpen" x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;">
        <div class="absolute inset-0 bg-brand-black/60 backdrop-blur-xs" @click="mobileFiltersOpen = false"></div>

        <div class="absolute inset-y-0 right-0 max-w-full flex pl-10">
            <div class="w-screen max-w-md bg-white text-brand-black h-full flex flex-col shadow-2xl overflow-y-auto"
                 x-show="mobileFiltersOpen"
                 x-transition:enter="transform transition duration-300 ease-out"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transform transition duration-300 ease-in"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full">
                
                <div class="p-6 border-b border-brand-black/5 flex items-center justify-between">
                    <h2 class="font-serif text-lg font-bold text-brand-black">Filtros</h2>
                    <button @click="mobileFiltersOpen = false" class="p-1 text-brand-black/50 hover:text-brand-black">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="p-6 space-y-6 flex-1">
                    <!-- Categories -->
                    <div class="space-y-2">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-brand-black/50">Categoría</h3>
                        <select wire:model.live="category" @change="mobileFiltersOpen = false"
                                class="w-full bg-brand-light-grey border border-brand-black/10 rounded-lg px-3 py-2 text-sm text-brand-black">
                            <option value="">Todas las Categorías</option>
                            @foreach($categoriesList as $cat)
                                <option value="{{ $cat->slug }}">{{ $cat->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Championship -->
                    <div class="space-y-2">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-brand-black/50">Competición</h3>
                        <select wire:model.live="championship" @change="mobileFiltersOpen = false"
                                class="w-full bg-brand-light-grey border border-brand-black/10 rounded-lg px-3 py-2 text-sm text-brand-black">
                            <option value="">Todas las ligas</option>
                            @foreach($championshipsList as $champ)
                                <option value="{{ $champ }}">{{ $champ }}</option>
                            @endforeach
                        </select>
                    </div>

                    <!-- Sort -->
                    <div class="space-y-2">
                        <h3 class="text-xs font-semibold uppercase tracking-wider text-brand-black/50">Ordenar por</h3>
                        <select wire:model.live="sortBy" @change="mobileFiltersOpen = false"
                                class="w-full bg-brand-light-grey border border-brand-black/10 rounded-lg px-3 py-2 text-sm text-brand-black">
                            <option value="popular">Más Popular / Top</option>
                            <option value="price_asc">Precio: de Menor a Mayor</option>
                            <option value="price_desc">Precio: de Mayor a Menor</option>
                            <option value="new">Novedades Primero</option>
                        </select>
                    </div>

                    <!-- Quick Checkboxes -->
                    <div class="space-y-3 pt-4 border-t border-brand-black/5">
                        <label class="flex items-center gap-2 cursor-pointer text-sm text-brand-black/70">
                            <input type="checkbox" wire:model.live="onSale" @change="mobileFiltersOpen = false" class="accent-brand-gold">
                            <span>Solo Rebajas</span>
                        </label>
                        <label class="flex items-center gap-2 cursor-pointer text-sm text-brand-black/70">
                            <input type="checkbox" wire:model.live="isNew" @change="mobileFiltersOpen = false" class="accent-brand-gold">
                            <span>Solo Novedades</span>
                        </label>
                    </div>
                </div>

                <div class="p-6 bg-brand-light-grey border-t border-brand-black/5 flex gap-4">
                    <button wire:click="resetFilters" @click="mobileFiltersOpen = false" 
                            class="flex-1 py-3 border border-brand-black/10 rounded-lg text-sm font-semibold hover:bg-brand-black/5 transition-colors">
                        Limpiar
                    </button>
                    <button @click="mobileFiltersOpen = false" 
                            class="flex-1 py-3 bg-brand-black text-white font-semibold rounded-lg text-sm hover:bg-brand-gold hover:text-brand-black transition-colors">
                        Aplicar
                    </button>
                </div>

            </div>
        </div>
    </div>

</div>
