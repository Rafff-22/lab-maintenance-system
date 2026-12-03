<?php

namespace App\Livewire\Auth;

use Livewire\Component;

class Register extends Component
{
    public string $name = '';

    public string $username = '';

    public string $email = '';

    public string $password = '';

    public string $password_confirmation = '';

    public bool $terms = false;

    public bool $submitted = false;

    public function register(): void
    {
        $this->validate([
            'name' => 'required|min:3|max:80',
            'username' => 'required|min:3|max:40|alpha_dash',
            'email' => 'required|email|max:120',
            'password' => 'required|min:8|same:password_confirmation',
            'terms' => 'accepted',
        ], [
            'name.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'email.required' => 'Email kampus wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.same' => 'Konfirmasi kata sandi tidak cocok.',
            'terms.accepted' => 'Anda harus menyetujui ketentuan pendaftaran.',
        ]);

        $this->submitted = true;
    }

    public function render()
    {
        return view('livewire.auth.register')->layout('components.layouts.auth', ['variant' => 'register']);
    }
}
