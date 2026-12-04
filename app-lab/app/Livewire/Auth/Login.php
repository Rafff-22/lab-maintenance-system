<?php

namespace App\Livewire\Auth;

use App\Models\User;
use App\Support\MockData;
use Illuminate\Auth\Events\Lockout;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Login extends Component
{
    public string $email = '';

    public string $password = '';

    public bool $remember = false;

    public function login()
    {
        $this->validate([
            'email' => ['required', 'string'],
            'password' => ['required', 'string'],
            'remember' => ['boolean'],
        ], [
            'email.required' => 'Email atau username wajib diisi.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        $this->ensureIsNotRateLimited();

        $login = trim($this->email);
        $field = filter_var($login, FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        $credentials = [
            $field => $login,
            'password' => $this->password,
            'status' => User::STATUS_ACTIVE,
        ];

        if (! Auth::attempt($credentials, $this->remember)) {
            RateLimiter::hit($this->throttleKey());

            throw ValidationException::withMessages([
                'email' => $this->failedMessage($field, $login),
            ]);
        }

        /** @var User $user */
        $user = Auth::user();

        if ($user->roles()->doesntExist()) {
            Auth::guard('web')->logout();

            throw ValidationException::withMessages([
                'email' => 'Akun Anda belum memiliki role. Hubungi Super Admin.',
            ]);
        }

        RateLimiter::clear($this->throttleKey());

        $user->forceFill(['last_login_at' => now()])->save();

        session()->regenerate();

        return redirect()->intended(
            route('dashboard.role', ['role' => $user->dashboardRole()]),
        );
    }

    /**
     * Pesan gagal login dibedakan agar akun pending/nonaktif tidak bingung.
     */
    private function failedMessage(string $field, string $login): string
    {
        $user = User::query()->where($field, $login)->first();

        return match ($user?->status) {
            User::STATUS_PENDING => 'Akun Anda masih menunggu persetujuan Super Admin.',
            User::STATUS_INACTIVE => 'Akun Anda sedang dinonaktifkan. Hubungi Super Admin.',
            default => 'Email/username atau kata sandi tidak sesuai.',
        };
    }

    private function ensureIsNotRateLimited(): void
    {
        if (! RateLimiter::tooManyAttempts($this->throttleKey(), 5)) {
            return;
        }

        event(new Lockout(request()));

        $seconds = RateLimiter::availableIn($this->throttleKey());

        throw ValidationException::withMessages([
            'email' => 'Terlalu banyak percobaan masuk. Coba lagi dalam '.$seconds.' detik.',
        ]);
    }

    private function throttleKey(): string
    {
        return Str::transliterate(Str::lower(trim($this->email)).'|'.request()->ip());
    }

    public function render()
    {
        return view('livewire.auth.login', [
            'roles' => MockData::roles(),
        ])->layout('components.layouts.auth', ['variant' => 'login']);
    }
}
