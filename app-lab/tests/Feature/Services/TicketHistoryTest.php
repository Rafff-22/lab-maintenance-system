<?php

namespace Tests\Feature\Services;

use App\Models\Role;
use App\Models\Ticket;
use App\Models\TicketHistory;
use App\Services\TicketService;
use Illuminate\Support\Carbon;

class TicketHistoryTest extends TicketDomainTestCase
{
    public function test_every_status_and_lock_change_is_recorded(): void
    {
        Carbon::setTestNow('2026-12-07 08:00:00');

        $reporter = $this->userWithRole(Role::ASISTEN);
        $technician = $this->userWithRole(Role::TEKNISI);
        $service = app(TicketService::class);

        $ticket = $service->report($reporter, $this->computer(), 'PC tidak menyala.', Ticket::PRIORITY_SEDANG);
        $ticket = $service->accept($technician, $ticket);
        $ticket = $service->setWaitingForSparepart($technician, $ticket, 'RAM rusak.', 'RAM DDR4 8 GB');
        $ticket = $service->resumeWork($technician, $ticket);
        $ticket = $service->resolve($technician, $ticket, [
            'action_taken' => 'Mengganti RAM.',
            'spare_parts' => 'RAM DDR4 8 GB',
        ]);
        $service->confirm($reporter, $ticket);

        $histories = TicketHistory::query()
            ->where('ticket_id', $ticket->id)
            ->orderBy('id')
            ->get();

        $statusChanges = $histories
            ->filter(fn (TicketHistory $history) => $history->from_status !== $history->to_status)
            ->pluck('to_status')
            ->all();

        $this->assertSame([
            Ticket::STATUS_OPEN,
            Ticket::STATUS_IN_PROGRESS,
            Ticket::STATUS_WAITING_SPAREPART,
            Ticket::STATUS_IN_PROGRESS,
            Ticket::STATUS_RESOLVED,
            Ticket::STATUS_CLOSED,
        ], $statusChanges);

        $lockChanges = $histories->filter(
            fn (TicketHistory $history) => $history->from_status === $history->to_status
                && preg_match('/lock|kunci/i', (string) $history->note) === 1,
        );

        $this->assertCount(2, $lockChanges);
        $this->assertTrue($lockChanges->contains('note', 'Tiket dikunci oleh '.$technician->name.'.'));
        $this->assertTrue($lockChanges->contains('note', 'Lock dilepas oleh '.$technician->name.'.'));
    }
}
