<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    
    <title>{{ $title ?? 'Camisetas de Fútbol - Premium E-Commerce' }}</title>
    
    <meta name="description" content="{{ $seoDescription ?? 'La mejor tienda e-commerce de camisetas de fútbol de alta gama en España. Real Madrid, Barcelona, España y más con flocado oficial.' }}">
    <meta name="keywords" content="{{ $seoKeywords ?? 'camisetas de futbol, camisetas premium, camisetas madrid, camiseta espana' }}">
    <link rel="canonical" href="{{ request()->url() }}">

    <!-- OpenGraph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? 'Camisetas de Fútbol - Premium E-Commerce' }}">
    <meta property="og:description" content="{{ $seoDescription ?? 'Boutique premium de camisetas de fútbol en España.' }}">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:site_name" content="Camisetas de Fútbol">
    
    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title" content="{{ $title ?? 'Camisetas de Fútbol - Premium E-Commerce' }}">
    <meta property="twitter:description" content="{{ $seoDescription ?? 'Boutique premium de camisetas de fútbol en España.' }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Vite Styles & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    
    @livewireStyles
</head>
<body class="min-h-screen font-sans bg-brand-light-grey text-brand-black antialiased selection:bg-brand-gold selection:text-brand-black" x-data="{ cartOpen: false, searchOpen: false }">

    <!-- Header / Navbar -->
    @php $isHome = request()->routeIs('home'); @endphp
    <header class="fixed top-0 left-0 w-full z-40 transition-all duration-300 transition-premium"
            x-data="{ scrolled: {{ $isHome ? 'false' : 'true' }} }"
            @if($isHome)
            @scroll.window="scrolled = (window.pageYOffset > 50)"
            @endif
            :class="scrolled ? 'bg-brand-black/90 backdrop-blur-md border-b border-white/5 py-4 shadow-lg' : 'bg-transparent py-6'">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 flex items-center justify-between">
            
            <!-- Logo -->
            <a href="{{ route('home') }}" class="flex items-center group">
                <img src="/images/logo.png" alt="CAMISETAS DE FÚTBOL" class="h-16 w-auto object-contain transform group-hover:scale-105 transition-all duration-300">
            </a>

            <!-- Navigation Links -->
            <nav class="hidden md:flex items-center gap-8">
                <a href="{{ route('home') }}" class="text-sm font-medium tracking-wide transition-colors duration-300 {{ request()->routeIs('home') ? 'text-brand-gold' : 'text-white/80 hover:text-brand-gold' }}">Inicio</a>
                <a href="{{ route('catalog') }}" class="text-sm font-medium tracking-wide transition-colors duration-300 {{ request()->routeIs('catalog') && !request('is_new') && !request('on_sale') ? 'text-brand-gold' : 'text-white/80 hover:text-brand-gold' }}">Catálogo</a>
                <a href="{{ route('catalog', ['is_new' => 1]) }}" class="text-sm font-medium tracking-wide transition-colors duration-300 {{ request('is_new') ? 'text-brand-gold' : 'text-white/80 hover:text-brand-gold' }}">Novedades</a>
                <a href="{{ route('catalog', ['on_sale' => 1]) }}" class="text-sm font-medium tracking-wide transition-colors duration-300 {{ request('on_sale') ? 'text-brand-gold' : 'text-white/80 hover:text-brand-gold' }}">Promociones</a>
                <a href="{{ route('faq') }}" class="text-sm font-medium tracking-wide transition-colors duration-300 {{ request()->routeIs('faq') ? 'text-brand-gold' : 'text-white/80 hover:text-brand-gold' }}">FAQ</a>
                <a href="{{ route('contact') }}" class="text-sm font-medium tracking-wide transition-colors duration-300 {{ request()->routeIs('contact') ? 'text-brand-gold' : 'text-white/80 hover:text-brand-gold' }}">Contacto</a>
            </nav>

            <!-- Utility Actions -->
            <div class="flex items-center gap-4">
                
                <!-- Search Button -->
                <button @click="searchOpen = true" class="p-2 text-white/80 hover:text-brand-gold transition-colors duration-300 focus:outline-hidden" aria-label="Buscar">
                    <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"/>
                    </svg>
                </button>

                <!-- User Account -->
                @auth
                    <a href="{{ route('dashboard') }}" class="p-2 text-white/80 hover:text-brand-gold transition-colors duration-300" aria-label="Mi Cuenta">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"/>
                        </svg>
                    </a>
                @else
                    <a href="{{ route('login') }}" class="p-2 text-white/80 hover:text-brand-gold transition-colors duration-300" aria-label="Iniciar Sesión">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"/>
                        </svg>
                    </a>
                @endauth

                <!-- Cart Button -->
                <livewire:cart-counter />
            </div>
        </div>
    </header>

    <!-- Main Content Area -->
    <main class="min-h-screen pt-24 pb-12">
        {{ $slot }}
    </main>

    <!-- Footer -->
    <footer class="bg-brand-black text-white py-16 border-t border-white/5">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 grid grid-cols-1 md:grid-cols-4 gap-12">
            
            <!-- Column 1: Brand -->
            <div class="flex flex-col gap-4">
                <a href="{{ route('home') }}" class="flex items-center">
                    <img src="/images/logo.png" alt="CAMISETAS DE FÚTBOL" class="h-20 w-auto object-contain">
                </a>
                <p class="text-sm text-white/50 leading-relaxed">
                    Boutique premium e-commerce de camisetas de fútbol exclusivas en España. Tejidos oficiales y flocado premium.
                </p>
                <div class="text-xs text-brand-gold mt-2 font-mono">
                    © 2026 CAMISETAS DE FUTBOL. Todos los derechos reservados.
                </div>
            </div>

            <!-- Column 2: Competiciones -->
            <div>
                <h4 class="font-serif text-sm tracking-wider font-bold text-brand-gold uppercase mb-6">Competiciones</h4>
                <ul class="space-y-3 text-sm text-white/60">
                    <li><a href="{{ route('catalog', ['championship' => 'La Liga']) }}" class="hover:text-brand-gold transition-colors duration-300">La Liga Española</a></li>
                    <li><a href="{{ route('catalog', ['championship' => 'Premier League']) }}" class="hover:text-brand-gold transition-colors duration-300">Premier League</a></li>
                    <li><a href="{{ route('catalog', ['category' => 'selecciones-nacionales']) }}" class="hover:text-brand-gold transition-colors duration-300">Selecciones Nacionales</a></li>
                    <li><a href="{{ route('catalog') }}" class="hover:text-brand-gold transition-colors duration-300 font-medium text-brand-gold">Ver Todo el Catálogo</a></li>
                </ul>
            </div>

            <!-- Column 3: Ayuda & Legal -->
            <div>
                <h4 class="font-serif text-sm tracking-wider font-bold text-brand-gold uppercase mb-6">Información</h4>
                <ul class="space-y-3 text-sm text-white/60">
                    <li><a href="{{ route('faq') }}" class="hover:text-brand-gold transition-colors duration-300">Preguntas Frecuentes</a></li>
                    <li><a href="{{ route('legal', ['page' => 'cgv']) }}" class="hover:text-brand-gold transition-colors duration-300">Condiciones Generales (CGV)</a></li>
                    <li><a href="{{ route('legal', ['page' => 'privacidad']) }}" class="hover:text-brand-gold transition-colors duration-300">Política de Privacidad</a></li>
                    <li><a href="{{ route('legal', ['page' => 'cookies']) }}" class="hover:text-brand-gold transition-colors duration-300">Política de Cookies</a></li>
                </ul>
            </div>

            <!-- Column 4: Newsletter -->
            <div class="flex flex-col gap-4">
                <h4 class="font-serif text-sm tracking-wider font-bold text-brand-gold uppercase mb-4">Newsletter</h4>
                <p class="text-xs text-white/50 leading-relaxed">
                    Suscríbete para recibir ofertas exclusivas de camisetas de fútbol y novedades de clubes españoles.
                </p>
                <livewire:newsletter-form />
            </div>

        </div>
    </footer>

    <!-- Search Modal Slider (AlpineJS) -->
    <div class="fixed inset-0 z-50 overflow-hidden" x-show="searchOpen" x-transition:enter="transition-premium duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition-premium duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;">
        <!-- Backdrop -->
        <div class="absolute inset-0 bg-brand-black/85 backdrop-blur-xs" @click="searchOpen = false"></div>
        
        <div class="absolute top-0 left-0 w-full bg-brand-black border-b border-white/10 py-8 px-4 shadow-2xl">
            <div class="max-w-3xl mx-auto flex flex-col gap-4">
                <div class="flex items-center justify-between">
                    <span class="font-serif text-lg text-brand-gold font-bold">Búsqueda Instantánea</span>
                    <button @click="searchOpen = false" class="p-1 text-white/60 hover:text-white transition-colors duration-300">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <livewire:instant-search />
            </div>
        </div>
    </div>

    <!-- Slide-over Cart (AlpineJS) -->
    <div class="fixed inset-0 z-50 overflow-hidden" x-show="cartOpen" x-transition:enter="transition duration-300" x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100" x-transition:leave="transition duration-300" x-transition:leave-start="opacity-100" x-transition:leave-end="opacity-0" style="display: none;">
        <div class="absolute inset-0 bg-brand-black/60 backdrop-blur-xs" @click="cartOpen = false"></div>

        <div class="absolute inset-y-0 right-0 max-w-full flex pl-10">
            <div class="w-screen max-w-md"
                 x-show="cartOpen"
                 x-transition:enter="transform transition duration-300 ease-out"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transform transition duration-300 ease-in"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full">
                
                <livewire:cart-sidebar />

            </div>
        </div>
    </div>

    @livewireScripts
</body>
</html>
