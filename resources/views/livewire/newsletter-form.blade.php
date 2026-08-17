<div>
    <form wire:submit.prevent="subscribe" class="flex flex-col gap-2">
        <div class="flex">
            <input type="email" wire:model="email" placeholder="Tu correo electrónico" 
                   class="flex-1 px-4 py-2.5 bg-white/5 border border-white/10 rounded-l-md text-white text-sm focus:outline-hidden focus:border-brand-gold focus:ring-1 focus:ring-brand-gold" required>
            <button type="submit" 
                    class="px-4 py-2.5 bg-brand-gold hover:bg-brand-gold/90 text-brand-black font-semibold text-sm rounded-r-md transition-colors duration-300">
                Suscribir
            </button>
        </div>
        @error('email') 
            <span class="text-xs text-brand-promo font-medium">{{ $message }}</span> 
        @enderror
        @if($successMessage) 
            <span class="text-xs text-brand-success font-medium">{{ $successMessage }}</span> 
        @endif
    </form>
</div>
