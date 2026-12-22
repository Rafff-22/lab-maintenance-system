<?php

namespace App\Services;

use App\Models\Computer;
use App\Models\RepairLog;
use App\Models\Role;
use App\Models\Ticket;
use App\Models\TicketComment;
use App\Models\TicketHistory;
use App\Models\User;
use Illuminate\Auth\Access\AuthorizationException;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class TicketService
{
    private const ACTIVE_STATUSES = [
        Ticket::STATUS_OPEN,
        Ticket::STATUS_IN_PROGRESS,
        Ticket::STATUS_WAITING_SPAREPART,
    ];

    private const PRIORITIES = [
        Ticket::PRIORITY_KRITIS,
        Ticket::PRIORITY_TINGGI,
        Ticket::PRIORITY_SEDANG,
        Ticket::PRIORITY_RENDAH,
    ];

    public function __construct(
        private readonly LockService $locks,
        private readonly SlaService $sla,
    ) {}

    /**
     * Buat laporan kerusakan baru (FR-04, FR-05, FR-06).
     */
    public function report(
        User $reporter,
        Computer $computer,
        string $description,
        string $priority = Ticket::PRIORITY_SEDANG,
    ): Ticket {
        if (! $reporter->hasRole([Role::ASISTEN, Role::KEPALA_LAB, Role::SUPER_ADMIN])) {
            throw new AuthorizationException('Anda tidak memiliki akses untuk membuat laporan.');
        }

        if (trim($description) === '') {
            throw ValidationException::withMessages([
                'description' => 'Form tidak boleh ada yang kosong!',
            ]);
        }

        $this->assertPriority($priority);

        if ($computer->condition === Computer::CONDITION_RUSAK_PERMANEN) {
            throw ValidationException::withMessages([
                'computer' => 'Aset ini berstatus rusak permanen dan tidak dapat dilaporkan.',
            ]);
        }

        if ($computer->is_active === false) {
            throw ValidationException::withMessages([
                'computer' => 'Aset ini sedang dinonaktifkan dan tidak dapat dilaporkan.',
            ]);
        }

        $blocking = Ticket::query()
            ->where('computer_id', $computer->id)
            ->whereNotIn('status', [Ticket::STATUS_CLOSED, Ticket::STATUS_CANCELLED])
            ->latest('id')
            ->first();

        if ($blocking) {
            if (in_array($blocking->status, self::ACTIVE_STATUSES, true)) {
                throw ValidationException::withMessages([
                    'computer' => 'Aset ini sudah dalam antrean Teknisi',
                ]);
            }

            throw ValidationException::withMessages([
                'computer' => 'Tiket sebelumnya masih menunggu konfirmasi pelapor.',
            ]);
        }

        return DB::transaction(function () use ($reporter, $computer, $description, $priority): Ticket {
            $ticket = Ticket::create([
                'code' => $this->nextCode(),
                'computer_id' => $computer->id,
                'reporter_id' => $reporter->id,
                'description' => $description,
                'priority' => $priority,
                'status' => Ticket::STATUS_OPEN,
                'reported_at' => now(),
            ]);

            $computer->forceFill(['status' => Computer::STATUS_RUSAK])->save();

            TicketHistory::record($ticket, $reporter, null, Ticket::STATUS_OPEN, 'Tiket dibuat.');

            return $ticket;
        });
    }

    /**
     * Terima tiket dan kunci untuk teknisi (FR-07, FR-13).
     */
    public function accept(User $technician, Ticket $ticket, ?string $priority = null): Ticket
    {
        if (! $technician->hasRole(Role::TEKNISI)) {
            throw new AuthorizationException('Hanya teknisi yang dapat menerima tiket.');
        }

        if ($ticket->status !== Ticket::STATUS_OPEN) {
            throw ValidationException::withMessages([
                'ticket' => 'Tiket tidak berada pada antrean Open.',
            ]);
        }

        if ($ticket->locked_by !== null) {
            throw ValidationException::withMessages([
                'lock' => 'Tiket sedang dikunci oleh teknisi lain.',
            ]);
        }

        if ($priority !== null) {
            $this->assertPriority($priority);
        }

        return DB::transaction(function () use ($technician, $ticket, $priority): Ticket {
            $fromStatus = $ticket->status;

            $ticket->forceFill([
                'status' => Ticket::STATUS_IN_PROGRESS,
                'priority' => $priority ?? $ticket->priority,
            ])->save();

            TicketHistory::record(
                $ticket,
                $technician,
                $fromStatus,
                Ticket::STATUS_IN_PROGRESS,
                'Tiket diterima oleh '.$technician->name.'.',
            );

            $this->locks->acquire($ticket->refresh(), $technician);

            return $ticket->refresh();
        });
    }

    /**
     * Batalkan tiket milik sendiri selama masih Open (FR-11).
     */
    public function cancel(User $assistant, Ticket $ticket): Ticket
    {
        if (! $assistant->hasRole(Role::ASISTEN)) {
            throw new AuthorizationException('Hanya Asisten Lab yang dapat membatalkan tiket.');
        }

        if ((int) $ticket->reporter_id !== $assistant->id) {
            throw new AuthorizationException('Anda hanya dapat membatalkan tiket milik sendiri.');
        }

        if ($ticket->status !== Ticket::STATUS_OPEN) {
            throw ValidationException::withMessages([
                'ticket' => 'Tiket hanya dapat dibatalkan saat berstatus Open.',
            ]);
        }

        return DB::transaction(function () use ($assistant, $ticket): Ticket {
            $ticket->forceFill(['status' => Ticket::STATUS_CANCELLED])->save();

            if ($ticket->computer !== null && $ticket->computer->condition !== Computer::CONDITION_RUSAK_PERMANEN) {
                $ticket->computer->forceFill(['status' => Computer::STATUS_NORMAL])->save();
            }

            TicketHistory::record(
                $ticket,
                $assistant,
                Ticket::STATUS_OPEN,
                Ticket::STATUS_CANCELLED,
                'Tiket dibatalkan oleh pelapor.',
            );

            return $ticket->refresh();
        });
    }

    /**
     * Konfirmasi pelapor untuk menutup tiket Resolved (FR-10).
     */
    public function confirm(User $reporter, Ticket $ticket): Ticket
    {
        if ((int) $ticket->reporter_id !== $reporter->id) {
            throw new AuthorizationException('Hanya pelapor yang dapat mengonfirmasi tiket ini.');
        }

        if ($ticket->status !== Ticket::STATUS_RESOLVED) {
            throw ValidationException::withMessages([
                'ticket' => 'Tiket hanya dapat dikonfirmasi saat berstatus Resolved.',
            ]);
        }

        $ticket->forceFill(['status' => Ticket::STATUS_CLOSED])->save();

        TicketHistory::record(
            $ticket,
            $reporter,
            Ticket::STATUS_RESOLVED,
            Ticket::STATUS_CLOSED,
            'Tiket dikonfirmasi selesai oleh pelapor.',
        );

        return $ticket->refresh();
    }

    /**
     * Tambahkan komentar pada tiket. Komentar bersifat append-only (FR-14).
     */
    public function addComment(User $actor, Ticket $ticket, string $body): TicketComment
    {
        $allowed = $actor->hasRole([Role::TEKNISI, Role::KEPALA_LAB, Role::SUPER_ADMIN])
            || (int) $ticket->reporter_id === $actor->id;

        if (! $allowed) {
            throw new AuthorizationException('Anda tidak berhak mengomentari tiket ini.');
        }

        $body = trim($body);

        if ($body === '') {
            throw ValidationException::withMessages([
                'comment' => 'Komentar wajib diisi.',
            ]);
        }

        return TicketComment::create([
            'ticket_id' => $ticket->id,
            'user_id' => $actor->id,
            'body' => $body,
        ]);
    }

    /**
     * Buka kembali tiket Resolved/Closed dalam 7 hari (FR-12).
     */
    public function reopen(User $actor, Ticket $ticket): Ticket
    {
        $allowed = (int) $ticket->reporter_id === $actor->id
            || $actor->hasRole([Role::KEPALA_LAB, Role::SUPER_ADMIN]);

        if (! $allowed) {
            throw new AuthorizationException('Anda tidak berhak membuka kembali tiket ini.');
        }

        if (! in_array($ticket->status, [Ticket::STATUS_RESOLVED, Ticket::STATUS_CLOSED], true)) {
            throw ValidationException::withMessages([
                'ticket' => 'Tiket hanya dapat dibuka kembali saat berstatus Resolved atau Closed.',
            ]);
        }

        $lastStatusChange = $ticket->histories()
            ->whereColumn('from_status', '!=', 'to_status')
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->first();

        $changedAt = $lastStatusChange?->created_at ?? $ticket->updated_at;

        if ($changedAt !== null && now()->greaterThan($changedAt->copy()->addDays(7))) {
            throw ValidationException::withMessages([
                'ticket' => 'Reopen hanya dapat dilakukan dalam 7 hari setelah tiket diselesaikan.',
            ]);
        }

        return DB::transaction(function () use ($actor, $ticket): Ticket {
            $fromStatus = $ticket->status;

            $ticket->forceFill([
                'status' => Ticket::STATUS_OPEN,
                'reopened_at' => now(),
                'locked_by' => null,
                'locked_at' => null,
            ])->save();

            $ticket->computer->forceFill(['status' => Computer::STATUS_RUSAK])->save();

            TicketHistory::record(
                $ticket,
                $actor,
                $fromStatus,
                Ticket::STATUS_OPEN,
                'Tiket dibuka kembali oleh '.$actor->name.'.',
            );

            return $ticket->refresh();
        });
    }

    /**
     * Set status Waiting for Sparepart beserta alasan dan perkiraan (FR-08).
     */
    public function setWaitingForSparepart(
        User $technician,
        Ticket $ticket,
        string $reason,
        string $estimatedParts,
    ): Ticket {
        $this->locks->assertHeldBy($ticket, $technician);

        if ($ticket->status !== Ticket::STATUS_IN_PROGRESS) {
            throw ValidationException::withMessages([
                'ticket' => 'Status menunggu suku cadang hanya dapat diset saat tiket In Progress.',
            ]);
        }

        if (trim($reason) === '') {
            throw ValidationException::withMessages([
                'reason' => 'Alasan menunggu suku cadang wajib diisi.',
            ]);
        }

        if (trim($estimatedParts) === '') {
            throw ValidationException::withMessages([
                'estimated_parts' => 'Perkiraan kebutuhan suku cadang wajib diisi.',
            ]);
        }

        return DB::transaction(function () use ($technician, $ticket, $reason, $estimatedParts): Ticket {
            $fromStatus = $ticket->status;

            $ticket->forceFill([
                'status' => Ticket::STATUS_WAITING_SPAREPART,
                'waiting_reason' => $reason,
                'waiting_estimated_parts' => $estimatedParts,
            ])->save();

            $this->sla->pause($ticket->refresh());

            TicketHistory::record(
                $ticket,
                $technician,
                $fromStatus,
                Ticket::STATUS_WAITING_SPAREPART,
                'Menunggu suku cadang: '.$reason,
            );

            return $ticket->refresh();
        });
    }

    /**
     * Lanjutkan pengerjaan setelah suku cadang tersedia (FR-08).
     */
    public function resumeWork(User $technician, Ticket $ticket): Ticket
    {
        $this->locks->assertHeldBy($ticket, $technician);

        if ($ticket->status !== Ticket::STATUS_WAITING_SPAREPART) {
            throw ValidationException::withMessages([
                'ticket' => 'Tiket tidak sedang menunggu suku cadang.',
            ]);
        }

        return DB::transaction(function () use ($technician, $ticket): Ticket {
            $fromStatus = $ticket->status;

            $ticket->forceFill(['status' => Ticket::STATUS_IN_PROGRESS])->save();

            $this->sla->resume($ticket->refresh());

            TicketHistory::record(
                $ticket,
                $technician,
                $fromStatus,
                Ticket::STATUS_IN_PROGRESS,
                'Pengerjaan dilanjutkan setelah suku cadang tersedia.',
            );

            return $ticket->refresh();
        });
    }

    /**
     * Selesaikan tiket dengan repair log wajib (FR-09).
     *
     * @param  array{action_taken?: string, spare_parts?: string, resolution?: string, reason?: string}  $repair
     */
    public function resolve(User $technician, Ticket $ticket, array $repair): Ticket
    {
        $this->locks->assertHeldBy($ticket, $technician);

        if (! in_array($ticket->status, [Ticket::STATUS_IN_PROGRESS, Ticket::STATUS_WAITING_SPAREPART], true)) {
            throw ValidationException::withMessages([
                'ticket' => 'Tiket tidak dapat diselesaikan pada status saat ini.',
            ]);
        }

        $actionTaken = trim((string) ($repair['action_taken'] ?? ''));

        if ($actionTaken === '') {
            throw ValidationException::withMessages([
                'action_taken' => 'Catatan tindakan wajib diisi.',
            ]);
        }

        if (! array_key_exists('spare_parts', $repair)) {
            throw ValidationException::withMessages([
                'spare_parts' => 'Kolom suku cadang wajib dijawab.',
            ]);
        }

        $spareParts = trim((string) $repair['spare_parts']);

        if ($spareParts === '') {
            $spareParts = 'Tidak ada';
        }

        $resolution = $repair['resolution'] ?? RepairLog::RESOLUTION_FIXED;

        if (! in_array($resolution, [RepairLog::RESOLUTION_FIXED, RepairLog::RESOLUTION_UNREPAIRABLE], true)) {
            throw ValidationException::withMessages([
                'resolution' => 'Resolusi perbaikan tidak dikenal.',
            ]);
        }

        $reason = trim((string) ($repair['reason'] ?? ''));

        if ($resolution === RepairLog::RESOLUTION_UNREPAIRABLE && $reason === '') {
            throw ValidationException::withMessages([
                'reason' => 'Alasan tidak dapat diperbaiki wajib diisi.',
            ]);
        }

        return DB::transaction(function () use (
            $technician,
            $ticket,
            $actionTaken,
            $spareParts,
            $resolution,
            $reason,
        ): Ticket {
            $fromStatus = $ticket->status;

            RepairLog::updateOrCreate(
                ['ticket_id' => $ticket->id],
                [
                    'technician_id' => $technician->id,
                    'action_taken' => $actionTaken,
                    'spare_parts' => $spareParts,
                    'resolution' => $resolution,
                    'resolution_note' => $reason !== '' ? $reason : null,
                    'completed_at' => now(),
                ],
            );

            $ticket->forceFill(['status' => Ticket::STATUS_RESOLVED])->save();

            if ($fromStatus === Ticket::STATUS_WAITING_SPAREPART) {
                $ticket->forceFill([
                    'waiting_reason' => null,
                    'waiting_estimated_parts' => null,
                ])->save();
            }

            $this->sla->resume($ticket->refresh());
            $this->locks->release($ticket->refresh(), $technician);

            if ($ticket->computer->condition !== Computer::CONDITION_RUSAK_PERMANEN) {
                $ticket->computer->forceFill(['status' => Computer::STATUS_NORMAL])->save();
            }

            TicketHistory::record(
                $ticket,
                $technician,
                $fromStatus,
                Ticket::STATUS_RESOLVED,
                'Tiket diselesaikan dengan resolusi '.$resolution.'.',
            );

            return $ticket->refresh();
        });
    }

    /**
     * Ubah prioritas tiket oleh teknisi (FR-13).
     */
    public function changePriority(User $technician, Ticket $ticket, string $priority): Ticket
    {
        $this->locks->assertHeldBy($ticket, $technician);
        $this->assertPriority($priority);

        if ($ticket->priority === $priority) {
            return $ticket;
        }

        $previous = $ticket->priority;

        $ticket->forceFill(['priority' => $priority])->save();

        TicketHistory::record(
            $ticket,
            $technician,
            $ticket->status,
            $ticket->status,
            'Prioritas diubah dari '.$previous.' menjadi '.$priority.'.',
        );

        return $ticket->refresh();
    }

    private function assertPriority(string $priority): void
    {
        if (! in_array($priority, self::PRIORITIES, true)) {
            throw ValidationException::withMessages([
                'priority' => 'Prioritas tiket tidak dikenal.',
            ]);
        }
    }

    private function nextCode(): string
    {
        $prefix = 'TK-'.now()->year.'-';

        $lastCode = Ticket::query()
            ->where('code', 'like', $prefix.'%')
            ->orderByDesc('code')
            ->value('code');

        $sequence = $lastCode !== null
            ? ((int) substr($lastCode, strlen($prefix))) + 1
            : 1;

        return $prefix.str_pad((string) $sequence, 3, '0', STR_PAD_LEFT);
    }
}
