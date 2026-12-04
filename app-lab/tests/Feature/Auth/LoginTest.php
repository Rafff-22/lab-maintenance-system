<?php

namespace Tests\Feature\Auth;

use App\Livewire\Auth\Login;
use App\Models\Role;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([Role::ASISTEN, Role::TEKNISI, Role::KEPALA_LAB, Role::SUPER_ADMIN] as $name) {
            Role::create(['name' => $name, 'label' => $name]);
        }
    }

    public function test_login_screen_can_be_rendered(): void
    {
        $this->get('/login')
            ->assertOk()
            ->assertSee('Masuk ke ruang kerja');
    }

    public function test_active_user_can_login_with_username_and_is_redirected_by_role(): void
    {
        $user = $this->makeUser('budi.santoso', Role::TEKNISI);

        Livewire::test(Login::class)
            ->set('email', 'budi.santoso')
            ->set('password', 'password')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard.role', ['role' => Role::TEKNISI]));

        $this->assertAuthenticatedAs($user);
        $this->assertNotNull($user->fresh()->last_login_at);
    }

    public function test_active_user_can_login_with_email(): void
    {
        $user = $this->makeUser('rani.puspita', Role::ASISTEN);

        Livewire::test(Login::class)
            ->set('email', $user->email)
            ->set('password', 'password')
            ->call('login')
            ->assertHasNoErrors()
            ->assertRedirect(route('dashboard.role', ['role' => Role::ASISTEN]));

        $this->assertAuthenticatedAs($user);
    }

    public function test_pending_user_cannot_login(): void
    {
        $user = User::factory()->pending()->create([
            'username' => 'yoga.pratama',
            'email' => 'yoga@lab.ac.id',
        ]);

        Livewire::test(Login::class)
            ->set('email', 'yoga.pratama')
            ->set('password', 'password')
            ->call('login')
            ->assertHasErrors(['email' => 'Akun Anda masih menunggu persetujuan Super Admin.']);

        $this->assertGuest();
        $this->assertNull($user->fresh()->last_login_at);
    }

    public function test_inactive_user_cannot_login(): void
    {
        $user = User::factory()->inactive()->create([
            'username' => 'hendra.gunawan',
            'email' => 'hendra@lab.ac.id',
        ]);
        $user->roles()->attach(Role::where('name', Role::TEKNISI)->value('id'));

        Livewire::test(Login::class)
            ->set('email', 'hendra.gunawan')
            ->set('password', 'password')
            ->call('login')
            ->assertHasErrors(['email' => 'Akun Anda sedang dinonaktifkan. Hubungi Super Admin.']);

        $this->assertGuest();
    }

    public function test_active_user_without_role_cannot_login(): void
    {
        User::factory()->create([
            'username' => 'tanpa.role',
            'email' => 'tanpa.role@lab.ac.id',
        ]);

        Livewire::test(Login::class)
            ->set('email', 'tanpa.role')
            ->set('password', 'password')
            ->call('login')
            ->assertHasErrors(['email' => 'Akun Anda belum memiliki role. Hubungi Super Admin.']);

        $this->assertGuest();
    }

    public function test_wrong_password_is_rejected(): void
    {
        $this->makeUser('rani.puspita', Role::ASISTEN);

        Livewire::test(Login::class)
            ->set('email', 'rani.puspita')
            ->set('password', 'kata-sandi-salah')
            ->call('login')
            ->assertHasErrors(['email' => 'Email/username atau kata sandi tidak sesuai.']);

        $this->assertGuest();
    }

    private function makeUser(string $username, string $role): User
    {
        $user = User::factory()->create([
            'username' => $username,
            'email' => $username.'@lab.ac.id',
        ]);

        $user->roles()->attach(Role::where('name', $role)->value('id'));

        return $user;
    }
}
