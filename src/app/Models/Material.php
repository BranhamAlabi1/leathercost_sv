<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Material extends Model
{
    protected $fillable = [
        'category_id',
        'name',
        'sku',
        'description',
        'unit_dimension',
        'purchase_unit_id',
        'usage_unit_id',
        'usage_per_purchase_unit',
        'current_unit_cost',
        'waste_method',
        'default_waste_percentage',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'usage_per_purchase_unit' => 'decimal:10',
            'current_unit_cost' => 'decimal:4',
            'default_waste_percentage' => 'decimal:4',
            'is_active' => 'boolean',
        ];
    }

    public function category(): BelongsTo
    {
        return $this->belongsTo(MaterialCategory::class, 'category_id');
    }

    public function purchaseUnit(): BelongsTo
    {
        return $this->belongsTo(UnitOfMeasure::class, 'purchase_unit_id');
    }

    public function usageUnit(): BelongsTo
    {
        return $this->belongsTo(UnitOfMeasure::class, 'usage_unit_id');
    }

    public function priceHistory(): HasMany
    {
        return $this->hasMany(MaterialPriceHistory::class)
            ->orderByDesc('effective_at')
            ->orderByDesc('id');
    }

    public function latestPrice(): HasOne
    {
        return $this->hasOne(MaterialPriceHistory::class)
            ->orderByDesc('effective_at')
            ->orderByDesc('id');
    }

    public function recipeComponents(): HasMany
    {
        return $this->hasMany(RecipeComponent::class);
    }

    public function costCalculationLines(): HasMany
    {
        return $this->hasMany(CostCalculationLine::class, 'source_material_id');
    }
}
