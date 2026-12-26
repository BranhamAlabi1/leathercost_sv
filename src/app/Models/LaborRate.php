<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LaborRate extends Model
{
    protected $fillable = [
        'name',
        'rate_type',
        'rate_amount',
        'currency',
        'effective_from',
        'effective_to',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'rate_amount' => 'decimal:4',
            'effective_from' => 'date',
            'effective_to' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function recipeOperations(): HasMany
    {
        return $this->hasMany(RecipeOperation::class);
    }
}
