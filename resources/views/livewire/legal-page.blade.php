<div class="max-w-4xl mx-auto px-4 sm:px-6">
    <nav class="flex text-[11px] font-semibold text-brand-black/45 uppercase tracking-[0.18em] gap-2 mb-6">
        <a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors">Inicio</a>
        <span>/</span>
        <span class="text-brand-black">Información Legal</span>
    </nav>

    <article class="bg-white rounded-2xl sm:rounded-3xl border border-brand-black/[0.06] p-5 sm:p-12 shadow-xs prose prose-sm max-w-none text-brand-black/80 leading-relaxed">
        @if($page === 'cookies')
            <span class="text-[11px] font-bold tracking-[0.22em] text-brand-gold uppercase not-prose">Normativa</span>
            <h1 class="font-serif text-4xl font-bold text-brand-black mt-1 mb-2">Política de Cookies</h1>
            <p class="text-xs text-brand-black/45">Última actualización: Julio 2026</p>

            <p>Esta política regula el uso de cookies en el sitio web oficial de <strong>CAMISETAS DE FÚTBOL</strong>.</p>

            <h2 class="font-serif text-2xl font-bold text-brand-black mt-8">1. ¿Qué es una Cookie?</h2>
            <p>Una cookie es un pequeño fichero de texto que un sitio web almacena en el navegador del usuario para recordar su sesión, preferencias y el contenido de su bolsa de compra.</p>

            <h2 class="font-serif text-2xl font-bold text-brand-black mt-8">2. Cookies Utilizadas</h2>
            <ul>
                <li><strong>Cookies técnicas esenciales:</strong> Necesarias para mantener la sesión, gestionar el carrito de compra y procesar el pago seguro a través de Stripe.</li>
                <li><strong>Cookies de rendimiento:</strong> Nos ayudan a optimizar la velocidad y la experiencia de navegación en la tienda.</li>
            </ul>

            <h2 class="font-serif text-2xl font-bold text-brand-black mt-8">3. Desactivación</h2>
            <p>Puedes bloquear o eliminar las cookies desde los ajustes de tu navegador en cualquier momento. Ten en cuenta que desactivar las cookies esenciales puede impedir completar un pedido.</p>

        @elseif($page === 'privacidad')
            <span class="text-[11px] font-bold tracking-[0.22em] text-brand-gold uppercase not-prose">Protección de Datos</span>
            <h1 class="font-serif text-4xl font-bold text-brand-black mt-1 mb-2">Política de Privacidad</h1>
            <p class="text-xs text-brand-black/45">Última actualización: Julio 2026</p>

            <p>En cumplimiento del Reglamento General de Protección de Datos (RGPD), te informamos con total transparencia sobre el tratamiento de tus datos personales.</p>

            <h2 class="font-serif text-2xl font-bold text-brand-black mt-8">1. Responsable del Tratamiento</h2>
            <p>
                <strong>Denominación Social:</strong> Camisetas de Fútbol S.L.<br>
                <strong>NIF:</strong> B-00000000<br>
                <strong>Domicilio Social:</strong> Paseo de la Castellana 250, Madrid, España<br>
                <strong>Contacto:</strong> privacidad@camisetasdefutbol.es
            </p>

            <h2 class="font-serif text-2xl font-bold text-brand-black mt-8">2. Finalidad del Tratamiento</h2>
            <p>Tratamos tus datos exclusivamente para gestionar la preparación y entrega de pedidos, emitir tu factura oficial y enviarte comunicaciones del Club Privado únicamente si te suscribes voluntariamente.</p>

            <h2 class="font-serif text-2xl font-bold text-brand-black mt-8">3. Tus Derechos</h2>
            <p>Puedes ejercer en cualquier momento tus derechos de acceso, rectificación, limitación, portabilidad y supresión escribiendo a privacidad@camisetasdefutbol.es.</p>

        @elseif($page === 'cgv')
            <span class="text-[11px] font-bold tracking-[0.22em] text-brand-gold uppercase not-prose">Términos Comerciales</span>
            <h1 class="font-serif text-4xl font-bold text-brand-black mt-1 mb-2">Condiciones Generales de Venta</h1>
            <p class="text-xs text-brand-black/45">Última actualización: Julio 2026</p>

            <p>Las presentes Condiciones Generales regulan la compra de equipaciones a través de la boutique online de <strong>CAMISETAS DE FÚTBOL</strong>.</p>

            <h2 class="font-serif text-2xl font-bold text-brand-black mt-8">1. Precios y Pagos Seguros</h2>
            <p>Todos los precios incluyen el IVA vigente en España (21%). Los pagos se procesan de forma segura con encriptación SSL a través de Stripe.</p>

            <h2 class="font-serif text-2xl font-bold text-brand-black mt-8">2. Flocado Oficial y Personalización</h2>
            <p>Las equipaciones personalizadas con nombre y/o dorsal se confeccionan a medida en nuestro taller y no admiten cambios ni devoluciones, salvo defecto de fabricación.</p>

            <h2 class="font-serif text-2xl font-bold text-brand-black mt-8">3. Cambios y Devoluciones</h2>
            <p>Para camisetas estándar sin personalizar, dispones de 14 días naturales desde la recepción del pedido para solicitar un cambio de talla o devolución.</p>

        @else
            <h1 class="font-serif text-4xl font-bold text-brand-black mb-4">Información Legal</h1>
            <p class="text-sm">Selecciona una sección legal en el pie de página para consultarla.</p>
        @endif
    </article>
</div>
