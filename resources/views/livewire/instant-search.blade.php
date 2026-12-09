<div class="space-y-5">
    <!-- Search Input -->
    <div class="relative">
        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-brand-gold">
            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
            </svg>
        </span>
        <input type="search"
               wire:model.live.debounce.250ms="query"
               placeholder="Real Madrid, España, Nike..."
               class="w-full bg-white/[0.05] border border-white/15 rounded-2xl py-3.5 sm:py-4 pl-12 pr-16 text-white placeholder-white/40 focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold text-base transition-premium"
               autofocus>
        @if($query !== '')
            <button type="button" wire:click="clearSearch" class="absolute right-4 top-1/2 -translate-y-1/2 text-white/50 hover:text-white text-xs font-semibold cursor-pointer">
                Borrar
            </button>
        @endif
    </div>

    <!-- Horizontal Scrollable Trending Chips on Mobile -->
    <div class="flex items-center gap-2 overflow-x-auto hide-scrollbar pb-0.5">
        <span class="text-[10px] font-bold uppercase tracking-[0.16em] text-white/40 flex-none">Tendencias:</span>
        @foreach(['Real Madrid', 'España', 'Barcelona', 'Adidas', 'Nike'] as $trend)
            <button type="button"
                    wire:click="selectTerm('{{ $trend }}')"
                    class="flex-none px-3 py-1.5 rounded-full text-xs text-white/80 bg-white/[0.06] hover:bg-brand-gold hover:text-brand-black border border-white/10 hover:border-brand-gold transition-colors cursor-pointer">
                {{ $trend }}
            </button>
        @endforeach
    </div>

    <!-- Results -->
    @php $results = $this->getResults(); @endphp

    <div class="grid grid-cols-1 md:grid-cols-12 gap-6 pt-3 border-t border-white/10">
        <!-- Products First on Mobile for Immediate Action -->
        <div class="order-1 md:order-2 md:col-span-8 space-y-3">
            <div class="flex items-center justify-between gap-2">
                <h3 class="text-[10px] font-bold tracking-[0.2em] text-brand-gold uppercase">
                    {{ $results['is_default'] ? 'Selección Destacada' : 'Camisetas Encontradas' }}
                </h3>
                @if(!$results['is_default'] && count($results['products']) > 0)
                    <a href="{{ route('catalog', ['buscar' => $query]) }}"
                       @click="searchOpen = false"
                       class="text-xs text-brand-gold hover:underline">
                        Ver todos →
                    </a>
                @endif
            </div>

            @if(count($results['products']) > 0)
                <div class="space-y-2 max-h-[45vh] sm:max-h-[340px] overflow-y-auto pr-1">
                    @foreach($results['products'] as $prod)
                        <a href="{{ route('product', ['slug' => $prod->slug]) }}"
                           @click="searchOpen = false"
                           class="flex items-center gap-3.5 p-2 rounded-2xl hover:bg-white/[0.05] active:bg-white/[0.08] border border-transparent hover:border-white/10 transition-all group">
                            <div class="w-13 h-16 studio-frame rounded-xl overflow-hidden flex-none border border-white/10">
                                <img src="{{ $prod->cover_image }}" alt="{{ $prod->name }}" class="w-full h-full object-cover">
                            </div>

                            <div class="flex-1 min-w-0">
                                <p class="text-[10px] uppercase tracking-[0.14em] text-white/45 truncate">{{ $prod->brand }} · {{ $prod->team }}</p>
                                <h4 class="text-sm font-semibold text-white truncate group-hover:text-brand-gold transition-colors mt-0.5">
                                    {{ $prod->name }}
                                </h4>
                            </div>

                            <div class="flex-none text-right tabular-nums">
                                <span class="font-serif text-base font-bold text-white">€{{ number_format((float) $prod->price, 2, ',', '.') }}</span>
                                @if($prod->compare_at_price)
                                    <div class="text-[11px] text-white/35 line-through">€{{ number_format((float) $prod->compare_at_price, 2, ',', '.') }}</div>
                                @endif
                            </div>
                        </a>
                    @endforeach
                </div>
            @else
                <div class="py-8 text-center">
                    <p class="text-sm text-white/50">No encontramos camisetas para “{{ $query }}”.</p>
                    <a href="{{ route('catalog') }}" @click="searchOpen = false" class="inline-block mt-3 text-xs font-semibold text-brand-gold hover:underline">
                        Explorar todo el catálogo →
                    </a>
                </div>
            @endif
        </div>

        <!-- Categories Column -->
        <div class="order-2 md:order-1 md:col-span-4 md:border-r md:border-white/10 md:pr-5 space-y-3 pt-4 md:pt-0 border-t md:border-t-0 border-white/10">
            <h3 class="text-[10px] font-bold tracking-[0.2em] text-brand-gold uppercase">
                {{ $results['is_default'] ? 'Colecciones' : 'Categorías' }}
            </h3>

            @if(count($results['categories']) > 0)
                <div class="grid grid-cols-2 md:grid-cols-1 gap-2">
                    @foreach($results['categories'] as $cat)
                        <a href="{{ route('catalog', ['categoria' => $cat->slug]) }}"
                           @click="searchOpen = false"
                           class="flex items-center justify-between text-xs sm:text-sm text-white/80 hover:text-brand-gold bg-white/[0.04] md:bg-transparent hover:bg-white/[0.05] px-3 py-2.5 rounded-xl transition-colors">
                            <span class="truncate">{{ $cat->name }}</span>
                            <svg class="w-4 h-4 opacity-50 flex-none" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M8.25 4.5l7.5 7.5-7.5 7.5"/>
                            </svg>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-white/40">Sin categorías coincidentes.</p>
            @endif
        </div>
    </div>
</div>
