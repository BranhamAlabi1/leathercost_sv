<?php

namespace Tests\Feature;

use App\Models\CostCalculation;
use App\Models\LaborRate;
use App\Models\ManufacturingOperation;
use App\Models\Material;
use App\Models\OverheadExpense;
use App\Models\PricingRule;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\RecipeVersion;
use App\Models\UnitOfMeasure;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CostCalculationTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('leathercost_sv_test', DB::connection()->getDatabaseName());
    }

    public function test_calculation_engine_materials_labor_overhead_and_prices(): void
    {
        [$version, $retail, $wholesale] = $this->scenario();

        $this->get(route('cost-calculations.create'))
            ->assertOk()
            ->assertSee('Nuevo cálculo de costo')
            ->assertSee('Receta escenario');

        $response = $this->post(route('cost-calculations.store'), [
            'recipe_version_id' => $version->id,
            'quantity' => 20,
            'notes' => 'Escenario de prueba',
        ]);

        $calculation = CostCalculation::latest('id')->firstOrFail();
        $response->assertRedirect(route('cost-calculations.show', $calculation));

        $this->assertSame('7.2000', $calculation->material_cost);
        $this->assertSame('32.0000', $calculation->labor_cost);
        $this->assertSame('36.9200', $calculation->overhead_cost);
        $this->assertSame('76.1200', $calculation->total_cost);
        $this->assertSame('3.8060', $calculation->unit_cost);
        $this->assertSame('5.7090', $calculation->suggested_retail_price);
        $this->assertSame('5.0747', $calculation->suggested_wholesale_price);
        $this->assertTrue($calculation->retailPricingRule->is($retail));
        $this->assertTrue($calculation->wholesalePricingRule->is($wholesale));
        $this->assertSame($version->id, $calculation->recipe_version_id);
        $this->assertSame('20.0000', $calculation->quantity);
        $this->assertSame(now()->toDateString(), $calculation->calculated_at->toDateString());

        $lines = $calculation->lines()->orderBy('id')->get();
        $this->assertCount(8, $lines);
        $this->assertSame(2, $lines->where('line_type', 'material')->count());
        $this->assertSame(2, $lines->where('line_type', 'labor')->count());
        $this->assertSame(4, $lines->where('line_type', 'overhead')->count());

        $cueroLine = $lines->firstWhere('description', 'Material: Cuero escenario');
        $this->assertNotNull($cueroLine);
        $this->assertSame('220.000000', $cueroLine->quantity);
        $this->assertSame('2.2000', $cueroLine->total_cost);
        $this->assertEquals(10, $cueroLine->details['waste_percentage']);
        $this->assertEquals(2, $cueroLine->details['scale']);

        $hiloLine = $lines->firstWhere('description', 'Material: Hilo escenario');
        $this->assertNotNull($hiloLine);
        $this->assertSame('10.000000', $hiloLine->quantity);
        $this->assertSame('5.0000', $hiloLine->total_cost);
        $this->assertEquals(2, $hiloLine->details['fixed_waste_quantity']);

        $laborLines = $lines->where('line_type', 'labor')->values();
        $this->assertSame('20.0000', $laborLines[0]->total_cost);
        $this->assertSame('hora', $laborLines[0]->unit_label);
        $this->assertSame('12.0000', $laborLines[1]->total_cost);
        $this->assertSame('operación', $laborLines[1]->unit_label);

        $snapshot = $calculation->snapshot;
        $this->assertSame('Receta escenario', $snapshot['recipe']['name']);
        $this->assertEquals(20, $snapshot['quantity']);
        $this->assertSame($retail->name, $snapshot['retail_pricing_rule']['name']);
        $this->assertSame('Escenario de prueba', $calculation->notes);

        $this->get(route('cost-calculations.index'))
            ->assertOk()
            ->assertSee('Receta escenario')
            ->assertSee('$ 3.8060');

        $this->get(route('cost-calculations.show', $calculation))
            ->assertOk()
            ->assertSee('Desglose de líneas')
            ->assertSee('Material: Cuero escenario')
            ->assertSee('$ 76.1200');

        $this->get(route('cost-calculations.report', $calculation))
            ->assertOk()
            ->assertSee('Reporte de costo #'.$calculation->id)
            ->assertSee('Imprimir / Guardar PDF');
    }

    public function test_calculation_validates_pricing_rule_channel_and_supports_fixed_price(): void
    {
        [$version, $retail, $wholesale] = $this->scenario();
        $fixed = PricingRule::create([
            'name' => 'Precio fijo escenario',
            'pricing_method' => 'fixed_price',
            'fixed_amount' => 25,
            'sales_channel' => 'retail',
            'is_default' => false,
            'is_active' => true,
        ]);

        $this->post(route('cost-calculations.store'), [
            'recipe_version_id' => $version->id,
            'quantity' => 1,
            'retail_pricing_rule_id' => $wholesale->id,
            'wholesale_pricing_rule_id' => $retail->id,
        ])->assertSessionHasErrors(['retail_pricing_rule_id', 'wholesale_pricing_rule_id']);

        $this->post(route('cost-calculations.store'), [
            'recipe_version_id' => $version->id,
            'quantity' => 0,
        ])->assertSessionHasErrors('quantity');

        $this->post(route('cost-calculations.store'), [
            'recipe_version_id' => $version->id,
            'quantity' => 20,
            'retail_pricing_rule_id' => $fixed->id,
            'wholesale_pricing_rule_id' => $wholesale->id,
        ])->assertRedirect();

        $calculation = CostCalculation::latest('id')->firstOrFail();
        $this->assertSame('25.0000', $calculation->suggested_retail_price);
        $this->assertTrue($calculation->retailPricingRule->is($fixed));
    }

    /**
     * @return array{0: RecipeVersion, 1: PricingRule, 2: PricingRule}
     */
    private function scenario(): array
    {
        $product = Product::create(['name' => 'Producto escenario']);
        $recipe = Recipe::create(['name' => 'Receta escenario', 'product_id' => $product->id, 'is_active' => true]);
        $version = $recipe->versions()->create([
            'version_number' => 1,
            'yield_quantity' => 10,
            'status' => 'active',
        ]);

        $cuero = Material::create([
            'name' => 'Cuero escenario',
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'usage_unit_id' => $this->unit('cm²')->id,
            'usage_per_purchase_unit' => 929.0304,
            'current_unit_cost' => 0.01,
            'waste_method' => 'percentage',
            'default_waste_percentage' => 10,
        ]);
        $hilo = Material::create([
            'name' => 'Hilo escenario',
            'unit_dimension' => 'count',
            'purchase_unit_id' => $this->unit('ud')->id,
            'usage_unit_id' => $this->unit('ud')->id,
            'usage_per_purchase_unit' => 1,
            'current_unit_cost' => 0.5,
            'waste_method' => 'fixed',
            'default_waste_quantity' => 2,
        ]);

        $version->components()->create([
            'material_id' => $cuero->id,
            'unit_dimension' => 'area',
            'unit_id' => $this->unit('cm²')->id,
            'quantity' => 100,
            'waste_percentage' => 0,
        ]);
        $version->components()->create([
            'material_id' => $hilo->id,
            'unit_dimension' => 'count',
            'unit_id' => $this->unit('ud')->id,
            'quantity' => 3,
            'waste_percentage' => 0,
        ]);

        $corte = ManufacturingOperation::create(['name' => 'Corte escenario', 'default_duration_minutes' => 10]);
        $armado = ManufacturingOperation::create(['name' => 'Armado escenario', 'default_duration_minutes' => 0]);
        $rate = LaborRate::create([
            'name' => 'Tarifa hora escenario',
            'rate_type' => 'hour',
            'rate_amount' => 60,
            'currency' => 'USD',
            'effective_from' => '2026-01-01',
            'is_active' => true,
        ]);

        $version->operations()->create([
            'operation_id' => $corte->id,
            'labor_rate_id' => $rate->id,
            'duration_minutes' => 10,
            'quantity' => 1,
            'direct_cost' => 0,
        ]);
        $version->operations()->create([
            'operation_id' => $armado->id,
            'labor_rate_id' => null,
            'duration_minutes' => 0,
            'quantity' => 2,
            'direct_cost' => 3,
        ]);

        $today = now()->toDateString();
        $expenses = [
            ['name' => 'Gasto por unidad escenario', 'method' => 'per_unit', 'value' => 300, 'amount' => 300],
            ['name' => 'Gasto por tiempo escenario', 'method' => 'labor_time', 'value' => 400, 'amount' => 100],
            ['name' => 'Gasto porcentaje producción escenario', 'method' => 'production_cost_percentage', 'value' => 10, 'amount' => 100],
            ['name' => 'Gasto fijo escenario', 'method' => 'fixed_amount', 'value' => 4, 'amount' => 4],
        ];

        foreach ($expenses as $item) {
            $expense = OverheadExpense::create([
                'name' => $item['name'],
                'expense_type' => 'other',
                'amount' => $item['amount'],
                'currency' => 'USD',
                'frequency' => 'monthly',
                'effective_from' => $today,
                'is_active' => true,
            ]);
            $expense->rules()->create([
                'allocation_method' => $item['method'],
                'allocation_value' => $item['value'],
                'is_active' => true,
            ]);
        }

        $retail = PricingRule::create([
            'name' => 'Detalle escenario',
            'pricing_method' => 'markup',
            'percentage' => 50,
            'sales_channel' => 'retail',
            'is_default' => true,
            'is_active' => true,
        ]);
        $wholesale = PricingRule::create([
            'name' => 'Mayoreo escenario',
            'pricing_method' => 'margin',
            'percentage' => 25,
            'sales_channel' => 'wholesale',
            'is_default' => true,
            'is_active' => true,
        ]);

        return [$version, $retail, $wholesale];
    }

    private function unit(string $symbol): UnitOfMeasure
    {
        return UnitOfMeasure::where('symbol', $symbol)->firstOrFail();
    }
}
