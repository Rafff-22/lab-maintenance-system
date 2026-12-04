<?php

namespace Tests\Feature\Services;

use App\Models\Computer;
use App\Models\Role;
use App\Models\Ticket;
use App\Services\TicketService;
use PHPUnit\Framework\Attributes\DataProvider;

class TicketReportTest extends TicketDomainTestCase
{
    public function test_report_rejects_blank_description(): void
    {
        $reporter = $this->userWithRole(Role::ASISTEN);
        $computer = $this->computer();

        $this->assertValidationError(
            fn () => app(TicketService::class)->report($reporter, $computer, "   \n ", Ticket::PRIORITY_SEDANG),
            'description',
            'Form tidak boleh ada yang kosong!',
        );

        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_report_rejects_computer_with_active_ticket(): void
    {
        $reporter = $this->userWithRole(Role::ASISTEN);
        $computer = $this->computer();
        $this->ticket($computer, $reporter, ['status' => Ticket::STATUS_IN_PROGRESS]);

        $this->assertValidationError(
            fn () => app(TicketService::class)->report($reporter, $computer, 'Layar bergaris.', Ticket::PRIORITY_SEDANG),
            'computer',
            'Aset ini sudah dalam antrean Teknisi',
        );

        $this->assertDatabaseCount('tickets', 1);
    }

    public function test_report_rejects_permanently_broken_computer(): void
    {
        $reporter = $this->userWithRole(Role::ASISTEN);
        $computer = $this->computer([
            'condition' => Computer::CONDITION_RUSAK_PERMANEN,
            'status' => Computer::STATUS_RUSAK,
        ]);

        $this->assertValidationError(
            fn () => app(TicketService::class)->report($reporter, $computer, 'Tidak menyala.', Ticket::PRIORITY_SEDANG),
            'computer',
            'Aset ini berstatus rusak permanen dan tidak dapat dilaporkan.',
        );

        $this->assertDatabaseCount('tickets', 0);
    }

    public function test_report_is_rejected_while_previous_ticket_is_resolved(): void
    {
        $reporter = $this->userWithRole(Role::ASISTEN);
        $computer = $this->computer();
        $this->ticket($computer, $reporter, ['status' => Ticket::STATUS_RESOLVED]);

        $this->assertValidationError(
            fn () => app(TicketService::class)->report($reporter, $computer, 'Mati lagi.', Ticket::PRIORITY_SEDANG),
            'computer',
            'Tiket sebelumnya masih menunggu konfirmasi pelapor.',
        );

        $this->assertDatabaseCount('tickets', 1);
    }

    #[DataProvider('finishedStatuses')]
    public function test_report_is_allowed_after_previous_ticket_is_finished(string $status): void
    {
        $reporter = $this->userWithRole(Role::ASISTEN);
        $computer = $this->computer();
        $previous = $this->ticket($computer, $reporter, ['status' => $status]);

        $ticket = app(TicketService::class)->report($reporter, $computer, 'PC restart sendiri.', Ticket::PRIORITY_TINGGI);

        $this->assertSame(Ticket::STATUS_OPEN, $ticket->status);
        $this->assertSame($reporter->id, $ticket->reporter_id);
        $this->assertNotSame($previous->code, $ticket->code);
        $this->assertDatabaseCount('tickets', 2);
        $this->assertSame(Computer::STATUS_RUSAK, $computer->fresh()->status);
    }

    /**
     * @return array<string, array{0: string}>
     */
    public static function finishedStatuses(): array
    {
        return [
            'closed' => [Ticket::STATUS_CLOSED],
            'cancelled' => [Ticket::STATUS_CANCELLED],
        ];
    }
}
