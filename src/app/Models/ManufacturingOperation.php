<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ManufacturingOperation extends Model
{
    protected $fillable = [
        'name',
        'description',
        'default_duration_minutes',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'default_duration_minutes' => 'decimal:3',
            'is_active' => 'boolean',
        ];
    }

    public function recipeOperations(): HasMany
    {
        return $this->hasMany(RecipeOperation::class, 'operation_id');
    }

    public function costCalculationLines(): HasMany
    {
        return $this->hasMany(CostCalculationLine::class, 'source_operation_id');
    }
}
