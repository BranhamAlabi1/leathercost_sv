<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class CostCalculationLine extends Model
{
    public const UPDATED_AT = null;

    protected $fillable = [
        'cost_calculation_id',
        'line_type',
        'description',
        'source_material_id',
        'source_operation_id',
        'quantity',
        'unit_id',
        'unit_label',
        'unit_cost',
        'total_cost',
        'details',
    ];

    protected function casts(): array
    {
        return [
            'quantity' => 'decimal:6',
            'unit_cost' => 'decimal:4',
            'total_cost' => 'decimal:4',
            'details' => 'array',
        ];
    }

    public function calculation(): BelongsTo
    {
        return $this->belongsTo(CostCalculation::class, 'cost_calculation_id');
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class, 'source_material_id');
    }

    public function operation(): BelongsTo
    {
        return $this->belongsTo(ManufacturingOperation::class, 'source_operation_id');
    }

    public function unit(): BelongsTo
    {
        return $this->belongsTo(UnitOfMeasure::class, 'unit_id');
    }
}
