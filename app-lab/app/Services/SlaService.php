<?php

namespace App\Services;

use App\Models\SlaPolicy;
use App\Models\Ticket;
use Carbon\CarbonInterface;
use Illuminate\Validation\ValidationException;

class SlaService
{
    /**
     * Target SLA dalam hari kerja berdasarkan prioritas tiket.
     */
    public function targetWorkingDays(string $priority): int
    {
        $policy = SlaPolicy::query()->where('priority', $priority)->first();

        if (! $policy) {
            throw ValidationException::withMessages([
                'priority' => 'Kebijakan SLA untuk prioritas ini belum diatur.',
            ]);
        }

        return (int) $policy->target_working_days;
    }

    /**
     * Batas waktu SLA, diperpanjang selama tiket menunggu suku cadang.
     */
    public function deadline(Ticket $ticket): CarbonInterface
    {
        $base = ($ticket->reported_at ?? $ticket->created_at)->copy()
            ->addWeekdays($this->targetWorkingDays($ticket->priority));

        $pausedSeconds = (int) $ticket->sla_paused_seconds;

        if ($ticket->sla_paused_at !== null) {
            $pausedSeconds += (int) $ticket->sla_paused_at->diffInSeconds(now(), true);
        }

        return $base->addSeconds($pausedSeconds);
    }

    public function isOverdue(Ticket $ticket): bool
    {
        return now()->greaterThan($this->deadline($ticket));
    }

    /**
     * Hentikan hitungan SLA saat tiket masuk Waiting for Sparepart.
     */
    public function pause(Ticket $ticket): Ticket
    {
        if ($ticket->sla_paused_at !== null) {
            return $ticket;
        }

        $ticket->forceFill(['sla_paused_at' => now()])->save();

        return $ticket->refresh();
    }

    /**
     * Lanjutkan hitungan SLA dan akumulasikan durasi berhenti.
     */
    public function resume(Ticket $ticket): Ticket
    {
        if ($ticket->sla_paused_at === null) {
            return $ticket;
        }

        $seconds = (int) $ticket->sla_paused_at->diffInSeconds(now(), true);

        $ticket->forceFill([
            'sla_paused_at' => null,
            'sla_paused_seconds' => (int) $ticket->sla_paused_seconds + $seconds,
        ])->save();

        return $ticket->refresh();
    }
}
