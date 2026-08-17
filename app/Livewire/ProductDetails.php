<?php

namespace App\Livewire;

use App\Models\Product;
use App\Services\CartService;
use Livewire\Component;

class ProductDetails extends Component
{
    public Product $product;
    public string $selectedSize = '';
    public bool $isPersonalized = false;
    public string $customName = '';
    public string $customNumber = '';
    public int $quantity = 1;
    public string $activeImage = '';
    public string $successMessage = '';

    public function mount(string $slug)
    {
        $this->product = Product::published()->where('slug', $slug)->firstOrFail();
        $this->activeImage = $this->product->cover_image;
    }

    public function selectSize(string $size)
    {
        $this->selectedSize = $size;
        $this->resetErrorBag('selectedSize');
    }

    public function selectImage(string $image)
    {
        $this->activeImage = $image;
    }

    public function addToCart()
    {
        $this->successMessage = '';
        
        $this->validate([
            'selectedSize' => 'required',
            'quantity' => 'required|integer|min:1',
            'customName' => 'nullable|string|max:20',
            'customNumber' => 'nullable|integer|min:1|max:99',
        ], [
            'selectedSize.required' => 'Por favor, selecciona una talla.',
            'customNumber.min' => 'El número debe ser mínimo 1.',
            'customNumber.max' => 'El número debe ser máximo 99.',
        ]);

        // Verificación de stock
        $sizeRecord = $this->product->sizes()->where('size', $this->selectedSize)->first();
        if (!$sizeRecord || $sizeRecord->stock < $this->quantity) {
            $this->addError('selectedSize', 'Lo sentimos, no hay suficiente stock disponible.');
            return;
        }

        // Agregar al carrito vía servicio
        app(CartService::class)->add(
            $this->product->id,
            $this->selectedSize,
            $this->quantity,
            $this->isPersonalized ? trim($this->customName) : null,
            $this->isPersonalized ? (int) $this->customNumber : null
        );

        $this->dispatch('cart-updated');
        
        $this->successMessage = '¡Camiseta añadida al carrito con éxito!';
        
        // Reset personalizaciones
        $this->reset(['customName', 'customNumber', 'isPersonalized', 'quantity']);
    }

    public function buyNow()
    {
        $this->successMessage = '';
        
        $this->validate([
            'selectedSize' => 'required',
            'quantity' => 'required|integer|min:1',
            'customName' => 'nullable|string|max:20',
            'customNumber' => 'nullable|integer|min:1|max:99',
        ], [
            'selectedSize.required' => 'Por favor, selecciona una talla.',
        ]);

        $sizeRecord = $this->product->sizes()->where('size', $this->selectedSize)->first();
        if (!$sizeRecord || $sizeRecord->stock < $this->quantity) {
            $this->addError('selectedSize', 'No hay suficiente stock.');
            return;
        }

        app(CartService::class)->add(
            $this->product->id,
            $this->selectedSize,
            $this->quantity,
            $this->isPersonalized ? trim($this->customName) : null,
            $this->isPersonalized ? (int) $this->customNumber : null
        );

        $this->dispatch('cart-updated');
        
        return redirect()->route('checkout');
    }

    public function render()
    {
        $similarProducts = Product::published()
            ->where('category_id', $this->product->category_id)
            ->where('id', '!=', $this->product->id)
            ->limit(4)
            ->get();

        return view('livewire.product-details', [
            'similarProducts' => $similarProducts
        ])->layout('layouts.store', [
            'title' => $this->product->name . ' - Camisetas de Fútbol',
            'seoDescription' => 'Compra la camiseta oficial de ' . $this->product->team . ' (' . $this->product->season . '). Fabricado por ' . $this->product->brand . '. Personalización oficial de dorsal disponible.',
            'seoKeywords' => 'camiseta ' . $this->product->team . ', camiseta ' . $this->product->brand . ', dorsal ' . $this->product->team
        ]);
    }
}
