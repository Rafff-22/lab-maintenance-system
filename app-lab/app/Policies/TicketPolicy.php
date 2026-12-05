<?php

namespace App\Policies;

use App\Models\Role;
use App\Models\Ticket;
use App\Models\User;

class TicketPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasRole([Role::ASISTEN, Role::TEKNISI, Role::KEPALA_LAB, Role::SUPER_ADMIN]);
    }

    public function view(User $user, Ticket $ticket): bool
    {
        if ($user->hasRole([Role::TEKNISI, Role::KEPALA_LAB, Role::SUPER_ADMIN])) {
            return true;
        }

        return $user->hasRole(Role::ASISTEN) && (int) $ticket->reporter_id === $user->id;
    }

    public function create(User $user): bool
    {
        return $user->hasRole([Role::ASISTEN, Role::KEPALA_LAB, Role::SUPER_ADMIN]);
    }

    public function accept(User $user, Ticket $ticket): bool
    {
        return $user->hasRole(Role::TEKNISI)
            && $ticket->status === Ticket::STATUS_OPEN
            && $ticket->locked_by === null;
    }

    public function update(User $user, Ticket $ticket): bool
    {
        return $user->hasRole(Role::TEKNISI)
            && $ticket->locked_by !== null
            && (int) $ticket->locked_by === $user->id;
    }

    public function comment(User $user, Ticket $ticket): bool
    {
        return $this->view($user, $ticket);
    }

    public function confirm(User $user, Ticket $ticket): bool
    {
        return (int) $ticket->reporter_id === $user->id
            && $ticket->status === Ticket::STATUS_RESOLVED;
    }

    public function cancel(User $user, Ticket $ticket): bool
    {
        return (int) $ticket->reporter_id === $user->id
            && $ticket->status === Ticket::STATUS_OPEN;
    }

    public function reopen(User $user, Ticket $ticket): bool
    {
        return (int) $ticket->reporter_id === $user->id
            || $user->hasRole([Role::KEPALA_LAB, Role::SUPER_ADMIN]);
    }

    public function forceRelease(User $user, Ticket $ticket): bool
    {
        return $user->hasRole([Role::KEPALA_LAB, Role::SUPER_ADMIN]);
    }
}
