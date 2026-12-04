<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable(['name', 'capacity'])]
class Lab extends Model
{
    /**
     * @return HasMany<Computer, $this>
     */
    public function computers(): HasMany
    {
        return $this->hasMany(Computer::class);
    }
}
