<div class="max-w-4xl mx-auto px-4 py-8 prose prose-sm text-brand-black/80 font-light leading-relaxed">
    
    <!-- Breadcrumbs -->
    <nav class="flex text-xs text-brand-black/40 uppercase tracking-widest gap-2 mb-8 not-prose">
        <a href="{{ route('home') }}" class="hover:text-brand-gold transition-colors duration-300">Inicio</a>
        <span>/</span>
        <span class="text-brand-black/70">Legal</span>
    </nav>

    @if($page === 'cookies')
        <h1 class="font-serif text-3xl font-bold text-brand-black mb-6">Política de Cookies</h1>
        <p class="text-xs text-brand-black/50">Última actualización: Julio 2026</p>
        
        <p>
            Esta política regula el uso de cookies en el sitio web de <strong>CAMISETAS DE FÚTBOL</strong>.
        </p>

        <h2 class="font-serif text-xl font-bold text-brand-black mt-6">1. ¿Qué es una Cookie?</h2>
        <p>
            Una cookie es un pequeño fichero de texto que un sitio web almacena en el navegador del usuario. Las cookies facilitan el uso y la navegación por una web y son esenciales para el funcionamiento de internet, aportando innumerables ventajas en la prestación de servicios interactivos.
        </p>

        <h2 class="font-serif text-xl font-bold text-brand-black mt-6">2. Cookies Utilizadas</h2>
        <ul>
            <li><strong>Cookies técnicas esenciales:</strong> Necesarias para mantener la sesión de usuario, gestionar el carrito de compras local y la pasarela de pago segura de Stripe.</li>
            <li><strong>Cookies de análisis (Google Analytics):</strong> Nos ayudan a medir el rendimiento de la web y optimizar la experiencia de navegación del cliente.</li>
        </ul>

        <h2 class="font-serif text-xl font-bold text-brand-black mt-6">3. Desactivación de Cookies</h2>
        <p>
            El usuario tiene la opción de configurar su navegador para bloquear o eliminar las cookies en cualquier momento. Sin embargo, desactivar las cookies esenciales podría impedir la tramitación de pedidos en la tienda.
        </p>

    @elseif($page === 'privacidad')
        <h1 class="font-serif text-3xl font-bold text-brand-black mb-6">Política de Privacidad</h1>
        <p class="text-xs text-brand-black/50">Última actualización: Julio 2026</p>

        <p>
            En cumplimiento del Reglamento General de Protección de Datos (RGPD), le informamos detalladamente de cómo tratamos sus datos personales.
        </p>

        <h2 class="font-serif text-xl font-bold text-brand-black mt-6">1. Responsable del Tratamiento</h2>
        <p>
            <strong>Denominación Social:</strong> Camisetas de Fútbol S.L.<br>
            <strong>NIF:</strong> B-00000000<br>
            <strong>Domicilio Social:</strong> Paseo de la Castellana 250, Madrid, España<br>
            <strong>Contacto:</strong> privacidad@camisetasdefutbol.es
        </p>

        <h2 class="font-serif text-xl font-bold text-brand-black mt-6">2. Finalidad del Tratamiento</h2>
        <p>
            Tratamos los datos recogidos en esta web únicamente para gestionar los envíos de sus pedidos a domicilio, realizar la facturación correspondiente de Stripe y enviar la newsletter en caso de suscripción voluntaria.
        </p>

        <h2 class="font-serif text-xl font-bold text-brand-black mt-6">3. Sus Derechos</h2>
        <p>
            Tiene derecho a acceder, rectificar, limitar, portar y suprimir sus datos personales escribiendo directamente a privacidad@camisetasdefutbol.es.
        </p>

    @elseif($page === 'cgv')
        <h1 class="font-serif text-3xl font-bold text-brand-black mb-6">Condiciones Generales de Venta (CGV)</h1>
        <p class="text-xs text-brand-black/50">Última actualización: Julio 2026</p>

        <p>
            Las presentes Condiciones Generales de Venta regulan la compra de camisetas a través del sitio web oficial de <strong>CAMISETAS DE FÚTBOL</strong>.
        </p>

        <h2 class="font-serif text-xl font-bold text-brand-black mt-6">1. Precios y Pagos</h2>
        <p>
            Todos los precios mostrados en el catálogo incluyen el Impuesto sobre el Valor Añadido (IVA) vigente en España (21%). Los pagos se realizan con tarjeta de crédito/débito a través de la pasarela Stripe, que garantiza la máxima encriptación bancaria.
        </p>

        <h2 class="font-serif text-xl font-bold text-brand-black mt-6">2. Flocado y Personalización</h2>
        <p>
            Las camisetas que incluyan flocado personalizado (nombre y número) no podrán ser devueltas a menos que presenten un defecto de fabricación evidente, ya que se confeccionan de forma personalizada según las especificaciones del cliente.
        </p>

        <h2 class="font-serif text-xl font-bold text-brand-black mt-6">3. Devoluciones</h2>
        <p>
            Para camisetas estándar sin personalizar, el cliente dispone de un plazo de 14 días naturales a partir del recibo de su pedido para solicitar el cambio o devolución gratuita del artículo.
        </p>

    @else
        <h1 class="font-serif text-3xl font-bold text-brand-black mb-6">Información Legal</h1>
        <p class="text-sm">Por favor, selecciona una sección legal del menú inferior.</p>
    @endif

</div>
