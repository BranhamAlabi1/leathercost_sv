<?php

namespace Tests\Feature;

use Illuminate\Database\QueryException;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class DatabaseSchemaTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('leathercost_sv_test', DB::connection()->getDatabaseName());
    }

    public function test_domain_tables_exist(): void
    {
        $tables = [
            'units_of_measure',
            'product_categories',
            'products',
            'product_variants',
            'product_attributes',
            'product_attribute_options',
            'product_attribute_values',
            'material_categories',
            'materials',
            'material_price_history',
            'recipes',
            'recipe_versions',
            'recipe_components',
            'manufacturing_operations',
            'labor_rates',
            'recipe_operations',
            'overhead_expenses',
            'overhead_rules',
            'pricing_rules',
            'cost_calculations',
            'cost_calculation_lines',
            'product_media',
        ];

        foreach ($tables as $table) {
            $this->assertTrue(Schema::hasTable($table), "Falta la tabla {$table}.");
        }
    }

    public function test_units_catalog_is_seeded_with_one_base_unit_per_dimension(): void
    {
        $this->assertSame(14, DB::table('units_of_measure')->count());
        $this->assertSame(6, DB::table('units_of_measure')->where('is_base_unit', true)->count());

        $dimensions = DB::table('units_of_measure')
            ->distinct()
            ->orderBy('dimension')
            ->pluck('dimension')
            ->all();

        $this->assertSame(['area', 'count', 'length', 'mass', 'time', 'volume'], $dimensions);
    }

    public function test_material_units_must_share_the_same_dimension(): void
    {
        $this->assertQueryFails(fn () => DB::table('materials')->insert([
            'name' => 'Cuero inválido',
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unitId('m²'),
            'usage_unit_id' => $this->unitId('cm'),
        ]), '23503');
    }

    public function test_recipe_component_unit_must_match_material_dimension(): void
    {
        $recipeId = DB::table('recipes')->insertGetId([
            'name' => 'Receta genérica',
        ]);
        $versionId = DB::table('recipe_versions')->insertGetId([
            'recipe_id' => $recipeId,
            'version_number' => 1,
        ]);
        $materialId = $this->createMaterial();

        $this->assertQueryFails(fn () => DB::table('recipe_components')->insert([
            'recipe_version_id' => $versionId,
            'material_id' => $materialId,
            'unit_dimension' => 'area',
            'quantity' => 10,
            'unit_id' => $this->unitId('cm'),
        ]), '23503');

        $componentId = DB::table('recipe_components')->insertGetId([
            'recipe_version_id' => $versionId,
            'material_id' => $materialId,
            'unit_dimension' => 'area',
            'quantity' => 10,
            'unit_id' => $this->unitId('cm²'),
        ]);

        $this->assertGreaterThan(0, $componentId);
    }

    public function test_recipe_variant_must_belong_to_the_recipe_product(): void
    {
        $productA = DB::table('products')->insertGetId(['name' => 'Billetera A']);
        $productB = DB::table('products')->insertGetId(['name' => 'Billetera B']);
        $variantB = DB::table('product_variants')->insertGetId([
            'product_id' => $productB,
            'name' => 'Negro',
        ]);

        $this->assertQueryFails(fn () => DB::table('recipes')->insert([
            'product_id' => $productA,
            'product_variant_id' => $variantB,
            'name' => 'Receta inválida',
        ]), '23503');

        $recipeId = DB::table('recipes')->insertGetId([
            'product_id' => $productB,
            'product_variant_id' => $variantB,
            'name' => 'Receta válida',
        ]);

        $this->assertGreaterThan(0, $recipeId);
    }

    public function test_attribute_value_type_must_match_attribute_type(): void
    {
        $categoryId = DB::table('product_categories')->insertGetId(['name' => 'Billeteras']);
        $productId = DB::table('products')->insertGetId([
            'category_id' => $categoryId,
            'name' => 'Billetera',
        ]);
        $attributeId = DB::table('product_attributes')->insertGetId([
            'category_id' => $categoryId,
            'name' => 'Tamaño',
            'data_type' => 'number',
        ]);

        $this->assertQueryFails(fn () => DB::table('product_attribute_values')->insert([
            'product_id' => $productId,
            'product_attribute_id' => $attributeId,
            'attribute_data_type' => 'number',
            'text_value' => 'grande',
        ]), '23514');

        $valueId = DB::table('product_attribute_values')->insertGetId([
            'product_id' => $productId,
            'product_attribute_id' => $attributeId,
            'attribute_data_type' => 'number',
            'number_value' => 25.5,
        ]);

        $this->assertGreaterThan(0, $valueId);

        $this->assertQueryFails(fn () => DB::table('product_attribute_values')->insert([
            'product_id' => $productId,
            'product_attribute_id' => $attributeId,
            'attribute_data_type' => 'number',
            'number_value' => 30,
        ]), '23505');
    }

    public function test_pricing_rules_allow_markup_over_100_but_not_margin_of_100(): void
    {
        $markupId = DB::table('pricing_rules')->insertGetId([
            'name' => 'Recargo 150%',
            'pricing_method' => 'markup',
            'percentage' => 150,
            'sales_channel' => 'retail',
        ]);

        $this->assertGreaterThan(0, $markupId);

        $this->assertQueryFails(fn () => DB::table('pricing_rules')->insert([
            'name' => 'Margen 100%',
            'pricing_method' => 'margin',
            'percentage' => 100,
            'sales_channel' => 'retail',
        ]), '23514');

        $marginId = DB::table('pricing_rules')->insertGetId([
            'name' => 'Margen 40%',
            'pricing_method' => 'margin',
            'percentage' => 40,
            'sales_channel' => 'wholesale',
        ]);

        $this->assertGreaterThan(0, $marginId);
    }

    public function test_overhead_expense_can_only_have_one_active_rule(): void
    {
        $expenseId = DB::table('overhead_expenses')->insertGetId([
            'name' => 'Renta',
            'expense_type' => 'rent',
            'amount' => 500,
            'frequency' => 'monthly',
        ]);

        DB::table('overhead_rules')->insert([
            'overhead_expense_id' => $expenseId,
            'allocation_method' => 'per_unit',
            'allocation_value' => 1,
            'is_active' => true,
        ]);

        $this->assertQueryFails(fn () => DB::table('overhead_rules')->insert([
            'overhead_expense_id' => $expenseId,
            'allocation_method' => 'fixed_amount',
            'allocation_value' => 10,
            'is_active' => true,
        ]), '23505');
    }

    private function unitId(string $symbol): int
    {
        return (int) DB::table('units_of_measure')->where('symbol', $symbol)->value('id');
    }

    private function createMaterial(): int
    {
        return DB::table('materials')->insertGetId([
            'name' => 'Cuero',
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unitId('ft²'),
            'usage_unit_id' => $this->unitId('cm²'),
            'usage_per_purchase_unit' => 929.0304,
            'current_unit_cost' => 0.5,
        ]);
    }

    private function assertQueryFails(callable $callback, string $expectedState): void
    {
        try {
            DB::transaction(fn () => $callback());
            $this->fail('La operación debía ser rechazada por la base de datos.');
        } catch (QueryException $exception) {
            $this->assertSame($expectedState, $exception->errorInfo[0] ?? null, $exception->getMessage());
        }
    }
}
