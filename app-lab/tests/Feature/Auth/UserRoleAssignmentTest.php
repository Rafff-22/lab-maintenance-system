<?php

namespace Tests\Feature\Auth;

use App\Livewire\Users\Index;
use App\Models\Role;
use App\Models\User;
use App\Services\UserService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use Tests\TestCase;

class UserRoleAssignmentTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([Role::ASISTEN, Role::TEKNISI, Role::KEPALA_LAB, Role::SUPER_ADMIN] as $name) {
            Role::create(['name' => $name, 'label' => $name]);
        }
    }

    public function test_super_admin_can_assign_roles_and_activate_a_pending_user(): void
    {
        $admin = $this->makeUser(Role::SUPER_ADMIN);
        $pending = User::factory()->pending()->create();

        $this->actingAs($admin);

        Livewire::test(Index::class)
            ->call('openEditor', (string) $pending->id)
            ->set('pendingRoles', [Role::ASISTEN])
            ->call('saveRoles')
            ->assertHasNoErrors();

        $pending->refresh();

        $this->assertSame(User::STATUS_ACTIVE, $pending->status);
        $this->assertTrue($pending->hasRole(Role::ASISTEN));
        $this->assertFalse($pending->hasRole(Role::TEKNISI));
    }

    public function test_super_admin_can_change_user_status(): void
    {
        $admin = $this->makeUser(Role::SUPER_ADMIN);
        $teknisi = $this->makeUser(Role::TEKNISI);

        $this->actingAs($admin);

        Livewire::test(Index::class)
            ->call('setStatus', (string) $teknisi->id, User::STATUS_INACTIVE)
            ->assertHasNoErrors();

        $this->assertSame(User::STATUS_INACTIVE, $teknisi->fresh()->status);
    }

    public function test_activating_a_user_without_roles_is_rejected(): void
    {
        $admin = $this->makeUser(Role::SUPER_ADMIN);
        $pending = User::factory()->pending()->create();

        $this->actingAs($admin);

        $this->expectException(ValidationException::class);

        app(UserService::class)->updateStatus($pending, User::STATUS_ACTIVE);
    }

    public function test_non_super_admin_cannot_open_user_management(): void
    {
        $teknisi = $this->makeUser(Role::TEKNISI);

        $this->actingAs($teknisi)
            ->get('/users')
            ->assertForbidden();
    }

    public function test_guest_is_redirected_to_login_from_user_management(): void
    {
        $this->get('/users')->assertRedirect(route('login'));
    }

    public function test_super_admin_can_open_user_management(): void
    {
        $admin = $this->makeUser(Role::SUPER_ADMIN);

        $this->actingAs($admin)
            ->get('/users')
            ->assertOk()
            ->assertSee('Manajemen Pengguna');
    }

    private function makeUser(string $role): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', $role)->value('id'));

        return $user;
    }
}
