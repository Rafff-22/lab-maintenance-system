<?php

namespace App\Livewire\Tickets;

use App\Livewire\Concerns\InteractsWithDemoRole;
use App\Support\MockData;
use Livewire\Component;

class Index extends Component
{
    use InteractsWithDemoRole;

    public string $status = 'all';

    public string $priority = 'all';

    public string $lab = 'all';

    public string $q = '';

    public string $scope = 'all';

    public function mount(): void
    {
        $this->role = $this->resolveDemoRole();
        $this->status = in_array(request('status'), array_keys(MockData::statusMeta()), true) ? request('status') : 'all';
        $this->priority = in_array(request('priority'), array_keys(MockData::priorityMeta()), true) ? request('priority') : 'all';
        $this->lab = request('lab', 'all');
        $this->q = (string) request('q', '');
        $this->scope = in_array(request('scope'), ['mine', 'queue'], true) ? request('scope') : 'all';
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
        $this->scope = 'all';
    }

    public function render()
    {
        $tickets = MockData::tickets();

        if ($this->scope === 'mine') {
            $tickets = array_values(array_filter($tickets, fn (array $ticket) => $ticket['reporter'] === MockData::currentUser($this->role)['name']));
        } elseif ($this->scope === 'queue') {
            $tickets = array_values(array_filter($tickets, fn (array $ticket) => MockData::isActive($ticket)));
        }

        $total = count($tickets);

        if ($this->status !== 'all') {
            $tickets = array_values(array_filter($tickets, fn (array $ticket) => $ticket['status'] === $this->status));
        }
        if ($this->priority !== 'all') {
            $tickets = array_values(array_filter($tickets, fn (array $ticket) => $ticket['priority'] === $this->priority));
        }
        if ($this->lab !== 'all') {
            $tickets = array_values(array_filter($tickets, fn (array $ticket) => $ticket['lab_id'] === $this->lab));
        }
        if (trim($this->q) !== '') {
            $needle = mb_strtolower(trim($this->q));
            $tickets = array_values(array_filter($tickets, function (array $ticket) use ($needle) {
                $haystack = mb_strtolower(implode(' ', [$ticket['code'], $ticket['computer'], $ticket['lab'], $ticket['reporter'], $ticket['description']]));

                return str_contains($haystack, $needle);
            }));
        }

        $tickets = MockData::sortByUpdated($tickets);

        return view('livewire.tickets.index', [
            'tickets' => $tickets,
            'total' => $total,
            'statuses' => MockData::statusMeta(),
            'labs' => MockData::labs(),
            'role' => $this->role,
        ])->layout('components.layouts.app', [
            'role' => $this->role,
            'title' => 'Daftar Tiket',
            'subtitle' => 'Kelola seluruh laporan kerusakan',
            'page' => 'tickets.index',
        ]);
    }
}
