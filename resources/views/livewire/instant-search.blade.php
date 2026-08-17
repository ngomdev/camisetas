<div>
    <!-- Input Field -->
    <div class="relative">
        <input type="text" 
               wire:model.live.debounce.300ms="query" 
               placeholder="Busca tu equipo, liga, jugador, marca..." 
               class="w-full bg-white/5 border border-white/20 rounded-lg py-4 pl-12 pr-4 text-white placeholder-white/40 focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold text-lg font-light transition-premium"
               autofocus>
        <span class="absolute left-4 top-1/2 -translate-y-1/2 text-white/40">
            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
            </svg>
        </span>
    </div>

    <!-- Results Panel -->
    @php $results = $this->getResults(); @endphp
    
    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-8">
        
        <!-- Categories Column -->
        <div class="md:col-span-1 border-r border-white/10 pr-6">
            <h3 class="text-xs font-semibold tracking-wider text-brand-gold uppercase mb-4">
                {{ $results['is_default'] ? 'Categorías Populares' : 'Categorías Encontradas' }}
            </h3>
            
            @if(count($results['categories']) > 0)
                <div class="flex flex-col gap-3">
                    @foreach($results['categories'] as $cat)
                        <a href="{{ route('catalog', ['category' => $cat->slug]) }}" @click="searchOpen = false"
                           class="flex items-center justify-between text-sm text-white/80 hover:text-brand-gold py-1.5 transition-colors duration-300">
                            <span>{{ $cat->name }}</span>
                            <svg class="w-4 h-4 opacity-50" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M9 5l7 7-7 7"/>
                            </svg>
                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-white/40">No se encontraron categorías.</p>
            @endif
        </div>

        <!-- Products Column -->
        <div class="md:col-span-2">
            <h3 class="text-xs font-semibold tracking-wider text-brand-gold uppercase mb-4">
                {{ $results['is_default'] ? 'Productos Destacados' : 'Productos Encontrados' }}
            </h3>

            @if(count($results['products']) > 0)
                <div class="flex flex-col gap-4">
                    @foreach($results['products'] as $prod)
                        <a href="{{ route('product', ['slug' => $prod->slug]) }}" @click="searchOpen = false"
                           class="flex items-center gap-4 p-2 rounded-lg hover:bg-white/5 transition-colors duration-300 group">
                            
                            <!-- Thumbnail -->
                            <div class="w-12 h-12 bg-white/5 rounded-md overflow-hidden flex-none">
                                <img src="{{ $prod->cover_image }}" alt="{{ $prod->name }}" class="w-full h-full object-cover">
                            </div>

                            <!-- Name, Brand, Team -->
                            <div class="flex-1 min-w-0">
                                <h4 class="text-sm font-medium text-white truncate group-hover:text-brand-gold transition-colors duration-300">
                                    {{ $prod->name }}
                                </h4>
                                <span class="text-xs text-white/50">{{ $prod->brand }} · {{ $prod->team }}</span>
                            </div>

                            <!-- Price -->
                            <div class="flex-none text-right">
                                <span class="text-sm font-semibold text-white">€{{ number_format($prod->price, 2, ',', '.') }}</span>
                                @if($prod->compare_at_price)
                                    <div class="text-xs text-white/40 line-through">€{{ number_format($prod->compare_at_price, 2, ',', '.') }}</div>
                                @endif
                            </div>

                        </a>
                    @endforeach
                </div>
            @else
                <p class="text-xs text-white/40">No se encontraron camisetas con ese término.</p>
            @endif

        </div>

    </div>
</div>
