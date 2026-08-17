<?php

namespace App\Livewire;

use Livewire\Component;

class ContactPage extends Component
{
    public string $name = '';
    public string $email = '';
    public string $subject = '';
    public string $message = '';
    public string $successMessage = '';

    public function submit()
    {
        $this->validate([
            'name' => 'required|string|max:100',
            'email' => 'required|email|max:100',
            'subject' => 'required|string|max:150',
            'message' => 'required|string|min:10|max:1000',
        ], [
            'name.required' => 'El nombre es obligatorio.',
            'email.required' => 'El correo electrónico es obligatorio.',
            'email.email' => 'Formato de correo no válido.',
            'subject.required' => 'El asunto es obligatorio.',
            'message.required' => 'El mensaje es obligatorio.',
            'message.min' => 'El mensaje debe tener al menos 10 caracteres.',
        ]);

        // Simulación de envío exitoso
        $this->reset(['name', 'email', 'subject', 'message']);
        $this->successMessage = '¡Mensaje enviado con éxito! Nos pondremos en contacto contigo lo antes posible.';
    }

    public function render()
    {
        return view('livewire.contact-page')->layout('layouts.store');
    }
}
