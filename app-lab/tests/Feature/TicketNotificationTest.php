<?php

namespace Tests\Feature;

use App\Models\Computer;
use App\Models\Lab;
use App\Models\Role;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketActivityNotification;
use App\Services\TicketNotifier;
use App\Services\TicketService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class TicketNotificationTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        foreach ([Role::ASISTEN, Role::TEKNISI, Role::KEPALA_LAB, Role::SUPER_ADMIN] as $name) {
            Role::create(['name' => $name, 'label' => $name]);
        }
    }

    public function test_new_ticket_notifies_active_technicians_only(): void
    {
        Notification::fake();

        $reporter = $this->userWithRole(Role::ASISTEN);
        $activeTechnician = $this->userWithRole(Role::TEKNISI);
        $inactiveTechnician = $this->userWithRole(Role::TEKNISI, ['status' => User::STATUS_INACTIVE]);
        $ticket = $this->ticket($reporter);

        app(TicketNotifier::class)->ticketCreated($ticket);

        Notification::assertSentTo($activeTechnician, TicketActivityNotification::class);
        Notification::assertNotSentTo($inactiveTechnician, TicketActivityNotification::class);
    }

    public function test_comment_notifies_the_reporter(): void
    {
        Notification::fake();

        $reporter = $this->userWithRole(Role::ASISTEN);
        $technician = $this->userWithRole(Role::TEKNISI);
        $ticket = $this->ticket($reporter);

        app(TicketNotifier::class)->commentAdded($ticket, $technician, 'Sudah dicek, perlu ganti RAM.');

        Notification::assertSentTo($reporter, TicketActivityNotification::class);
        Notification::assertNotSentTo($technician, TicketActivityNotification::class);
    }

    public function test_status_change_notifies_the_reporter(): void
    {
        Notification::fake();

        $reporter = $this->userWithRole(Role::ASISTEN);
        $technician = $this->userWithRole(Role::TEKNISI);
        $ticket = $this->ticket($reporter);
        $accepted = app(TicketService::class)->accept($technician, $ticket);

        app(TicketNotifier::class)->statusChanged(
            $accepted,
            $technician,
            'Tiket diterima teknisi',
            'Teknisi mulai mengerjakan tiket Anda.',
        );

        Notification::assertSentTo($reporter, TicketActivityNotification::class);
    }

    private function userWithRole(string $role, array $attributes = []): User
    {
        $user = User::factory()->create($attributes);
        $user->roles()->attach(Role::where('name', $role)->value('id'));

        return $user;
    }

    private function ticket(User $reporter): Ticket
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
