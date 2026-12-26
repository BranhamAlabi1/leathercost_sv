<?php

namespace Tests\Feature;

use App\Models\LaborRate;
use App\Models\ManufacturingOperation;
use App\Models\Material;
use App\Models\MaterialCategory;
use App\Models\Product;
use App\Models\Recipe;
use App\Models\RecipeVersion;
use App\Models\UnitOfMeasure;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class RecipeManagementTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('leathercost_sv_test', DB::connection()->getDatabaseName());
    }

    public function test_operations_and_labor_rates_crud_and_validation(): void
    {
        $this->post(route('operations.store'), [
            'name' => 'Corte',
            'default_duration_minutes' => 15,
            'is_active' => '1',
        ])->assertRedirect(route('operations.index'));

        $operation = ManufacturingOperation::where('name', 'Corte')->firstOrFail();
        $this->post(route('operations.store'), ['name' => 'Corte'])->assertSessionHasErrors('name');

        $this->post(route('labor-rates.store'), [
            'name' => 'Operario',
            'rate_type' => 'hour',
            'rate_amount' => 3.5,
            'currency' => 'usd',
            'effective_from' => '2026-01-01',
            'effective_to' => '2025-12-31',
            'is_active' => '1',
        ])->assertSessionHasErrors('effective_to');

        $this->post(route('labor-rates.store'), [
            'name' => 'Operario',
            'rate_type' => 'hour',
            'rate_amount' => 3.5,
            'currency' => 'usd',
            'effective_from' => '2026-01-01',
            'is_active' => '1',
        ])->assertRedirect(route('labor-rates.index'));

        $rate = LaborRate::where('name', 'Operario')->firstOrFail();
        $this->assertSame('USD', $rate->currency);
        $this->assertTrue($rate->is_active);

        $this->get(route('operations.index'))->assertOk()->assertSee('Corte');
        $this->get(route('labor-rates.index'))->assertOk()->assertSee('Operario');
    }

    public function test_recipe_version_components_operations_and_activation(): void
    {
        $category = MaterialCategory::create(['name' => 'Cueros']);
        $material = Material::create([
            'category_id' => $category->id,
            'name' => 'Cuero',
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'usage_unit_id' => $this->unit('cm²')->id,
            'usage_per_purchase_unit' => 929.0304,
            'current_unit_cost' => 0.0129,
            'waste_method' => 'percentage',
            'default_waste_percentage' => 5,
        ]);
        $product = Product::create(['name' => 'Billetera']);
        $operation = ManufacturingOperation::create(['name' => 'Corte', 'default_duration_minutes' => 10]);
        $rate = LaborRate::create([
            'name' => 'Operario hora',
            'rate_type' => 'hour',
            'rate_amount' => 6,
            'currency' => 'USD',
            'effective_from' => '2026-01-01',
            'is_active' => true,
        ]);

        $this->post(route('recipes.store'), [
            'name' => 'Receta billetera',
            'product_id' => $product->id,
            'is_reusable' => '1',
            'is_active' => '1',
        ])->assertRedirect();

        $recipe = Recipe::where('name', 'Receta billetera')->firstOrFail();

        $this->post(route('recipes.versions.store', $recipe), [
            'yield_quantity' => 10,
            'status' => 'draft',
        ])->assertRedirect();

        $version = $recipe->versions()->firstOrFail();
        $this->assertSame(1, $version->version_number);
        $this->assertSame('10.0000', $version->yield_quantity);

        $this->post(route('recipe-versions.components.store', $version), [
            'material_id' => $material->id,
            'unit_id' => $this->unit('cm²')->id,
            'quantity' => 100,
            'waste_percentage' => 2,
        ])->assertRedirect(route('recipes.versions.edit', [$recipe, $version]));

        $this->post(route('recipe-versions.components.store', $version), [
            'material_id' => $material->id,
            'unit_id' => $this->unit('cm')->id,
            'quantity' => 100,
        ])->assertSessionHasErrors('unit_id');

        $this->post(route('recipe-versions.operations.store', $version), [
            'operation_id' => $operation->id,
            'labor_rate_id' => $rate->id,
            'quantity' => 1,
        ])->assertRedirect(route('recipes.versions.edit', [$recipe, $version]));

        $this->post(route('recipe-versions.operations.store', $version), [
            'operation_id' => $operation->id,
            'quantity' => 1,
        ])->assertSessionHasErrors('labor_rate_id');

        $this->post(route('recipe-versions.operations.store', $version), [
            'operation_id' => $operation->id,
            'quantity' => 2,
            'direct_cost' => 0.25,
        ])->assertRedirect();

        $version->refresh();
        $this->assertSame(1, $version->components()->count());
        $this->assertSame(2, $version->operations()->count());
        $storedOperation = $version->operations()->where('direct_cost', '>', 0)->firstOrFail();
        $this->assertSame('10.000', $storedOperation->duration_minutes);

        $this->post(route('recipes.versions.store', $recipe), [
            'yield_quantity' => 5,
            'status' => 'active',
        ]);

        $this->post(route('recipes.versions.activate', [$recipe, $version]))
            ->assertRedirect(route('recipes.versions.edit', [$recipe, $version]));

        $this->assertSame('active', $version->fresh()->status);
        $this->assertSame(1, $recipe->versions()->where('status', 'active')->count());
        $this->assertSame('archived', $recipe->versions()->where('version_number', 2)->firstOrFail()->status);

        $this->post(route('recipe-versions.components.store', $version->fresh()), [
            'material_id' => $material->id,
            'unit_id' => $this->unit('cm²')->id,
            'quantity' => 1,
        ])->assertRedirect();
        $this->assertSame(2, $version->components()->count());
    }

    public function test_archived_version_blocks_changes_and_shows_pages(): void
    {
        $recipe = Recipe::create(['name' => 'Receta archivada test']);
        $version = $recipe->versions()->create([
            'version_number' => 1,
            'yield_quantity' => 1,
            'status' => 'archived',
        ]);
        $material = Material::create([
            'name' => 'Cuero archivado',
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'usage_unit_id' => $this->unit('cm²')->id,
            'usage_per_purchase_unit' => 929.0304,
            'current_unit_cost' => 0,
        ]);

        $this->get(route('recipes.show', $recipe))->assertOk()->assertSee('Versión 1');
        $this->get(route('recipes.versions.edit', [$recipe, $version]))->assertOk()->assertSee('solo lectura');

        $this->post(route('recipe-versions.components.store', $version), [
            'material_id' => $material->id,
            'unit_id' => $this->unit('cm²')->id,
            'quantity' => 1,
        ])->assertSessionHas('error');

        $this->assertSame(0, $version->components()->count());
    }

    private function unit(string $symbol): UnitOfMeasure
    {
        return UnitOfMeasure::where('symbol', $symbol)->firstOrFail();
    }
}
