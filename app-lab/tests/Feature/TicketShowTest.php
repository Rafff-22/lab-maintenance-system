<?php

namespace Tests\Feature;

use App\Livewire\Tickets\Show;
use App\Models\Computer;
use App\Models\Lab;
use App\Models\Role;
use App\Models\SlaPolicy;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class TicketShowTest extends TestCase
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

    public function test_technician_can_choose_priority_while_accepting_ticket(): void
    {
        $technician = $this->userWithRole(Role::TEKNISI);
        $ticket = $this->openTicket($this->userWithRole(Role::ASISTEN), Ticket::PRIORITY_RENDAH);

        $this->actingAs($technician);

        Livewire::test(Show::class, ['code' => $ticket->code])
            ->set('acceptPriority', Ticket::PRIORITY_KRITIS)
            ->call('accept')
            ->assertHasNoErrors();

        $this->assertSame(Ticket::PRIORITY_KRITIS, $ticket->fresh()->priority);
        $this->assertSame(Ticket::STATUS_IN_PROGRESS, $ticket->fresh()->status);
        $this->assertSame($technician->id, $ticket->fresh()->locked_by);
    }

    public function test_technician_who_does_not_hold_the_lock_does_not_see_repair_form(): void
    {
        $holder = $this->userWithRole(Role::TEKNISI);
        $other = $this->userWithRole(Role::TEKNISI);
        $ticket = $this->openTicket($this->userWithRole(Role::ASISTEN));

        app(TicketService::class)->accept($holder, $ticket);

        $this->actingAs($other);

        Livewire::test(Show::class, ['code' => $ticket->code])
            ->assertDontSee('Perbarui penanganan')
            ->assertDontSee('Simpan & tandai selesai');
    }

    private function userWithRole(string $role): User
    {
        $user = User::factory()->create();
        $user->roles()->attach(Role::where('name', $role)->value('id'));

        return $user;
    }

    private function openTicket(User $reporter, string $priority = Ticket::PRIORITY_SEDANG): Ticket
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
            'priority' => $priority,
            'status' => Ticket::STATUS_OPEN,
            'reported_at' => now(),
        ]);
    }
}
