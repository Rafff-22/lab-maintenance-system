<?php

namespace App\Livewire\Tickets;

use App\Models\RepairLog;
use App\Models\Role;
use App\Models\SlaPolicy;
use App\Models\Ticket;
use App\Services\LockService;
use App\Services\TicketNotifier;
use App\Services\TicketService;
use App\Support\TicketPresenter;
use App\Support\Ui;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Contracts\View\View;
use Illuminate\Support\Facades\Gate;
use Illuminate\Validation\ValidationException;
use Livewire\Component;

class Show extends Component
{
    public string $code = '';

    public string $status = Ticket::STATUS_OPEN;

    public ?string $lockedBy = null;

    public ?string $lockedAt = null;

    public string $newComment = '';

    public string $actionTaken = '';

    public string $spareParts = '';

    public string $resolution = RepairLog::RESOLUTION_FIXED;

    public string $resolutionReason = '';

    public string $waitingReason = '';

    public string $spareEstimate = '';

    public string $acceptPriority = '';

    public string $priority = '';

    public string $role = Role::ASISTEN;

    public function mount(string $code): void
    {
        $ticket = $this->findTicket($code);

        Gate::authorize('view', $ticket);

        $this->role = auth()->user()->dashboardRole() ?? Role::ASISTEN;
        $this->sync($ticket);
        $this->acceptPriority = $ticket->priority;
    }

    public function addComment(TicketService $tickets, TicketNotifier $notifier): void
    {
        $this->validate([
            'newComment' => ['required', 'string', 'min:3', 'max:800'],
        ], [
            'newComment.required' => 'Komentar wajib diisi.',
            'newComment.min' => 'Komentar minimal 3 karakter.',
            'newComment.max' => 'Komentar maksimal 800 karakter.',
        ]);

        $this->run(function () use ($tickets, $notifier): Ticket {
            $ticket = $this->findTicket($this->code);
            $comment = $tickets->addComment(auth()->user(), $ticket, $this->newComment);
            $notifier->commentAdded($ticket, auth()->user(), $comment->body);
            $this->reset('newComment');

            return $ticket;
        }, 'Komentar berhasil ditambahkan.');
    }

    public function accept(TicketService $tickets, TicketNotifier $notifier): void
    {
        $this->validate([
            'acceptPriority' => ['required', 'in:'.implode(',', [
                Ticket::PRIORITY_KRITIS,
                Ticket::PRIORITY_TINGGI,
                Ticket::PRIORITY_SEDANG,
                Ticket::PRIORITY_RENDAH,
            ])],
        ], [
            'acceptPriority.required' => 'Pilih prioritas tiket sebelum menerima.',
            'acceptPriority.in' => 'Prioritas tiket tidak dikenal.',
        ]);

        $this->run(function () use ($tickets, $notifier): Ticket {
            $ticket = $tickets->accept(
                auth()->user(),
                $this->findTicket($this->code),
                $this->acceptPriority,
            );
            $notifier->statusChanged(
                $ticket,
                auth()->user(),
                'Tiket '.$ticket->code.' diterima teknisi',
                auth()->user()->name.' mulai mengerjakan tiket Anda.',
            );

            return $ticket;
        }, $this->code.' diterima dan dikunci atas nama Anda.');
    }

    public function changePriority(TicketService $tickets): void
    {
        $this->validate([
            'priority' => ['required', 'in:'.implode(',', [
                Ticket::PRIORITY_KRITIS,
                Ticket::PRIORITY_TINGGI,
                Ticket::PRIORITY_SEDANG,
                Ticket::PRIORITY_RENDAH,
            ])],
        ], [
            'priority.required' => 'Pilih prioritas tiket.',
            'priority.in' => 'Prioritas tiket tidak dikenal.',
        ]);

        $this->run(
            fn (): Ticket => $tickets->changePriority(auth()->user(), $this->findTicket($this->code), $this->priority),
            'Prioritas tiket diperbarui.',
        );
    }

    public function releaseLock(LockService $locks): void
    {
        $this->run(function () use ($locks): Ticket {
            $ticket = $this->findTicket($this->code);
            $user = auth()->user();

            return $user->hasRole([Role::KEPALA_LAB, Role::SUPER_ADMIN])
                ? $locks->forceRelease($ticket, $user)
                : $locks->release($ticket, $user);
        }, 'Kunci tiket dilepas.');
    }

    public function resume(TicketService $tickets, LockService $locks): void
    {
        $this->run(function () use ($tickets, $locks): Ticket {
            $ticket = $this->findTicket($this->code);
            $user = auth()->user();

            if ($ticket->status === Ticket::STATUS_OPEN) {
                return $tickets->accept($user, $ticket);
            }

            return $locks->acquire($ticket, $user);
        }, 'Tiket dikunci untuk Anda. Lanjutkan penanganan.');
    }

    public function continueRepair(TicketService $tickets): void
    {
        $this->run(
            fn (): Ticket => $tickets->resumeWork(auth()->user(), $this->findTicket($this->code)),
            'Status dikembalikan ke Dikerjakan.',
        );
    }

    public function resolve(TicketService $tickets, TicketNotifier $notifier): void
    {
        $this->validate([
            'actionTaken' => ['required', 'string', 'min:5', 'max:2000'],
            'spareParts' => ['required', 'string', 'max:255'],
            'resolution' => ['required', 'in:'.RepairLog::RESOLUTION_FIXED.','.RepairLog::RESOLUTION_UNREPAIRABLE],
            'resolutionReason' => ['required_if:resolution,'.RepairLog::RESOLUTION_UNREPAIRABLE, 'nullable', 'string', 'max:1000'],
        ], [
            'actionTaken.required' => 'Catatan tindakan wajib diisi sebelum menyimpan resolusi.',
            'actionTaken.min' => 'Catatan tindakan minimal 5 karakter.',
            'spareParts.required' => 'Kolom suku cadang wajib dijawab. Isi "Tidak ada" bila tidak ada suku cadang.',
            'resolutionReason.required_if' => 'Alasan tidak dapat diperbaiki wajib diisi.',
        ]);

        $this->run(function () use ($tickets, $notifier): Ticket {
            $ticket = $tickets->resolve(auth()->user(), $this->findTicket($this->code), [
                'action_taken' => $this->actionTaken,
                'spare_parts' => $this->spareParts,
                'resolution' => $this->resolution,
                'reason' => $this->resolutionReason,
            ]);

            $notifier->statusChanged(
                $ticket,
                auth()->user(),
                'Tiket '.$ticket->code.' selesai dikerjakan',
                'Teknisi sudah mengisi catatan perbaikan. Konfirmasi untuk menutup tiket.',
            );

            return $ticket;
        }, 'Tiket ditandai selesai dan menunggu konfirmasi pelapor.');
    }

    public function waitingSparepart(TicketService $tickets, TicketNotifier $notifier): void
    {
        $this->validate([
            'waitingReason' => ['required', 'string', 'min:5', 'max:1000'],
            'spareEstimate' => ['required', 'string', 'min:3', 'max:255'],
        ], [
            'waitingReason.required' => 'Alasan menunggu suku cadang wajib diisi.',
            'waitingReason.min' => 'Alasan menunggu suku cadang minimal 5 karakter.',
            'spareEstimate.required' => 'Perkiraan kebutuhan suku cadang wajib diisi.',
        ]);

        $this->run(function () use ($tickets, $notifier): Ticket {
            $ticket = $tickets->setWaitingForSparepart(
                auth()->user(),
                $this->findTicket($this->code),
                $this->waitingReason,
                $this->spareEstimate,
            );

            $notifier->statusChanged(
                $ticket,
                auth()->user(),
                'Tiket '.$ticket->code.' menunggu suku cadang',
                $this->waitingReason.' · Perkiraan: '.$this->spareEstimate,
            );

            return $ticket;
        }, 'Status diubah menjadi menunggu suku cadang.');
    }

    public function confirm(TicketService $tickets, TicketNotifier $notifier): void
    {
        $this->run(function () use ($tickets, $notifier): Ticket {
            $ticket = $tickets->confirm(auth()->user(), $this->findTicket($this->code));
            $notifier->statusChanged(
                $ticket,
                auth()->user(),
                'Tiket '.$ticket->code.' dikonfirmasi selesai',
                'Pelapor mengonfirmasi perbaikan dan tiket ditutup.',
            );

            return $ticket;
        }, 'Tiket dikonfirmasi dan ditutup. Terima kasih.');
    }

    public function cancel(TicketService $tickets): void
    {
        $this->run(
            fn (): Ticket => $tickets->cancel(auth()->user(), $this->findTicket($this->code)),
            'Tiket dibatalkan.',
        );
    }

    public function reopen(TicketService $tickets, TicketNotifier $notifier): void
    {
        $this->run(function () use ($tickets, $notifier): Ticket {
            $ticket = $tickets->reopen(auth()->user(), $this->findTicket($this->code));
            $notifier->statusChanged(
                $ticket,
                auth()->user(),
                'Tiket '.$ticket->code.' dibuka kembali',
                auth()->user()->name.' membuka kembali tiket ini.',
            );

            return $ticket;
        }, 'Tiket dibuka kembali.');
    }

    public function render(TicketPresenter $presenter): View
    {
        $ticket = $this->findTicket($this->code);
        $user = auth()->user();

        $comments = $ticket->comments()
            ->with('user.roles')
            ->oldest()
            ->get()
            ->map(fn ($comment): array => [
                'author' => $comment->user?->name ?? 'Pengguna',
                'role' => Ui::roleLabel($comment->user?->roles->first()?->name ?? Role::ASISTEN),
                'at' => $comment->created_at?->toIso8601String(),
                'body' => $comment->body,
            ])
            ->all();

        $history = $ticket->histories()
            ->with('user')
            ->orderBy('created_at')
            ->orderBy('id')
            ->get()
            ->map(fn ($event): array => [
                'at' => $event->created_at?->toIso8601String(),
                'actor' => $event->user?->name ?? 'Sistem',
                'action' => $this->historyAction($event->to_status),
                'from' => $event->from_status,
                'to' => $event->to_status,
                'note' => $event->note,
            ])
            ->all();

        $computer = [
            'code' => $ticket->computer?->code ?? '—',
            'lab' => $ticket->computer?->lab?->name ?? '—',
            'spec' => $ticket->computer?->specification ?? '—',
            'condition' => $ticket->computer?->condition ?? 'normal',
            'status' => $ticket->computer?->status ?? 'normal',
        ];

        return view('livewire.tickets.show', [
            'ticket' => $presenter->toArray($ticket),
            'computer' => $computer,
            'comments' => $comments,
            'history' => $history,
            'isReporter' => (int) $ticket->reporter_id === $user->id,
            'isTechnician' => $user->hasRole(Role::TEKNISI),
            'isLockHolder' => $ticket->locked_by !== null && (int) $ticket->locked_by === $user->id,
            'isSupervisor' => $user->hasRole([Role::KEPALA_LAB, Role::SUPER_ADMIN]),
            'priorities' => Ui::priorityMeta(),
            'slaTarget' => SlaPolicy::query()->where('priority', $ticket->priority)->value('target_working_days'),
            'user' => [
                'name' => $user->name,
                'email' => $user->email,
            ],
            'role' => $this->role,
        ])->layout('components.layouts.app', [
            'role' => $this->role,
            'title' => 'Detail Tiket '.$ticket->code,
            'subtitle' => $computer['code'].' · '.$computer['lab'],
            'page' => 'tickets.show',
        ]);
    }

    private function findTicket(string $code): Ticket
    {
        return Ticket::query()
            ->with(['computer.lab', 'reporter.roles', 'lockedBy', 'repairLog.technician'])
            ->where('code', $code)
            ->firstOrFail();
    }

    private function sync(Ticket $ticket): void
    {
        $this->code = $ticket->code;
        $this->status = $ticket->status;
        $this->lockedBy = $ticket->lockedBy?->name;
        $this->lockedAt = $ticket->locked_at?->toIso8601String();
        $this->actionTaken = $ticket->repairLog?->action_taken ?? '';
        $this->spareParts = $ticket->repairLog?->spare_parts ?? '';
        $this->resolution = $ticket->repairLog?->resolution ?? RepairLog::RESOLUTION_FIXED;
        $this->resolutionReason = $ticket->repairLog?->resolution_note ?? '';
        $this->waitingReason = $ticket->waiting_reason ?? '';
        $this->spareEstimate = $ticket->waiting_estimated_parts ?? '';
        $this->priority = $ticket->priority;
    }

    /**
     * Jalankan aksi tiket dan ubah error service menjadi error komponen.
     *
     * @param  callable(): Ticket  $action
     */
    private function run(callable $action, string $success): void
    {
        try {
            $this->sync($action());
        } catch (ValidationException $exception) {
            foreach ($exception->errors() as $key => $messages) {
                $this->addError($this->errorKey($key), $messages[0]);
            }

            return;
        } catch (AuthorizationException $exception) {
            $this->addError('ticket', $exception->getMessage());

            return;
        }

        $this->dispatch('notify', message: $success, type: 'success');
    }

    private function errorKey(string $key): string
    {
        return match ($key) {
            'action_taken' => 'actionTaken',
            'spare_parts' => 'spareParts',
            'reason' => 'resolutionReason',
            'estimated_parts' => 'spareEstimate',
            'comment' => 'newComment',
            default => $key,
        };
    }

    private function historyAction(?string $toStatus): string
    {
        return match ($toStatus) {
            Ticket::STATUS_OPEN => 'Tiket dibuka',
            Ticket::STATUS_IN_PROGRESS => 'Tiket dikerjakan',
            Ticket::STATUS_WAITING_SPAREPART => 'Menunggu suku cadang',
            Ticket::STATUS_RESOLVED => 'Tiket diselesaikan',
            Ticket::STATUS_CLOSED => 'Tiket ditutup',
            Ticket::STATUS_CANCELLED => 'Tiket dibatalkan',
            default => 'Pembaruan tiket',
        };
    }
}
