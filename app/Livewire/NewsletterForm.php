<?php

namespace App\Livewire;

use App\Models\Newsletter;
use Livewire\Component;

class NewsletterForm extends Component
{
    public string $email = '';
    public string $successMessage = '';

    public function subscribe()
    {
        $this->validate([
            'email' => 'required|email|unique:newsletters,email',
        ], [
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Formato de correo no válido.',
            'email.unique' => 'Este correo ya está suscrito.',
        ]);

        Newsletter::create(['email' => $this->email]);
        
        $this->email = '';
        $this->successMessage = '¡Suscrito con éxito! Gracias.';
    }

    public function render()
    {
        return view('livewire.newsletter-form');
    }
}
