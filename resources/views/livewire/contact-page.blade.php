<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Breadcrumbs -->
    <nav class="flex text-xs text-brand-black/40 uppercase tracking-widest gap-2 mb-8 justify-center">
        <a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors duration-300">Inicio</a>
        <span>/</span>
        <span class="text-brand-black/70">Contacto</span>
    </nav>

    <!-- Header -->
    <div class="text-center space-y-4 mb-16">
        <span class="text-xs font-semibold tracking-wider text-brand-gold uppercase">Contacto</span>
        <h1 class="font-serif text-4xl sm:text-5xl font-bold text-brand-black">¿Hablamos de Fútbol?</h1>
        <p class="text-sm text-brand-black/60 font-light max-w-md mx-auto leading-relaxed">
            Estamos a tu disposición para ayudarte con cualquier incidencia o consulta sobre tu pedido.
        </p>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-start">
        
        <!-- Left: Contact Details -->
        <div class="lg:col-span-5 space-y-8 bg-brand-black text-white p-8 sm:p-10 rounded-3xl relative overflow-hidden shadow-xl">
            <div class="absolute inset-0 bg-radial-[circle_at_20%_20%] from-brand-gold/10 via-transparent to-transparent opacity-60"></div>
            
            <div class="relative z-10 space-y-6">
                
                <div>
                    <h2 class="font-serif text-2xl font-bold text-white mb-2">Información de Contacto</h2>
                    <p class="text-xs text-white/50 leading-relaxed font-light">Resolveremos tus consultas en menos de 24 horas hábiles.</p>
                </div>

                <div class="space-y-4 text-sm font-light text-white/80">
                    <!-- Telephone -->
                    <div class="flex items-center gap-3">
                        <span class="text-brand-gold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.94.725l.548 2.2a1 1 0 01-.321.988l-1.305.98a10.582 10.582 0 004.872 4.872l.98-1.305a1 1 0 01.988-.321l2.2.548a1 1 0 01.725.94V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"/>
                            </svg>
                        </span>
                        <span>+34 900 000 000 (Soporte Gratuito)</span>
                    </div>

                    <!-- Email -->
                    <div class="flex items-center gap-3">
                        <span class="text-brand-gold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"/>
                            </svg>
                        </span>
                        <span>soporte@camisetasdefutbol.es</span>
                    </div>

                    <!-- Schedule -->
                    <div class="flex items-center gap-3">
                        <span class="text-brand-gold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"/>
                            </svg>
                        </span>
                        <span>Lunes a Viernes: 09:00 - 18:00 (Soporte Telefónico)</span>
                    </div>

                    <!-- Address -->
                    <div class="flex items-center gap-3">
                        <span class="text-brand-gold">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </span>
                        <span>Paseo de la Castellana 250, Madrid, España</span>
                    </div>
                </div>

                <div class="border-t border-white/10 pt-6">
                    <p class="text-xs text-white/40 leading-relaxed font-light">
                        También puedes consultar nuestra sección de <a href="{{ route('faq') }}" class="text-brand-gold underline font-semibold">Preguntas Frecuentes (FAQ)</a> para resolver tus dudas de inmediato.
                    </p>
                </div>

            </div>

        </div>

        <!-- Right: Contact Form -->
        <div class="lg:col-span-7 bg-white p-8 rounded-3xl border border-brand-black/5 shadow-xs">
            <form wire:submit.prevent="submit" class="space-y-6">
                
                <!-- Success Message -->
                @if($successMessage)
                    <div class="p-4 bg-brand-success/10 border border-brand-success/20 text-brand-success text-sm rounded-lg font-medium">
                        {{ $successMessage }}
                    </div>
                @endif

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-brand-black/60 uppercase">Nombre Completo</label>
                        <input type="text" wire:model="name" placeholder="ej. Carlos Silva" 
                               class="w-full bg-brand-light-grey border border-brand-black/10 rounded-lg px-4 py-2.5 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
                        @error('name') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
                    </div>

                    <div class="space-y-1">
                        <label class="text-xs font-semibold text-brand-black/60 uppercase">Correo Electrónico</label>
                        <input type="email" wire:model="email" placeholder="ej. carlos@ejemplo.com" 
                               class="w-full bg-brand-light-grey border border-brand-black/10 rounded-lg px-4 py-2.5 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
                        @error('email') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
                    </div>
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-semibold text-brand-black/60 uppercase">Asunto de la Consulta</label>
                    <input type="text" wire:model="subject" placeholder="ej. Estado de mi envío o consulta de tallas" 
                           class="w-full bg-brand-light-grey border border-brand-black/10 rounded-lg px-4 py-2.5 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
                    @error('subject') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
                </div>

                <div class="space-y-1">
                    <label class="text-xs font-semibold text-brand-black/60 uppercase">Mensaje detallado</label>
                    <textarea wire:model="message" rows="5" placeholder="Escribe tu consulta aquí..." 
                              class="w-full bg-brand-light-grey border border-brand-black/10 rounded-lg px-4 py-2.5 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold"></textarea>
                    @error('message') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
                </div>

                <button type="submit" 
                        class="w-full py-3.5 bg-brand-black hover:bg-brand-gold hover:text-brand-black text-white font-bold text-sm rounded-xl transition-all duration-300">
                    Enviar Mensaje
                </button>

            </form>
        </div>

    </div>

</div>
