<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PricingRule extends Model
{
    protected $fillable = [
        'name',
        'pricing_method',
        'percentage',
        'fixed_amount',
        'sales_channel',
        'is_default',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'percentage' => 'decimal:4',
            'fixed_amount' => 'decimal:4',
            'is_default' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function retailCalculations(): HasMany
    {
        return $this->hasMany(CostCalculation::class, 'retail_pricing_rule_id');
    }

    public function wholesaleCalculations(): HasMany
    {
        return $this->hasMany(CostCalculation::class, 'wholesale_pricing_rule_id');
    }
}
