<?php

namespace Tests\Feature;

use App\Models\Material;
use App\Models\MaterialCategory;
use App\Models\MaterialPriceHistory;
use App\Models\UnitOfMeasure;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MaterialCrudTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('leathercost_sv_test', DB::connection()->getDatabaseName());
    }

    public function test_index_lists_materials(): void
    {
        $material = Material::create([
            'name' => 'Cuero test listado',
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'usage_unit_id' => $this->unit('cm²')->id,
            'usage_per_purchase_unit' => 929.0304,
            'current_unit_cost' => 0.0129,
        ]);

        $this->get(route('materials.index'))
            ->assertOk()
            ->assertSee('Cuero test listado')
            ->assertSee('$ 0.0129');
    }

    public function test_create_page_loads_with_units_and_categories(): void
    {
        MaterialCategory::create(['name' => 'Categoría formulario']);

        $this->get(route('materials.create'))
            ->assertOk()
            ->assertSee('Nuevo material')
            ->assertSee('Categoría formulario')
            ->assertSee('Pie cuadrado');
    }

    public function test_store_creates_material_price_history_and_cost(): void
    {
        $category = MaterialCategory::create(['name' => 'Cueros']);

        $response = $this->post(route('materials.store'), [
            'name' => 'Cuero vacuno',
            'category_id' => $category->id,
            'sku' => 'CUE-001',
            'description' => 'Cuero de primera',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'usage_unit_id' => $this->unit('cm²')->id,
            'waste_method' => 'percentage',
            'default_waste_percentage' => 5,
            'is_active' => '1',
            'purchase_price' => 12,
            'effective_at' => '2026-03-01T10:00',
        ]);

        $material = Material::where('sku', 'CUE-001')->firstOrFail();

        $response->assertRedirect(route('materials.show', $material));

        $this->assertSame('area', $material->unit_dimension);
        $this->assertSame('929.0304000000', $material->usage_per_purchase_unit);
        $this->assertSame('0.0129', $material->current_unit_cost);
        $this->assertSame('5.0000', $material->default_waste_percentage);
        $this->assertTrue($material->is_active);
        $this->assertTrue($material->category->is($category));

        $price = MaterialPriceHistory::where('material_id', $material->id)->sole();
        $this->assertSame('12.0000', $price->purchase_price);
        $this->assertSame($this->unit('ft²')->id, $price->purchase_unit_id);
        $this->assertSame('area', $price->unit_dimension);
        $this->assertSame('2026-03-01', $price->effective_at->toDateString());
    }

    public function test_store_validates_units_dimension_waste_and_unique_sku(): void
    {
        Material::create([
            'name' => 'Material existente',
            'sku' => 'SKU-DUP',
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'usage_unit_id' => $this->unit('cm²')->id,
            'usage_per_purchase_unit' => 929.0304,
            'current_unit_cost' => 0,
        ]);

        $this->post(route('materials.store'), [
            'name' => '',
            'sku' => 'SKU-DUP',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'usage_unit_id' => $this->unit('cm')->id,
            'waste_method' => 'percentage',
            'default_waste_percentage' => 150,
        ])->assertSessionHasErrors([
            'name',
            'sku',
            'usage_unit_id',
            'default_waste_percentage',
        ]);

        $this->post(route('materials.store'), [
            'name' => 'Sin porcentaje',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'usage_unit_id' => $this->unit('cm²')->id,
            'waste_method' => 'percentage',
        ])->assertSessionHasErrors('default_waste_percentage');

        $this->assertDatabaseMissing('materials', ['name' => 'Sin porcentaje']);
    }

    public function test_update_recalculates_conversion_and_cost_and_blocks_dimension_change(): void
    {
        $material = Material::create([
            'name' => 'Cuero original',
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'usage_unit_id' => $this->unit('cm²')->id,
            'usage_per_purchase_unit' => 929.0304,
            'current_unit_cost' => 0,
            'waste_method' => 'percentage',
            'default_waste_percentage' => 5,
        ]);
        MaterialPriceHistory::create([
            'material_id' => $material->id,
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'purchase_price' => 12,
            'effective_at' => '2026-01-15 10:00:00',
        ]);

        $this->put(route('materials.update', $material), [
            'name' => 'Cuero actualizado',
            'purchase_unit_id' => $this->unit('m²')->id,
            'usage_unit_id' => $this->unit('cm²')->id,
            'waste_method' => 'none',
            'is_active' => '1',
        ])->assertRedirect(route('materials.show', $material));

        $material->refresh();
        $this->assertSame('Cuero actualizado', $material->name);
        $this->assertSame('10000.0000000000', $material->usage_per_purchase_unit);
        $this->assertSame('0.0000', $material->default_waste_percentage);
        $this->assertSame('0.0129', $material->current_unit_cost);

        $this->put(route('materials.update', $material), [
            'name' => 'Cambio de dimensión',
            'purchase_unit_id' => $this->unit('kg')->id,
            'usage_unit_id' => $this->unit('g')->id,
            'waste_method' => 'none',
        ])->assertSessionHasErrors('purchase_unit_id');

        $this->assertSame('Cuero actualizado', $material->fresh()->name);
    }

    public function test_destroy_deletes_material_and_its_price_history(): void
    {
        $material = Material::create([
            'name' => 'Material a eliminar',
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'usage_unit_id' => $this->unit('cm²')->id,
            'usage_per_purchase_unit' => 929.0304,
            'current_unit_cost' => 0,
        ]);
        MaterialPriceHistory::create([
            'material_id' => $material->id,
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'purchase_price' => 10,
            'effective_at' => now(),
        ]);

        $this->delete(route('materials.destroy', $material))
            ->assertRedirect(route('materials.index'));

        $this->assertDatabaseMissing('materials', ['id' => $material->id]);
        $this->assertDatabaseMissing('material_price_history', ['material_id' => $material->id]);
    }

    private function unit(string $symbol): UnitOfMeasure
    {
        return UnitOfMeasure::where('symbol', $symbol)->firstOrFail();
    }
}
