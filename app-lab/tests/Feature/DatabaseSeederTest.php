<?php

namespace Tests\Feature;

use App\Models\Computer;
use App\Models\Lab;
use App\Models\Role;
use App\Models\SlaPolicy;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class DatabaseSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_database_seeder_populates_roles_users_labs_computers_and_sla(): void
    {
        $this->seed();

        $this->assertSame(4, Role::query()->count());
        $this->assertSame(4, Lab::query()->count());
        $this->assertSame(30, Computer::query()->count());
        $this->assertSame(4, SlaPolicy::query()->count());

        $superAdmin = User::query()->where('email', 'siti@lab.ac.id')->firstOrFail();
        $this->assertTrue($superAdmin->hasRole(Role::SUPER_ADMIN));
        $this->assertTrue(Hash::check('password', $superAdmin->password));

        foreach ([
            'rani@lab.ac.id' => Role::ASISTEN,
            'budi@lab.ac.id' => Role::TEKNISI,
            'ahmad@lab.ac.id' => Role::KEPALA_LAB,
        ] as $email => $role) {
            $user = User::query()->where('email', $email)->firstOrFail();

            $this->assertSame(User::STATUS_ACTIVE, $user->status);
            $this->assertTrue($user->hasRole($role));
        }

        $pending = User::query()->where('email', 'yoga@lab.ac.id')->firstOrFail();
        $this->assertSame(User::STATUS_PENDING, $pending->status);
        $this->assertCount(0, $pending->roles);

        $this->assertDatabaseHas('computers', [
            'code' => 'PC-08',
            'condition' => Computer::CONDITION_RUSAK_PERMANEN,
        ]);

        $this->assertDatabaseHas('sla_policies', [
            'priority' => 'kritis',
            'target_working_days' => 1,
        ]);
    }
}
