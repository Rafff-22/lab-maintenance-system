<?php

namespace App\Livewire\Tickets;

use App\Models\Lab;
use App\Models\Role;
use App\Models\Ticket;
use App\Support\TicketPresenter;
use App\Support\Ui;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Livewire\Component;

class Index extends Component
{
    public string $status = 'all';

    public string $priority = 'all';

    public string $lab = 'all';

    public string $q = '';

    public string $scope = 'all';

    public string $role = 'asisten';

    public function mount(): void
    {
        $user = auth()->user();
        $this->role = $user->dashboardRole() ?? Role::ASISTEN;

        $this->scope = in_array(request('scope'), ['mine', 'queue', 'all'], true)
            ? request('scope')
            : ($this->role === Role::ASISTEN ? 'mine' : ($this->role === Role::TEKNISI ? 'queue' : 'all'));

        $this->status = array_key_exists((string) request('status'), Ui::statusMeta())
            ? (string) request('status')
            : 'all';
        $this->priority = array_key_exists((string) request('priority'), Ui::priorityMeta())
            ? (string) request('priority')
            : 'all';
        $this->lab = (string) request('lab', 'all');
        $this->q = (string) request('q', '');
    }

    public function setStatus(string $status): void
    {
        $this->status = $status;
    }

    public function resetFilters(): void
    {
        $this->status = 'all';
        $this->priority = 'all';
        $this->lab = 'all';
        $this->q = '';
        $this->scope = $this->role === Role::ASISTEN ? 'mine' : ($this->role === Role::TEKNISI ? 'queue' : 'all');
    }

    public function render(TicketPresenter $presenter): View
    {
        $user = auth()->user();
        $base = $this->baseQuery($user);
        $scoped = $this->applyScope(clone $base);

        $statusCounts = ['all' => (clone $scoped)->count()];

        foreach (array_keys(Ui::statusMeta()) as $status) {
            $statusCounts[$status] = (clone $scoped)->where('status', $status)->count();
        }

        $total = (clone $scoped)->count();
        $query = $this->applyFilters(clone $scoped);

        $tickets = $query->orderByDesc('updated_at')->get();

        return view('livewire.tickets.index', [
            'tickets' => $presenter->collection($tickets),
            'total' => $total,
            'statusCounts' => $statusCounts,
            'statuses' => Ui::statusMeta(),
            'priorities' => Ui::priorityMeta(),
            'labs' => Lab::query()->where('is_active', true)->orderBy('name')->get(),
            'role' => $this->role,
        ])->layout('components.layouts.app', [
            'role' => $this->role,
            'title' => 'Daftar Tiket',
            'subtitle' => 'Kelola seluruh laporan kerusakan',
            'page' => 'tickets.index',
        ]);
    }

    private function baseQuery($user): Builder
    {
        $query = Ticket::query()->with(['computer.lab', 'reporter.roles', 'lockedBy', 'repairLog.technician']);

        if ($this->role === Role::ASISTEN) {
            $query->where('reporter_id', $user->id);
        }

        return $query;
    }

    private function applyScope(Builder $query): Builder
    {
        if ($this->scope === 'queue') {
            $query->whereIn('status', [
                Ticket::STATUS_OPEN,
                Ticket::STATUS_IN_PROGRESS,
                Ticket::STATUS_WAITING_SPAREPART,
            ]);
        }

        return $query;
    }

    private function applyFilters(Builder $query): Builder
    {
        if ($this->status !== 'all') {
            $query->where('status', $this->status);
        }

        if ($this->priority !== 'all') {
            $query->where('priority', $this->priority);
        }

        if ($this->lab !== 'all') {
            $query->whereHas('computer', fn (Builder $computer) => $computer->where('lab_id', $this->lab));
        }

        if (trim($this->q) !== '') {
            $needle = '%'.trim($this->q).'%';

            $query->where(function (Builder $search) use ($needle): void {
                $search->where('code', 'like', $needle)
                    ->orWhere('description', 'like', $needle)
                    ->orWhereHas('computer', fn (Builder $computer) => $computer->where('code', 'like', $needle))
                    ->orWhereHas('computer.lab', fn (Builder $lab) => $lab->where('name', 'like', $needle))
                    ->orWhereHas('reporter', fn (Builder $reporter) => $reporter->where('name', 'like', $needle));
            });
        }

        return $query;
    }
}
