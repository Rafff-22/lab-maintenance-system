<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

#[Fillable([
    'code',
    'computer_id',
    'reporter_id',
    'description',
    'priority',
    'status',
    'waiting_reason',
    'waiting_estimated_parts',
    'locked_by',
    'locked_at',
    'reported_at',
    'reopened_at',
    'sla_paused_at',
    'sla_paused_seconds',
])]
class Ticket extends Model
{
    public const STATUS_OPEN = 'open';

    public const STATUS_IN_PROGRESS = 'in_progress';

    public const STATUS_WAITING_SPAREPART = 'waiting_sparepart';

    public const STATUS_RESOLVED = 'resolved';

    public const STATUS_CLOSED = 'closed';

    public const STATUS_CANCELLED = 'cancelled';

    public const PRIORITY_KRITIS = 'kritis';

    public const PRIORITY_TINGGI = 'tinggi';

    public const PRIORITY_SEDANG = 'sedang';

    public const PRIORITY_RENDAH = 'rendah';

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'locked_at' => 'datetime',
            'reported_at' => 'datetime',
            'reopened_at' => 'datetime',
            'sla_paused_at' => 'datetime',
            'sla_paused_seconds' => 'integer',
        ];
    }

    /**
     * @return BelongsTo<Computer, $this>
     */
    public function computer(): BelongsTo
    {
        return $this->belongsTo(Computer::class);
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function reporter(): BelongsTo
    {
        return $this->belongsTo(User::class, 'reporter_id');
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function lockedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'locked_by');
    }

    /**
     * @return HasMany<TicketComment, $this>
     */
    public function comments(): HasMany
    {
        return $this->hasMany(TicketComment::class);
    }

    /**
     * @return HasMany<TicketHistory, $this>
     */
    public function histories(): HasMany
    {
        return $this->hasMany(TicketHistory::class);
    }

    /**
     * @return HasOne<RepairLog, $this>
     */
    public function repairLog(): HasOne
    {
        return $this->hasOne(RepairLog::class);
    }
}
