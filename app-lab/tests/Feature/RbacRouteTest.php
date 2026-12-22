<?php

namespace Tests\Feature;

use App\Models\Computer;
use App\Models\Lab;
use App\Models\Role;
use App\Models\SlaPolicy;
use App\Models\Ticket;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PHPUnit\Framework\Attributes\DataProvider;
use Tests\TestCase;

class RbacRouteTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([Role::ASISTEN, Role::TEKNISI, Role::KEPALA_LAB, Role::SUPER_ADMIN] as $name) {
            Role::create(['name' => $name, 'label' => $name]);
        }

        foreach (['kritis' => 1, 'tinggi' => 2, 'sedang' => 3, 'rendah' => 5] as $priority => $days) {
            SlaPolicy::create(['priority' => $priority, 'target_working_days' => $days]);
        }
    }

    #[DataProvider('routeAccessProvider')]
    public function test_route_access_matches_role_matrix(string $role, string $path, int $status): void
    {
        $this->actingAs($this->userWithRole($role))
            ->get($path)
            ->assertStatus($status);
    }

    /**
     * @return array<string, array{0: string, 1: string, 2: int}>
     */
    public static function routeAccessProvider(): array
    {
        return [
            'asisten dashboard' => [Role::ASISTEN, '/dashboard', 200],
            'teknisi dashboard' => [Role::TEKNISI, '/dashboard', 200],
            'kepala dashboard' => [Role::KEPALA_LAB, '/dashboard', 200],
            'super admin dashboard' => [Role::SUPER_ADMIN, '/dashboard', 200],
            'asisten tickets' => [Role::ASISTEN, '/tickets', 200],
            'teknisi tickets' => [Role::TEKNISI, '/tickets', 200],
            'asisten create' => [Role::ASISTEN, '/tickets/create', 200],
            'kepala create' => [Role::KEPALA_LAB, '/tickets/create', 200],
            'super admin create' => [Role::SUPER_ADMIN, '/tickets/create', 200],
            'teknisi create is forbidden' => [Role::TEKNISI, '/tickets/create', 403],
            'asisten master is forbidden' => [Role::ASISTEN, '/master', 403],
            'teknisi master is forbidden' => [Role::TEKNISI, '/master', 403],
            'kepala master' => [Role::KEPALA_LAB, '/master', 200],
            'super admin master' => [Role::SUPER_ADMIN, '/master', 200],
            'asisten sla is forbidden' => [Role::ASISTEN, '/sla', 403],
            'teknisi sla is forbidden' => [Role::TEKNISI, '/sla', 403],
            'kepala sla' => [Role::KEPALA_LAB, '/sla', 200],
            'super admin sla' => [Role::SUPER_ADMIN, '/sla', 200],
            'asisten users is forbidden' => [Role::ASISTEN, '/users', 403],
            'teknisi users is forbidden' => [Role::TEKNISI, '/users', 403],
            'kepala users is forbidden' => [Role::KEPALA_LAB, '/users', 403],
            'super admin users' => [Role::SUPER_ADMIN, '/users', 200],
        ];
    }

    public function test_assistant_cannot_view_another_assistants_ticket(): void
    {
        $owner = $this->userWithRole(Role::ASISTEN);
        $other = $this->userWithRole(Role::ASISTEN);
        $ticket = $this->ticketFor($owner);

        $this->actingAs($other)
            ->get('/tickets/'.$ticket->code)
            ->assertForbidden();
    }

    public function test_technician_and_supervisor_can_view_any_ticket(): void
    {
        $owner = $this->userWithRole(Role::ASISTEN);
        $ticket = $this->ticketFor($owner);

        foreach ([Role::TEKNISI, Role::KEPALA_LAB, Role::SUPER_ADMIN] as $role) {
            $this->actingAs($this->userWithRole($role))
                ->get('/tickets/'.$ticket->code)
                ->assertOk();
        }
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', $role)->value('id'));

        return $user;
    }

    private function ticketFor(User $reporter): Ticket
    {
        $lab = Lab::create([
            'name' => 'Lab Test',
            'location' => 'Gedung Test',
            'capacity' => 30,
            'is_active' => true,
        ]);

        $computer = Computer::create([
            'lab_id' => $lab->id,
            'code' => 'PC-01',
            'specification' => 'Intel Core i5, RAM 8 GB',
            'condition' => Computer::CONDITION_NORMAL,
            'status' => Computer::STATUS_RUSAK,
            'is_active' => true,
        ]);

        return Ticket::create([
            'code' => 'TK-2026-001',
            'computer_id' => $computer->id,
            'reporter_id' => $reporter->id,
            'description' => 'PC tidak menyala.',
            'priority' => Ticket::PRIORITY_SEDANG,
            'status' => Ticket::STATUS_OPEN,
            'reported_at' => now(),
        ]);
    }
}
