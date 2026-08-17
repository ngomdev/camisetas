<div>
    <button @click="cartOpen = true" class="relative p-2 text-white/80 hover:text-brand-gold transition-colors duration-300 focus:outline-hidden" aria-label="Carrito">
        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"/>
        </svg>
        @if($count > 0)
            <span class="absolute top-0 right-0 inline-flex items-center justify-center min-w-5 h-5 px-1 text-[10px] font-bold leading-none text-brand-black bg-brand-gold rounded-full transform translate-x-1.5 -translate-y-1 border border-brand-black">
                {{ $count }}
            </span>
        @endif
    </button>
</div>
