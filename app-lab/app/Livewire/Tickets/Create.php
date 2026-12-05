<?php

namespace App\Livewire\Tickets;

use App\Models\Computer;
use App\Models\Lab;
use App\Models\Role;
use App\Models\SlaPolicy;
use App\Models\Ticket;
use App\Services\TicketNotifier;
use App\Services\TicketService;
use App\Support\Ui;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Livewire\Component;

class Create extends Component
{
    public string $lab = '';

    public string $computer = '';

    public string $priority = Ticket::PRIORITY_SEDANG;

    public string $description = '';

    public bool $submitted = false;

    public string $createdCode = '';

    public string $role = 'asisten';

    public function mount(): void
    {
        $this->role = auth()->user()->dashboardRole() ?? Role::ASISTEN;
        $this->lab = (string) Lab::query()->where('is_active', true)->orderBy('name')->value('id');
    }

    public function updatedLab(): void
    {
        $this->computer = '';
        $this->resetValidation('computer');
    }

    public function submit(TicketService $tickets, TicketNotifier $notifier): void
    {
        Gate::authorize('create', Ticket::class);

        $this->validate([
            'lab' => ['required', 'exists:labs,id'],
            'computer' => ['required', 'string'],
            'priority' => ['required', 'in:kritis,tinggi,sedang,rendah'],
            'description' => ['required', 'min:10', 'max:1000'],
        ], [
            'lab.required' => 'Pilih laboratorium terlebih dahulu.',
            'computer.required' => 'Pilih unit PC yang bermasalah.',
            'description.required' => 'Form tidak boleh ada yang kosong!',
            'description.min' => 'Deskripsi minimal 10 karakter agar teknisi memahami masalah.',
            'description.max' => 'Deskripsi maksimal 1000 karakter.',
        ]);

        $computer = Computer::query()
            ->where('code', $this->computer)
            ->where('lab_id', $this->lab)
            ->first();

        if (! $computer) {
            $this->addError('computer', 'Unit PC tidak ditemukan pada laboratorium yang dipilih.');

            return;
        }

        try {
            $ticket = $tickets->report(
                auth()->user(),
                $computer,
                $this->description,
                $this->priority,
            );
        } catch (AuthorizationException $exception) {
            $this->addError('computer', $exception->getMessage());

            return;
        }

        $notifier->ticketCreated($ticket);

        $this->createdCode = $ticket->code;
        $this->submitted = true;
    }

    public function createAnother(): void
    {
        $this->reset(['computer', 'description', 'priority', 'submitted', 'createdCode']);
        $this->priority = Ticket::PRIORITY_SEDANG;
        $this->lab = (string) Lab::query()->where('is_active', true)->orderBy('name')->value('id');
    }

    public function render(): View
    {
        $computers = Computer::query()
            ->where('lab_id', $this->lab)
            ->where('is_active', true)
            ->orderBy('code')
            ->get();

        $selected = $this->computer !== ''
            ? $computers->firstWhere('code', $this->computer)
            : null;

        $activeTicket = $selected
            ? Ticket::query()
                ->where('computer_id', $selected->id)
                ->whereNotIn('status', [Ticket::STATUS_CLOSED, Ticket::STATUS_CANCELLED])
                ->latest('id')
                ->first()
            : null;

        return view('livewire.tickets.create', [
            'labs' => Lab::query()->where('is_active', true)->orderBy('name')->get(),
            'computers' => $computers,
            'selected' => $selected,
            'activeTicket' => $activeTicket,
            'priorities' => Ui::priorityMeta(),
            'slaPolicies' => SlaPolicy::query()
                ->orderByRaw("CASE priority WHEN 'kritis' THEN 1 WHEN 'tinggi' THEN 2 WHEN 'sedang' THEN 3 WHEN 'rendah' THEN 4 ELSE 5 END")
                ->get(),
            'role' => $this->role,
        ])->layout('components.layouts.app', [
            'role' => $this->role,
            'title' => 'Lapor Kerusakan',
            'subtitle' => 'Buat laporan baru',
            'page' => 'tickets.create',
        ]);
    }
}
