<div class="max-w-xl mx-auto px-4 py-16 text-center space-y-8">
    
    <!-- Error Badge icon -->
    <div class="w-20 h-20 bg-brand-promo/10 border border-brand-promo/20 rounded-full flex items-center justify-center mx-auto text-brand-promo">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"/>
        </svg>
    </div>

    <!-- Title & Explanation -->
    <div class="space-y-2">
        <span class="text-xs font-semibold tracking-wider text-brand-promo uppercase font-semibold">Pago Fallido o Cancelado</span>
        <h1 class="font-serif text-3xl font-bold text-brand-black">No se pudo procesar el pago</h1>
        <p class="text-sm text-brand-black/60 font-light leading-relaxed">
            Lo sentimos, el pago no se ha podido completar a través de Stripe. No se ha realizado ningún cargo en tu cuenta bancaria. 
            Puedes intentar la compra de nuevo.
        </p>
    </div>

    <!-- Info Box -->
    <div class="bg-white p-6 rounded-2xl border border-brand-black/5 shadow-xs text-xs text-brand-black/75 space-y-2">
        <p>
            <strong>Código de referencia temporal:</strong> {{ $orderNumber ?: 'N/A' }}
        </p>
        <p class="text-brand-black/50 leading-relaxed font-light">
            Tus productos siguen reservados en tu carrito local. Pulsa el botón inferior para abrirlo de nuevo y reintentar el checkout.
        </p>
    </div>

    <!-- Actions -->
    <div class="flex flex-col sm:flex-row gap-4 justify-center">
        <button @click="cartOpen = true" 
                class="px-8 py-3.5 bg-brand-cta hover:bg-brand-cta/90 text-brand-black font-bold text-sm rounded-xl transition-all duration-300 shadow-lg shadow-brand-cta/10">
            Reabrir Carrito
        </button>
        <a href="{{ route('catalog') }}" 
           class="px-8 py-3.5 bg-brand-light-grey hover:bg-brand-black/5 border border-brand-black/10 text-brand-black font-semibold text-sm rounded-xl transition-all duration-300">
            Volver al Catálogo
        </a>
    </div>

</div>
