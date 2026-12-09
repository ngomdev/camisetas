<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">

    <nav class="flex text-[11px] font-semibold text-brand-black/45 uppercase tracking-[0.18em] gap-2 mb-6 justify-center">
        <a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors">Inicio</a>
        <span>/</span>
        <span class="text-brand-black">Contacto</span>
    </nav>

    <div class="text-center space-y-3 mb-14">
        <span class="text-[11px] font-bold tracking-[0.24em] text-brand-gold uppercase">Atención al Cliente</span>
        <h1 class="font-serif text-4xl sm:text-5xl font-bold text-brand-black">¿Hablamos de Fútbol?</h1>
        <p class="text-sm text-brand-black/60 max-w-md mx-auto leading-relaxed">
            Estamos a tu disposición para resolver cualquier consulta sobre tallas, envíos o personalización oficial.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-10 items-start">
        <!-- Left Concierge Card -->
        <div class="lg:col-span-5 bg-brand-black text-white p-8 sm:p-10 rounded-3xl relative overflow-hidden shadow-2xl space-y-8">
            <div class="absolute inset-0 bg-radial-[circle_at_20%_20%] from-brand-gold/15 via-transparent to-transparent"></div>

            <div class="relative z-10 space-y-6">
                <div>
                    <span class="text-[10px] font-bold tracking-[0.22em] text-brand-gold uppercase">Boutique Madrid</span>
                    <h2 class="font-serif text-3xl font-bold text-white mt-1">Información Directa</h2>
                    <p class="text-xs text-white/55 mt-1.5 leading-relaxed">Respuesta garantizada en menos de 24 horas laborables.</p>
                </div>

                <div class="space-y-4 text-sm text-white/80">
                    <div class="flex items-center gap-3.5">
                        <span class="w-9 h-9 rounded-xl bg-white/[0.06] border border-white/10 flex items-center justify-center text-brand-gold flex-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </span>
                        <span>+34 900 000 000</span>
                    </div>

                    <div class="flex items-center gap-3.5">
                        <span class="w-9 h-9 rounded-xl bg-white/[0.06] border border-white/10 flex items-center justify-center text-brand-gold flex-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <span>soporte@camisetasdefutbol.es</span>
                    </div>

                    <div class="flex items-center gap-3.5">
                        <span class="w-9 h-9 rounded-xl bg-white/[0.06] border border-white/10 flex items-center justify-center text-brand-gold flex-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <span>Lunes a Viernes · 09:00 – 18:00</span>
                    </div>

                    <div class="flex items-center gap-3.5">
                        <span class="w-9 h-9 rounded-xl bg-white/[0.06] border border-white/10 flex items-center justify-center text-brand-gold flex-none">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </span>
                        <span>Paseo de la Castellana 250, Madrid</span>
                    </div>
                </div>

                <div class="border-t border-white/10 pt-5 text-xs text-white/50">
                    ¿Buscas una respuesta inmediata? Visita nuestras <a href="{{ route('faq') }}" class="text-brand-gold underline font-semibold">Preguntas Frecuentes</a>.
                </div>
            </div>
        </div>

        <!-- Right Contact Form -->
        <div class="lg:col-span-7 bg-white p-7 sm:p-9 rounded-3xl border border-brand-black/[0.06] shadow-[0_6px_28px_rgba(9,9,11,0.04)]">
            <form wire:submit.prevent="submit" class="space-y-5">
                @if($successMessage)
                    <div class="p-4 bg-emerald-50 border border-emerald-200 text-emerald-800 text-sm rounded-xl font-medium">
                        {{ $successMessage }}
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-black/60">Nombre Completo</label>
                        <input type="text" wire:model="name" placeholder="ej. Carlos Silva"
                               class="w-full bg-brand-ivory border border-brand-black/12 rounded-xl px-4 py-3 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
                        @error('name') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-1.5">
                        <label class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-black/60">Correo Electrónico</label>
                        <input type="email" wire:model="email" placeholder="ej. carlos@ejemplo.com"
                               class="w-full bg-brand-ivory border border-brand-black/12 rounded-xl px-4 py-3 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
                        @error('email') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-black/60">Asunto</label>
                    <input type="text" wire:model="subject" placeholder="ej. Consulta sobre talla o estado de pedido"
                           class="w-full bg-brand-ivory border border-brand-black/12 rounded-xl px-4 py-3 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
                    @error('subject') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1.5">
                    <label class="text-[10px] font-bold uppercase tracking-[0.16em] text-brand-black/60">Mensaje</label>
                    <textarea wire:model="message" rows="5" placeholder="Cuéntanos cómo podemos ayudarte..."
                              class="w-full bg-brand-ivory border border-brand-black/12 rounded-xl px-4 py-3 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold"></textarea>
                    @error('message') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
                </div>

                <button type="submit"
                        class="w-full py-4 bg-brand-black hover:bg-brand-gold text-white hover:text-brand-black font-bold text-xs uppercase tracking-[0.18em] rounded-xl transition-premium cursor-pointer">
                    Enviar Consulta
                </button>
            </form>
        </div>
    </div>
</div>
