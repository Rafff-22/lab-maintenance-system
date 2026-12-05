<?php

namespace App\Support;

use App\Models\Ticket;
use App\Services\SlaService;

/**
 * Mengubah model Ticket menjadi bentuk array yang dipakai komponen Blade.
 */
class TicketPresenter
{
    public function __construct(private readonly SlaService $sla) {}

    /**
     * @return array<string, mixed>
     */
    public function toArray(Ticket $ticket): array
    {
        $ticket->loadMissing(['computer.lab', 'reporter.roles', 'lockedBy', 'repairLog.technician']);

        $technician = $ticket->repairLog?->technician?->name
            ?? $ticket->lockedBy?->name;

        return [
            'id' => (string) $ticket->id,
            'code' => $ticket->code,
            'computer' => $ticket->computer?->code ?? '—',
            'lab' => $ticket->computer?->lab?->name ?? '—',
            'lab_id' => (string) ($ticket->computer?->lab_id ?? ''),
            'reporter' => $ticket->reporter?->name ?? '—',
            'reporter_role' => Ui::roleLabel($ticket->reporter?->roles->first()?->name ?? 'asisten'),
            'reporter_id' => (string) $ticket->reporter_id,
            'technician' => $technician,
            'priority' => $ticket->priority,
            'status' => $ticket->status,
            'description' => $ticket->description,
            'created_at' => $ticket->created_at?->toIso8601String(),
            'updated_at' => $ticket->updated_at?->toIso8601String(),
            'reported_at' => $ticket->reported_at?->toIso8601String(),
            'sla' => $this->sla->state($ticket),
            'locked_by' => $ticket->lockedBy?->name,
            'locked_by_id' => $ticket->locked_by !== null ? (string) $ticket->locked_by : null,
            'locked_at' => $ticket->locked_at?->toIso8601String(),
            'comments' => $ticket->comments()->count(),
            'waiting_reason' => $ticket->waiting_reason,
            'spare_estimate' => $ticket->waiting_estimated_parts,
            'action_taken' => $ticket->repairLog?->action_taken,
            'spare_parts' => $ticket->repairLog?->spare_parts,
            'resolution' => $ticket->repairLog?->resolution,
            'resolution_note' => $ticket->repairLog?->resolution_note,
        ];
    }

    /**
     * @param  iterable<int, Ticket>  $tickets
     * @return array<int, array<string, mixed>>
     */
    public function collection(iterable $tickets): array
    {
        $result = [];

        foreach ($tickets as $ticket) {
            $result[] = $this->toArray($ticket);
        }

        return $result;
    }
}
