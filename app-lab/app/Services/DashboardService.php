<?php

namespace App\Services;

use App\Models\Computer;
use App\Models\Lab;
use App\Models\Ticket;
use App\Models\User;
use App\Support\TicketPresenter;

/**
 * Agregasi data untuk dasbor dan badge navigasi.
 */
class DashboardService
{
    public function __construct(
        private readonly SlaService $sla,
        private readonly TicketPresenter $presenter,
    ) {}

    /**
     * @return array<string, int>
     */
    public function statsFor(User $user): array
    {
        $tickets = Ticket::query()->get();
        $mine = $tickets->where('reporter_id', $user->id);

        $countByStatus = fn (string $status): int => $tickets->where('status', $status)->count();
        $activeStatuses = [Ticket::STATUS_OPEN, Ticket::STATUS_IN_PROGRESS, Ticket::STATUS_WAITING_SPAREPART];

        $active = $tickets->whereIn('status', $activeStatuses);
        $overdue = $active->filter(fn (Ticket $ticket): bool => $this->sla->isOverdue($ticket))->count();
        $risk = $active->filter(fn (Ticket $ticket): bool => $this->sla->state($ticket)['state'] === 'risk')->count();

        return [
            'open' => $countByStatus(Ticket::STATUS_OPEN),
            'in_progress' => $countByStatus(Ticket::STATUS_IN_PROGRESS),
            'waiting' => $countByStatus(Ticket::STATUS_WAITING_SPAREPART),
            'resolved' => $countByStatus(Ticket::STATUS_RESOLVED),
            'closed' => $countByStatus(Ticket::STATUS_CLOSED),
            'cancelled' => $countByStatus(Ticket::STATUS_CANCELLED),
            'active' => $active->count(),
            'overdue' => $overdue,
            'risk' => $risk,
            'mine_active' => $mine->whereIn('status', $activeStatuses)->count(),
            'mine_resolved' => $mine->where('status', Ticket::STATUS_RESOLVED)->count(),
            'mine_total' => $mine->count(),
            'mine_done' => $mine->whereIn('status', [Ticket::STATUS_RESOLVED, Ticket::STATUS_CLOSED])->count(),
            'computers' => Computer::query()->count(),
            'computers_broken' => Computer::query()->where('status', Computer::STATUS_RUSAK)->count(),
            'permanent' => Computer::query()->where('condition', Computer::CONDITION_RUSAK_PERMANEN)->count(),
            'labs' => Lab::query()->count(),
            'users' => User::query()->count(),
            'users_active' => User::query()->where('status', User::STATUS_ACTIVE)->count(),
            'users_pending' => User::query()->where('status', User::STATUS_PENDING)->count(),
            'users_inactive' => User::query()->where('status', User::STATUS_INACTIVE)->count(),
            'queue' => $countByStatus(Ticket::STATUS_OPEN),
            'pending_users' => User::query()->where('status', User::STATUS_PENDING)->count(),
        ];
    }

    /**
     * @return array{queue: int, overdue: int, pending_users: int}
     */
    public function navigationBadges(User $user): array
    {
        $stats = $this->statsFor($user);

        return [
            'queue' => $stats['queue'],
            'overdue' => $stats['overdue'],
            'pending_users' => $stats['pending_users'],
        ];
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function queue(): array
    {
        $tickets = Ticket::query()
            ->with(['computer.lab', 'reporter.roles', 'lockedBy', 'repairLog.technician'])
            ->whereIn('status', [
                Ticket::STATUS_OPEN,
                Ticket::STATUS_IN_PROGRESS,
                Ticket::STATUS_WAITING_SPAREPART,
            ])
            ->orderByRaw($this->priorityOrder())
            ->orderBy('reported_at')
            ->get();

        return $this->presenter->collection($tickets);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function lockedBy(User $user): array
    {
        $tickets = Ticket::query()
            ->with(['computer.lab', 'reporter.roles', 'lockedBy', 'repairLog.technician'])
            ->where('locked_by', $user->id)
            ->orderByDesc('locked_at')
            ->get();

        return $this->presenter->collection($tickets);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function overdue(): array
    {
        $tickets = Ticket::query()
            ->with(['computer.lab', 'reporter.roles', 'lockedBy', 'repairLog.technician'])
            ->whereIn('status', [
                Ticket::STATUS_OPEN,
                Ticket::STATUS_IN_PROGRESS,
                Ticket::STATUS_WAITING_SPAREPART,
            ])
            ->get()
            ->filter(fn (Ticket $ticket): bool => $this->sla->isOverdue($ticket))
            ->sortBy('reported_at')
            ->values();

        return $this->presenter->collection($tickets);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function attention(): array
    {
        $tickets = Ticket::query()
            ->with(['computer.lab', 'reporter.roles', 'lockedBy', 'repairLog.technician'])
            ->whereIn('status', [
                Ticket::STATUS_OPEN,
                Ticket::STATUS_IN_PROGRESS,
                Ticket::STATUS_WAITING_SPAREPART,
            ])
            ->get()
            ->filter(fn (Ticket $ticket): bool => in_array($this->sla->state($ticket)['state'], ['overdue', 'risk'], true))
            ->take(5);

        return $this->presenter->collection($tickets);
    }

    /**
     * @return array<int, array{name: string, count: int}>
     */
    public function labLoad(): array
    {
        $active = Ticket::query()
            ->whereIn('status', [
                Ticket::STATUS_OPEN,
                Ticket::STATUS_IN_PROGRESS,
                Ticket::STATUS_WAITING_SPAREPART,
            ])
            ->get();

        return Lab::query()
            ->orderBy('name')
            ->get()
            ->map(fn (Lab $lab): array => [
                'name' => $lab->name,
                'count' => $active->filter(fn (Ticket $ticket): bool => $ticket->computer?->lab_id === $lab->id)->count(),
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function labCondition(): array
    {
        return Lab::query()
            ->with('computers')
            ->orderBy('name')
            ->get()
            ->map(function (Lab $lab): array {
                $units = $lab->computers;
                $broken = $units->where('status', Computer::STATUS_RUSAK)->count();
                $permanent = $units->where('condition', Computer::CONDITION_RUSAK_PERMANEN)->count();

                return [
                    'id' => (string) $lab->id,
                    'name' => $lab->name,
                    'location' => $lab->location ?? '—',
                    'total' => $units->count(),
                    'broken' => $broken,
                    'permanent' => $permanent,
                    'percent' => (int) round(($broken / max(1, $units->count())) * 100),
                ];
            })
            ->all();
    }

    /**
     * @return array<int, array{priority: string, count: int, percent: int}>
     */
    public function priorityBars(): array
    {
        $active = Ticket::query()
            ->whereIn('status', [
                Ticket::STATUS_OPEN,
                Ticket::STATUS_IN_PROGRESS,
                Ticket::STATUS_WAITING_SPAREPART,
            ])
            ->get();

        $counts = [];

        foreach ([Ticket::PRIORITY_KRITIS, Ticket::PRIORITY_TINGGI, Ticket::PRIORITY_SEDANG, Ticket::PRIORITY_RENDAH] as $priority) {
            $counts[$priority] = $active->where('priority', $priority)->count();
        }

        $max = max(1, ...array_values($counts));

        return collect($counts)
            ->map(fn (int $count, string $priority): array => [
                'priority' => $priority,
                'count' => $count,
                'percent' => (int) round(($count / $max) * 100),
            ])
            ->values()
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function pendingUsers(): array
    {
        return User::query()
            ->with('roles')
            ->where('status', User::STATUS_PENDING)
            ->orderBy('name')
            ->get()
            ->map(fn (User $user): array => [
                'id' => (string) $user->id,
                'name' => $user->name,
                'email' => $user->email,
                'username' => $user->username,
                'status' => $user->status,
                'lab' => '—',
            ])
            ->all();
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function recentTickets(?User $reporter = null, int $limit = 6): array
    {
        $query = Ticket::query()
            ->with(['computer.lab', 'reporter.roles', 'lockedBy', 'repairLog.technician'])
            ->latest('updated_at');

        if ($reporter !== null) {
            $query->where('reporter_id', $reporter->id);
        }

        return $this->presenter->collection($query->limit($limit)->get());
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function activeTicketsFor(User $user): array
    {
        $tickets = Ticket::query()
            ->with(['computer.lab', 'reporter.roles', 'lockedBy', 'repairLog.technician'])
            ->where('reporter_id', $user->id)
            ->whereIn('status', [
                Ticket::STATUS_OPEN,
                Ticket::STATUS_IN_PROGRESS,
                Ticket::STATUS_WAITING_SPAREPART,
            ])
            ->orderByRaw($this->priorityOrder())
            ->get();

        return $this->presenter->collection($tickets);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    public function resolvedTicketsFor(User $user): array
    {
        $tickets = Ticket::query()
            ->with(['computer.lab', 'reporter.roles', 'lockedBy', 'repairLog.technician'])
            ->where('reporter_id', $user->id)
            ->where('status', Ticket::STATUS_RESOLVED)
            ->latest('updated_at')
            ->get();

        return $this->presenter->collection($tickets);
    }

    private function priorityOrder(): string
    {
        return "CASE priority WHEN 'kritis' THEN 1 WHEN 'tinggi' THEN 2 WHEN 'sedang' THEN 3 WHEN 'rendah' THEN 4 ELSE 5 END";
    }
}
