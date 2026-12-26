<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RecipeOperation extends Model
{
    protected $fillable = [
        'recipe_version_id',
        'operation_id',
        'labor_rate_id',
        'duration_minutes',
        'quantity',
        'direct_cost',
        'sort_order',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'duration_minutes' => 'decimal:3',
            'quantity' => 'decimal:4',
            'direct_cost' => 'decimal:4',
            'sort_order' => 'integer',
        ];
    }

    public function recipeVersion(): BelongsTo
    {
        return $this->belongsTo(RecipeVersion::class);
    }

    public function operation(): BelongsTo
    {
        return $this->belongsTo(ManufacturingOperation::class, 'operation_id');
    }

    public function laborRate(): BelongsTo
    {
        return $this->belongsTo(LaborRate::class);
    }
}
