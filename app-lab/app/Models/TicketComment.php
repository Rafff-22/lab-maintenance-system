<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['ticket_id', 'user_id', 'body'])]
class TicketComment extends Model
{
    /**
     * Komentar tiket bersifat append-only (FR-14).
     */
    protected static function booted(): void
    {
        static::updating(function (): void {
            throw new \RuntimeException('Komentar tiket tidak dapat diubah.');
        });

        static::deleting(function (): void {
            throw new \RuntimeException('Komentar tiket tidak dapat dihapus.');
        });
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
