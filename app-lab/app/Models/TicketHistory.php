<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['ticket_id', 'user_id', 'from_status', 'to_status', 'note', 'created_at'])]
class TicketHistory extends Model
{
    public $timestamps = false;

    /**
     * Riwayat tiket bersifat append-only (FR-14).
     */
    protected static function booted(): void
    {
        static::updating(function (): void {
            throw new \RuntimeException('Riwayat tiket tidak dapat diubah.');
        });

        static::deleting(function (): void {
            throw new \RuntimeException('Riwayat tiket tidak dapat dihapus.');
        });
    }

    /**
     * Catat perubahan status atau lock. Riwayat tidak boleh diubah/dihapus.
     */
    public static function record(
        Ticket $ticket,
        ?User $user,
        ?string $fromStatus,
        ?string $toStatus,
        ?string $note = null,
    ): self {
        return self::create([
            'ticket_id' => $ticket->id,
            'user_id' => $user?->id,
            'from_status' => $fromStatus,
            'to_status' => $toStatus,
            'note' => $note,
            'created_at' => now(),
        ]);
    }

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'created_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Ticket, $this>
     */
    public function ticket(): BelongsTo
    {
        return $this->belongsTo(Ticket::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
