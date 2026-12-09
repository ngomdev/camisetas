<div class="max-w-xl mx-auto px-4 text-center space-y-8">
    <div class="w-20 h-20 bg-red-50 border border-red-200 rounded-full flex items-center justify-center mx-auto text-brand-promo">
        <svg class="w-10 h-10" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
            <path stroke-linecap="round" stroke-linejoin="round" d="M12 9v3.75m-9.303 3.376c-.866 1.5.217 3.374 1.948 3.374h14.71c1.73 0 2.813-1.874 1.948-3.374L13.949 3.378c-.866-1.5-3.032-1.5-3.898 0L2.697 16.126zM12 15.75h.007v.008H12v-.008z"/>
        </svg>
    </div>

    <div class="space-y-2.5">
        <span class="text-[11px] font-bold tracking-[0.22em] text-brand-promo uppercase">Pago Cancelado</span>
        <h1 class="font-serif text-4xl font-bold text-brand-black">No se completó el pago</h1>
        <p class="text-sm text-brand-black/60 leading-relaxed">
            No se ha realizado ningún cargo en tu tarjeta. Tus equipaciones siguen intactas en tu bolsa para que puedas reintentarlo cuando quieras.
        </p>
    </div>

    <div class="bg-white p-6 rounded-3xl border border-brand-black/[0.06] shadow-xs text-xs text-brand-black/70 space-y-2">
        <p>
            <strong>Referencia temporal:</strong> <span class="font-mono">{{ $orderNumber ?: 'N/A' }}</span>
        </p>
        <p class="text-brand-black/50 leading-relaxed">
            Puedes volver a tu bolsa para revisar tus tallas o retomar el proceso de pago seguro con Stripe.
        </p>
    </div>

    <div class="flex flex-col sm:flex-row gap-3 justify-center">
        <a href="{{ route('checkout') }}"
           class="px-8 py-3.5 bg-brand-gold hover:bg-brand-gold-light text-brand-black font-bold text-xs uppercase tracking-[0.18em] rounded-full transition-premium">
            Reintentar Pago
        </a>
        <button type="button" @click="cartOpen = true"
                class="px-8 py-3.5 bg-brand-black hover:bg-brand-charcoal text-white font-bold text-xs uppercase tracking-[0.18em] rounded-full transition-premium cursor-pointer">
            Ver Mi Bolsa
        </button>
    </div>
</div>
