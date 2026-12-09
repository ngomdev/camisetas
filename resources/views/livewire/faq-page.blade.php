<div class="max-w-4xl mx-auto px-4 sm:px-6" x-data="{ active: {{ $faqs->first()?->id ?? 'null' }} }">

    <nav class="flex text-[11px] font-semibold text-brand-black/45 uppercase tracking-[0.18em] gap-2 mb-6 justify-center">
        <a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors">Inicio</a>
        <span>/</span>
        <span class="text-brand-black">Preguntas Frecuentes</span>
    </nav>

    <div class="text-center space-y-3 mb-14">
        <span class="text-[11px] font-bold tracking-[0.24em] text-brand-gold uppercase">Centro de Ayuda</span>
        <h1 class="font-serif text-4xl sm:text-5xl font-bold text-brand-black">Preguntas Frecuentes</h1>
        <p class="text-sm text-brand-black/60 max-w-lg mx-auto leading-relaxed">
            Todo lo que necesitas saber sobre autenticidad, tallas, flocado oficial, envíos 24/48h y cambios.
        </p>
    </div>

    @if(count($faqs) > 0)
        <div class="space-y-3.5">
            @foreach($faqs as $faq)
                <div class="bg-white rounded-2xl border overflow-hidden transition-premium"
                     :class="active === {{ $faq->id }} ? 'border-brand-gold/50 shadow-md' : 'border-brand-black/[0.06]'">
                    <button type="button"
                            @click="active = (active === {{ $faq->id }} ? null : {{ $faq->id }})"
                            class="w-full flex items-center justify-between gap-3 p-4 sm:p-6 text-left font-bold text-sm sm:text-base text-brand-black hover:text-brand-gold focus:outline-hidden transition-colors cursor-pointer">
                        <span>{{ $faq->question }}</span>
                        <span class="ml-4 flex-none w-8 h-8 rounded-full bg-brand-ivory flex items-center justify-center text-brand-gold transition-transform duration-300"
                              :class="active === {{ $faq->id }} ? 'rotate-180 bg-brand-black' : ''">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2.2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M19.5 8.25l-7.5 7.5-7.5-7.5"/>
                            </svg>
                        </span>
                    </button>

                    <div x-show="active === {{ $faq->id }}" x-collapse class="border-t border-brand-black/[0.06] bg-brand-ivory/60">
                        <div class="p-6 text-sm text-brand-black/75 leading-relaxed">
                            {!! $faq->answer !!}
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <div class="text-center p-12 bg-white rounded-3xl border border-brand-black/[0.06]">
            <p class="text-sm text-brand-black/50">No hay preguntas registradas actualmente.</p>
        </div>
    @endif

    <div class="mt-16 text-center bg-brand-black text-white p-10 sm:p-12 rounded-3xl relative overflow-hidden shadow-2xl">
        <div class="absolute inset-0 bg-radial-[circle_at_80%_20%] from-brand-gold/15 via-transparent to-transparent"></div>
        <div class="relative z-10 space-y-4 max-w-lg mx-auto">
            <span class="text-[10px] font-bold tracking-[0.24em] text-brand-gold uppercase">Atención Personalizada</span>
            <h2 class="font-serif text-3xl font-bold">¿Necesitas ayuda con tu pedido?</h2>
            <p class="text-white/60 text-sm leading-relaxed">
                Nuestro equipo en Madrid responde en menos de 24 horas laborables para asesorarte con tallas, envíos o flocado.
            </p>
            <a href="{{ route('contact') }}"
               class="inline-flex items-center gap-2 mt-2 px-8 py-3.5 bg-brand-gold hover:bg-brand-gold-light text-brand-black font-bold text-xs uppercase tracking-[0.18em] rounded-full transition-premium">
                Contactar con Soporte
            </a>
        </div>
    </div>
</div>
