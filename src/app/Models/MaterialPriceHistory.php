<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MaterialPriceHistory extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'material_price_history';

    protected $fillable = [
        'material_id',
        'unit_dimension',
        'purchase_unit_id',
        'purchase_price',
        'effective_at',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'purchase_price' => 'decimal:4',
            'effective_at' => 'datetime',
        ];
    }

    public function material(): BelongsTo
    {
        return $this->belongsTo(Material::class);
    }

    public function purchaseUnit(): BelongsTo
    {
        return $this->belongsTo(UnitOfMeasure::class, 'purchase_unit_id');
    }
}
