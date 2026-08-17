<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    
    <!-- Breadcrumbs -->
    <nav class="flex text-xs text-brand-black/40 uppercase tracking-widest gap-2 mb-8">
        <a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors duration-300">Inicio</a>
        <span>/</span>
        <span class="text-brand-black/70">Finalizar Compra</span>
    </nav>

    <h1 class="font-serif text-3xl sm:text-4xl font-bold text-brand-black mb-8">Datos de Facturación y Envío</h1>

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-12">
        
        <!-- Left: Form -->
        <form wire:submit.prevent="pay" class="lg:col-span-7 bg-white p-6 sm:p-8 rounded-3xl border border-brand-black/5 shadow-xs space-y-6">
            
            <div class="border-b border-brand-black/5 pb-4">
                <h2 class="font-serif text-xl font-bold text-brand-black">Dirección de Envío</h2>
                <p class="text-xs text-brand-black/50 mt-1">Por favor, rellena los datos correspondientes para el envío urgente.</p>
            </div>

            <!-- Shipping Name -->
            <div class="space-y-1">
                <label class="text-xs font-semibold text-brand-black/60 uppercase">Nombre Completo del Destinatario</label>
                <input type="text" wire:model="shipping_name" placeholder="ej. Juan Pérez" 
                       class="w-full bg-brand-light-grey border border-brand-black/10 rounded-lg px-4 py-3 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
                @error('shipping_name') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
            </div>

            <!-- Shipping Phone -->
            <div class="space-y-1">
                <label class="text-xs font-semibold text-brand-black/60 uppercase">Teléfono de Contacto (Para mensajería)</label>
                <input type="tel" wire:model="shipping_phone" placeholder="ej. 600 000 000" 
                       class="w-full bg-brand-light-grey border border-brand-black/10 rounded-lg px-4 py-3 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
                @error('shipping_phone') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
            </div>

            <!-- Shipping Address -->
            <div class="space-y-1">
                <label class="text-xs font-semibold text-brand-black/60 uppercase">Calle, Número, Piso y Puerta</label>
                <input type="text" wire:model="shipping_address" placeholder="ej. Calle Alcalá 123, 3º B" 
                       class="w-full bg-brand-light-grey border border-brand-black/10 rounded-lg px-4 py-3 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold">
                @error('shipping_address') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
            </div>

            <!-- City & Postal Code -->
            <div class="grid grid-cols-2 gap-4">
                <div class="space-y-1">
                    <label class="text-xs font-semibold text-brand-black/60 uppercase">Ciudad / Provincia</label>
                    <input type="text" wire:model="shipping_city" placeholder="ej. Madrid" 
                           class="w-full bg-brand-light-grey border border-brand-black/10 rounded-lg px-4 py-3 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold">
                    @error('shipping_city') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
                </div>
                
                <div class="space-y-1">
                    <label class="text-xs font-semibold text-brand-black/60 uppercase">Código Postal</label>
                    <input type="text" wire:model="shipping_postal_code" placeholder="ej. 28001" 
                           class="w-full bg-brand-light-grey border border-brand-black/10 rounded-lg px-4 py-3 text-sm text-brand-black focus:outline-hidden focus:border-brand-gold">
                    @error('shipping_postal_code') <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> @enderror
                </div>
            </div>

            <!-- Country (Default Spain) -->
            <div class="space-y-1">
                <label class="text-xs font-semibold text-brand-black/60 uppercase">País</label>
                <input type="text" value="España (Península)" disabled 
                       class="w-full bg-brand-light-grey border border-brand-black/5 text-brand-black/40 rounded-lg px-4 py-3 text-sm cursor-not-allowed">
                <p class="text-[10px] text-brand-black/40 mt-1">Actualmente solo realizamos envíos nacionales en España.</p>
            </div>

            <!-- Stripe communication errors -->
            @error('stripe')
                <div class="p-3 bg-brand-promo/10 border border-brand-promo/20 text-brand-promo text-xs rounded-lg">
                    {{ $message }}
                </div>
            @enderror

            <!-- Submit CTA -->
            <button type="submit" 
                    wire:loading.attr="disabled"
                    class="w-full py-4 bg-brand-cta hover:bg-brand-cta/90 text-brand-black font-bold text-sm rounded-xl transition-premium shadow-lg shadow-brand-cta/15 hover:scale-[1.01] flex items-center justify-center gap-2">
                
                <span wire:loading.remove>Ir a la pasarela segura de pago (Stripe)</span>
                <span wire:loading class="flex items-center gap-2">
                    <svg class="animate-spin h-5 w-5 text-brand-black" xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24">
                        <circle class="opacity-25" cx="12" cy="12" r="10" stroke="currentColor" stroke-width="4"></circle>
                        <path class="opacity-75" fill="currentColor" d="M4 12a8 8 0 018-8V0C5.373 0 0 5.373 0 12h4zm2 5.291A7.962 7.962 0 014 12H0c0 3.042 1.135 5.824 3 7.938l3-2.647z"></path>
                    </svg>
                    Redirigiendo a Stripe...
                </span>
            </button>

            <!-- SSL Trust Badge -->
            <div class="flex items-center justify-center gap-2 text-[10px] text-brand-black/40 pt-4 border-t border-brand-black/5">
                <svg class="w-4 h-4 text-brand-success" fill="currentColor" viewBox="0 0 20 20">
                    <path fill-rule="evenodd" d="M2.166 4.9L10 1.954 17.834 4.9A2 2 0 0119 6.788V12a10 10 0 01-9 9.9 10 10 0 01-9-9.9V6.788a2 2 0 011.166-1.888zM10 4.195L4 6.445v5.056c0 4.542 3.054 8.5 6 9.429 2.946-.93 6-4.887 6-9.429V6.445l-6-2.25z" clip-rule="evenodd"/>
                </svg>
                <span>PAGO 100% SEGURO CON ENCRIPTACIÓN SSL</span>
            </div>

        </form>

        <!-- Right: Summary -->
        <aside class="lg:col-span-5 space-y-6">
            
            <div class="bg-white p-6 rounded-3xl border border-brand-black/5 shadow-xs space-y-6">
                <h2 class="font-serif text-lg font-bold text-brand-black border-b border-brand-black/5 pb-3">Resumen de tu Pedido</h2>
                
                <!-- Items list -->
                <div class="space-y-4 divide-y divide-brand-black/5">
                    @foreach($cartItems as $item)
                        <div class="flex gap-4 pt-4 first:pt-0">
                            <!-- Thumbnail -->
                            <div class="w-16 h-16 bg-brand-light-grey rounded-lg overflow-hidden flex-none flex items-center justify-center p-2">
                                <img src="{{ $item['cover_image'] }}" alt="{{ $item['name'] }}" class="max-h-full max-w-full object-contain">
                            </div>

                            <div class="flex-1 min-w-0">
                                <h4 class="text-xs font-semibold truncate text-brand-black">{{ $item['name'] }}</h4>
                                <div class="text-[10px] text-brand-black/50 mt-0.5">
                                    <span>Talla: {{ $item['size'] }}</span> · <span>Cant: {{ $item['quantity'] }}</span>
                                </div>
                                @if($item['custom_name'] || $item['custom_number'])
                                    <div class="text-[9px] bg-brand-gold/10 text-brand-gold border border-brand-gold/20 px-1.5 py-0.5 rounded-xs mt-1 w-fit">
                                        Flocado: {{ $item['custom_name'] ?? '-' }} ({{ $item['custom_number'] ?? '-' }})
                                    </div>
                                @endif
                            </div>

                            <div class="text-xs font-semibold text-brand-black flex-none">
                                €{{ number_format($item['price'] * $item['quantity'], 2, ',', '.') }}
                            </div>
                        </div>
                    @endforeach
                </div>

                <!-- Calculation details -->
                <div class="border-t border-brand-black/5 pt-4 space-y-2 text-xs text-brand-black/75">
                    <div class="flex justify-between">
                        <span>Subtotal:</span>
                        <span>€{{ number_format($subtotal, 2, ',', '.') }}</span>
                    </div>

                    @if($discount > 0)
                        <div class="flex justify-between text-brand-promo font-semibold">
                            <span>Descuento ({{ $coupon['code'] }}):</span>
                            <span>-€{{ number_format($discount, 2, ',', '.') }}</span>
                        </div>
                    @endif

                    <div class="flex justify-between">
                        <span>Gastos de Envío:</span>
                        @if($shipping <= 0)
                            <span class="text-brand-success font-medium">Gratis</span>
                        @else
                            <span>€{{ number_format($shipping, 2, ',', '.') }}</span>
                        @endif
                    </div>

                    <div class="flex justify-between text-sm font-bold text-brand-black border-t border-brand-black/5 pt-3 mt-2">
                        <span>Total a pagar:</span>
                        <span class="text-brand-gold text-base font-serif">€{{ number_format($total, 2, ',', '.') }}</span>
                    </div>
                </div>

            </div>

        </aside>

    </div>

</div>
