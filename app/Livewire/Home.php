<?php

namespace App\Livewire;

use App\Models\Product;
use App\Models\Category;
use App\Models\Review;
use Livewire\Component;

class Home extends Component
{
    public function render()
    {
        return view('livewire.home', [
            'featuredProducts' => Product::published()->featured()->limit(4)->get(),
            'newProducts' => Product::published()->new()->limit(4)->get(),
            'bestSellers' => Product::published()->bestSeller()->limit(4)->get(),
            'categories' => Category::whereNull('parent_id')->orderBy('order')->get(),
            'reviews' => Review::where('is_approved', true)->limit(3)->get(),
        ])->layout('layouts.store');
    }
}
