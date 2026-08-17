<div class="max-w-4xl mx-auto px-4 py-8" x-data="{ active: null }">
    
    <!-- Breadcrumbs -->
    <nav class="flex text-xs text-brand-black/40 uppercase tracking-widest gap-2 mb-8 justify-center">
        <a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors duration-300">Inicio</a>
        <span>/</span>
        <span class="text-brand-black/70">Preguntas Frecuentes</span>
    </nav>

    <!-- Header -->
    <div class="text-center space-y-4 mb-16">
        <span class="text-xs font-semibold tracking-wider text-brand-gold uppercase">Soporte y Ayuda</span>
        <h1 class="font-serif text-4xl sm:text-5xl font-bold text-brand-black">Preguntas Frecuentes</h1>
        <p class="text-sm text-brand-black/60 font-light max-w-md mx-auto leading-relaxed">
            Resolvemos tus dudas sobre envíos, tallas, calidades, métodos de pago y personalización de camisetas.
        </p>
    </div>

    <!-- Accordions List -->
    @if(count($faqs) > 0)
        <div class="space-y-4">
            @foreach($faqs as $faq)
                <div class="bg-white rounded-2xl border border-brand-black/5 overflow-hidden transition-all duration-300 shadow-xs"
                     :class="active === {{ $faq->id }} ? 'border-brand-gold/30 shadow-md' : ''">
                    
                    <!-- Question (Trigger) -->
                    <button @click="active = (active === {{ $faq->id }} ? null : {{ $faq->id }})" 
                            class="w-full flex items-center justify-between p-6 text-left font-semibold text-brand-black hover:text-brand-gold focus:outline-hidden transition-colors duration-300">
                        <span>{{ $faq->question }}</span>
                        
                        <span class="ml-4 flex-none text-brand-gold transition-transform duration-300"
                              :class="active === {{ $faq->id }} ? 'rotate-180' : ''">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19 9l-7 7-7-7"/>
                            </svg>
                        </span>
                    </button>

                    <!-- Answer (Content) -->
                    <div x-show="active === {{ $faq->id }}" 
                         x-collapse 
                         class="border-t border-brand-black/5 bg-brand-light-grey/20">
                        <div class="p-6 text-sm text-brand-black/70 leading-relaxed font-light">
                            {!! $faq->answer !!}
                        </div>
                    </div>

                </div>
            @endforeach
        </div>
    @else
        <div class="text-center p-12 bg-white rounded-2xl border border-brand-black/5 shadow-xs">
            <p class="text-sm text-brand-black/50">No hay preguntas registradas actualmente.</p>
        </div>
    @endif

    <!-- Support callout -->
    <div class="mt-16 text-center bg-brand-black text-white p-8 sm:p-12 rounded-3xl relative overflow-hidden shadow-xl">
        <div class="absolute inset-0 bg-radial-[circle_at_80%_80%] from-brand-gold/10 via-transparent to-transparent opacity-60"></div>
        <div class="relative z-10 space-y-4 max-w-lg mx-auto">
            <h2 class="font-serif text-2xl font-bold">¿Tienes alguna otra consulta?</h2>
            <p class="text-white/60 text-sm leading-relaxed font-light">
                Nuestro departamento de atención al cliente está a tu entera disposición de lunes a viernes para ayudarte en lo que necesites.
            </p>
            <a href="{{ route('contact') }}" 
               class="inline-block mt-4 px-8 py-3 bg-brand-gold hover:bg-brand-gold/90 text-brand-black font-bold text-sm rounded-lg transition-colors duration-300">
                Contactar con Soporte
            </a>
        </div>
    </div>

</div>
