<?php

namespace Tests\Feature;

use App\Livewire\CartSidebar;
use App\Livewire\Catalog;
use App\Livewire\InstantSearch;
use App\Livewire\ProductDetails;
use App\Models\Category;
use App\Models\Coupon;
use App\Models\Product;
use App\Models\ProductSize;
use App\Models\Review;
use App\Services\CartService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class StorefrontTest extends TestCase
{
    use RefreshDatabase;

    protected function createCatalogFixture(): array
    {
        $category = Category::create([
            'name' => 'La Liga',
            'slug' => 'la-liga',
            'order' => 1,
            'image' => '/images/products/real_madrid.png',
        ]);

        $published = Product::create([
            'name' => 'Camiseta Real Madrid Edición Especial Aurum',
            'slug' => 'camiseta-real-madrid-aurum',
            'description' => 'Edición limitada negra y oro.',
            'short_description' => 'Edición especial Real Madrid.',
            'cover_image' => '/images/products/real_madrid.png',
            'images' => ['/images/products/real_madrid.png', '/images/products/espana.png'],
            'price' => 109.99,
            'compare_at_price' => 129.99,
            'sku' => 'RMA-AUR-01',
            'brand' => 'Adidas',
            'team' => 'Real Madrid',
            'championship' => 'La Liga',
            'season' => '2025/2026',
            'is_new' => true,
            'is_best_seller' => true,
            'is_featured' => true,
            'status' => 'published',
            'category_id' => $category->id,
        ]);

        ProductSize::create([
            'product_id' => $published->id,
            'size' => 'M',
            'stock' => 2,
        ]);

        ProductSize::create([
            'product_id' => $published->id,
            'size' => 'L',
            'stock' => 0,
        ]);

        $draft = Product::create([
            'name' => 'Borrador Secreto Real Madrid',
            'slug' => 'borrador-secreto',
            'description' => 'No publicado.',
            'cover_image' => '/images/products/real_madrid.png',
            'images' => ['/images/products/real_madrid.png'],
            'price' => 89.99,
            'sku' => 'DRAFT-01',
            'brand' => 'Adidas',
            'team' => 'Real Madrid',
            'championship' => 'La Liga',
            'season' => '2025/2026',
            'status' => 'draft',
            'category_id' => $category->id,
        ]);

        Review::create([
            'customer_name' => 'Marta L.',
            'rating' => 4,
            'comment' => 'Calidad espectacular.',
            'is_approved' => true,
            'product_id' => $published->id,
        ]);

        Coupon::create([
            'code' => 'ORO10',
            'discount_percent' => 10,
            'starts_at' => now()->subDay(),
            'ends_at' => now()->addMonth(),
            'is_active' => true,
        ]);

        return [$category, $published, $draft];
    }

    public function test_all_public_storefront_pages_render_cleanly(): void
    {
        [$category, $published] = $this->createCatalogFixture();

        $this->get(route('home'))
            ->assertOk()
            ->assertSee('Camiseta Real Madrid Edición Especial Aurum')
            ->assertSee('ORO10');

        $this->get(route('catalog', ['categoria' => $category->slug]))
            ->assertOk()
            ->assertSee('La Liga')
            ->assertSee($published->name);

        $this->get(route('product', ['slug' => $published->slug]))
            ->assertOk()
            ->assertSee($published->name)
            ->assertSee('Guía de tallas');

        $this->get(route('faq'))->assertOk();
        $this->get(route('contact'))->assertOk();
        $this->get(route('legal', ['page' => 'cgv']))->assertOk();
    }

    public function test_instant_search_never_leaks_draft_products(): void
    {
        [, $published, $draft] = $this->createCatalogFixture();

        Livewire::test(InstantSearch::class)
            ->set('query', 'Real Madrid')
            ->assertSee($published->name)
            ->assertDontSee($draft->name);
    }

    public function test_catalog_filters_and_active_chips_work(): void
    {
        [, $published] = $this->createCatalogFixture();

        Livewire::test(Catalog::class)
            ->set('onSale', true)
            ->assertSee($published->name)
            ->assertSee('Solo Ofertas')
            ->call('removeFilter', 'onSale')
            ->assertSet('onSale', false);
    }

    public function test_cart_service_enforces_stock_and_calculates_free_shipping_and_personalization(): void
    {
        [, $published] = $this->createCatalogFixture();
        $cart = app(CartService::class);

        // Out-of-stock size L is rejected
        $outOfStock = $cart->add($published->id, 'L', 1);
        $this->assertFalse($outOfStock['ok']);

        // In-stock size M with personalization (+15€) succeeds
        $added = $cart->add($published->id, 'M', 1, 'Bellingham', 5);
        $this->assertTrue($added['ok']);
        $this->assertEquals(124.99, $cart->getSubtotal());
        $this->assertEquals(0.00, $cart->getShippingCost());
        $this->assertEquals(100, $cart->getFreeShippingProgress());

        // Exceeding stock (stock=2, requesting 2 more -> total 3) is rejected
        $overflow = $cart->add($published->id, 'M', 2);
        $this->assertFalse($overflow['ok']);

        // Coupon ORO10 discounts 10%
        $this->assertTrue($cart->applyCoupon('oro10'));
        $this->assertEquals(12.50, $cart->getDiscountAmount());
        $this->assertEquals(112.49, $cart->getTotal());
    }

    public function test_quick_add_and_product_details_add_to_cart(): void
    {
        [, $published] = $this->createCatalogFixture();

        Livewire::test(CartSidebar::class)
            ->dispatch('quick-add-to-cart', productId: $published->id, size: 'M')
            ->assertDispatched('cart-updated')
            ->assertDispatched('open-cart-drawer');

        $this->assertEquals(1, app(CartService::class)->getItemsCount());

        Livewire::test(ProductDetails::class, ['slug' => $published->slug])
            ->call('selectSize', 'M')
            ->set('isPersonalized', true)
            ->set('customName', 'Vini')
            ->set('customNumber', '7')
            ->call('addToCart')
            ->assertHasNoErrors()
            ->assertDispatched('cart-updated');

        $this->assertEquals(2, app(CartService::class)->getItemsCount());
    }
}
