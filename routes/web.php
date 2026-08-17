<?php

use Illuminate\Support\Facades\Route;
use App\Livewire\Home;
use App\Livewire\Catalog;
use App\Livewire\ProductDetails;
use App\Livewire\Checkout;
use App\Livewire\OrderSuccess;
use App\Livewire\OrderError;
use App\Livewire\FaqPage;
use App\Livewire\ContactPage;
use App\Livewire\LegalPage;
use App\Http\Controllers\StripeController;

// Páginas Públicas del E-Commerce
Route::get('/', Home::class)->name('home');
Route::get('/catalogo', Catalog::class)->name('catalog');
Route::get('/producto/{slug}', ProductDetails::class)->name('product');
Route::get('/checkout', Checkout::class)->name('checkout');
Route::get('/pago-exito/{order_number}', OrderSuccess::class)->name('order.success');
Route::get('/pago-error', OrderError::class)->name('order.error');
Route::get('/preguntas-frecuentes', FaqPage::class)->name('faq');
Route::get('/contacto', ContactPage::class)->name('contact');
Route::get('/legal/{page}', LegalPage::class)->name('legal');

// Pasarela de Pago Stripe (Controlador)
Route::get('/stripe-success', [StripeController::class, 'success'])->name('stripe.success');
Route::get('/stripe-cancel', [StripeController::class, 'cancel'])->name('stripe.cancel');
Route::post('/webhooks/stripe', [StripeController::class, 'webhook']);
Route::get('/factura/{order_number}', [StripeController::class, 'downloadInvoice'])->name('invoice.pdf');

// Área de Cliente Protegida (Default Starter Kit)
Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
    Route::get('/mis-pedidos', \App\Livewire\UserOrders::class)->name('user.orders');
});

require __DIR__.'/settings.php';
