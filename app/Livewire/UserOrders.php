<?php

namespace App\Livewire;

use Livewire\Component;

class UserOrders extends Component
{
    public function render()
    {
        $orders = auth()->user()->orders()->with('items.product')->orderBy('id', 'desc')->get();
        
        return view('livewire.user-orders', [
            'orders' => $orders
        ])->layout('layouts.store');
    }
}
