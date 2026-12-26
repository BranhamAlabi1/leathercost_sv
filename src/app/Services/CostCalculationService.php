<?php

namespace App\Services;

use App\Models\CostCalculation;
use App\Models\OverheadExpense;
use App\Models\PricingRule;
use App\Models\RecipeVersion;
use Illuminate\Support\Facades\DB;

class CostCalculationService
{
    public function calculate(
        RecipeVersion $version,
        float $quantity,
        ?PricingRule $retailRule = null,
        ?PricingRule $wholesaleRule = null,
        ?string $notes = null,
    ): CostCalculation {
        $version->load([
            'recipe.product',
            'recipe.variant',
            'components.material.usageUnit',
            'components.unit',
            'operations.operation',
            'operations.laborRate',
        ]);

        $yield = (float) $version->yield_quantity;
        $scale = $quantity / $yield;
        $lines = [];
        $materialCost = 0.0;
        $laborCost = 0.0;
        $overheadCost = 0.0;
        $totalLaborMinutes = 0.0;

        foreach ($version->components as $component) {
            $material = $component->material;
            $usageUnit = $material?->usageUnit;
            $componentUnit = $component->unit;

            if (! $material || ! $usageUnit || ! $componentUnit) {
                continue;
            }

            $baseUsage = (float) $component->quantity
                * ((float) $componentUnit->conversion_factor / (float) $usageUnit->conversion_factor);

            $wastePercentage = (float) $component->waste_percentage;

            if ($wastePercentage <= 0 && in_array($material->waste_method, ['percentage', 'both'], true)) {
                $wastePercentage = (float) $material->default_waste_percentage;
            }

            $fixedWaste = in_array($material->waste_method, ['fixed', 'both'], true)
                ? (float) $material->default_waste_quantity
                : 0.0;

            $wasteQuantity = $baseUsage * ($wastePercentage / 100) + $fixedWaste;
            $totalUsage = ($baseUsage + $wasteQuantity) * $scale;
            $unitCost = (float) $material->current_unit_cost;
            $lineTotal = round($totalUsage * $unitCost, 4);

            $materialCost += $lineTotal;

            $lines[] = [
                'line_type' => 'material',
                'description' => 'Material: '.$material->name,
                'source_material_id' => $material->id,
                'source_operation_id' => null,
                'quantity' => round($totalUsage, 6),
                'unit_id' => $usageUnit->id,
                'unit_label' => $usageUnit->symbol,
                'unit_cost' => round($unitCost, 4),
                'total_cost' => $lineTotal,
                'details' => [
                    'component_quantity' => (float) $component->quantity,
                    'component_unit' => $componentUnit->symbol,
                    'waste_percentage' => $wastePercentage,
                    'fixed_waste_quantity' => $fixedWaste,
                    'scale' => $scale,
                    'unit_dimension' => $material->unit_dimension,
                ],
            ];
        }

        foreach ($version->operations as $recipeOperation) {
            $operation = $recipeOperation->operation;
            $rate = $recipeOperation->laborRate;
            $duration = (float) $recipeOperation->duration_minutes;
            $operationQuantity = (float) $recipeOperation->quantity;
            $directCost = (float) $recipeOperation->direct_cost;
            $baseCost = 0.0;
            $unitLabel = 'operación';
            $rateType = null;
            $rateAmount = null;

            if ($directCost > 0) {
                $baseCost = $directCost;
                $unitLabel = 'operación';
            } elseif ($rate) {
                $rateType = $rate->rate_type;
                $rateAmount = (float) $rate->rate_amount;

                $baseCost = match ($rateType) {
                    'hour' => $rateAmount * ($duration / 60),
                    'minute' => $rateAmount * $duration,
                    'piece' => $rateAmount,
                    'operation' => $rateAmount,
                    default => 0.0,
                };

                $unitLabel = match ($rateType) {
                    'hour' => 'hora',
                    'minute' => 'minuto',
                    'piece' => 'pieza',
                    default => 'operación',
                };
            }

            $lineQuantity = $operationQuantity * $scale;
            $lineTotal = round($baseCost * $lineQuantity, 4);
            $laborCost += $lineTotal;
            $totalLaborMinutes += $duration * $lineQuantity;

            $lines[] = [
                'line_type' => 'labor',
                'description' => 'Operación: '.($operation?->name ?? 'Operación eliminada'),
                'source_material_id' => null,
                'source_operation_id' => $operation?->id,
                'quantity' => round($lineQuantity, 6),
                'unit_id' => null,
                'unit_label' => $unitLabel,
                'unit_cost' => round($baseCost, 4),
                'total_cost' => $lineTotal,
                'details' => [
                    'direct_cost' => $directCost,
                    'rate_type' => $rateType,
                    'rate_amount' => $rateAmount,
                    'duration_minutes' => $duration,
                    'operation_quantity' => $operationQuantity,
                    'scale' => $scale,
                ],
            ];
        }

        $materialCost = round($materialCost, 4);
        $laborCost = round($laborCost, 4);
        $batches = $scale;
        $today = now()->toDateString();

        $expenses = OverheadExpense::query()
            ->where('is_active', true)
            ->whereDate('effective_from', '<=', $today)
            ->where(fn ($query) => $query->whereNull('effective_to')->orWhereDate('effective_to', '>=', $today))
            ->with('activeRule')
            ->orderBy('name')
            ->get();

        foreach ($expenses as $expense) {
            $rule = $expense->activeRule;

            if (! $rule) {
                continue;
            }

            $monthlyAmount = match ($expense->frequency) {
                'daily' => (float) $expense->amount * 30,
                'weekly' => (float) $expense->amount * (52 / 12),
                'yearly' => (float) $expense->amount / 12,
                default => (float) $expense->amount,
            };

            $value = (float) $rule->allocation_value;

            $cost = match ($rule->allocation_method) {
                'per_unit' => $value > 0 ? ($monthlyAmount / $value) * $quantity : 0.0,
                'labor_time' => $value > 0 ? ($monthlyAmount / $value) * $totalLaborMinutes : 0.0,
                'material_cost_percentage' => $materialCost * ($value / 100),
                'production_cost_percentage' => ($materialCost + $laborCost) * ($value / 100),
                'per_batch' => $value > 0 ? ($monthlyAmount / $value) * $batches : 0.0,
                'fixed_amount' => $value * $batches,
                default => 0.0,
            };

            $cost = round($cost, 4);
            $overheadCost += $cost;

            $lines[] = [
                'line_type' => 'overhead',
                'description' => 'Gasto indirecto: '.$expense->name.' ('.$rule->allocation_method.')',
                'source_material_id' => null,
                'source_operation_id' => null,
                'quantity' => 1,
                'unit_id' => null,
                'unit_label' => 'cálculo',
                'unit_cost' => $cost,
                'total_cost' => $cost,
                'details' => [
                    'expense_id' => $expense->id,
                    'frequency' => $expense->frequency,
                    'amount' => (float) $expense->amount,
                    'monthly_amount' => round($monthlyAmount, 4),
                    'allocation_method' => $rule->allocation_method,
                    'allocation_value' => $value,
                    'labor_minutes' => round($totalLaborMinutes, 4),
                    'batches' => $batches,
                ],
            ];
        }

        $overheadCost = round($overheadCost, 4);
        $totalCost = round($materialCost + $laborCost + $overheadCost, 4);
        $unitCost = $quantity > 0 ? round($totalCost / $quantity, 4) : 0.0;
        $retailPrice = $this->suggestedPrice($unitCost, $retailRule);
        $wholesalePrice = $this->suggestedPrice($unitCost, $wholesaleRule);

        $calculation = DB::transaction(function () use (
            $version,
            $quantity,
            $yield,
            $scale,
            $materialCost,
            $laborCost,
            $overheadCost,
            $totalCost,
            $unitCost,
            $retailRule,
            $wholesaleRule,
            $retailPrice,
            $wholesalePrice,
            $notes,
            $lines,
        ): CostCalculation {
            $recipe = $version->recipe;

            $calculation = CostCalculation::create([
                'product_id' => $recipe?->product_id,
                'product_variant_id' => $recipe?->product_variant_id,
                'recipe_version_id' => $version->id,
                'retail_pricing_rule_id' => $retailRule?->id,
                'wholesale_pricing_rule_id' => $wholesaleRule?->id,
                'quantity' => $quantity,
                'material_cost' => $materialCost,
                'labor_cost' => $laborCost,
                'overhead_cost' => $overheadCost,
                'total_cost' => $totalCost,
                'unit_cost' => $unitCost,
                'suggested_retail_price' => $retailPrice,
                'suggested_wholesale_price' => $wholesalePrice,
                'currency' => 'USD',
                'snapshot' => [
                    'recipe' => [
                        'id' => $recipe?->id,
                        'name' => $recipe?->name,
                        'version_id' => $version->id,
                        'version_number' => $version->version_number,
                        'yield_quantity' => $yield,
                    ],
                    'quantity' => $quantity,
                    'scale' => $scale,
                    'material_cost' => $materialCost,
                    'labor_cost' => $laborCost,
                    'overhead_cost' => $overheadCost,
                    'total_cost' => $totalCost,
                    'unit_cost' => $unitCost,
                    'retail_pricing_rule' => $retailRule ? [
                        'id' => $retailRule->id,
                        'name' => $retailRule->name,
                        'method' => $retailRule->pricing_method,
                    ] : null,
                    'wholesale_pricing_rule' => $wholesaleRule ? [
                        'id' => $wholesaleRule->id,
                        'name' => $wholesaleRule->name,
                        'method' => $wholesaleRule->pricing_method,
                    ] : null,
                    'calculated_at' => now()->toIso8601String(),
                ],
                'calculated_at' => now(),
                'notes' => $notes,
            ]);

            $calculation->lines()->createMany($lines);

            return $calculation;
        });

        return $calculation;
    }

    public function suggestedPrice(float $unitCost, ?PricingRule $rule): ?float
    {
        if (! $rule) {
            return null;
        }

        return match ($rule->pricing_method) {
            'markup' => round($unitCost * (1 + ((float) $rule->percentage / 100)), 4),
            'margin' => (float) $rule->percentage < 100
                ? round($unitCost / (1 - ((float) $rule->percentage / 100)), 4)
                : null,
            'fixed_price' => round((float) $rule->fixed_amount, 4),
            default => null,
        };
    }
}
