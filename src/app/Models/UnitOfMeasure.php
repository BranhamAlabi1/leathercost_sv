<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class UnitOfMeasure extends Model
{
    protected $table = 'units_of_measure';

    protected $fillable = [
        'name',
        'symbol',
        'dimension',
        'conversion_factor',
        'is_base_unit',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'conversion_factor' => 'decimal:10',
            'is_base_unit' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function materialsPurchased(): HasMany
    {
        return $this->hasMany(Material::class, 'purchase_unit_id');
    }

    public function materialsUsed(): HasMany
    {
        return $this->hasMany(Material::class, 'usage_unit_id');
    }

    public function priceHistory(): HasMany
    {
        return $this->hasMany(MaterialPriceHistory::class, 'purchase_unit_id');
    }

    public function recipeComponents(): HasMany
    {
        return $this->hasMany(RecipeComponent::class, 'unit_id');
    }

    public function costCalculationLines(): HasMany
    {
        return $this->hasMany(CostCalculationLine::class, 'unit_id');
    }
}
