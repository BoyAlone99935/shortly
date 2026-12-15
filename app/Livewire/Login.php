<?php

namespace App\Livewire;

use Illuminate\Support\Facades\Auth;
use Livewire\Component;
use Livewire\Attributes\Layout;


#[Layout('layouts.guest')]
class Login extends Component
{

    public string $email = '';
    public string $password = '';
    public bool $remember = false;
    public string $password_confirmation = '';


    public function login(): void
    {
        $credentials = $this->validate([
            'email' => ['email', 'max:2000', 'required'],
            'password' => ['required', 'min:8', 'string']
        ]);


        if (Auth::attempt($credentials, $this->remember)) {
            session()->regenerate();
            $this->redirectIntended(route('dashboard'), navigate: true);
            return;
        }

        $this->addError('email', 'The provided credentials do not match our records.');
    }


    public function render()
    {
        return view('livewire.login');
    }
}
