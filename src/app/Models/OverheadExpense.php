<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class OverheadExpense extends Model
{
    protected $fillable = [
        'name',
        'expense_type',
        'amount',
        'currency',
        'frequency',
        'effective_from',
        'effective_to',
        'notes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:4',
            'effective_from' => 'date',
            'effective_to' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function rules(): HasMany
    {
        return $this->hasMany(OverheadRule::class);
    }

    public function activeRule(): HasOne
    {
        return $this->hasOne(OverheadRule::class)->where('is_active', true);
    }
}
