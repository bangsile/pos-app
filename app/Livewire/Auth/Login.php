<?php

namespace App\Livewire\Auth;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;
use Livewire\Attributes\Layout;
use Livewire\Component;

#[Layout('layouts::auth', ['title' => 'Login'])]
class Login extends Component
{
    public string $email = '';
    public string $password = '';

    public function login()
    {
        $this->validate([
            'email' => 'required|email',
            'password' => 'required|string',
        ], [
            'email.required' => 'Email wajib diisi',
            'email.email' => 'Format email tidak valid',
            'password.required' => 'Password wajib diisi',
        ]);

        $user = $this->validateCredentials();

        Auth::login($user);

        Session::regenerate();

        $this->redirectIntended(default: route('dashboard', absolute: false));
    }

    protected function validateCredentials()
    {
        $user = Auth::getProvider()->retrieveByCredentials(['email' => $this->email, 'password' => $this->password]);

        if (!$user || !Auth::getProvider()->validateCredentials($user, ['password' => $this->password])) {
            throw ValidationException::withMessages([
                'login' => 'Login gagal. Silahkan coba lagi.',
            ]);
        }

        return $user;
    }

    public function render()
    {
        return view('livewire.auth.login');
    }
}
