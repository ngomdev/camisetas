<?php

namespace App\Livewire;

use App\Models\Order;
use Livewire\Component;

class OrderSuccess extends Component
{
    public Order $order;

    public function mount(string $order_number)
    {
        $this->order = Order::with('items.product')->where('order_number', $order_number)->firstOrFail();
    }

    public function render()
    {
        return view('livewire.order-success')->layout('layouts.store');
    }
}
