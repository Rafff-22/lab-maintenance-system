<?php

namespace App\Services;

use App\Models\Role;
use App\Models\Ticket;
use App\Models\User;
use App\Notifications\TicketActivityNotification;
use App\Support\Ui;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Notification;

/**
 * Menyusun penerima dan isi notifikasi in-app untuk aktivitas tiket (FR-16).
 */
class TicketNotifier
{
    public function ticketCreated(Ticket $ticket): void
    {
        $ticket->loadMissing(['computer.lab', 'reporter']);

        $technicians = User::query()
            ->where('status', User::STATUS_ACTIVE)
            ->whereHas('roles', fn ($query) => $query->where('name', Role::TEKNISI))
            ->get();

        $this->send($technicians, new TicketActivityNotification(
            title: 'Tiket baru di antrean: '.$ticket->code,
            body: $ticket->computer?->code.' · '.$ticket->computer?->lab?->name
                .' · Prioritas '.Ui::priorityMeta()[$ticket->priority]['label']
                .'. '.mb_strimwidth($ticket->description, 0, 90, '…'),
            url: route('tickets.show', ['code' => $ticket->code]),
            tone: 'blue',
            icon: 'ticket',
            ticketCode: $ticket->code,
        ));
    }

    public function commentAdded(Ticket $ticket, User $actor, string $body): void
    {
        $ticket->loadMissing(['reporter', 'lockedBy', 'repairLog.technician']);

        $recipients = $this->recipients($ticket, $actor);

        $this->send($recipients, new TicketActivityNotification(
            title: 'Komentar baru pada '.$ticket->code,
            body: $actor->name.': '.mb_strimwidth($body, 0, 110, '…'),
            url: route('tickets.show', ['code' => $ticket->code]),
            tone: 'blue',
            icon: 'message-square',
            ticketCode: $ticket->code,
        ));
    }

    /**
     * @param  array<int, User>  $extraRecipients
     */
    public function statusChanged(
        Ticket $ticket,
        User $actor,
        string $title,
        string $body,
        array $extraRecipients = [],
    ): void {
        $ticket->loadMissing(['reporter', 'lockedBy', 'repairLog.technician']);

        $recipients = $this->recipients($ticket, $actor, $extraRecipients);
        $tone = match ($ticket->status) {
            Ticket::STATUS_RESOLVED, Ticket::STATUS_CLOSED => 'green',
            Ticket::STATUS_WAITING_SPAREPART => 'red',
            default => 'blue',
        };

        $this->send($recipients, new TicketActivityNotification(
            title: $title,
            body: $body,
            url: route('tickets.show', ['code' => $ticket->code]),
            tone: $tone,
            icon: $ticket->status === Ticket::STATUS_RESOLVED ? 'check-circle' : 'ticket',
            ticketCode: $ticket->code,
        ));
    }

    /**
     * @param  array<int, User>  $extraRecipients
     * @return Collection<int, User>
     */
    private function recipients(Ticket $ticket, User $actor, array $extraRecipients = []): Collection
    {
        $recipients = collect([
            $ticket->reporter,
            $ticket->lockedBy,
            $ticket->repairLog?->technician,
            ...$extraRecipients,
        ])->filter()
            ->reject(fn (User $user): bool => $user->id === $actor->id)
            ->unique('id')
            ->values();

        return $recipients;
    }

    /**
     * @param  Collection<int, User>  $users
     */
    private function send(Collection $users, TicketActivityNotification $notification): void
    {
        if ($users->isEmpty()) {
            return;
        }

        Notification::send($users, $notification);
    }
}
