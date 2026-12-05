<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable(['priority', 'target_working_days', 'warning_percent'])]
class SlaPolicy extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'target_working_days' => 'integer',
            'warning_percent' => 'integer',
        ];
    }
}
