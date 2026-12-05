<?php

namespace App\Livewire;

use App\Models\Lab;
use App\Models\Ticket;
use App\Models\User;
use App\Services\DashboardService;
use App\Services\TicketNotifier;
use App\Services\TicketService;
use App\Support\Ui;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class Dashboard extends Component
{
    public string $role = 'asisten';

    public function mount(): void
    {
        $this->role = $this->currentUser()->dashboardRole() ?? 'asisten';
    }

    public function accept(string $code, TicketService $tickets, TicketNotifier $notifier): void
    {
        $ticket = Ticket::query()->where('code', $code)->firstOrFail();

        if (! Gate::allows('accept', $ticket)) {
            $this->addError('ticket', 'Tiket ini tidak dapat Anda terima saat ini.');

            return;
        }

        try {
            $ticket = $tickets->accept($this->currentUser(), $ticket);
        } catch (AuthorizationException $exception) {
            $this->addError('ticket', $exception->getMessage());

            return;
        }

        $notifier->statusChanged(
            $ticket,
            $this->currentUser(),
            'Tiket '.$ticket->code.' diterima teknisi',
            $this->currentUser()->name.' mulai mengerjakan tiket Anda.',
        );

        $this->dispatch('notify', message: $code.' diterima dan dikunci atas nama '.$this->currentUser()->name.'.', type: 'success');
    }

    public function render(DashboardService $dashboard): mixed
    {
        $user = $this->currentUser();
        $stats = $dashboard->statsFor($user);
        $view = 'livewire.dashboard.asisten';
        $data = ['stats' => $stats, 'role' => $this->role, 'user' => $this->userArray($user)];

        if ($this->role === 'teknisi') {
            $view = 'livewire.dashboard.teknisi';
            $data += [
                'queue' => $dashboard->queue(),
                'locked' => $dashboard->lockedBy($user),
                'alerts' => $dashboard->overdue(),
                'labLoad' => $dashboard->labLoad(),
            ];
        } elseif ($this->role === 'kepala_lab') {
            $view = 'livewire.dashboard.kepala-lab';
            $data += [
                'attention' => $dashboard->attention(),
                'labCondition' => $dashboard->labCondition(),
                'priorityBars' => $dashboard->priorityBars(),
                'recent' => $dashboard->recentTickets(),
            ];
        } elseif ($this->role === 'super_admin') {
            $view = 'livewire.dashboard.super-admin';
            $data += [
                'pendingUsers' => $dashboard->pendingUsers(),
                'activity' => $dashboard->recentTickets(),
                'labs' => Lab::query()
                    ->withCount('computers')
                    ->orderBy('name')
                    ->get()
                    ->map(fn (Lab $lab): array => [
                        'id' => (string) $lab->id,
                        'name' => $lab->name,
                        'location' => $lab->location ?? '—',
                        'units' => $lab->computers_count,
                    ])
                    ->all(),
            ];
        } else {
            $data += [
                'active' => $dashboard->activeTicketsFor($user),
                'resolved' => $dashboard->resolvedTicketsFor($user),
                'recent' => $dashboard->recentTickets($user, 5),
            ];
        }

        $titles = [
            'asisten' => ['Dasbor Asisten Lab', 'Ringkasan laporan Anda'],
            'teknisi' => ['Dasbor Teknisi', 'Antrean dan tiket terkunci'],
            'kepala_lab' => ['Dasbor Kepala Lab', 'Pantauan operasional lab'],
            'super_admin' => ['Dasbor Super Admin', 'Ringkasan sistem dan pengguna'],
        ];
        [$title, $subtitle] = $titles[$this->role] ?? $titles['asisten'];

        return view($view, $data)->layout('components.layouts.app', [
            'role' => $this->role,
            'title' => $title,
            'subtitle' => $subtitle,
            'page' => 'dashboard.'.$this->role,
        ]);
    }

    private function currentUser(): User
    {
        /** @var User $user */
        $user = auth()->user();

        return $user;
    }

    /**
     * @return array<string, string>
     */
    private function userArray(User $user): array
    {
        return [
            'name' => $user->name,
            'email' => $user->email,
            'username' => $user->username,
            'role' => $this->role,
            'role_label' => Ui::roleLabel($this->role),
        ];
    }
}
