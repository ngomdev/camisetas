<?php

namespace App\Livewire;

use App\Services\CartService;
use Livewire\Component;
use Livewire\Attributes\On;

class CartCounter extends Component
{
    #[On('cart-updated')]
    public function render()
    {
        return view('livewire.cart-counter', [
            'count' => app(CartService::class)->getItemsCount()
        ]);
    }
}
