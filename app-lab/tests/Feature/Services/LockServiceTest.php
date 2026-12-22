<?php

namespace Tests\Feature\Services;

use App\Models\Role;
use App\Models\Ticket;
use App\Services\LockService;
use App\Services\TicketService;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;

class LockServiceTest extends TicketDomainTestCase
{
    public function test_technician_accepts_open_ticket_and_locks_it(): void
    {
        $reporter = $this->userWithRole(Role::ASISTEN);
        $technician = $this->userWithRole(Role::TEKNISI);
        $ticket = $this->ticket($this->computer(), $reporter);

        $accepted = app(TicketService::class)->accept($technician, $ticket);

        $this->assertSame(Ticket::STATUS_IN_PROGRESS, $accepted->status);
        $this->assertSame($technician->id, $accepted->locked_by);
        $this->assertNotNull($accepted->locked_at);
        $this->assertDatabaseHas('ticket_histories', [
            'ticket_id' => $ticket->id,
            'user_id' => $technician->id,
            'note' => 'Tiket dikunci oleh '.$technician->name.'.',
        ]);
    }

    public function test_only_lock_holder_can_update_ticket(): void
    {
        $reporter = $this->userWithRole(Role::ASISTEN);
        $holder = $this->userWithRole(Role::TEKNISI);
        $otherTechnician = $this->userWithRole(Role::TEKNISI);
        $ticket = app(TicketService::class)->accept($holder, $this->ticket($this->computer(), $reporter));

        $this->expectException(AuthorizationException::class);

        app(TicketService::class)->setWaitingForSparepart(
            $otherTechnician,
            $ticket,
            'RAM rusak',
            'RAM DDR4 8 GB',
        );
    }

    public function test_holder_can_release_lock_manually(): void
    {
        $reporter = $this->userWithRole(Role::ASISTEN);
        $technician = $this->userWithRole(Role::TEKNISI);
        $ticket = app(TicketService::class)->accept($technician, $this->ticket($this->computer(), $reporter));

        $released = app(LockService::class)->release($ticket, $technician);

        $this->assertNull($released->locked_by);
        $this->assertNull($released->locked_at);
        $this->assertSame(Ticket::STATUS_OPEN, $released->status);
        $this->assertDatabaseHas('ticket_histories', [
            'ticket_id' => $ticket->id,
            'user_id' => $technician->id,
            'note' => 'Lock dilepas oleh '.$technician->name.'.',
        ]);
    }

    public function test_kepala_lab_can_force_release_lock(): void
    {
        $reporter = $this->userWithRole(Role::ASISTEN);
        $technician = $this->userWithRole(Role::TEKNISI);
        $head = $this->userWithRole(Role::KEPALA_LAB);
        $ticket = app(TicketService::class)->accept($technician, $this->ticket($this->computer(), $reporter));

        $released = app(LockService::class)->forceRelease($ticket, $head);

        $this->assertNull($released->locked_by);
        $this->assertSame(Ticket::STATUS_OPEN, $released->status);
        $this->assertDatabaseHas('ticket_histories', [
            'ticket_id' => $ticket->id,
            'user_id' => $head->id,
            'note' => 'Lock dipaksa lepas oleh '.$head->name.'.',
        ]);
    }

    public function test_technician_cannot_force_release_someone_elses_lock(): void
    {
        $reporter = $this->userWithRole(Role::ASISTEN);
        $holder = $this->userWithRole(Role::TEKNISI);
        $otherTechnician = $this->userWithRole(Role::TEKNISI);
        $ticket = app(TicketService::class)->accept($holder, $this->ticket($this->computer(), $reporter));

        $this->expectException(AuthorizationException::class);

        app(LockService::class)->forceRelease($ticket, $otherTechnician);
    }

    public function test_expired_lock_is_released_automatically(): void
    {
        Carbon::setTestNow('2026-12-07 08:00:00');
        $reporter = $this->userWithRole(Role::ASISTEN);
        $technician = $this->userWithRole(Role::TEKNISI);
        $ticket = app(TicketService::class)->accept($technician, $this->ticket($this->computer(), $reporter));

        Carbon::setTestNow('2026-12-07 08:31:00');

        $released = app(LockService::class)->releaseExpired();

        $this->assertSame(1, $released);
        $this->assertNull($ticket->fresh()->locked_by);
        $this->assertSame(Ticket::STATUS_OPEN, $ticket->fresh()->status);
        $this->assertDatabaseHas('ticket_histories', [
            'ticket_id' => $ticket->id,
            'user_id' => null,
            'note' => 'Lock dilepas otomatis oleh sistem karena tidak ada aktivitas.',
        ]);
    }

    public function test_active_lock_is_not_released_before_timeout(): void
    {
        Carbon::setTestNow('2026-12-07 08:00:00');
        $reporter = $this->userWithRole(Role::ASISTEN);
        $technician = $this->userWithRole(Role::TEKNISI);
        $ticket = app(TicketService::class)->accept($technician, $this->ticket($this->computer(), $reporter));

        Carbon::setTestNow('2026-12-07 08:29:00');

        $this->assertSame(0, app(LockService::class)->releaseExpired());
        $this->assertSame($technician->id, $ticket->fresh()->locked_by);
    }

    public function test_comment_activity_extends_lock_timeout(): void
    {
        Carbon::setTestNow('2026-12-07 08:00:00');
        $reporter = $this->userWithRole(Role::ASISTEN);
        $technician = $this->userWithRole(Role::TEKNISI);
        $ticket = app(TicketService::class)->accept($technician, $this->ticket($this->computer(), $reporter));

        Carbon::setTestNow('2026-12-07 08:20:00');
        app(TicketService::class)->addComment($technician, $ticket->fresh(), 'Sedang mengecek unit.');

        Carbon::setTestNow('2026-12-07 08:45:00');
        $this->assertSame(0, app(LockService::class)->releaseExpired());
        $this->assertSame($technician->id, $ticket->fresh()->locked_by);

        Carbon::setTestNow('2026-12-07 08:51:00');
        $this->assertSame(1, app(LockService::class)->releaseExpired());
    }

    public function test_status_change_activity_extends_lock_timeout(): void
    {
        Carbon::setTestNow('2026-12-07 08:00:00');
        $reporter = $this->userWithRole(Role::ASISTEN);
        $technician = $this->userWithRole(Role::TEKNISI);
        $ticket = app(TicketService::class)->accept($technician, $this->ticket($this->computer(), $reporter));

        Carbon::setTestNow('2026-12-07 08:20:00');
        app(TicketService::class)->setWaitingForSparepart(
            $technician,
            $ticket->fresh(),
            'RAM rusak.',
            'RAM DDR4 8 GB',
        );

        Carbon::setTestNow('2026-12-07 08:45:00');
        $this->assertSame(0, app(LockService::class)->releaseExpired());

        Carbon::setTestNow('2026-12-07 08:51:00');
        $this->assertSame(1, app(LockService::class)->releaseExpired());
    }

    public function test_auto_release_command_releases_expired_locks(): void
    {
        Carbon::setTestNow('2026-12-07 08:00:00');
        $reporter = $this->userWithRole(Role::ASISTEN);
        $technician = $this->userWithRole(Role::TEKNISI);
        $ticket = app(TicketService::class)->accept($technician, $this->ticket($this->computer(), $reporter));

        Carbon::setTestNow('2026-12-07 08:31:00');

        $this->artisan('tickets:release-expired-locks')
            ->expectsOutput('1 lock tiket dilepas otomatis.')
            ->assertSuccessful();

        $this->assertNull($ticket->fresh()->locked_by);
    }
}
