<?php

namespace App\Livewire;

use App\Models\Faq;
use Livewire\Component;

class FaqPage extends Component
{
    public function render()
    {
        return view('livewire.faq-page', [
            'faqs' => Faq::orderBy('id')->get()
        ])->layout('layouts.store');
    }
}
