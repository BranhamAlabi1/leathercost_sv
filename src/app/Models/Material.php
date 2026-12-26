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
        'default_waste_quantity',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'usage_per_purchase_unit' => 'decimal:10',
            'current_unit_cost' => 'decimal:4',
            'default_waste_percentage' => 'decimal:4',
            'default_waste_quantity' => 'decimal:6',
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

    public function syncCurrentCostFromLatestPrice(): void
    {
        $latest = $this->priceHistory()->with('purchaseUnit')->first();

        if (! $latest || ! $latest->purchaseUnit) {
            $this->current_unit_cost = 0;
            $this->saveQuietly();

            return;
        }

        $usageUnit = $this->usageUnit()->first();

        if (! $usageUnit) {
            return;
        }

        $ratio = bcdiv((string) $usageUnit->conversion_factor, (string) $latest->purchaseUnit->conversion_factor, 12);
        $cost = bcmul((string) $latest->purchase_price, $ratio, 10);

        $this->current_unit_cost = round((float) $cost, 4);
        $this->saveQuietly();
    }
}
