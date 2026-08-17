<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductSize;
use App\Models\Coupon;
use App\Models\Faq;
use App\Models\Review;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Crear Usuarios (Admin y Cliente)
        User::create([
            'name' => 'Administrador',
            'email' => 'admin@camisetas.es',
            'password' => Hash::make('adminadmin'),
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Carlos Cliente',
            'email' => 'cliente@camisetas.es',
            'password' => Hash::make('password'),
            'role' => 'customer',
        ]);

        // 2. Crear Categorías
        $laLiga = Category::create([
            'name' => 'La Liga',
            'slug' => 'la-liga',
            'order' => 1,
            'image' => '/images/products/real_madrid.png',
            'seo_title' => 'Camisetas de Fútbol de La Liga Española | Oficiales',
            'seo_description' => 'Colección premium de camisetas de La Liga: Real Madrid, FC Barcelona, Atlético de Madrid y más con flocado oficial.'
        ]);

        $premierLeague = Category::create([
            'name' => 'Premier League',
            'slug' => 'premier-league',
            'order' => 2,
            'image' => '/images/products/barcelona.png',
            'seo_title' => 'Camisetas de la Premier League | Calidad Premium',
            'seo_description' => 'Compra camisetas oficiales de la Premier League inglesa. Envío rápido a España. Manchester City, United, Arsenal, Liverpool.'
        ]);

        $selecciones = Category::create([
            'name' => 'Selecciones Nacionales',
            'slug' => 'selecciones-nacionales',
            'order' => 3,
            'image' => '/images/products/espana.png',
            'seo_title' => 'Camisetas de Selecciones de Fútbol | España y Mundiales',
            'seo_description' => 'Las camisetas oficiales de las mejores selecciones del mundo. Camiseta de España, Argentina, Francia, Brasil con acabados premium.'
        ]);

        $otrasLigas = Category::create([
            'name' => 'Otras Ligas',
            'slug' => 'otras-ligas',
            'order' => 4,
            'image' => '/images/products/real_madrid.png',
            'seo_title' => 'Camisetas de Otras Ligas de Fútbol',
            'seo_description' => 'Colecciones exclusivas de la Serie A, Bundesliga, Ligue 1 y ligas retro de fútbol.'
        ]);

        // 3. Crear Productos
        // -- Producto 1: España Primera Equipación
        $pEspana1 = Product::create([
            'name' => 'Camiseta España Primera Equipación 2024/2026',
            'slug' => 'camiseta-espana-primera-equipacion-2024-2026',
            'description' => 'Siente la pasión de la selección española con la camiseta oficial de la primera equipación. Diseñada con la tecnología de ventilación más avanzada, combina el clásico rojo con finos acentos dorados que simbolizan la gloria del fútbol español. Fabricada con materiales reciclados de alto rendimiento para garantizar frescura y comodidad tanto dentro como fuera del campo.',
            'short_description' => 'La camiseta oficial de la selección de España en rojo clásico y detalles dorados premium.',
            'cover_image' => '/images/products/espana.png',
            'images' => json_encode(['/images/products/espana.png', '/images/products/real_madrid.png']),
            'price' => 99.99,
            'compare_at_price' => 119.99,
            'sku' => 'ESP-1EQ-2426',
            'brand' => 'Adidas',
            'team' => 'España',
            'championship' => 'Eurocopa / Mundial',
            'season' => '2024/2026',
            'is_new' => true,
            'is_best_seller' => true,
            'is_featured' => true,
            'status' => 'published',
            'category_id' => $selecciones->id,
            'seo_title' => 'Camiseta de España Primera Equipación 2024/2026',
            'seo_description' => 'Compra la camiseta oficial de la primera equipación de la Selección Española. Personalizable con nombre y número.'
        ]);

        // -- Producto 2: Real Madrid Primera Equipación
        $pRealMadrid = Product::create([
            'name' => 'Camiseta Real Madrid Edición Especial Aurum 2025/2026',
            'slug' => 'camiseta-real-madrid-edicion-especial-aurum-2025-2026',
            'description' => 'La elegancia y la grandeza del club más laureado de Europa unidas en una pieza única. La camiseta especial Aurum combina el negro profundo característico de las noches mágicas de Champions con líneas doradas tejidas a mano. Escudo termo-sellado con relieve dorado y ajuste atlético para el máximo confort y estilo.',
            'short_description' => 'Edición especial negra y oro de la equipación del Real Madrid con acabados de lujo.',
            'cover_image' => '/images/products/real_madrid.png',
            'images' => json_encode(['/images/products/real_madrid.png', '/images/products/espana.png']),
            'price' => 109.99,
            'compare_at_price' => 129.99,
            'sku' => 'RMA-AUR-2526',
            'brand' => 'Adidas',
            'team' => 'Real Madrid',
            'championship' => 'La Liga',
            'season' => '2025/2026',
            'is_new' => true,
            'is_best_seller' => true,
            'is_featured' => true,
            'status' => 'published',
            'category_id' => $laLiga->id,
            'seo_title' => 'Camiseta Especial Negra y Oro Real Madrid 2025/2026',
            'seo_description' => 'Consigue la edición limitada de la camiseta negra y oro del Real Madrid. Calidad jugador y envío gratuito.'
        ]);

        // -- Producto 3: FC Barcelona Primera Equipación
        $pBarcelona = Product::create([
            'name' => 'Camiseta FC Barcelona Primera Equipación 2025/2026',
            'slug' => 'camiseta-fc-barcelona-primera-equipacion-2025-2026',
            'description' => 'La clásica camiseta blaugrana vuelve con un patrón dinámico que rinde homenaje a la rica herencia artística y futbolística de la ciudad. Ajuste slim fit para rendimiento profesional y tejido transpirable de alta tecnología. Con el parche oficial de La Liga y opción de flocado personalizado de tus estrellas preferidas.',
            'short_description' => 'Camiseta oficial de la primera equipación del FC Barcelona con diseño azul y grana clásico.',
            'cover_image' => '/images/products/barcelona.png',
            'images' => json_encode(['/images/products/barcelona.png']),
            'price' => 94.99,
            'compare_at_price' => null,
            'sku' => 'FCB-1EQ-2526',
            'brand' => 'Nike',
            'team' => 'FC Barcelona',
            'championship' => 'La Liga',
            'season' => '2025/2026',
            'is_new' => false,
            'is_best_seller' => true,
            'is_featured' => false,
            'status' => 'published',
            'category_id' => $laLiga->id,
            'seo_title' => 'Camiseta FC Barcelona Primera Equipación 2025/2026',
            'seo_description' => 'Compra la nueva camiseta del FC Barcelona 2025/2026 oficial. Añade el flocado con nombre y número.'
        ]);

        // -- Producto 4: Atlético de Madrid
        $pAtletico = Product::create([
            'name' => 'Camiseta Atlético de Madrid Primera Equipación 2025/2026',
            'slug' => 'camiseta-atletico-de-madrid-primera-equipacion-2025-2026',
            'description' => 'Viste las icónicas rayas rojas y blancas de la escuadra colchonera. Diseño clásico con cuello polo retro, escudo bordado en alta definición y tecnología transpirable.',
            'short_description' => 'La camiseta rojiblanca oficial del Atlético de Madrid.',
            'cover_image' => '/images/products/espana.png', // Reutilizando por demo
            'images' => json_encode(['/images/products/espana.png']),
            'price' => 89.99,
            'compare_at_price' => 99.99,
            'sku' => 'ATM-1EQ-2526',
            'brand' => 'Nike',
            'team' => 'Atlético de Madrid',
            'championship' => 'La Liga',
            'season' => '2025/2026',
            'is_new' => false,
            'is_best_seller' => false,
            'is_featured' => false,
            'status' => 'published',
            'category_id' => $laLiga->id,
            'seo_title' => 'Camiseta Oficial del Atlético de Madrid 2025/2026',
            'seo_description' => 'Camiseta oficial rojiblanca del Atlético de Madrid para la temporada 2025/2026.'
        ]);

        // -- Producto 5: Manchester City
        $pManCity = Product::create([
            'name' => 'Camiseta Manchester City Primera Equipación 2025/2026',
            'slug' => 'camiseta-manchester-city-primera-equipacion-2025-2026',
            'description' => 'Muestra tu orgullo por el equipo celeste con la equipación oficial de los campeones de la Premier League. Color azul cielo clásico con detalles sofisticados.',
            'short_description' => 'Camiseta oficial del Manchester City color azul cielo.',
            'cover_image' => '/images/products/barcelona.png', // Reutilizando por demo
            'images' => json_encode(['/images/products/barcelona.png']),
            'price' => 94.99,
            'compare_at_price' => null,
            'sku' => 'MCI-1EQ-2526',
            'brand' => 'Puma',
            'team' => 'Manchester City',
            'championship' => 'Premier League',
            'season' => '2025/2026',
            'is_new' => true,
            'is_best_seller' => false,
            'is_featured' => false,
            'status' => 'published',
            'category_id' => $premierLeague->id,
            'seo_title' => 'Camiseta Manchester City Oficial 2025/2026',
            'seo_description' => 'Comprar la camiseta oficial del Manchester City azul cielo de la Premier League.'
        ]);

        // 4. Crear Tallas y Stock para cada producto
        $sizes = ['S', 'M', 'L', 'XL', 'XXL'];
        $products = [$pEspana1, $pRealMadrid, $pBarcelona, $pAtletico, $pManCity];

        foreach ($products as $p) {
            foreach ($sizes as $size) {
                // Stock aleatorio entre 5 y 25 por talla
                ProductSize::create([
                    'product_id' => $p->id,
                    'size' => $size,
                    'stock' => rand(5, 25),
                ]);
            }
        }

        // 5. Crear Cupones
        Coupon::create([
            'code' => 'ORO10',
            'discount_percent' => 10,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addYear(),
            'is_active' => true,
        ]);

        Coupon::create([
            'code' => 'ESPAÑA20',
            'discount_percent' => 20,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addYear(),
            'is_active' => true,
        ]);

        // 6. Crear FAQs
        Faq::create([
            'question' => '¿Las camisetas son 100% oficiales?',
            'answer' => 'Sí, todos nuestros productos son de licencia oficial y proceden directamente de los distribuidores autorizados de las marcas más reconocidas (Nike, Adidas, Puma). Garantizamos la máxima calidad en los tejidos y estampados.',
            'order' => 1,
        ]);

        Faq::create([
            'question' => '¿Cuánto tarda el envío y cuál es el coste?',
            'answer' => 'Los envíos a toda España Peninsular tardan entre 24 y 48 horas laborables. El envío es gratuito para pedidos superiores a 60€. Para pedidos inferiores, el coste estándar es de 4,99€.',
            'order' => 2,
        ]);

        Faq::create([
            'question' => '¿Puedo personalizar mi camiseta con un nombre y número?',
            'answer' => '¡Por supuesto! Ofrecemos la opción de añadir flocado oficial (nombre y número) a cualquier camiseta por un suplemento de 15€. Solo tienes que rellenar los campos de personalización antes de añadir el producto a tu carrito.',
            'order' => 3,
        ]);

        Faq::create([
            'question' => '¿Cuál es su política de cambios y devoluciones?',
            'answer' => 'Dispones de 14 días naturales desde la recepción de tu pedido para solicitar una devolución o cambio de talla. Ten en cuenta que las camisetas personalizadas con flocado no admiten cambios ni devoluciones a menos que presenten un defecto de fabricación.',
            'order' => 4,
        ]);

        // 7. Crear Opiniones (Reviews)
        Review::create([
            'customer_name' => 'Alejandro G.',
            'rating' => 5,
            'comment' => 'El tejido de la camiseta de España es espectacular. El flocado dorado con mi nombre quedó perfecto. Envío rapidísimo en 24h a Madrid.',
            'is_approved' => true,
            'product_id' => $pEspana1->id,
        ]);

        Review::create([
            'customer_name' => 'Marta L.',
            'rating' => 5,
            'comment' => 'La camiseta negra del Real Madrid es preciosa en persona. Viene con la caja de presentación premium. Una compra de 10.',
            'is_approved' => true,
            'product_id' => $pRealMadrid->id,
        ]);

        Review::create([
            'customer_name' => 'Javier S.',
            'rating' => 4,
            'comment' => 'Buena calidad y atención al cliente. Tuve que cambiar la talla M por la L de la camiseta del Barcelona y el proceso fue muy rápido.',
            'is_approved' => true,
            'product_id' => $pBarcelona->id,
        ]);
    }
}
