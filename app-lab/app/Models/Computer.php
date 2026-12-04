<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['lab_id', 'code', 'specification', 'condition', 'status'])]
class Computer extends Model
{
    public const CONDITION_NORMAL = 'normal';

    public const CONDITION_RUSAK_PERMANEN = 'rusak_permanen';

    public const STATUS_NORMAL = 'normal';

    public const STATUS_RUSAK = 'rusak';

    /**
     * @return BelongsTo<Lab, $this>
     */
    public function lab(): BelongsTo
    {
        return $this->belongsTo(Lab::class);
    }

    /**
     * @return HasMany<Ticket, $this>
     */
    public function tickets(): HasMany
    {
        return $this->hasMany(Ticket::class);
    }
}
