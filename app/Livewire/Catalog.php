<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Attributes\Url;
use Livewire\Component;
use Livewire\WithPagination;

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

    public function updating($property): void
    {
        $this->resetPage();
    }

    public function removeFilter(string $key): void
    {
        match ($key) {
            'category' => $this->category = '',
            'championship' => $this->championship = '',
            'brand' => $this->brand = '',
            'search' => $this->search = '',
            'size' => $this->size = '',
            'minPrice' => $this->minPrice = '',
            'maxPrice' => $this->maxPrice = '',
            'onSale' => $this->onSale = false,
            'isNew' => $this->isNew = false,
            default => null,
        };

        $this->resetPage();
    }

    public function resetFilters(): void
    {
        $this->reset([
            'category', 'championship', 'brand', 'search',
            'size', 'minPrice', 'maxPrice', 'sortBy', 'onSale', 'isNew',
        ]);
        $this->resetPage();
    }

    public function render()
    {
        $query = Product::published()->with('sizes');

        if ($this->search !== '') {
            $term = trim($this->search);
            $query->where(fn ($q) => $q
                ->where('name', 'like', '%' . $term . '%')
                ->orWhere('team', 'like', '%' . $term . '%')
                ->orWhere('brand', 'like', '%' . $term . '%'));
        }

        if ($this->category !== '') {
            $query->whereHas('category', fn ($q) => $q->where('slug', $this->category));
        }

        if ($this->championship !== '') {
            $query->where('championship', $this->championship);
        }

        if ($this->brand !== '') {
            $query->where('brand', $this->brand);
        }

        if ($this->size !== '') {
            $query->whereHas('sizes', fn ($q) => $q->where('size', $this->size)->where('stock', '>', 0));
        }

        if ($this->minPrice !== '') {
            $query->where('price', '>=', (float) $this->minPrice);
        }

        if ($this->maxPrice !== '') {
            $query->where('price', '<=', (float) $this->maxPrice);
        }

        if ($this->onSale) {
            $query->whereNotNull('compare_at_price');
        }

        if ($this->isNew) {
            $query->where('is_new', true);
        }

        if ($this->sortBy === 'price_asc') {
            $query->orderBy('price', 'asc');
        } elseif ($this->sortBy === 'price_desc') {
            $query->orderBy('price', 'desc');
        } elseif ($this->sortBy === 'new') {
            $query->orderBy('is_new', 'desc')->orderBy('created_at', 'desc');
        } else {
            $query->orderBy('is_best_seller', 'desc')->orderBy('id', 'desc');
        }

        $activeCategoryModel = $this->category !== ''
            ? Category::where('slug', $this->category)->first()
            : null;

        $title = 'Catálogo de Camisetas de Fútbol';
        $desc = 'Explora nuestro catálogo de camisetas de fútbol oficiales: La Liga, Premier League, Selecciones Nacionales y más.';

        if ($activeCategoryModel) {
            $title = 'Colección ' . $activeCategoryModel->name . ' - Camisetas de Fútbol';
            $desc = $activeCategoryModel->seo_description ?: 'Compra camisetas de fútbol oficiales de la colección ' . $activeCategoryModel->name . '.';
        } elseif ($this->onSale) {
            $title = 'Promociones y Ofertas - Camisetas de Fútbol';
        } elseif ($this->isNew) {
            $title = 'Novedades de Temporada - Camisetas de Fútbol';
        } elseif ($this->search !== '') {
            $title = 'Resultados para "' . $this->search . '" - Catálogo';
        }

        // Build active filter chips
        $activeFilters = [];
        if ($this->search !== '') {
            $activeFilters['search'] = 'Búsqueda: ' . $this->search;
        }
        if ($activeCategoryModel) {
            $activeFilters['category'] = $activeCategoryModel->name;
        }
        if ($this->championship !== '') {
            $activeFilters['championship'] = $this->championship;
        }
        if ($this->brand !== '') {
            $activeFilters['brand'] = $this->brand;
        }
        if ($this->size !== '') {
            $activeFilters['size'] = 'Talla ' . $this->size;
        }
        if ($this->minPrice !== '') {
            $activeFilters['minPrice'] = 'Desde €' . $this->minPrice;
        }
        if ($this->maxPrice !== '') {
            $activeFilters['maxPrice'] = 'Hasta €' . $this->maxPrice;
        }
        if ($this->onSale) {
            $activeFilters['onSale'] = 'Solo Ofertas';
        }
        if ($this->isNew) {
            $activeFilters['isNew'] = 'Solo Novedades';
        }

        return view('livewire.catalog', [
            'products' => $query->paginate(12),
            'activeCategoryModel' => $activeCategoryModel,
            'activeFilters' => $activeFilters,
            'categoriesList' => Category::whereNull('parent_id')
                ->withCount(['products' => fn ($q) => $q->published()])
                ->orderBy('order')
                ->get(),
            'brandsList' => Product::published()->whereNotNull('brand')->distinct()->orderBy('brand')->pluck('brand'),
            'championshipsList' => Product::published()->whereNotNull('championship')->distinct()->orderBy('championship')->pluck('championship'),
            'sizesList' => ['S', 'M', 'L', 'XL', 'XXL'],
        ])->layout('layouts.store', [
            'title' => $title,
            'seoDescription' => $desc,
            'seoKeywords' => 'comprar camisetas de futbol, camisetas premium, camisetas de futbol oficiales, maillot españa',
        ]);
    }
}
