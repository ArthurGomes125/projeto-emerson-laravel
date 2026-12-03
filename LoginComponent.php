<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;

class LoginComponent extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public function login()
    {
        $credentials = $this->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt([
            'email' => $credentials['email'],
            'password' => $credentials['password'],
        ], $this->remember)) {
            $this->addError('login', 'E-mail ou senha inválidos.');

            return;
        }

        $user = Auth::user();

        if (! $user || ! $user->ativo) {
            Auth::logout();
            $this->addError('login', 'Este usuário está inativo no sistema.');

            return;
        }

        $this->reset(['email', 'password', 'remember']);

        return redirect()->intended(route('dashboard'));
    }

    public function render()
    {
        return view('livewire.login-component');
    }
}
