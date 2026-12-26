<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RecipeVersion extends Model
{
    protected $fillable = [
        'recipe_id',
        'version_number',
        'yield_quantity',
        'notes',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'version_number' => 'integer',
            'yield_quantity' => 'decimal:4',
        ];
    }

    public function recipe(): BelongsTo
    {
        return $this->belongsTo(Recipe::class);
    }

    public function components(): HasMany
    {
        return $this->hasMany(RecipeComponent::class);
    }

    public function operations(): HasMany
    {
        return $this->hasMany(RecipeOperation::class);
    }

    public function costCalculations(): HasMany
    {
        return $this->hasMany(CostCalculation::class);
    }
}
