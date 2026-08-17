<?php

namespace App\Livewire;

use Livewire\Component;

class OrderError extends Component
{
    public string $orderNumber = '';

    public function mount()
    {
        $this->orderNumber = request()->query('order_number', '');
    }

    public function render()
    {
        return view('livewire.order-error')->layout('layouts.store');
    }
}
