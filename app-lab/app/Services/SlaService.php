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
     * Status SLA untuk ditampilkan di antarmuka.
     *
     * @return array{state: string, label: string}
     */
    public function state(Ticket $ticket): array
    {
        if (in_array($ticket->status, [Ticket::STATUS_RESOLVED, Ticket::STATUS_CLOSED], true)) {
            return ['state' => 'done', 'label' => 'Selesai'];
        }

        if ($ticket->status === Ticket::STATUS_CANCELLED) {
            return ['state' => 'none', 'label' => 'Dibatalkan'];
        }

        if ($ticket->status === Ticket::STATUS_WAITING_SPAREPART) {
            return ['state' => 'paused', 'label' => 'SLA berhenti · menunggu suku cadang'];
        }

        $deadline = $this->deadline($ticket);
        $remaining = (int) ceil(now()->diffInWeekdays($deadline, true));

        if (now()->greaterThan($deadline)) {
            return [
                'state' => 'overdue',
                'label' => 'Lewat '.max(1, $remaining).' hari kerja',
            ];
        }

        $policy = SlaPolicy::query()->where('priority', $ticket->priority)->first();
        $target = (int) ($policy?->target_working_days ?? $this->targetWorkingDays($ticket->priority));
        $warning = (int) ($policy?->warning_percent ?? 80);
        $threshold = max(1, (int) ceil($target * (100 - $warning) / 100));

        return [
            'state' => $remaining <= $threshold ? 'risk' : 'safe',
            'label' => 'Sisa '.max(1, $remaining).' hari kerja',
        ];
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
