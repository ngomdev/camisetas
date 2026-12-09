<!DOCTYPE html>
<html lang="es" class="scroll-smooth">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">

    <title>{{ $title ?? 'Camisetas de Fútbol · Boutique Oficial Premium' }}</title>

    <meta name="description" content="{{ $seoDescription ?? 'La boutique e-commerce de camisetas de fútbol de alta gama en España. Real Madrid, FC Barcelona, Selección Española y más con flocado oficial.' }}">
    <meta name="keywords" content="{{ $seoKeywords ?? 'camisetas de futbol, camisetas premium, camisetas madrid, camiseta espana' }}">
    <link rel="canonical" href="{{ request()->url() }}">

    <!-- OpenGraph / Facebook -->
    <meta property="og:type" content="website">
    <meta property="og:title" content="{{ $title ?? 'Camisetas de Fútbol · Boutique Oficial Premium' }}">
    <meta property="og:description" content="{{ $seoDescription ?? 'Boutique premium de camisetas de fútbol en España.' }}">
    <meta property="og:url" content="{{ request()->url() }}">
    <meta property="og:site_name" content="Camisetas de Fútbol">

    <!-- Twitter -->
    <meta property="twitter:card" content="summary_large_image">
    <meta property="twitter:title" content="{{ $title ?? 'Camisetas de Fútbol · Boutique Oficial Premium' }}">
    <meta property="twitter:description" content="{{ $seoDescription ?? 'Boutique premium de camisetas de fútbol en España.' }}">

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>

    <!-- Vite Styles & JS -->
    @vite(['resources/css/app.css', 'resources/js/app.js'])

    @livewireStyles
</head>
<body class="min-h-screen font-sans bg-brand-ivory text-brand-black antialiased selection:bg-brand-gold selection:text-brand-black overflow-x-hidden"
      x-data="{
          cartOpen: false,
          searchOpen: false,
          mobileMenuOpen: false,
          toast: null,
          toastTimer: null,
          showToast(detail) {
              const payload = Array.isArray(detail) ? detail[0] : detail;
              this.toast = {
                  message: payload?.message || 'Actualizado correctamente',
                  type: payload?.type || 'success'
              };
              clearTimeout(this.toastTimer);
              this.toastTimer = setTimeout(() => { this.toast = null; }, 3500);
          }
      }"
      :class="(cartOpen || searchOpen || mobileMenuOpen) ? 'overflow-hidden' : ''"
      @open-cart-drawer.window="cartOpen = true"
      @notify.window="showToast($event.detail)"
      @keydown.window.cmd.k.prevent="searchOpen = true"
      @keydown.window.ctrl.k.prevent="searchOpen = true"
      @keydown.window.escape="searchOpen = false; mobileMenuOpen = false; cartOpen = false">

    @php
        $isHome = request()->routeIs('home');
        $isCatalogAll = request()->routeIs('catalog') && !request('novedades') && !request('rebajas');
        $hideMobileTabBar = request()->routeIs('product', 'checkout');
    @endphp

    <!-- Fixed Top Chrome (Announcement Bar + Navigation) -->
    <div class="fixed top-0 inset-x-0 z-40 transition-premium"
         x-data="{ scrolled: {{ $isHome ? 'false' : 'true' }} }"
         @if($isHome)
         @scroll.window="scrolled = (window.pageYOffset > 30)"
         @endif>

        <!-- Luxury Announcement Bar -->
        <div class="bg-brand-black text-white/80 border-b border-white/[0.07] text-[10px] sm:text-[11px] tracking-[0.12em] sm:tracking-[0.14em] uppercase safe-pt">
            <div class="max-w-7xl mx-auto px-3 sm:px-6 lg:px-8 h-8 sm:h-9 flex items-center justify-between gap-3">
                <span class="hidden md:inline-flex items-center gap-2 text-white/60">
                    <span class="w-1.5 h-1.5 rounded-full bg-brand-gold"></span>
                    Licencia 100% Oficial · Envío desde España
                </span>
                <p class="mx-auto md:mx-0 text-center truncate">
                    Envío <strong class="text-brand-gold font-semibold">GRATIS +60€</strong> · Código <strong class="text-white font-semibold">ORO10</strong> (-10%)
                </p>
                <a href="{{ route('catalog', ['rebajas' => 1]) }}" class="hidden md:inline-flex items-center gap-1 text-brand-gold hover:text-brand-gold-light transition-colors font-semibold">
                    Ofertas
                    <svg class="w-3 h-3" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M13.5 4.5L21 12m0 0l-7.5 7.5M21 12H3"/>
                    </svg>
                </a>
            </div>
        </div>

        <!-- Architectural Header -->
        <header class="transition-premium"
                :class="scrolled
                    ? 'bg-brand-black/94 backdrop-blur-xl border-b border-white/[0.08] py-2.5 sm:py-3 shadow-[0_12px_40px_rgba(0,0,0,0.28)]'
                    : 'bg-gradient-to-b from-brand-black/85 to-transparent py-3 sm:py-4'">
            <div class="max-w-7xl mx-auto px-3.5 sm:px-6 lg:px-8 flex items-center justify-between gap-2 sm:gap-4">

                <!-- Left: Mobile Hamburger + Logo -->
                <div class="flex items-center gap-2 sm:gap-3 min-w-0">
                    <button type="button"
                            @click="mobileMenuOpen = true"
                            class="md:hidden w-10 h-10 -ml-1.5 rounded-full flex items-center justify-center text-white/90 hover:text-brand-gold active:bg-white/10 transition-colors focus:outline-hidden"
                            aria-label="Abrir menú">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25H12"/>
                        </svg>
                    </button>

                    <a href="{{ route('home') }}" class="flex items-center gap-2 sm:gap-3 group min-w-0">
                        <img src="/images/logo.png" alt="CAMISETAS DE FÚTBOL" class="h-9 sm:h-12 w-auto object-contain flex-none transform group-hover:scale-105 transition-premium">
                        <div class="flex flex-col leading-none min-w-0">
                            <span class="font-serif text-[15px] sm:text-lg font-bold tracking-[0.06em] text-white group-hover:text-brand-gold transition-colors truncate">
                                CAMISETAS
                            </span>
                            <span class="text-[8px] sm:text-[9px] font-semibold tracking-[0.26em] sm:tracking-[0.32em] text-brand-gold uppercase mt-0.5 truncate">
                                Maison de Fútbol
                            </span>
                        </div>
                    </a>
                </div>

                <!-- Center: Desktop Editorial Navigation -->
                <nav class="hidden md:flex items-center gap-7 lg:gap-9" aria-label="Navegación principal">
                    <a href="{{ route('home') }}"
                       class="editorial-underline text-xs font-semibold uppercase tracking-[0.16em] transition-colors {{ request()->routeIs('home') ? 'text-brand-gold editorial-underline-active' : 'text-white/80 hover:text-white' }}">
                        Inicio
                    </a>
                    <a href="{{ route('catalog') }}"
                       class="editorial-underline text-xs font-semibold uppercase tracking-[0.16em] transition-colors {{ $isCatalogAll ? 'text-brand-gold editorial-underline-active' : 'text-white/80 hover:text-white' }}">
                        Catálogo
                    </a>
                    <a href="{{ route('catalog', ['novedades' => 1]) }}"
                       class="editorial-underline text-xs font-semibold uppercase tracking-[0.16em] transition-colors {{ request('novedades') ? 'text-brand-gold editorial-underline-active' : 'text-white/80 hover:text-white' }}">
                        Novedades
                    </a>
                    <a href="{{ route('catalog', ['rebajas' => 1]) }}"
                       class="editorial-underline text-xs font-semibold uppercase tracking-[0.16em] transition-colors {{ request('rebajas') ? 'text-brand-gold editorial-underline-active' : 'text-white/80 hover:text-white' }}">
                        Ofertas
                    </a>
                    <a href="{{ route('faq') }}"
                       class="editorial-underline text-xs font-semibold uppercase tracking-[0.16em] transition-colors {{ request()->routeIs('faq') ? 'text-brand-gold editorial-underline-active' : 'text-white/80 hover:text-white' }}">
                        FAQ
                    </a>
                    <a href="{{ route('contact') }}"
                       class="editorial-underline text-xs font-semibold uppercase tracking-[0.16em] transition-colors {{ request()->routeIs('contact') ? 'text-brand-gold editorial-underline-active' : 'text-white/80 hover:text-white' }}">
                        Contacto
                    </a>
                </nav>

                <!-- Right: Utility Actions -->
                <div class="flex items-center gap-1.5 sm:gap-2.5 flex-none">
                    <button type="button"
                            @click="searchOpen = true"
                            class="inline-flex items-center justify-center gap-2 w-10 h-10 sm:w-auto sm:h-auto sm:px-3.5 sm:py-2 rounded-full text-white/85 hover:text-white bg-white/[0.06] hover:bg-white/[0.12] border border-white/[0.08] transition-premium focus:outline-hidden cursor-pointer"
                            aria-label="Buscar camisetas">
                        <svg class="w-4 h-4 text-brand-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                        </svg>
                        <span class="hidden lg:inline text-xs text-white/60">Buscar</span>
                        <kbd class="hidden lg:inline-flex items-center px-1.5 py-0.5 text-[10px] font-mono text-white/40 bg-white/[0.06] rounded border border-white/10">⌘K</kbd>
                    </button>

                    @auth
                        <a href="{{ route('user.orders') }}"
                           class="hidden sm:inline-flex items-center justify-center w-10 h-10 rounded-full text-white/80 hover:text-brand-gold hover:bg-white/[0.06] transition-premium"
                           title="Mis Pedidos"
                           aria-label="Mis Pedidos">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                            </svg>
                        </a>
                    @else
                        <a href="{{ route('login') }}"
                           class="hidden sm:inline-flex items-center justify-center w-10 h-10 rounded-full text-white/80 hover:text-brand-gold hover:bg-white/[0.06] transition-premium"
                           title="Iniciar Sesión"
                           aria-label="Iniciar Sesión">
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                            </svg>
                        </a>
                    @endauth

                    <livewire:cart-counter />
                </div>
            </div>
        </header>
    </div>

    <!-- Main Content Area -->
    <main class="min-h-screen {{ $isHome ? '' : 'pt-28 sm:pt-32 pb-16 sm:pb-20' }}">
        {{ $slot }}
    </main>

    <!-- Editorial Flagship Footer -->
    <footer class="bg-brand-black text-white border-t border-white/[0.08] {{ $hideMobileTabBar ? 'pb-24 lg:pb-0' : 'pb-20 md:pb-0' }}">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-12 sm:py-16 lg:py-20">
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-10 lg:gap-10">

                <!-- Brand Manifesto -->
                <div class="lg:col-span-4 space-y-4 sm:space-y-5">
                    <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                        <img src="/images/logo.png" alt="CAMISETAS DE FÚTBOL" class="h-12 sm:h-14 w-auto object-contain">
                        <div class="flex flex-col leading-none">
                            <span class="font-serif text-lg sm:text-xl font-bold tracking-[0.06em] text-white">CAMISETAS</span>
                            <span class="text-[9px] font-semibold tracking-[0.3em] text-brand-gold uppercase mt-0.5">Maison de Fútbol</span>
                        </div>
                    </a>
                    <p class="text-xs sm:text-sm text-white/55 leading-relaxed max-w-sm">
                        Boutique oficial especializada en camisetas de fútbol de alta gama en España. Tejidos técnicos de jugador, escudos termosellados y taller de flocado oficial.
                    </p>
                    <div class="flex flex-wrap items-center gap-2 pt-1">
                        <span class="px-2.5 py-1 text-[10px] font-semibold tracking-wider uppercase rounded-md bg-white/[0.05] border border-white/10 text-white/60">Visa</span>
                        <span class="px-2.5 py-1 text-[10px] font-semibold tracking-wider uppercase rounded-md bg-white/[0.05] border border-white/10 text-white/60">Mastercard</span>
                        <span class="px-2.5 py-1 text-[10px] font-semibold tracking-wider uppercase rounded-md bg-white/[0.05] border border-white/10 text-white/60">Stripe SSL</span>
                    </div>
                </div>

                <!-- 2-Column Links Grid on Mobile -->
                <div class="grid grid-cols-2 gap-8 lg:col-span-4">
                    <div>
                        <h4 class="text-[11px] font-bold tracking-[0.2em] text-brand-gold uppercase mb-4 sm:mb-5">Colecciones</h4>
                        <ul class="space-y-2.5 sm:space-y-3 text-xs sm:text-sm text-white/60">
                            <li><a href="{{ route('catalog', ['liga' => 'La Liga']) }}" class="hover:text-white transition-colors">La Liga Española</a></li>
                            <li><a href="{{ route('catalog', ['liga' => 'Premier League']) }}" class="hover:text-white transition-colors">Premier League</a></li>
                            <li><a href="{{ route('catalog', ['categoria' => 'selecciones-nacionales']) }}" class="hover:text-white transition-colors">Selecciones</a></li>
                            <li><a href="{{ route('catalog', ['novedades' => 1]) }}" class="hover:text-white transition-colors">Novedades 25/26</a></li>
                            <li><a href="{{ route('catalog', ['rebajas' => 1]) }}" class="text-brand-gold hover:text-brand-gold-light font-medium transition-colors">Ofertas</a></li>
                        </ul>
                    </div>

                    <div>
                        <h4 class="text-[11px] font-bold tracking-[0.2em] text-brand-gold uppercase mb-4 sm:mb-5">Atención</h4>
                        <ul class="space-y-2.5 sm:space-y-3 text-xs sm:text-sm text-white/60">
                            <li><a href="{{ route('faq') }}" class="hover:text-white transition-colors">FAQ</a></li>
                            <li><a href="{{ route('contact') }}" class="hover:text-white transition-colors">Contacto</a></li>
                            <li><a href="{{ route('legal', ['page' => 'cgv']) }}" class="hover:text-white transition-colors">Condiciones</a></li>
                            <li><a href="{{ route('legal', ['page' => 'privacidad']) }}" class="hover:text-white transition-colors">Privacidad</a></li>
                            <li><a href="{{ route('legal', ['page' => 'cookies']) }}" class="hover:text-white transition-colors">Cookies</a></li>
                        </ul>
                    </div>
                </div>

                <!-- Private Club Newsletter -->
                <div class="lg:col-span-4 space-y-3.5 sm:space-y-4">
                    <h4 class="text-[11px] font-bold tracking-[0.2em] text-brand-gold uppercase">Club Privado</h4>
                    <p class="text-xs sm:text-sm text-white/55 leading-relaxed">
                        Accede antes que nadie a ediciones limitadas, lanzamientos de temporada y códigos exclusivos.
                    </p>
                    <livewire:newsletter-form />
                    <p class="text-[11px] text-white/35">
                        Al suscribirte aceptas nuestra <a href="{{ route('legal', ['page' => 'privacidad']) }}" class="underline hover:text-white/60">política de privacidad</a>.
                    </p>
                </div>
            </div>

            <!-- Bottom Legal Line -->
            <div class="mt-10 sm:mt-14 pt-6 sm:pt-8 border-t border-white/[0.08] flex flex-col sm:flex-row items-center justify-between gap-3 text-xs text-white/40 text-center sm:text-left">
                <p>© {{ date('Y') }} CAMISETAS DE FÚTBOL. Todos los derechos reservados.</p>
                <p class="flex items-center gap-2">
                    <span class="w-2 h-2 rounded-full bg-brand-success"></span>
                    Envíos Express 24/48h a toda España Peninsular
                </p>
            </div>
        </div>
    </footer>

    <!-- App-Style Mobile Bottom Navigation Bar (Hidden on PDP & Checkout to avoid bar collision) -->
    @if(!$hideMobileTabBar)
        <nav class="md:hidden fixed bottom-0 inset-x-0 z-30 bg-brand-black/95 backdrop-blur-xl border-t border-white/10 safe-pb" aria-label="Navegación móvil inferior">
            <div class="grid grid-cols-5 h-15 items-center text-[10px] font-semibold tracking-wider uppercase">
                <a href="{{ route('home') }}"
                   class="flex flex-col items-center justify-center gap-1 py-1.5 {{ request()->routeIs('home') ? 'text-brand-gold' : 'text-white/60 active:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M2.25 12l8.954-8.955c.44-.439 1.152-.439 1.591 0L21.75 12M4.5 9.75v10.125c0 .621.504 1.125 1.125 1.125H9.75v-4.875c0-.621.504-1.125 1.125-1.125h2.25c.621 0 1.125.504 1.125 1.125V21h4.125c.621 0 1.125-.504 1.125-1.125V9.75"/>
                    </svg>
                    <span>Inicio</span>
                </a>

                <a href="{{ route('catalog') }}"
                   class="flex flex-col items-center justify-center gap-1 py-1.5 {{ request()->routeIs('catalog') ? 'text-brand-gold' : 'text-white/60 active:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M3.75 6A2.25 2.25 0 016 3.75h2.25A2.25 2.25 0 0110.5 6v2.25a2.25 2.25 0 01-2.25 2.25H6a2.25 2.25 0 01-2.25-2.25V6zM3.75 15.75A2.25 2.25 0 016 13.5h2.25a2.25 2.25 0 012.25 2.25V18a2.25 2.25 0 01-2.25 2.25H6A2.25 2.25 0 013.75 18v-2.25zM13.5 6a2.25 2.25 0 012.25-2.25H18A2.25 2.25 0 0120.25 6v2.25A2.25 2.25 0 0118 10.5h-2.25a2.25 2.25 0 01-2.25-2.25V6zM13.5 15.75a2.25 2.25 0 012.25-2.25H18a2.25 2.25 0 012.25 2.25V18A2.25 2.25 0 0118 20.25h-2.25A2.25 2.25 0 0113.5 18v-2.25z"/>
                    </svg>
                    <span>Tienda</span>
                </a>

                <button type="button" @click="searchOpen = true"
                        class="flex flex-col items-center justify-center gap-1 py-1.5 text-white/60 active:text-brand-gold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                    <span>Buscar</span>
                </button>

                <button type="button" @click="cartOpen = true"
                        class="flex flex-col items-center justify-center gap-1 py-1.5 text-white/60 active:text-brand-gold">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 10.5V6a3.75 3.75 0 10-7.5 0v4.5m11.356-1.993l1.263 12c.07.665-.45 1.243-1.119 1.243H4.25a1.125 1.125 0 01-1.12-1.243l1.264-12A1.125 1.125 0 015.513 7.5h12.974c.576 0 1.059.435 1.119 1.007z"/>
                    </svg>
                    <span>Bolsa</span>
                </button>

                <a href="{{ auth()->check() ? route('user.orders') : route('login') }}"
                   class="flex flex-col items-center justify-center gap-1 py-1.5 {{ request()->routeIs('user.orders', 'dashboard') ? 'text-brand-gold' : 'text-white/60 active:text-white' }}">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="1.8" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 6a3.75 3.75 0 11-7.5 0 3.75 3.75 0 017.5 0zM4.501 20.118a7.5 7.5 0 0114.998 0A17.933 17.933 0 0112 21.75c-2.676 0-5.216-.584-7.499-1.632z"/>
                    </svg>
                    <span>Cuenta</span>
                </a>
            </div>
        </nav>
    @endif

    <!-- Mobile Navigation Drawer -->
    <div class="fixed inset-0 z-50 md:hidden" x-show="mobileMenuOpen" style="display: none;">
        <div class="absolute inset-0 bg-black/75 backdrop-blur-xs"
             x-show="mobileMenuOpen"
             x-transition:enter="transition-opacity ease-out duration-300"
             x-transition:enter-start="opacity-0"
             x-transition:enter-end="opacity-100"
             x-transition:leave="transition-opacity ease-in duration-200"
             x-transition:leave-start="opacity-100"
             x-transition:leave-end="opacity-0"
             @click="mobileMenuOpen = false"></div>

        <aside class="relative w-[86vw] max-w-xs h-full bg-brand-black text-white border-r border-white/10 flex flex-col shadow-2xl"
               x-show="mobileMenuOpen"
               x-transition:enter="transform transition ease-out duration-300"
               x-transition:enter-start="-translate-x-full"
               x-transition:enter-end="translate-x-0"
               x-transition:leave="transform transition ease-in duration-200"
               x-transition:leave-start="translate-x-0"
               x-transition:leave-end="-translate-x-full">

            <div class="p-4 border-b border-white/10 flex items-center justify-between safe-pt">
                <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="flex items-center gap-2.5">
                    <img src="/images/logo.png" alt="CAMISETAS DE FÚTBOL" class="h-9 w-auto object-contain">
                    <span class="font-serif text-lg font-bold tracking-wider">CAMISETAS</span>
                </a>
                <button type="button" @click="mobileMenuOpen = false" class="w-10 h-10 rounded-full flex items-center justify-center text-white/70 hover:text-white active:bg-white/10" aria-label="Cerrar menú">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                    </svg>
                </button>
            </div>

            <div class="flex-1 overflow-y-auto p-4 space-y-5">
                <button type="button"
                        @click="mobileMenuOpen = false; searchOpen = true"
                        class="w-full flex items-center gap-3 px-4 py-3 rounded-xl bg-white/[0.06] border border-white/10 text-sm text-white/60">
                    <svg class="w-4 h-4 text-brand-gold" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" d="M21 21l-5.197-5.197m0 0A7.5 7.5 0 105.196 5.196a7.5 7.5 0 0010.607 10.607z"/>
                    </svg>
                    Buscar equipo, jugador...
                </button>

                <nav class="flex flex-col space-y-1">
                    <a href="{{ route('home') }}" @click="mobileMenuOpen = false" class="px-3.5 py-3 rounded-xl text-sm font-semibold {{ request()->routeIs('home') ? 'bg-brand-gold/15 text-brand-gold' : 'text-white/85 active:bg-white/5' }}">Inicio</a>
                    <a href="{{ route('catalog') }}" @click="mobileMenuOpen = false" class="px-3.5 py-3 rounded-xl text-sm font-semibold {{ $isCatalogAll ? 'bg-brand-gold/15 text-brand-gold' : 'text-white/85 active:bg-white/5' }}">Todo el Catálogo</a>
                    <a href="{{ route('catalog', ['novedades' => 1]) }}" @click="mobileMenuOpen = false" class="px-3.5 py-3 rounded-xl text-sm font-semibold {{ request('novedades') ? 'bg-brand-gold/15 text-brand-gold' : 'text-white/85 active:bg-white/5' }}">Novedades 25/26</a>
                    <a href="{{ route('catalog', ['rebajas' => 1]) }}" @click="mobileMenuOpen = false" class="px-3.5 py-3 rounded-xl text-sm font-semibold {{ request('rebajas') ? 'bg-brand-gold/15 text-brand-gold' : 'text-brand-gold active:bg-white/5' }}">Ofertas y Promociones</a>
                </nav>

                <div class="pt-4 border-t border-white/10 space-y-1">
                    <p class="px-3.5 pb-1 text-[10px] font-bold tracking-[0.2em] uppercase text-white/40">Competiciones</p>
                    <a href="{{ route('catalog', ['categoria' => 'la-liga']) }}" @click="mobileMenuOpen = false" class="block px-3.5 py-2.5 text-sm text-white/75 active:text-brand-gold">La Liga</a>
                    <a href="{{ route('catalog', ['categoria' => 'premier-league']) }}" @click="mobileMenuOpen = false" class="block px-3.5 py-2.5 text-sm text-white/75 active:text-brand-gold">Premier League</a>
                    <a href="{{ route('catalog', ['categoria' => 'selecciones-nacionales']) }}" @click="mobileMenuOpen = false" class="block px-3.5 py-2.5 text-sm text-white/75 active:text-brand-gold">Selecciones Nacionales</a>
                </div>

                <div class="pt-4 border-t border-white/10 space-y-1">
                    <a href="{{ route('faq') }}" @click="mobileMenuOpen = false" class="block px-3.5 py-2.5 text-sm text-white/75">Preguntas Frecuentes</a>
                    <a href="{{ route('contact') }}" @click="mobileMenuOpen = false" class="block px-3.5 py-2.5 text-sm text-white/75">Contacto</a>
                    @auth
                        <a href="{{ route('user.orders') }}" @click="mobileMenuOpen = false" class="block px-3.5 py-2.5 text-sm text-brand-gold font-semibold">Mis Pedidos</a>
                        <a href="{{ route('dashboard') }}" @click="mobileMenuOpen = false" class="block px-3.5 py-2.5 text-sm text-white/75">Mi Cuenta</a>
                    @else
                        <a href="{{ route('login') }}" @click="mobileMenuOpen = false" class="block px-3.5 py-2.5 text-sm text-brand-gold font-semibold">Iniciar Sesión / Registro</a>
                    @endauth
                </div>
            </div>

            <div class="p-4 bg-white/[0.03] border-t border-white/10 text-xs text-white/60 safe-pb">
                Código <strong class="text-brand-gold">ORO10</strong> para -10% en toda la tienda.
            </div>
        </aside>
    </div>

    <!-- Command-Palette Search Overlay (Full-screen Sheet on Mobile) -->
    <div class="fixed inset-0 z-50 overflow-y-auto"
         x-show="searchOpen"
         x-transition:enter="transition ease-out duration-250"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-200"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">
        <div class="fixed inset-0 bg-brand-black/85 backdrop-blur-md" @click="searchOpen = false"></div>

        <div class="relative w-full max-w-3xl mx-auto sm:mt-20 sm:px-4 sm:pb-12 min-h-screen sm:min-h-0 flex flex-col">
            <div class="flex-1 sm:flex-none bg-brand-charcoal sm:border sm:border-white/12 sm:rounded-3xl p-4 sm:p-8 shadow-[0_30px_90px_rgba(0,0,0,0.65)] safe-pt safe-pb">
                <div class="flex items-center justify-between mb-4 sm:mb-5">
                    <div class="flex items-center gap-2.5">
                        <span class="w-2 h-2 rounded-full bg-brand-gold"></span>
                        <span class="text-xs font-bold tracking-[0.22em] text-brand-gold uppercase">Búsqueda Boutique</span>
                    </div>
                    <button type="button" @click="searchOpen = false" class="inline-flex items-center gap-1.5 p-2 -mr-2 text-xs text-white/60 hover:text-white transition-colors cursor-pointer" aria-label="Cerrar búsqueda">
                        <kbd class="hidden sm:inline px-1.5 py-0.5 rounded bg-white/10 text-[10px] font-mono">ESC</kbd>
                        <svg class="w-5 h-5" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12"/>
                        </svg>
                    </button>
                </div>
                <livewire:instant-search />
            </div>
        </div>
    </div>

    <!-- Slide-over Luxury Cart Drawer (Zero Horizontal Overflow on Phones) -->
    <div class="fixed inset-0 z-50 overflow-hidden"
         x-show="cartOpen"
         x-transition:enter="transition ease-out duration-300"
         x-transition:enter-start="opacity-0"
         x-transition:enter-end="opacity-100"
         x-transition:leave="transition ease-in duration-250"
         x-transition:leave-start="opacity-100"
         x-transition:leave-end="opacity-0"
         style="display: none;">
        <div class="absolute inset-0 bg-brand-black/75 backdrop-blur-xs" @click="cartOpen = false"></div>

        <div class="absolute inset-y-0 right-0 flex justify-end w-full pointer-events-none">
            <div class="w-[92vw] max-w-md h-full pointer-events-auto"
                 x-show="cartOpen"
                 x-transition:enter="transform transition duration-350 ease-out"
                 x-transition:enter-start="translate-x-full"
                 x-transition:enter-end="translate-x-0"
                 x-transition:leave="transform transition duration-250 ease-in"
                 x-transition:leave-start="translate-x-0"
                 x-transition:leave-end="translate-x-full">
                <livewire:cart-sidebar />
            </div>
        </div>
    </div>

    <!-- Global Toast Notification (Positioned above Mobile Bottom Bar) -->
    <div x-show="toast"
         x-transition:enter="transform transition ease-out duration-300"
         x-transition:enter-start="translate-y-4 opacity-0"
         x-transition:enter-end="translate-y-0 opacity-100"
         x-transition:leave="transform transition ease-in duration-200"
         x-transition:leave-start="translate-y-0 opacity-100"
         x-transition:leave-end="translate-y-4 opacity-0"
         style="display: none;"
         class="fixed bottom-20 sm:bottom-5 left-4 right-4 sm:left-auto sm:right-5 z-50 sm:max-w-sm">
        <div class="flex items-center gap-3 px-4 py-3.5 rounded-2xl shadow-2xl border backdrop-blur-xl text-sm font-medium"
             :class="toast?.type === 'error'
                ? 'bg-brand-promo text-white border-white/15'
                : 'bg-brand-black/95 text-white border-brand-gold/30'">
            <span class="flex-none w-2 h-2 rounded-full"
                  :class="toast?.type === 'error' ? 'bg-white' : 'bg-brand-gold'"></span>
            <span x-text="toast?.message" class="leading-snug"></span>
        </div>
    </div>

    @livewireScripts
</body>
</html>
