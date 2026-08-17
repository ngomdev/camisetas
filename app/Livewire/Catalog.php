<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Category;
use Livewire\Component;
use Livewire\WithPagination;
use Livewire\Attributes\Url;

class Catalog extends Component
{
    use WithPagination;

    #[Url(as: 'categoria')]
    public string $category = '';

    #[Url(as: 'liga')]
    public string $championship = '';

    #[Url(as: 'marca')]
    public string $brand = '';

    #[Url(as: 'buscar')]
    public string $search = '';

    #[Url(as: 'talla')]
    public string $size = '';

    #[Url(as: 'precio_min')]
    public string $minPrice = '';

    #[Url(as: 'precio_max')]
    public string $maxPrice = '';

    #[Url(as: 'orden')]
    public string $sortBy = 'popular';

    #[Url(as: 'rebajas')]
    public bool $onSale = false;

    #[Url(as: 'novedades')]
    public bool $isNew = false;

    public function updating($property)
    {
        // Reset pagination when any filter changes
        $this->resetPage();
    }

    public function resetFilters()
    {
        $this->reset([
            'category', 'championship', 'brand', 'search', 
            'size', 'minPrice', 'maxPrice', 'sortBy', 'onSale', 'isNew'
        ]);
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::published();

        if ($this->search) {
            $query->where(fn($q) => $q->where('name', 'like', '%' . $this->search . '%')
                                       ->orWhere('team', 'like', '%' . $this->search . '%'));
        }

        if ($this->category) {
            $query->whereHas('category', fn($q) => $q->where('slug', $this->category));
        }

        if ($this->championship) {
            $query->where('championship', $this->championship);
        }

        if ($this->brand) {
            $query->where('brand', $this->brand);
        }

        if ($this->size) {
            $query->whereHas('sizes', fn($q) => $q->where('size', $this->size)->where('stock', '>', 0));
        }

        if ($this->minPrice) {
            $query->where('price', '>=', (float) $this->minPrice);
        }

        if ($this->maxPrice) {
            $query->where('price', '<=', (float) $this->maxPrice);
        }

        if ($this->onSale) {
            $query->whereNotNull('compare_at_price');
        }

        if ($this->isNew) {
            $query->where('is_new', true);
        }

        // Sorting
        if ($this->sortBy === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($this->sortBy === 'price_desc') {
            $query->orderBy('price', 'desc');
        } elseif ($this->sortBy === 'new') {
            $query->orderBy('is_new', 'desc')->orderBy('created_at', 'desc');
        } else {
            $query->orderBy('is_best_seller', 'desc')->orderBy('id', 'desc');
        }

        $title = 'Catálogo de Camisetas de Fútbol';
        $desc = 'Explora nuestro catálogo de camisetas de fútbol oficiales: La Liga, Premier League, Selecciones Nacionales y más.';
        
        if ($this->category) {
            $catModel = Category::where('slug', $this->category)->first();
            if ($catModel) {
                $title = 'Colección ' . $catModel->name . ' - Camisetas de Fútbol';
                $desc = 'Compra camisetas de fútbol oficiales de la colección ' . $catModel->name . '. Alta gama, envíos en 24h.';
            }
        } elseif ($this->search) {
            $title = 'Resultados para "' . $this->search . '" - Catálogo';
        }

        return view('livewire.catalog', [
            'products' => $query->paginate(12),
            'categoriesList' => Category::whereNull('parent_id')->orderBy('order')->get(),
            'brandsList' => Product::published()->whereNotNull('brand')->distinct()->pluck('brand'),
            'championshipsList' => Product::published()->whereNotNull('championship')->distinct()->pluck('championship'),
            'sizesList' => ['S', 'M', 'L', 'XL', 'XXL'],
        ])->layout('layouts.store', [
            'title' => $title,
            'seoDescription' => $desc,
            'seoKeywords' => 'comprar camisetas de futbol, camisetas baratas, camisetas de futbol oficiales, maillot españa'
        ]);
    }
}
