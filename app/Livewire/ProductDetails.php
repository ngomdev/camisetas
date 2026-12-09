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

    public function mount(string $slug): void
    {
        $this->product = Product::published()
            ->with(['sizes', 'reviews', 'category'])
            ->where('slug', $slug)
            ->firstOrFail();

        $this->activeImage = $this->product->cover_image;
    }

    public function selectSize(string $size): void
    {
        $this->selectedSize = $size;
        $this->resetErrorBag('selectedSize');

        $sizeRecord = $this->product->sizes->firstWhere('size', $size);
        if ($sizeRecord && $this->quantity > $sizeRecord->stock) {
            $this->quantity = max(1, (int) $sizeRecord->stock);
        }
    }

    public function incrementQuantity(): void
    {
        $max = $this->getSelectedSizeStock() ?? 10;
        if ($this->quantity < max(1, $max)) {
            $this->quantity++;
        }
    }

    public function decrementQuantity(): void
    {
        if ($this->quantity > 1) {
            $this->quantity--;
        }
    }

    public function getSelectedSizeStock(): ?int
    {
        if ($this->selectedSize === '') {
            return null;
        }

        $record = $this->product->sizes->firstWhere('size', $this->selectedSize);

        return $record ? (int) $record->stock : 0;
    }

    public function selectImage(string $image): void
    {
        $this->activeImage = $image;
    }

    public function addToCart(): void
    {
        $this->successMessage = '';

        $this->validate([
            'selectedSize' => 'required',
            'quantity' => 'required|integer|min:1',
            'customName' => 'nullable|string|max:16',
            'customNumber' => 'nullable|integer|min:1|max:99',
        ], [
            'selectedSize.required' => 'Por favor, selecciona tu talla antes de continuar.',
            'customName.max' => 'El nombre puede tener hasta 16 caracteres.',
            'customNumber.min' => 'El dorsal debe estar entre 1 y 99.',
            'customNumber.max' => 'El dorsal debe estar entre 1 y 99.',
        ]);

        $customName = ($this->isPersonalized && trim($this->customName) !== '') ? trim($this->customName) : null;
        $customNumber = ($this->isPersonalized && trim($this->customNumber) !== '') ? (int) $this->customNumber : null;

        if ($this->isPersonalized && $customName === null && $customNumber === null) {
            $this->addError('customName', 'Introduce al menos un nombre o un dorsal para el flocado.');

            return;
        }

        $result = app(CartService::class)->add(
            $this->product->id,
            $this->selectedSize,
            $this->quantity,
            $customName,
            $customNumber
        );

        if (! $result['ok']) {
            $this->addError('selectedSize', $result['message']);

            return;
        }

        $this->dispatch('cart-updated');
        $this->dispatch('open-cart-drawer');
        $this->dispatch('notify', message: $result['message'], type: 'success');

        $this->successMessage = '¡Camiseta añadida al carrito con éxito!';
        $this->reset(['customName', 'customNumber', 'isPersonalized']);
        $this->quantity = 1;
    }

    public function buyNow()
    {
        $this->successMessage = '';

        $this->validate([
            'selectedSize' => 'required',
            'quantity' => 'required|integer|min:1',
            'customName' => 'nullable|string|max:16',
            'customNumber' => 'nullable|integer|min:1|max:99',
        ], [
            'selectedSize.required' => 'Por favor, selecciona tu talla antes de comprar.',
        ]);

        $customName = ($this->isPersonalized && trim($this->customName) !== '') ? trim($this->customName) : null;
        $customNumber = ($this->isPersonalized && trim($this->customNumber) !== '') ? (int) $this->customNumber : null;

        if ($this->isPersonalized && $customName === null && $customNumber === null) {
            $this->addError('customName', 'Introduce al menos un nombre o un dorsal para el flocado.');

            return null;
        }

        $result = app(CartService::class)->add(
            $this->product->id,
            $this->selectedSize,
            $this->quantity,
            $customName,
            $customNumber
        );

        if (! $result['ok']) {
            $this->addError('selectedSize', $result['message']);

            return null;
        }

        $this->dispatch('cart-updated');

        return redirect()->route('checkout');
    }

    public function render()
    {
        $similarProducts = Product::published()
            ->with('sizes')
            ->where('id', '!=', $this->product->id)
            ->orderByRaw('CASE WHEN category_id = ? THEN 0 ELSE 1 END', [$this->product->category_id])
            ->orderByDesc('is_best_seller')
            ->limit(4)
            ->get();

        $reviewsCount = $this->product->reviews->count();
        $averageRating = $reviewsCount > 0 ? round((float) $this->product->reviews->avg('rating'), 1) : 5.0;

        $unitPrice = (float) $this->product->price
            + ($this->isPersonalized ? CartService::PERSONALIZATION_PRICE : 0.0);

        return view('livewire.product-details', [
            'similarProducts' => $similarProducts,
            'gallery' => $this->product->gallery_images,
            'selectedSizeStock' => $this->getSelectedSizeStock(),
            'reviewsCount' => $reviewsCount,
            'averageRating' => $averageRating,
            'unitPrice' => $unitPrice,
            'personalizationFee' => CartService::PERSONALIZATION_PRICE,
        ])->layout('layouts.store', [
            'title' => $this->product->name . ' - Camisetas de Fútbol',
            'seoDescription' => 'Compra la camiseta oficial de ' . $this->product->team . ' (' . $this->product->season . '). Fabricado por ' . $this->product->brand . '. Personalización oficial de dorsal disponible.',
            'seoKeywords' => 'camiseta ' . $this->product->team . ', camiseta ' . $this->product->brand . ', dorsal ' . $this->product->team,
        ]);
    }
}
