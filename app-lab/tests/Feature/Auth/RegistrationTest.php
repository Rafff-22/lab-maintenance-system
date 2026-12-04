<?php

namespace Tests\Feature\Auth;

use App\Livewire\Auth\Register;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Livewire\Livewire;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    public function test_registration_screen_can_be_rendered(): void
    {
        $this->get('/register')
            ->assertOk()
            ->assertSee('Buat akun lab');
    }

    public function test_registration_creates_a_pending_user_without_role(): void
    {
        Livewire::test(Register::class)
            ->set('name', 'Rani Baru')
            ->set('username', 'rani.baru')
            ->set('email', 'rani.baru@lab.ac.id')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->set('terms', true)
            ->call('register')
            ->assertHasNoErrors()
            ->assertSet('submitted', true);

        $user = User::query()->where('username', 'rani.baru')->firstOrFail();

        $this->assertSame(User::STATUS_PENDING, $user->status);
        $this->assertTrue(Hash::check('password123', $user->password));
        $this->assertCount(0, $user->roles);
        $this->assertGuest();
    }

    public function test_username_and_email_must_be_unique(): void
    {
        User::factory()->create([
            'username' => 'rani.baru',
            'email' => 'rani.baru@lab.ac.id',
        ]);

        Livewire::test(Register::class)
            ->set('name', 'Rani Baru')
            ->set('username', 'rani.baru')
            ->set('email', 'rani.baru@lab.ac.id')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password123')
            ->set('terms', true)
            ->call('register')
            ->assertHasErrors(['username' => 'unique', 'email' => 'unique']);

        $this->assertSame(1, User::query()->count());
    }

    public function test_registration_requires_terms_and_matching_password(): void
    {
        Livewire::test(Register::class)
            ->set('name', 'Rani Baru')
            ->set('username', 'rani.baru')
            ->set('email', 'rani.baru@lab.ac.id')
            ->set('password', 'password123')
            ->set('password_confirmation', 'password-lain')
            ->set('terms', false)
            ->call('register')
            ->assertHasErrors(['password', 'terms']);

        $this->assertDatabaseMissing('users', ['username' => 'rani.baru']);
    }
}
