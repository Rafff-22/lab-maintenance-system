<?php

namespace Tests\Feature\Services;

use App\Models\Role;
use App\Models\Ticket;
use App\Models\User;
use App\Services\SlaService;
use App\Services\TicketService;
use Illuminate\Support\Carbon;

class SlaServiceTest extends TicketDomainTestCase
{
    public function test_deadline_uses_target_working_days_from_policy(): void
    {
        Carbon::setTestNow('2026-12-07 08:00:00');

        $ticket = $this->ticket($this->computer(), $this->userWithRole(Role::ASISTEN), [
            'priority' => Ticket::PRIORITY_KRITIS,
            'reported_at' => now(),
        ]);

        $deadline = app(SlaService::class)->deadline($ticket);

        $this->assertTrue($deadline->equalTo(Carbon::parse('2026-12-08 08:00:00')));
    }

    public function test_waiting_for_sparepart_pauses_sla(): void
    {
        Carbon::setTestNow('2026-12-07 08:00:00');
        [$technician, $ticket] = $this->acceptedTicket(Ticket::PRIORITY_KRITIS);

        Carbon::setTestNow('2026-12-07 10:00:00');
        $waiting = app(TicketService::class)->setWaitingForSparepart(
            $technician,
            $ticket,
            'RAM rusak dan harus dipesan.',
            'RAM DDR4 8 GB',
        );

        $this->assertSame(Ticket::STATUS_WAITING_SPAREPART, $waiting->status);
        $this->assertNotNull($waiting->sla_paused_at);

        Carbon::setTestNow('2026-12-09 10:00:00');

        $this->assertFalse(app(SlaService::class)->isOverdue($waiting->fresh()));
        $this->assertTrue(
            app(SlaService::class)->deadline($waiting->fresh())
                ->equalTo(Carbon::parse('2026-12-10 08:00:00')),
        );
    }

    public function test_sla_resumes_when_ticket_returns_to_in_progress(): void
    {
        Carbon::setTestNow('2026-12-07 08:00:00');
        [$technician, $ticket] = $this->acceptedTicket(Ticket::PRIORITY_KRITIS);

        Carbon::setTestNow('2026-12-07 10:00:00');
        $waiting = app(TicketService::class)->setWaitingForSparepart(
            $technician,
            $ticket,
            'RAM rusak.',
            'RAM DDR4 8 GB',
        );

        Carbon::setTestNow('2026-12-09 10:00:00');
        $resumed = app(TicketService::class)->resumeWork($technician, $waiting);

        $this->assertSame(Ticket::STATUS_IN_PROGRESS, $resumed->status);
        $this->assertNull($resumed->sla_paused_at);
        $this->assertSame(172800, $resumed->sla_paused_seconds);

        Carbon::setTestNow('2026-12-10 09:00:00');

        $this->assertTrue(app(SlaService::class)->isOverdue($resumed->fresh()));
    }

    public function test_waiting_for_sparepart_requires_reason_and_estimated_parts(): void
    {
        [$technician, $ticket] = $this->acceptedTicket();

        $this->assertValidationError(
            fn () => app(TicketService::class)->setWaitingForSparepart($technician, $ticket, '  ', 'RAM'),
            'reason',
            'Alasan menunggu suku cadang wajib diisi.',
        );

        $this->assertValidationError(
            fn () => app(TicketService::class)->setWaitingForSparepart($technician, $ticket, 'RAM rusak.', ' '),
            'estimated_parts',
            'Perkiraan kebutuhan suku cadang wajib diisi.',
        );

        $this->assertSame(Ticket::STATUS_IN_PROGRESS, $ticket->fresh()->status);
    }

    public function test_overdue_ticket_is_detected(): void
    {
        Carbon::setTestNow('2026-12-07 08:00:00');

        $ticket = $this->ticket($this->computer(), $this->userWithRole(Role::ASISTEN), [
            'priority' => Ticket::PRIORITY_KRITIS,
            'reported_at' => now(),
        ]);

        Carbon::setTestNow('2026-12-08 07:59:00');
        $this->assertFalse(app(SlaService::class)->isOverdue($ticket));

        Carbon::setTestNow('2026-12-08 08:01:00');
        $this->assertTrue(app(SlaService::class)->isOverdue($ticket));
    }

    public function test_technician_priority_change_updates_sla_deadline(): void
    {
        Carbon::setTestNow('2026-12-07 08:00:00');
        $technician = $this->userWithRole(Role::TEKNISI);
        $ticket = $this->ticket($this->computer(), $this->userWithRole(Role::ASISTEN), [
            'priority' => Ticket::PRIORITY_RENDAH,
            'reported_at' => now(),
        ]);

        $accepted = app(TicketService::class)->accept($technician, $ticket, Ticket::PRIORITY_KRITIS);

        $this->assertSame(Ticket::PRIORITY_KRITIS, $accepted->priority);
        $this->assertTrue(
            app(SlaService::class)->deadline($accepted)
                ->equalTo(Carbon::parse('2026-12-08 08:00:00')),
        );
    }

    /**
     * @return array{0: User, 1: Ticket}
     */
    private function acceptedTicket(string $priority = Ticket::PRIORITY_SEDANG): array
    {
        $technician = $this->userWithRole(Role::TEKNISI);
        $ticket = $this->ticket($this->computer(), $this->userWithRole(Role::ASISTEN), [
            'priority' => $priority,
            'reported_at' => now(),
        ]);

        return [$technician, app(TicketService::class)->accept($technician, $ticket)];
    }
}
