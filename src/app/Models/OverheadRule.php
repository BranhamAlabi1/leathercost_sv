<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class OverheadRule extends Model
{
    protected $fillable = [
        'overhead_expense_id',
        'allocation_method',
        'allocation_value',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'allocation_value' => 'decimal:6',
            'is_active' => 'boolean',
        ];
    }

    public function expense(): BelongsTo
    {
        return $this->belongsTo(OverheadExpense::class, 'overhead_expense_id');
    }
}
