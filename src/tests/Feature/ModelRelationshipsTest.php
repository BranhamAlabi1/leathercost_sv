<?php

namespace Tests\Feature;

use App\Models\CostCalculation;
use App\Models\CostCalculationLine;
use App\Models\LaborRate;
use App\Models\ManufacturingOperation;
use App\Models\Material;
use App\Models\MaterialCategory;
use App\Models\MaterialPriceHistory;
use App\Models\OverheadExpense;
use App\Models\OverheadRule;
use App\Models\PricingRule;
use App\Models\Product;
use App\Models\ProductAttribute;
use App\Models\ProductAttributeOption;
use App\Models\ProductAttributeValue;
use App\Models\ProductCategory;
use App\Models\ProductMedia;
use App\Models\ProductVariant;
use App\Models\Recipe;
use App\Models\RecipeComponent;
use App\Models\RecipeOperation;
use App\Models\RecipeVersion;
use App\Models\UnitOfMeasure;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ModelRelationshipsTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('leathercost_sv_test', DB::connection()->getDatabaseName());
    }

    public function test_material_relations_casts_and_price_history_ordering(): void
    {
        $category = MaterialCategory::create(['name' => 'Cueros']);
        $material = Material::create([
            'category_id' => $category->id,
            'name' => 'Cuero vacuno',
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'usage_unit_id' => $this->unit('cm²')->id,
            'usage_per_purchase_unit' => 929.0304,
            'current_unit_cost' => 12.5,
            'waste_method' => 'percentage',
            'default_waste_percentage' => 5,
        ]);
        $material->refresh();

        $older = MaterialPriceHistory::create([
            'material_id' => $material->id,
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'purchase_price' => 10,
            'effective_at' => '2026-01-01 10:00:00',
        ]);
        $newer = MaterialPriceHistory::create([
            'material_id' => $material->id,
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'purchase_price' => 12,
            'effective_at' => '2026-02-01 10:00:00',
        ]);

        $this->assertSame('12.5000', $material->current_unit_cost);
        $this->assertSame('929.0304000000', $material->usage_per_purchase_unit);
        $this->assertTrue($material->is_active);
        $this->assertTrue($material->category->is($category));
        $this->assertTrue($material->purchaseUnit->is($this->unit('ft²')));
        $this->assertTrue($material->usageUnit->is($this->unit('cm²')));
        $this->assertTrue($material->latestPrice->is($newer));
        $this->assertSame([$newer->id, $older->id], $material->priceHistory->pluck('id')->all());
        $this->assertSame('12.0000', $newer->purchase_price);
        $this->assertSame('area', $newer->unit_dimension);
        $this->assertTrue($newer->material->is($material));
        $this->assertNotNull($newer->created_at);
    }

    public function test_product_variant_and_attribute_relations(): void
    {
        $category = ProductCategory::create(['name' => 'Billeteras']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Billetera',
            'attributes' => ['linea' => 'clasica'],
        ]);
        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'name' => 'Negro',
            'attributes' => ['color' => 'negro'],
        ]);

        $attribute = ProductAttribute::create([
            'category_id' => $category->id,
            'name' => 'Talla',
            'data_type' => 'option',
            'is_required' => true,
        ]);
        $option = ProductAttributeOption::create([
            'product_attribute_id' => $attribute->id,
            'value' => 'M',
        ]);
        $value = ProductAttributeValue::create([
            'product_id' => $product->id,
            'product_attribute_id' => $attribute->id,
            'attribute_data_type' => 'option',
            'product_attribute_option_id' => $option->id,
        ]);
        $numberAttribute = ProductAttribute::create([
            'category_id' => $category->id,
            'name' => 'Peso',
            'data_type' => 'number',
        ]);
        $numberValue = ProductAttributeValue::create([
            'product_id' => $product->id,
            'product_attribute_id' => $numberAttribute->id,
            'attribute_data_type' => 'number',
            'number_value' => 12.5,
        ]);

        $this->assertSame(['linea' => 'clasica'], $product->attributes);
        $this->assertSame(['color' => 'negro'], $variant->attributes);
        $this->assertTrue($variant->product->is($product));
        $this->assertTrue($product->variants->first()->is($variant));
        $this->assertTrue($category->products->first()->is($product));
        $this->assertTrue($attribute->category->is($category));
        $this->assertTrue($option->attribute->is($attribute));
        $this->assertTrue($attribute->options->first()->is($option));
        $this->assertTrue($value->attribute->is($attribute));
        $this->assertTrue($value->option->is($option));
        $this->assertTrue($value->product->is($product));
        $this->assertTrue($attribute->values->first()->is($value));
        $this->assertSame('12.500000', $numberValue->number_value);
        $this->assertNotNull($option->created_at);
    }

    public function test_recipe_versions_components_and_operations_relations(): void
    {
        $product = Product::create(['name' => 'Collar']);
        $variant = ProductVariant::create([
            'product_id' => $product->id,
            'name' => 'Rojo',
        ]);
        $recipe = Recipe::create([
            'product_id' => $product->id,
            'product_variant_id' => $variant->id,
            'name' => 'Receta collar rojo',
        ]);
        $version = RecipeVersion::create([
            'recipe_id' => $recipe->id,
            'version_number' => 1,
            'yield_quantity' => 1,
            'status' => 'active',
        ]);
        $material = $this->createMaterial();
        $component = RecipeComponent::create([
            'recipe_version_id' => $version->id,
            'material_id' => $material->id,
            'unit_dimension' => 'area',
            'quantity' => 50,
            'unit_id' => $this->unit('cm²')->id,
        ]);
        $operationDefinition = ManufacturingOperation::create([
            'name' => 'Corte',
            'default_duration_minutes' => 10,
        ]);
        $rate = LaborRate::create([
            'name' => 'Operario',
            'rate_type' => 'hour',
            'rate_amount' => 5.5,
            'effective_from' => '2026-01-01',
        ]);
        $operation = RecipeOperation::create([
            'recipe_version_id' => $version->id,
            'operation_id' => $operationDefinition->id,
            'labor_rate_id' => $rate->id,
            'duration_minutes' => 15,
            'quantity' => 1,
            'direct_cost' => 0,
        ]);

        $this->assertTrue($recipe->product->is($product));
        $this->assertTrue($recipe->variant->is($variant));
        $this->assertTrue($recipe->activeVersion->is($version));
        $this->assertTrue($version->recipe->is($recipe));
        $this->assertTrue($version->components->first()->is($component));
        $this->assertTrue($component->material->is($material));
        $this->assertTrue($component->unit->is($this->unit('cm²')));
        $this->assertTrue($version->operations->first()->is($operation));
        $this->assertTrue($operation->operation->is($operationDefinition));
        $this->assertTrue($operation->laborRate->is($rate));
        $this->assertTrue($operationDefinition->recipeOperations->first()->is($operation));
        $this->assertTrue($rate->recipeOperations->first()->is($operation));
        $this->assertSame('10.000', $operationDefinition->default_duration_minutes);
        $this->assertSame('5.5000', $rate->rate_amount);
        $this->assertSame('50.000000', $component->quantity);
    }

    public function test_overhead_pricing_and_cost_calculation_relations(): void
    {
        $material = $this->createMaterial();
        $expense = OverheadExpense::create([
            'name' => 'Renta',
            'expense_type' => 'rent',
            'amount' => 500,
            'frequency' => 'monthly',
            'effective_from' => '2026-01-01',
        ]);
        $rule = OverheadRule::create([
            'overhead_expense_id' => $expense->id,
            'allocation_method' => 'per_unit',
            'allocation_value' => 1.25,
        ]);
        $retail = PricingRule::create([
            'name' => 'Detalle 60',
            'pricing_method' => 'margin',
            'percentage' => 60,
            'sales_channel' => 'retail',
            'is_default' => true,
        ]);
        $wholesale = PricingRule::create([
            'name' => 'Mayoreo 30',
            'pricing_method' => 'margin',
            'percentage' => 30,
            'sales_channel' => 'wholesale',
        ]);
        $calculation = CostCalculation::create([
            'retail_pricing_rule_id' => $retail->id,
            'wholesale_pricing_rule_id' => $wholesale->id,
            'quantity' => 10,
            'material_cost' => 100,
            'labor_cost' => 20,
            'overhead_cost' => 5,
            'total_cost' => 125,
            'unit_cost' => 12.5,
            'suggested_retail_price' => 31.25,
            'suggested_wholesale_price' => 17.86,
            'snapshot' => ['materials' => [['name' => 'Cuero', 'price' => '12.0000']]],
        ]);
        $line = CostCalculationLine::create([
            'cost_calculation_id' => $calculation->id,
            'line_type' => 'material',
            'description' => 'Cuero',
            'source_material_id' => $material->id,
            'quantity' => 10,
            'unit_id' => $this->unit('cm²')->id,
            'unit_label' => 'cm²',
            'unit_cost' => 0.05,
            'total_cost' => 0.5,
            'details' => ['waste' => 5],
        ]);

        $this->assertTrue($expense->activeRule->is($rule));
        $this->assertTrue($expense->rules->first()->is($rule));
        $this->assertTrue($rule->expense->is($expense));
        $this->assertTrue($calculation->retailPricingRule->is($retail));
        $this->assertTrue($calculation->wholesalePricingRule->is($wholesale));
        $this->assertSame([['name' => 'Cuero', 'price' => '12.0000']], $calculation->snapshot['materials']);
        $this->assertTrue($calculation->lines->first()->is($line));
        $this->assertTrue($line->calculation->is($calculation));
        $this->assertTrue($line->material->is($material));
        $this->assertTrue($line->unit->is($this->unit('cm²')));
        $this->assertSame('10.000000', $line->quantity);
        $this->assertSame('0.5000', $line->total_cost);
        $this->assertSame(5, $line->details['waste']);
        $this->assertTrue($retail->retailCalculations->first()->is($calculation));
        $this->assertTrue($wholesale->wholesaleCalculations->first()->is($calculation));
        $this->assertNotNull($line->created_at);
    }

    public function test_product_media_relation_and_casts(): void
    {
        $product = Product::create(['name' => 'Funda']);
        $media = ProductMedia::create([
            'product_id' => $product->id,
            'file_path' => 'media/funda.jpg',
            'alt_text' => 'Funda de cuero',
            'is_primary' => true,
            'sort_order' => 1,
        ]);

        $this->assertTrue($media->product->is($product));
        $this->assertTrue($product->media->first()->is($media));
        $this->assertTrue($media->is_primary);
        $this->assertSame(1, $media->sort_order);
        $this->assertNotNull($media->created_at);
    }

    private function unit(string $symbol): UnitOfMeasure
    {
        return UnitOfMeasure::where('symbol', $symbol)->firstOrFail();
    }

    private function createMaterial(): Material
    {
        return Material::create([
            'name' => 'Cuero',
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'usage_unit_id' => $this->unit('cm²')->id,
            'usage_per_purchase_unit' => 929.0304,
            'current_unit_cost' => 0.5,
        ]);
    }
}
