<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8"
     x-data="{ mobileFiltersOpen: false, gridCols: 3 }">

    <!-- Editorial Catalog Header -->
    <div class="mb-8 pb-8 border-b border-brand-black/[0.08]">
        <nav class="flex items-center text-[11px] font-semibold text-brand-black/45 uppercase tracking-[0.18em] gap-2 mb-4">
            <a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors">Inicio</a>
            <span>/</span>
            <span class="text-brand-black">Catálogo</span>
            @if($activeCategoryModel)
                <span>/</span>
                <span class="text-brand-gold">{{ $activeCategoryModel->name }}</span>
            @endif
        </nav>

        <div class="flex flex-col md:flex-row md:items-end justify-between gap-4">
            <div class="space-y-2 max-w-2xl">
                <h1 class="font-serif text-4xl sm:text-5xl font-bold text-brand-black tracking-tight leading-none">
                    @if($activeCategoryModel)
                        {{ $activeCategoryModel->name }}
                    @elseif($onSale)
                        Ofertas <span class="italic font-normal text-brand-gold">Exclusivas</span>
                    @elseif($isNew)
                        Novedades <span class="italic font-normal text-brand-gold">25/26</span>
                    @elseif($search !== '')
                        Resultados para “{{ $search }}”
                    @else
                        Catálogo <span class="italic font-normal text-brand-gold">Oficial</span>
                    @endif
                </h1>
                <p class="text-sm text-brand-black/60 leading-relaxed">
                    {{ $activeCategoryModel?->seo_description ?? 'Equipaciones oficiales de clubes y selecciones con flocado profesional y envío express en 24/48h.' }}
                </p>
            </div>

            <div class="text-xs font-semibold uppercase tracking-[0.16em] text-brand-black/50 tabular-nums">
                {{ $products->total() }} {{ $products->total() === 1 ? 'equipación' : 'equipaciones' }}
            </div>
        </div>
    </div>

    <!-- Active Filter Chips Bar -->
    @if(count($activeFilters) > 0)
        <div class="flex flex-wrap items-center gap-2 mb-6">
            <span class="text-[11px] font-bold uppercase tracking-[0.16em] text-brand-black/45 mr-1">Filtros activos:</span>
            @foreach($activeFilters as $filterKey => $filterLabel)
                <button type="button"
                        wire:click="removeFilter('{{ $filterKey }}')"
                        class="inline-flex items-center gap-1.5 px-3 py-1.5 rounded-full bg-brand-black text-white hover:bg-brand-gold hover:text-brand-black text-xs font-semibold transition-colors cursor-pointer">
                    <span>{{ $filterLabel }}</span>
                    <svg class="w-3.5 h-3.5" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            @endforeach
            <button type="button" wire:click="resetFilters"
                    class="text-xs font-semibold text-brand-gold hover:underline ml-2 cursor-pointer">
                Limpiar todo
            </button>
        </div>
    @endif

    <!-- Mobile Filters Trigger Bar -->
    <div class="flex items-center justify-between lg:hidden bg-white px-4 py-3.5 rounded-2xl border border-brand-black/[0.07] mb-6 shadow-xs">
        <button type="button" @click="mobileFiltersOpen = true"
                class="inline-flex items-center gap-2 text-xs font-bold uppercase tracking-[0.14em] text-brand-black cursor-pointer">
            <svg class="w-4 h-4 text-brand-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M10.5 6h9.75M10.5 6a1.5 1.5 0 11-3 0m3 0a1.5 1.5 0 10-3 0M3.75 6H7.5m3 12h9.75m-9.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-3.75 0H7.5m9-6h3.75m-3.75 0a1.5 1.5 0 01-3 0m3 0a1.5 1.5 0 00-3 0m-9.75 0h9.75"/>
            </svg>
            Filtrar
            @if(count($activeFilters) > 0)
                <span class="px-1.5 py-0.5 rounded-full bg-brand-gold text-brand-black text-[10px]">{{ count($activeFilters) }}</span>
            @endif
        </button>

        <select wire:model.live="sortBy"
                class="bg-brand-ivory border border-brand-black/10 rounded-xl px-3 py-1.5 text-xs font-medium text-brand-black focus:outline-hidden focus:border-brand-gold">
            <option value="popular">Más Populares</option>
            <option value="price_asc">Precio: Menor a Mayor</option>
            <option value="price_desc">Precio: Mayor a Menor</option>
            <option value="new">Novedades Primero</option>
        </select>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-8 items-start">

        <!-- Desktop Sticky Filters Sidebar -->
        <aside class="hidden lg:flex lg:col-span-3 flex-col gap-6 bg-white p-6 rounded-3xl border border-brand-black/[0.06] shadow-[0_4px_20px_rgba(9,9,11,0.03)] sticky top-32">
            <div class="flex items-center justify-between pb-4 border-b border-brand-black/[0.07]">
                <h2 class="font-serif text-xl font-bold text-brand-black">Refinar Búsqueda</h2>
                @if(count($activeFilters) > 0)
                    <button type="button" wire:click="resetFilters" class="text-[11px] font-bold uppercase tracking-wider text-brand-gold hover:underline cursor-pointer">
                        Limpiar
                    </button>
                @endif
            </div>

            <!-- Search -->
            <div class="space-y-2">
                <label class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-black/50">Palabra clave</label>
                <div class="relative">
                    <input type="text" wire:model.live.debounce.300ms="search" placeholder="Real Madrid, Nike..."
                           class="w-full bg-brand-ivory border border-brand-black/10 rounded-xl pl-9 pr-3 py-2.5 text-xs text-brand-black placeholder-brand-black/35 focus:outline-hidden focus:border-brand-gold">
                    <svg class="w-4 h-4 text-brand-black/35 absolute left-3 top-1/2 -translate-y-1/2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                </div>
            </div>

            <!-- Categories -->
            <div class="space-y-2">
                <h3 class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-black/50">Colección</h3>
                <div class="flex flex-col gap-1 text-sm">
                    <button type="button" wire:click="$set('category', '')"
                            class="flex items-center justify-between px-3 py-2 rounded-xl text-left text-xs transition-colors cursor-pointer {{ $category === '' ? 'bg-brand-black text-brand-gold font-bold' : 'text-brand-black/70 hover:bg-brand-ivory' }}">
                        <span>Todas las Colecciones</span>
                    </button>
                    @foreach($categoriesList as $cat)
                        <button type="button" wire:click="$set('category', '{{ $cat->slug }}')"
                                class="flex items-center justify-between px-3 py-2 rounded-xl text-left text-xs transition-colors cursor-pointer {{ $category === $cat->slug ? 'bg-brand-black text-brand-gold font-bold' : 'text-brand-black/70 hover:bg-brand-ivory' }}">
                            <span>{{ $cat->name }}</span>
                            <span class="text-[10px] opacity-60 tabular-nums">{{ $cat->products_count }}</span>
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Championship -->
            <div class="space-y-2">
                <h3 class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-black/50">Competición</h3>
                <select wire:model.live="championship"
                        class="w-full bg-brand-ivory border border-brand-black/10 rounded-xl px-3 py-2.5 text-xs font-medium text-brand-black focus:outline-hidden focus:border-brand-gold">
                    <option value="">Todas las ligas</option>
                    @foreach($championshipsList as $champ)
                        <option value="{{ $champ }}">{{ $champ }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Brand Pills -->
            <div class="space-y-2.5">
                <h3 class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-black/50">Marca Oficial</h3>
                <div class="flex flex-wrap gap-2">
                    @foreach($brandsList as $b)
                        <button type="button"
                                wire:click="$set('brand', '{{ $brand === $b ? '' : $b }}')"
                                class="px-3.5 py-1.5 rounded-full text-xs font-semibold border transition-premium cursor-pointer {{ $brand === $b ? 'bg-brand-black text-brand-gold border-brand-black' : 'bg-brand-ivory text-brand-black/70 border-brand-black/10 hover:border-brand-gold' }}">
                            {{ $b }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Size Grid -->
            <div class="space-y-2.5">
                <h3 class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-black/50">Talla Disponible</h3>
                <div class="grid grid-cols-5 gap-1.5">
                    @foreach($sizesList as $s)
                        <button type="button"
                                wire:click="$set('size', '{{ $size === $s ? '' : $s }}')"
                                class="h-10 rounded-xl text-xs font-bold border transition-premium cursor-pointer {{ $size === $s ? 'bg-brand-black text-brand-gold border-brand-black' : 'bg-white text-brand-black/75 border-brand-black/10 hover:border-brand-gold' }}">
                            {{ $s }}
                        </button>
                    @endforeach
                </div>
            </div>

            <!-- Price Range -->
            <div class="space-y-2">
                <h3 class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-black/50">Precio (€)</h3>
                <div class="grid grid-cols-2 gap-2">
                    <input type="number" wire:model.live.debounce.400ms="minPrice" placeholder="Mín"
                           class="w-full bg-brand-ivory border border-brand-black/10 rounded-xl px-3 py-2 text-xs text-brand-black focus:outline-hidden focus:border-brand-gold">
                    <input type="number" wire:model.live.debounce.400ms="maxPrice" placeholder="Máx"
                           class="w-full bg-brand-ivory border border-brand-black/10 rounded-xl px-3 py-2 text-xs text-brand-black focus:outline-hidden focus:border-brand-gold">
                </div>
            </div>

            <!-- Quick Switches -->
            <div class="space-y-3 pt-4 border-t border-brand-black/[0.07]">
                <label class="flex items-center justify-between cursor-pointer text-xs font-semibold text-brand-black/80">
                    <span>Solo en Oferta</span>
                    <input type="checkbox" wire:model.live="onSale" class="accent-brand-gold w-4 h-4 rounded">
                </label>
                <label class="flex items-center justify-between cursor-pointer text-xs font-semibold text-brand-black/80">
                    <span>Solo Novedades</span>
                    <input type="checkbox" wire:model.live="isNew" class="accent-brand-gold w-4 h-4 rounded">
                </label>
            </div>
        </aside>

        <!-- Product Grid Column -->
        <section class="lg:col-span-9 space-y-6">
            <!-- Desktop Toolbar -->
            <div class="hidden lg:flex items-center justify-between bg-white px-5 py-3.5 rounded-2xl border border-brand-black/[0.06] shadow-xs">
                <span class="text-xs text-brand-black/60 tabular-nums">
                    Mostrando <strong class="text-brand-black">{{ $products->firstItem() ?? 0 }}–{{ $products->lastItem() ?? 0 }}</strong> de <strong class="text-brand-black">{{ $products->total() }}</strong> artículos
                </span>

                <div class="flex items-center gap-4">
                    <!-- Grid Density Switcher -->
                    <div class="inline-flex items-center gap-1 p-1 rounded-xl bg-brand-ivory border border-brand-black/[0.06]">
                        <button type="button" @click="gridCols = 3"
                                :class="gridCols === 3 ? 'bg-brand-black text-brand-gold' : 'text-brand-black/45 hover:text-brand-black'"
                                class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition-colors cursor-pointer" title="3 columnas">3 col</button>
                        <button type="button" @click="gridCols = 4"
                                :class="gridCols === 4 ? 'bg-brand-black text-brand-gold' : 'text-brand-black/45 hover:text-brand-black'"
                                class="px-2.5 py-1 rounded-lg text-[11px] font-bold transition-colors cursor-pointer" title="4 columnas">4 col</button>
                    </div>

                    <div class="flex items-center gap-2">
                        <span class="text-[11px] uppercase tracking-wider text-brand-black/45 font-bold">Ordenar:</span>
                        <select wire:model.live="sortBy"
                                class="bg-brand-ivory border border-brand-black/10 rounded-xl px-3 py-1.5 text-xs font-semibold text-brand-black focus:outline-hidden focus:border-brand-gold">
                            <option value="popular">Más Populares</option>
                            <option value="price_asc">Precio: Menor a Mayor</option>
                            <option value="price_desc">Precio: Mayor a Menor</option>
                            <option value="new">Novedades Primero</option>
                        </select>
                    </div>
                </div>
            </div>

            <!-- Skeleton Loading State -->
            <div wire:loading.flex class="w-full">
                <div class="w-full grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
                    @for($i = 0; $i < 6; $i++)
                        <div class="bg-white rounded-2xl border border-brand-black/[0.06] overflow-hidden animate-pulse">
                            <div class="bg-brand-stone aspect-[4/5] w-full"></div>
                            <div class="p-5 space-y-3">
                                <div class="h-3 bg-brand-stone rounded w-1/2"></div>
                                <div class="h-4 bg-brand-stone rounded w-4/5"></div>
                                <div class="h-5 bg-brand-stone rounded w-1/3 pt-2"></div>
                            </div>
                        </div>
                    @endfor
                </div>
            </div>

            <!-- Main Product Grid -->
            <div wire:loading.remove>
                @if($products->count() > 0)
                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-6"
                         :class="gridCols === 4 ? 'lg:grid-cols-4' : 'lg:grid-cols-3'">
                        @foreach($products as $product)
                            <x-store.product-card :product="$product" />
                        @endforeach
                    </div>

                    @if($products->hasPages())
                        <div class="mt-12 pt-8 border-t border-brand-black/[0.08]">
                            {{ $products->links() }}
                        </div>
                    @endif
                @else
                    <!-- Empty State -->
                    <div class="bg-white rounded-3xl border border-brand-black/[0.06] p-14 sm:p-20 text-center shadow-xs">
                        <div class="w-16 h-16 rounded-full bg-brand-ivory border border-brand-black/[0.08] flex items-center justify-center mx-auto mb-5 text-brand-gold">
                            <svg class="w-7 h-7" fill="none" stroke="currentColor" stroke-width="1.6" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                            </svg>
                        </div>
                        <h2 class="font-serif text-3xl font-bold text-brand-black">No encontramos equipaciones</h2>
                        <p class="text-sm text-brand-black/55 mt-2 max-w-md mx-auto">
                            Prueba ajustando los filtros seleccionados o explora nuestra colección completa de temporada.
                        </p>
                        <button type="button" wire:click="resetFilters"
                                class="mt-7 px-7 py-3.5 bg-brand-black hover:bg-brand-gold text-white hover:text-brand-black font-bold text-xs uppercase tracking-[0.18em] rounded-full transition-premium cursor-pointer">
                            Restablecer Catálogo
                        </button>
                    </div>
                @endif
            </div>
        </section>
    </div>

    <!-- Complete Mobile Filter Slide-Over Drawer -->
    <div class="fixed inset-0 z-50 overflow-hidden lg:hidden"
         x-show="mobileFiltersOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">
        <div class="absolute inset-0 bg-brand-black/70 backdrop-blur-xs" @click="mobileFiltersOpen = false"></div>

        <div class="absolute inset-y-0 right-0 max-w-full flex pl-10">
            <div class="w-screen max-w-sm bg-white text-brand-black h-full flex flex-col shadow-2xl"
                 x-show="mobileFiltersOpen"
                 x-transition:enter="transform transition duration-300 ease-out"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transform transition duration-250 ease-in"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full">

                <div class="px-6 py-5 border-b border-brand-black/[0.08] flex items-center justify-between">
                    <h2 class="font-serif text-xl font-bold text-brand-black">Filtros</h2>
                    <button type="button" @click="mobileFiltersOpen = false" class="p-1.5 text-brand-black/50 hover:text-brand-black">
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>

                <div class="p-6 space-y-6 flex-1 overflow-y-auto">
                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-black/50">Buscar</label>
                        <input type="text" wire:model.live.debounce.300ms="search" placeholder="Equipo, marca..."
                               class="w-full bg-brand-ivory border border-brand-black/10 rounded-xl px-3.5 py-2.5 text-sm">
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-black/50">Colección</label>
                        <select wire:model.live="category" class="w-full bg-brand-ivory border border-brand-black/10 rounded-xl px-3.5 py-2.5 text-sm">
                            <option value="">Todas las Colecciones</option>
                            @foreach($categoriesList as $cat)
                                <option value="{{ $cat->slug }}">{{ $cat->name }} ({{ $cat->products_count }})</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-black/50">Competición</label>
                        <select wire:model.live="championship" class="w-full bg-brand-ivory border border-brand-black/10 rounded-xl px-3.5 py-2.5 text-sm">
                            <option value="">Todas las ligas</option>
                            @foreach($championshipsList as $champ)
                                <option value="{{ $champ }}">{{ $champ }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-black/50">Marca</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach($brandsList as $b)
                                <button type="button" wire:click="$set('brand', '{{ $brand === $b ? '' : $b }}')"
                                        class="px-3.5 py-1.5 rounded-full text-xs font-semibold border {{ $brand === $b ? 'bg-brand-black text-brand-gold border-brand-black' : 'bg-brand-ivory border-brand-black/10' }}">
                                    {{ $b }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-black/50">Talla</label>
                        <div class="grid grid-cols-5 gap-2">
                            @foreach($sizesList as $s)
                                <button type="button" wire:click="$set('size', '{{ $size === $s ? '' : $s }}')"
                                        class="h-10 rounded-xl text-xs font-bold border {{ $size === $s ? 'bg-brand-black text-brand-gold border-brand-black' : 'bg-white border-brand-black/10' }}">
                                    {{ $s }}
                                </button>
                            @endforeach
                        </div>
                    </div>

                    <div class="space-y-2">
                        <label class="text-[10px] font-bold uppercase tracking-[0.18em] text-brand-black/50">Rango de Precio (€)</label>
                        <div class="grid grid-cols-2 gap-2">
                            <input type="number" wire:model.live.debounce.400ms="minPrice" placeholder="Mín" class="w-full bg-brand-ivory border border-brand-black/10 rounded-xl px-3 py-2 text-xs">
                            <input type="number" wire:model.live.debounce.400ms="maxPrice" placeholder="Máx" class="w-full bg-brand-ivory border border-brand-black/10 rounded-xl px-3 py-2 text-xs">
                        </div>
                    </div>

                    <div class="space-y-3 pt-4 border-t border-brand-black/[0.08]">
                        <label class="flex items-center justify-between text-sm font-medium">
                            <span>Solo Ofertas</span>
                            <input type="checkbox" wire:model.live="onSale" class="accent-brand-gold w-4 h-4">
                        </label>
                        <label class="flex items-center justify-between text-sm font-medium">
                            <span>Solo Novedades</span>
                            <input type="checkbox" wire:model.live="isNew" class="accent-brand-gold w-4 h-4">
                        </label>
                    </div>
                </div>

                <div class="p-5 bg-brand-ivory border-t border-brand-black/[0.08] flex gap-3">
                    <button type="button" wire:click="resetFilters" @click="mobileFiltersOpen = false"
                            class="flex-1 py-3 rounded-xl border border-brand-black/15 text-xs font-bold uppercase tracking-wider">
                        Limpiar
                    </button>
                    <button type="button" @click="mobileFiltersOpen = false"
                            class="flex-1 py-3 rounded-xl bg-brand-black text-brand-gold text-xs font-bold uppercase tracking-wider">
                        Ver {{ $products->total() }}
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>
