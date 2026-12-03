<?php

namespace App\Livewire\Auth;

use App\Support\MockData;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public function login()
    {
        $this->validate([
            'email' => 'required|string',
            'password' => 'required|string|min:6',
        ], [
            'email.required' => 'Email atau username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        $needle = mb_strtolower(trim($this->email));
        $role = 'asisten';

        foreach (MockData::users() as $user) {
            if (in_array($needle, [mb_strtolower($user['email']), mb_strtolower($user['username'])], true)) {
                $role = $user['roles'][0] ?? 'asisten';
                break;
            }
        }

        return redirect()->route('dashboard.role', ['role' => $role, 'as' => $role]);
    }

    public function render()
    {
        return view('livewire.auth.login', [
            'roles' => MockData::roles(),
        ])->layout('components.layouts.auth', ['variant' => 'login']);
    }
}
