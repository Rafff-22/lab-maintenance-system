<?php

namespace App\Services;

use App\Models\Role;
use App\Models\Ticket;
use App\Models\TicketHistory;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Carbon;
use Illuminate\Validation\ValidationException;

class LockService
{
    /**
     * Kunci tiket untuk teknisi yang menerimanya.
     */
    public function acquire(Ticket $ticket, User $technician): Ticket
    {
        if (! $technician->hasRole(Role::TEKNISI)) {
            throw new AuthorizationException('Hanya teknisi yang dapat mengunci tiket.');
        }

        if ($ticket->locked_by !== null && (int) $ticket->locked_by !== $technician->id) {
            throw ValidationException::withMessages([
                'lock' => 'Tiket sedang dikunci oleh teknisi lain.',
            ]);
        }

        $ticket->forceFill([
            'locked_by' => $technician->id,
            'locked_at' => now(),
        ])->save();

        TicketHistory::record(
            $ticket,
            $technician,
            $ticket->status,
            $ticket->status,
            'Tiket dikunci oleh '.$technician->name.'.',
        );

        return $ticket->refresh();
    }

    /**
     * Lepas lock oleh teknisi pemegangnya (untuk dioper).
     */
    public function release(Ticket $ticket, User $actor): Ticket
    {
        $this->assertHeldBy($ticket, $actor);

        return $this->doRelease($ticket, $actor, 'Lock dilepas oleh '.$actor->name.'.');
    }

    /**
     * Paksa lepas lock oleh Kepala Lab atau Super Admin.
     */
    public function forceRelease(Ticket $ticket, User $actor): Ticket
    {
        if (! $actor->hasRole([Role::KEPALA_LAB, Role::SUPER_ADMIN])) {
            throw new AuthorizationException('Hanya Kepala Lab atau Super Admin yang dapat memaksa melepas lock.');
        }

        if ($ticket->locked_by === null) {
            throw ValidationException::withMessages([
                'lock' => 'Tiket tidak sedang dikunci.',
            ]);
        }

        return $this->doRelease($ticket, $actor, 'Lock dipaksa lepas oleh '.$actor->name.'.');
    }

    /**
     * Lepas semua lock yang melewati batas waktu tidak aktif.
     *
     * @return int Jumlah tiket yang lock-nya dilepas.
     */
    public function releaseExpired(): int
    {
        $expired = Ticket::query()
            ->whereNotNull('locked_by')
            ->whereNotNull('locked_at')
            ->get()
            ->filter(fn (Ticket $ticket): bool => $this->isExpired($ticket));

        foreach ($expired as $ticket) {
            $this->doRelease(
                $ticket,
                null,
                'Lock dilepas otomatis oleh sistem karena tidak ada aktivitas.',
            );
        }

        return $expired->count();
    }

    public function assertHeldBy(Ticket $ticket, User $user): void
    {
        if ($ticket->locked_by === null || (int) $ticket->locked_by !== $user->id) {
            throw new AuthorizationException('Tiket ini dikunci oleh teknisi lain.');
        }
    }

    public function isExpired(Ticket $ticket): bool
    {
        if ($ticket->locked_at === null) {
            return false;
        }

        $timeout = (int) config('tickets.lock_timeout_minutes', 30);

        return $this->lastActivityAt($ticket)->lessThanOrEqualTo(now()->subMinutes($timeout));
    }

    /**
     * Waktu aktivitas terakhir pada tiket: lock, riwayat, atau komentar.
     */
    private function lastActivityAt(Ticket $ticket): Carbon
    {
        $latest = $ticket->locked_at ?? Carbon::now();

        foreach ([
            $ticket->histories()->max('created_at'),
            $ticket->comments()->max('created_at'),
        ] as $value) {
            if ($value === null) {
                continue;
            }

            $at = Carbon::parse($value);

            if ($at->greaterThan($latest)) {
                $latest = $at;
            }
        }

        return $latest;
    }

    private function doRelease(Ticket $ticket, ?User $actor, string $note): Ticket
    {
        $fromStatus = $ticket->status;
        $toStatus = $fromStatus === Ticket::STATUS_IN_PROGRESS
            ? Ticket::STATUS_OPEN
            : $fromStatus;

        $ticket->forceFill([
            'locked_by' => null,
            'locked_at' => null,
            'status' => $toStatus,
        ])->save();

        TicketHistory::record($ticket, $actor, $fromStatus, $toStatus, $note);

        return $ticket->refresh();
    }
}
