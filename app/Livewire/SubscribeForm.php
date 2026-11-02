<?php

namespace App\Livewire;

use App\Models\Subscriber;
use Illuminate\Support\Str;
use Livewire\Attributes\Validate;
use Livewire\Component;

class SubscribeForm extends Component
{
    #[Validate('required|email|unique:subscribers,email', message: [
        'email.required' => 'Alamat email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email ini sudah berlangganan sebelumnya.',
    ])]
    public string $email = '';

    public bool $isSubscribed = false;

    public function subscribe(): void
    {
        $this->validate();

        Subscriber::create([
            'email' => $this->email,
            'token' => Str::random(32),
            'is_verified' => true,
        ]);

        $this->isSubscribed = true;
        $this->reset('email');
    }

    public function render()
    {
        return view('livewire.subscribe-form');
    }
}

