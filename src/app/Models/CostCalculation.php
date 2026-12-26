<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class CostCalculation extends Model
{
    public $timestamps = false;

    protected $fillable = [
        'product_id',
        'product_variant_id',
        'recipe_version_id',
        'retail_pricing_rule_id',
        'wholesale_pricing_rule_id',
        'quantity',
        'material_cost',
        'labor_cost',
        'overhead_cost',
        'total_cost',
        'unit_cost',
        'suggested_retail_price',
        'suggested_wholesale_price',
        'currency',
        'snapshot',
        'calculated_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:4',
            'material_cost' => 'decimal:4',
            'labor_cost' => 'decimal:4',
            'overhead_cost' => 'decimal:4',
            'total_cost' => 'decimal:4',
            'unit_cost' => 'decimal:4',
            'suggested_retail_price' => 'decimal:4',
            'suggested_wholesale_price' => 'decimal:4',
            'snapshot' => 'array',
            'calculated_at' => 'datetime',
        ];
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function variant(): BelongsTo
    {
        return $this->belongsTo(ProductVariant::class, 'product_variant_id');
    }

    public function recipeVersion(): BelongsTo
    {
        return $this->belongsTo(RecipeVersion::class);
    }

    public function retailPricingRule(): BelongsTo
    {
        return $this->belongsTo(PricingRule::class, 'retail_pricing_rule_id');
    }

    public function wholesalePricingRule(): BelongsTo
    {
        return $this->belongsTo(PricingRule::class, 'wholesale_pricing_rule_id');
    }

    public function lines(): HasMany
    {
        return $this->hasMany(CostCalculationLine::class);
    }
}
