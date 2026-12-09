<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use Livewire\Component;

class InstantSearch extends Component
{
    public string $query = '';

    public function selectTerm(string $term): void
    {
        $this->query = $term;
    }

    public function clearSearch(): void
    {
        $this->query = '';
    }

    public function getResults(): array
    {
        $term = trim($this->query);

        if (mb_strlen($term) < 2) {
            return [
                'products' => Product::published()->featured()->limit(4)->get(),
                'categories' => Category::whereNull('parent_id')->orderBy('order')->limit(4)->get(),
                'is_default' => true,
            ];
        }

        return [
            'products' => Product::published()
                ->where(function ($q) use ($term) {
                    $q->where('name', 'like', '%' . $term . '%')
                        ->orWhere('team', 'like', '%' . $term . '%')
                        ->orWhere('brand', 'like', '%' . $term . '%')
                        ->orWhere('championship', 'like', '%' . $term . '%');
                })
                ->limit(6)
                ->get(),
            'categories' => Category::where('name', 'like', '%' . $term . '%')
                ->orderBy('order')
                ->limit(4)
                ->get(),
            'is_default' => false,
        ];
    }

    public function render()
    {
        return view('livewire.instant-search');
    }
}
