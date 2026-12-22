<?php

namespace Tests\Feature\Services;

use App\Models\Computer;
use App\Models\Role;
use App\Models\Ticket;
use App\Models\User;
use App\Services\TicketService;
use Illuminate\Auth\Access\AuthorizationException;

class TicketResolutionTest extends TicketDomainTestCase
{
    public function test_resolve_is_rejected_without_action_taken(): void
    {
        [$reporter, $technician, , $ticket] = $this->acceptedTicket();

        $this->assertValidationError(
            fn () => app(TicketService::class)->resolve($technician, $ticket, ['spare_parts' => 'RAM 8 GB']),
            'action_taken',
            'Catatan tindakan wajib diisi.',
        );

        $this->assertSame(Ticket::STATUS_IN_PROGRESS, $ticket->fresh()->status);
        $this->assertDatabaseCount('repair_logs', 0);
    }

    public function test_resolve_is_rejected_when_spare_parts_column_is_not_answered(): void
    {
        [, $technician, , $ticket] = $this->acceptedTicket();

        $this->assertValidationError(
            fn () => app(TicketService::class)->resolve($technician, $ticket, ['action_taken' => 'Membersihkan RAM']),
            'spare_parts',
            'Kolom suku cadang wajib dijawab.',
        );

        $this->assertDatabaseCount('repair_logs', 0);
    }

    public function test_resolve_saves_repair_log_and_returns_computer_to_normal(): void
    {
        [$reporter, $technician, $computer, $ticket] = $this->acceptedTicket();

        $resolved = app(TicketService::class)->resolve($technician, $ticket, [
            'action_taken' => 'Mengganti RAM yang rusak.',
            'spare_parts' => 'RAM DDR4 8 GB',
            'resolution' => 'diperbaiki',
        ]);

        $this->assertSame(Ticket::STATUS_RESOLVED, $resolved->status);
        $this->assertNull($resolved->locked_by);
        $this->assertSame(Computer::STATUS_NORMAL, $computer->fresh()->status);
        $this->assertDatabaseHas('repair_logs', [
            'ticket_id' => $ticket->id,
            'technician_id' => $technician->id,
            'action_taken' => 'Mengganti RAM yang rusak.',
            'spare_parts' => 'RAM DDR4 8 GB',
            'resolution' => 'diperbaiki',
        ]);
        $this->assertDatabaseHas('ticket_histories', [
            'ticket_id' => $ticket->id,
            'from_status' => Ticket::STATUS_IN_PROGRESS,
            'to_status' => Ticket::STATUS_RESOLVED,
        ]);
    }

    public function test_empty_spare_parts_is_saved_as_tidak_ada(): void
    {
        [, $technician, , $ticket] = $this->acceptedTicket();

        app(TicketService::class)->resolve($technician, $ticket, [
            'action_taken' => 'Membersihkan debu dan mengecek kabel.',
            'spare_parts' => '   ',
        ]);

        $this->assertDatabaseHas('repair_logs', [
            'ticket_id' => $ticket->id,
            'spare_parts' => 'Tidak ada',
        ]);
    }

    public function test_unrepairable_resolution_requires_reason(): void
    {
        [, $technician, , $ticket] = $this->acceptedTicket();

        $this->assertValidationError(
            fn () => app(TicketService::class)->resolve($technician, $ticket, [
                'action_taken' => 'Pemeriksaan menyeluruh.',
                'spare_parts' => 'Tidak ada',
                'resolution' => 'tidak_dapat_diperbaiki',
            ]),
            'reason',
            'Alasan tidak dapat diperbaiki wajib diisi.',
        );

        $this->assertSame(Ticket::STATUS_IN_PROGRESS, $ticket->fresh()->status);
    }

    public function test_unrepairable_resolution_stores_reason(): void
    {
        [, $technician, $computer, $ticket] = $this->acceptedTicket();

        $resolved = app(TicketService::class)->resolve($technician, $ticket, [
            'action_taken' => 'Motherboard terbakar.',
            'spare_parts' => 'Tidak ada',
            'resolution' => 'tidak_dapat_diperbaiki',
            'reason' => 'Biaya perbaikan melebihi harga unit.',
        ]);

        $this->assertSame(Ticket::STATUS_RESOLVED, $resolved->status);
        $this->assertDatabaseHas('repair_logs', [
            'ticket_id' => $ticket->id,
            'resolution' => 'tidak_dapat_diperbaiki',
            'resolution_note' => 'Biaya perbaikan melebihi harga unit.',
        ]);
        $this->assertSame(Computer::STATUS_NORMAL, $computer->fresh()->status);
    }

    public function test_reporter_can_confirm_resolved_ticket(): void
    {
        [$reporter, $technician, , $ticket] = $this->acceptedTicket();

        $resolved = app(TicketService::class)->resolve($technician, $ticket, [
            'action_taken' => 'Mengganti kabel power.',
            'spare_parts' => 'Kabel power',
        ]);

        $closed = app(TicketService::class)->confirm($reporter, $resolved);

        $this->assertSame(Ticket::STATUS_CLOSED, $closed->status);
        $this->assertDatabaseHas('ticket_histories', [
            'ticket_id' => $ticket->id,
            'from_status' => Ticket::STATUS_RESOLVED,
            'to_status' => Ticket::STATUS_CLOSED,
        ]);
    }

    public function test_only_reporter_can_confirm_resolved_ticket(): void
    {
        [, $technician, , $ticket] = $this->acceptedTicket();
        $otherAssistant = $this->userWithRole(Role::ASISTEN);

        $resolved = app(TicketService::class)->resolve($technician, $ticket, [
            'action_taken' => 'Mengganti kabel power.',
            'spare_parts' => 'Kabel power',
        ]);

        $this->expectException(AuthorizationException::class);

        app(TicketService::class)->confirm($otherAssistant, $resolved);
    }

    public function test_assistant_can_cancel_own_open_ticket_and_computer_returns_to_normal(): void
    {
        $reporter = $this->userWithRole(Role::ASISTEN);
        $computer = $this->computer(['status' => Computer::STATUS_RUSAK]);
        $ticket = $this->ticket($computer, $reporter);

        $cancelled = app(TicketService::class)->cancel($reporter, $ticket);

        $this->assertSame(Ticket::STATUS_CANCELLED, $cancelled->status);
        $this->assertSame(Computer::STATUS_NORMAL, $computer->fresh()->status);
        $this->assertDatabaseHas('ticket_histories', [
            'ticket_id' => $ticket->id,
            'from_status' => Ticket::STATUS_OPEN,
            'to_status' => Ticket::STATUS_CANCELLED,
        ]);
    }

    public function test_non_assistant_reporter_cannot_cancel_ticket(): void
    {
        $head = $this->userWithRole(Role::KEPALA_LAB);
        $ticket = $this->ticket($this->computer(), $head);

        $this->expectException(AuthorizationException::class);

        app(TicketService::class)->cancel($head, $ticket);
    }

    public function test_assistant_cannot_cancel_another_users_ticket(): void
    {
        $reporter = $this->userWithRole(Role::ASISTEN);
        $otherAssistant = $this->userWithRole(Role::ASISTEN);
        $ticket = $this->ticket($this->computer(), $reporter);

        $this->expectException(AuthorizationException::class);

        app(TicketService::class)->cancel($otherAssistant, $ticket);
    }

    public function test_ticket_cannot_be_cancelled_after_it_is_accepted(): void
    {
        [$reporter, $technician, , $ticket] = $this->acceptedTicket();

        $this->assertValidationError(
            fn () => app(TicketService::class)->cancel($reporter, $ticket),
            'ticket',
            'Tiket hanya dapat dibatalkan saat berstatus Open.',
        );
    }

    public function test_resolving_from_waiting_sparepart_clears_waiting_fields(): void
    {
        [, $technician, , $ticket] = $this->acceptedTicket();

        $waiting = app(TicketService::class)->setWaitingForSparepart(
            $technician,
            $ticket,
            'RAM rusak dan harus dipesan.',
            'RAM DDR4 8 GB',
        );

        $resolved = app(TicketService::class)->resolve($technician, $waiting, [
            'action_taken' => 'Mengganti RAM yang dipesan.',
            'spare_parts' => 'RAM DDR4 8 GB',
        ]);

        $this->assertSame(Ticket::STATUS_RESOLVED, $resolved->status);
        $this->assertNull($resolved->waiting_reason);
        $this->assertNull($resolved->waiting_estimated_parts);
    }

    /**
     * @return array{0: User, 1: User, 2: Computer, 3: Ticket}
     */
    private function acceptedTicket(): array
    {
        $reporter = $this->userWithRole(Role::ASISTEN);
        $technician = $this->userWithRole(Role::TEKNISI);
        $computer = $this->computer(['status' => Computer::STATUS_RUSAK]);
        $ticket = app(TicketService::class)->accept(
            $technician,
            $this->ticket($computer, $reporter),
        );

        return [$reporter, $technician, $computer, $ticket];
    }
}
