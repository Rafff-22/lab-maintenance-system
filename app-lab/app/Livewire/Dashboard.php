<?php

namespace App\Livewire;

use App\Livewire\Concerns\InteractsWithDemoRole;
use App\Support\MockData;
use Livewire\Component;

class Dashboard extends Component
{
    use InteractsWithDemoRole;

    /** Tiket yang diterima pada sesi demo ini (tanpa database). */
    public array $accepted = [];

    public function mount(?string $role = null): void
    {
        $this->role = $this->resolveDemoRole($role);
    }

    public function accept(string $code): void
    {
        if (! in_array($code, $this->accepted, true)) {
            $this->accepted[] = $code;
        }

        $this->dispatch('notify', message: $code.' diterima dan dikunci atas nama '.MockData::currentUser($this->role)['name'].'.', type: 'success');
    }

    public function render()
    {
        $tickets = MockData::tickets();
        $stats = MockData::stats();
        $view = 'livewire.dashboard.asisten';
        $data = ['stats' => $stats, 'role' => $this->role];

        if ($this->role === 'teknisi') {
            $view = 'livewire.dashboard.teknisi';
            $queue = MockData::sortByPriority(array_filter($tickets, fn (array $ticket) => MockData::isActive($ticket)));
            $data += [
                'queue' => $queue,
                'locked' => array_values(array_filter($tickets, fn (array $ticket) => ($ticket['locked_by'] ?? null) === MockData::currentUser($this->role)['name'])),
                'alerts' => array_values(array_filter($tickets, fn (array $ticket) => ($ticket['sla']['state'] ?? null) === 'overdue')),
                'labLoad' => $this->labLoad($tickets),
            ];
        } elseif ($this->role === 'kepala_lab') {
            $view = 'livewire.dashboard.kepala-lab';
            $data += [
                'attention' => array_slice(MockData::sortByPriority(array_values(array_filter($tickets, fn (array $ticket) => MockData::isActive($ticket) && in_array($ticket['sla']['state'] ?? null, ['overdue', 'risk'], true)))), 0, 5),
                'labCondition' => $this->labCondition(),
                'priorityBars' => $this->priorityBars($tickets),
                'recent' => array_slice(MockData::sortByUpdated($tickets), 0, 6),
            ];
        } elseif ($this->role === 'super_admin') {
            $view = 'livewire.dashboard.super-admin';
            $data += [
                'pendingUsers' => array_values(array_filter(MockData::users(), fn (array $user) => $user['status'] === 'pending')),
                'activity' => array_slice(MockData::sortByUpdated($tickets), 0, 6),
            ];
        } else {
            $mine = array_values(array_filter($tickets, fn (array $ticket) => $ticket['reporter'] === 'Rani Puspitasari'));
            $data += [
                'active' => MockData::sortByPriority(array_values(array_filter($mine, fn (array $ticket) => MockData::isActive($ticket)))),
                'resolved' => array_values(array_filter($mine, fn (array $ticket) => $ticket['status'] === 'resolved')),
                'recent' => array_slice(MockData::sortByUpdated($mine), 0, 5),
            ];
        }

        $titles = [
            'asisten' => ['Dasbor Asisten Lab', 'Ringkasan laporan Anda'],
            'teknisi' => ['Dasbor Teknisi', 'Antrean dan tiket terkunci'],
            'kepala_lab' => ['Dasbor Kepala Lab', 'Pantauan operasional lab'],
            'super_admin' => ['Dasbor Super Admin', 'Ringkasan sistem dan pengguna'],
        ];
        [$title, $subtitle] = $titles[$this->role];

        return view($view, $data)->layout('components.layouts.app', [
            'role' => $this->role,
            'title' => $title,
            'subtitle' => $subtitle,
            'page' => 'dashboard.'.$this->role,
        ]);
    }

    private function labLoad(array $tickets): array
    {
        return array_map(function (array $lab) use ($tickets) {
            return [
                'name' => $lab['name'],
                'count' => count(array_filter($tickets, fn (array $ticket) => $ticket['lab'] === $lab['name'] && MockData::isActive($ticket))),
            ];
        }, MockData::labs());
    }

    private function labCondition(): array
    {
        $computers = MockData::computers();

        return array_map(function (array $lab) use ($computers) {
            $units = array_values(array_filter($computers, fn (array $computer) => $computer['lab_id'] === $lab['id']));
            $broken = count(array_filter($units, fn (array $computer) => $computer['status'] === 'rusak'));
            $permanent = count(array_filter($units, fn (array $computer) => $computer['condition'] === 'rusak_permanen'));

            return [
                'name' => $lab['name'],
                'location' => $lab['location'],
                'total' => count($units),
                'broken' => $broken,
                'permanent' => $permanent,
                'percent' => (int) round(($broken / max(1, count($units))) * 100),
            ];
        }, MockData::labs());
    }

    private function priorityBars(array $tickets): array
    {
        $active = array_filter($tickets, fn (array $ticket) => MockData::isActive($ticket));
        $counts = [];

        foreach (['kritis', 'tinggi', 'sedang', 'rendah'] as $priority) {
            $counts[$priority] = count(array_filter($active, fn (array $ticket) => $ticket['priority'] === $priority));
        }

        $max = max(1, ...array_values($counts));

        return array_map(fn (string $priority) => [
            'priority' => $priority,
            'count' => $counts[$priority],
            'percent' => (int) round(($counts[$priority] / $max) * 100),
        ], array_keys($counts));
    }
}
