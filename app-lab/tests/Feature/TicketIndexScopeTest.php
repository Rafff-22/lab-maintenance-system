<?php

namespace Tests\Feature;

use App\Livewire\Tickets\Index;
use App\Models\Computer;
use App\Models\Lab;
use App\Models\Role;
use App\Models\SlaPolicy;
use App\Models\Ticket;
use App\Models\User;
use App\Support\Ui;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TicketIndexScopeTest extends TestCase
{
    use RefreshDatabase;

    private int $labSequence = 0;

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

    public function test_technician_can_switch_to_all_tickets_scope(): void
    {
        $technician = $this->userWithRole(Role::TEKNISI);
        $reporter = $this->userWithRole(Role::ASISTEN);
        $open = $this->ticket($reporter, 'TK-2026-001', Ticket::STATUS_OPEN);
        $closed = $this->ticket($reporter, 'TK-2026-002', Ticket::STATUS_CLOSED);

        $this->actingAs($technician);

        Livewire::test(Index::class)
            ->set('scope', 'all')
            ->assertSee($open->code)
            ->assertSee($closed->code);
    }

    public function test_all_scope_query_parameter_is_accepted_for_technician(): void
    {
        $technician = $this->userWithRole(Role::TEKNISI);
        $reporter = $this->userWithRole(Role::ASISTEN);
        $closed = $this->ticket($reporter, 'TK-2026-002', Ticket::STATUS_CLOSED);

        $this->actingAs($technician)
            ->get('/tickets?scope=all')
            ->assertOk()
            ->assertSee($closed->code);
    }

    public function test_technician_navigation_links_to_all_tickets_scope(): void
    {
        $nav = collect(Ui::navFor(Role::TEKNISI))->flatMap(fn (array $group): array => $group['items']);
        $all = $nav->firstWhere('label', 'Semua Tiket');

        $this->assertNotNull($all);
        $this->assertSame('all', $all['params']['scope'] ?? null);
    }

    public function test_assistant_still_only_sees_own_tickets_with_all_scope(): void
    {
        $assistant = $this->userWithRole(Role::ASISTEN);
        $other = $this->userWithRole(Role::ASISTEN);
        $mine = $this->ticket($assistant, 'TK-2026-001', Ticket::STATUS_OPEN);
        $otherTicket = $this->ticket($other, 'TK-2026-002', Ticket::STATUS_OPEN);

        $this->actingAs($assistant);

        Livewire::test(Index::class)
            ->set('scope', 'all')
            ->assertSee($mine->code)
            ->assertDontSee($otherTicket->code);
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', $role)->value('id'));

        return $user;
    }

    private function ticket(User $reporter, string $code, string $status): Ticket
    {
        $lab = Lab::create([
            'name' => 'Ruang Uji '.(++$this->labSequence),
            'location' => 'Gedung Test',
            'capacity' => 30,
            'is_active' => true,
        ]);

        $computer = Computer::create([
            'lab_id' => $lab->id,
            'code' => 'PC-'.substr($code, -3),
            'specification' => 'Intel Core i5, RAM 8 GB',
            'condition' => Computer::CONDITION_NORMAL,
            'status' => $status === Ticket::STATUS_OPEN ? Computer::STATUS_RUSAK : Computer::STATUS_NORMAL,
            'is_active' => true,
        ]);

        return Ticket::create([
            'code' => $code,
            'computer_id' => $computer->id,
            'reporter_id' => $reporter->id,
            'description' => 'PC tidak menyala.',
            'priority' => Ticket::PRIORITY_SEDANG,
            'status' => $status,
            'reported_at' => now(),
        ]);
    }
}
