<?php

namespace App\Livewire\Tickets;

use App\Livewire\Concerns\InteractsWithDemoRole;
use App\Support\MockData;
use Livewire\Component;

class Show extends Component
{
    use InteractsWithDemoRole;

    public string $code = '';

    public string $status = 'open';

    public ?string $lockedBy = null;

    public ?string $lockedAt = null;

    public string $newComment = '';

    public string $actionTaken = '';

    public string $spareParts = '';

    public string $resolution = 'diperbaiki';

    public string $waitingReason = '';

    public string $spareEstimate = '';

    public array $comments = [];

    public function mount(string $code): void
    {
        $ticket = MockData::findTicket($code);

        if (! $ticket) {
            abort(404);
        }

        $this->role = $this->resolveDemoRole();
        $this->code = $ticket['code'];
        $valid = array_keys(MockData::statusMeta());
        $this->status = in_array(request('state'), $valid, true) ? request('state') : $ticket['status'];
        $this->lockedBy = $ticket['locked_by'] ?? null;
        $this->lockedAt = $ticket['locked_at'] ?? null;
        $this->comments = $ticket['comments_data'] ?? $this->defaultComments($ticket);
        $this->actionTaken = $ticket['action_taken'] ?? '';
        $this->spareParts = $ticket['spare_parts'] ?? '';
        $this->waitingReason = $ticket['waiting_reason'] ?? '';
        $this->spareEstimate = $ticket['spare_estimate'] ?? '';
        $this->resolution = $ticket['resolution'] ?? 'diperbaiki';
    }

    public function addComment(): void
    {
        $this->validate(['newComment' => 'required|min:3|max:800']);

        $this->comments[] = [
            'author' => MockData::currentUser($this->role)['name'],
            'role' => MockData::currentUser($this->role)['role_label'],
            'at' => MockData::TODAY,
            'body' => $this->newComment,
        ];

        $this->reset('newComment');
        $this->dispatch('notify', message: 'Komentar berhasil ditambahkan.', type: 'success');
    }

    public function accept(): void
    {
        $this->status = 'in_progress';
        $this->lockedBy = MockData::currentUser($this->role)['name'];
        $this->lockedAt = MockData::TODAY;
        $this->dispatch('notify', message: $this->code.' diterima dan dikunci.', type: 'success');
    }

    public function releaseLock(): void
    {
        $this->lockedBy = null;
        $this->lockedAt = null;
        $this->dispatch('notify', message: 'Kunci tiket dilepas.', type: 'info');
    }

    /** Mengunci kembali tiket yang lock-nya sudah dilepas. */
    public function resume(): void
    {
        if ($this->status === 'open') {
            $this->status = 'in_progress';
        }

        $this->lockedBy = MockData::currentUser($this->role)['name'];
        $this->lockedAt = MockData::TODAY;
        $this->dispatch('notify', message: 'Tiket dikunci untuk Anda. Lanjutkan penanganan.', type: 'success');
    }

    /** Melanjutkan perbaikan setelah menunggu suku cadang. */
    public function continueRepair(): void
    {
        $this->status = 'in_progress';
        $this->dispatch('notify', message: 'Status dikembalikan ke Dikerjakan.', type: 'info');
    }

    public function resolve(): void
    {
        $this->validate([
            'actionTaken' => 'required|min:5',
        ], [
            'actionTaken.required' => 'Catatan tindakan wajib diisi sebelum menyimpan resolusi.',
        ]);

        $this->status = 'resolved';
        $this->lockedBy = null;
        $this->lockedAt = null;
        $this->dispatch('notify', message: 'Tiket ditandai selesai dan menunggu konfirmasi pelapor.', type: 'success');
    }

    public function waitingSparepart(): void
    {
        $this->validate([
            'waitingReason' => 'required|min:5',
            'spareEstimate' => 'required|min:3',
        ], [
            'waitingReason.required' => 'Alasan menunggu suku cadang wajib diisi.',
            'spareEstimate.required' => 'Perkiraan kebutuhan suku cadang wajib diisi.',
        ]);

        $this->status = 'waiting_sparepart';
        $this->dispatch('notify', message: 'Status diubah menjadi menunggu suku cadang.', type: 'info');
    }

    public function confirm(): void
    {
        $this->status = 'closed';
        $this->dispatch('notify', message: 'Tiket dikonfirmasi dan ditutup. Terima kasih.', type: 'success');
    }

    public function cancel(): void
    {
        $this->status = 'cancelled';
        $this->dispatch('notify', message: 'Tiket dibatalkan.', type: 'info');
    }

    public function reopen(): void
    {
        $this->status = 'open';
        $this->dispatch('notify', message: 'Tiket dibuka kembali.', type: 'info');
    }

    public function render()
    {
        $ticket = MockData::findTicket($this->code);
        $computer = null;

        foreach (MockData::computers() as $item) {
            if ($item['code'] === $ticket['computer']) {
                $computer = $item;
                break;
            }
        }

        $isReporter = MockData::currentUser($this->role)['name'] === $ticket['reporter'];
        $isTechnician = $this->role === 'teknisi';
        $isSupervisor = in_array($this->role, ['kepala_lab', 'super_admin'], true);

        $history = $ticket['history_data'] ?? $this->buildHistory($ticket);

        return view('livewire.tickets.show', [
            'ticket' => $ticket,
            'computer' => $computer,
            'history' => $history,
            'isReporter' => $isReporter,
            'isTechnician' => $isTechnician,
            'isSupervisor' => $isSupervisor,
            'role' => $this->role,
        ])->layout('components.layouts.app', [
            'role' => $this->role,
            'title' => 'Detail Tiket '.$ticket['code'],
            'subtitle' => $ticket['computer'].' · '.$ticket['lab'],
            'page' => 'tickets.show',
        ]);
    }

    private function defaultComments(array $ticket): array
    {
        $comments = [[
            'author' => $ticket['reporter'],
            'role' => 'Asisten Lab',
            'at' => $ticket['created_at'],
            'body' => $ticket['description'],
        ]];

        if ($ticket['status'] !== 'open') {
            $comments[] = [
                'author' => $ticket['technician'] ?: 'Budi Santoso',
                'role' => 'Teknisi',
                'at' => $ticket['updated_at'],
                'body' => 'Tiket sudah ditangani. Perkembangan perbaikan akan diperbarui pada halaman ini.',
            ];
        }

        return $comments;
    }

    private function buildHistory(array $ticket): array
    {
        $history = [[
            'at' => $ticket['created_at'],
            'actor' => $ticket['reporter'],
            'action' => 'Tiket dibuat',
            'from' => null,
            'to' => 'open',
            'note' => 'Laporan diterima sistem.',
        ]];

        if ($ticket['technician']) {
            $history[] = [
                'at' => $ticket['locked_at'] ?? $ticket['updated_at'],
                'actor' => $ticket['technician'],
                'action' => 'Tiket diterima dan dikunci',
                'from' => 'open',
                'to' => 'in_progress',
                'note' => 'Lock dipegang oleh '.$ticket['technician'].'.',
            ];
        }

        if (in_array($ticket['status'], ['resolved', 'closed', 'waiting_sparepart'], true)) {
            $history[] = [
                'at' => $ticket['updated_at'],
                'actor' => $ticket['technician'] ?: 'Sistem',
                'action' => 'Status diperbarui',
                'from' => 'in_progress',
                'to' => $ticket['status'],
                'note' => $ticket['sla']['label'] ?? '',
            ];
        }

        return $history;
    }
}
