<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Category;
use Livewire\Component;

class InstantSearch extends Component
{
    public string $query = '';

    public function getResults(): array
    {
        if (strlen(trim($this->query)) < 2) {
            return [
                'products' => Product::published()->featured()->limit(3)->get(),
                'categories' => Category::limit(3)->get(),
                'is_default' => true,
            ];
        }

        return [
            'products' => Product::published()
                ->where('name', 'like', '%' . $this->query . '%')
                ->orWhere('team', 'like', '%' . $this->query . '%')
                ->orWhere('brand', 'like', '%' . $this->query . '%')
                ->limit(5)
                ->get(),
            'categories' => Category::where('name', 'like', '%' . $this->query . '%')
                ->limit(3)
                ->get(),
            'is_default' => false,
        ];
    }

    public function render()
    {
        return view('livewire.instant-search');
    }
}
