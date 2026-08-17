<?php

namespace App\Livewire;

use Livewire\Component;

class LegalPage extends Component
{
    public string $page = '';

    public function mount(string $page)
    {
        $this->page = $page;
    }

    public function render()
    {
        return view('livewire.legal-page')->layout('layouts.store');
    }
}
