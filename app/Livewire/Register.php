<?php

namespace App\Livewire;

use Livewire\Component;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Livewire\Attributes\Layout;

#[Layout('layouts.guest')]
class Register extends Component
{
    public string $email = '';
    public string $name = '';
    public string $password = '';
    public string $password_confirmation = '';


    public function register(): void
    {
        $cridentials = $this->validate([
            'name' => ['required', 'string', 'max:200', 'min:3'],
            'email' => ['required', 'string', 'email', 'max:200', 'min:3', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'max:100', 'confirmed'],

        ]);

        $user = User::create($cridentials);
        Auth::login($user);
        session()->regenerate();
        $this->redirectIntended(route('dashboard'), navigate: true);
        return;
    }


    public function render()
    {
        return view('livewire.register');
    }
}
