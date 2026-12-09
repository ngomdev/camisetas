<div>
    <form wire:submit.prevent="subscribe" class="space-y-2.5">
        <div class="flex rounded-xl overflow-hidden border border-white/15 bg-white/[0.04] focus-within:border-brand-gold transition-colors">
            <input type="email"
                   wire:model="email"
                   placeholder="tu@email.com"
                   class="flex-1 min-w-0 px-4 py-3 bg-transparent text-white placeholder-white/40 text-sm focus:outline-hidden"
                   required>
            <button type="submit"
                    class="px-5 py-3 bg-brand-gold hover:bg-brand-gold-light text-brand-black font-bold text-xs uppercase tracking-[0.14em] transition-colors cursor-pointer">
                Unirme
            </button>
        </div>
        @error('email')
            <p class="text-xs text-red-400 font-medium">{{ $message }}</p>
        @enderror
        @if($successMessage)
            <p class="text-xs text-emerald-400 font-medium">{{ $successMessage }}</p>
        @endif
    </form>
</div>
