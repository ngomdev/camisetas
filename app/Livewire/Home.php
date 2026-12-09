<?php

namespace App\Livewire;

use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use Livewire\Component;

class Home extends Component
{
    public function render()
    {
        $heroProducts = Product::published()
            ->with('sizes')
            ->orderByDesc('is_featured')
            ->orderByDesc('is_best_seller')
            ->limit(3)
            ->get();

        $featuredProducts = Product::published()->with('sizes')->featured()->limit(4)->get();
        $bestSellers = Product::published()->with('sizes')->bestSeller()->limit(4)->get();
        $newProducts = Product::published()->with('sizes')->new()->limit(4)->get();

        $categories = Category::whereNull('parent_id')
            ->withCount(['products' => fn ($q) => $q->published()])
            ->orderBy('order')
            ->get();

        $approvedReviews = Review::where('is_approved', true);
        $reviewsCount = (clone $approvedReviews)->count();
        $averageRating = $reviewsCount > 0 ? round((float) (clone $approvedReviews)->avg('rating'), 1) : 5.0;
        $reviews = (clone $approvedReviews)->with('product')->latest()->limit(3)->get();

        return view('livewire.home', [
            'heroProducts' => $heroProducts,
            'featuredProducts' => $featuredProducts,
            'bestSellers' => $bestSellers,
            'newProducts' => $newProducts,
            'categories' => $categories,
            'reviews' => $reviews,
            'reviewsCount' => $reviewsCount,
            'averageRating' => $averageRating,
        ])->layout('layouts.store');
    }
}
