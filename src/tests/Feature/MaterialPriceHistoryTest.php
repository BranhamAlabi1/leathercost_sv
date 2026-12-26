<?php

namespace Tests\Feature;

use App\Models\Material;
use App\Models\MaterialPriceHistory;
use App\Models\UnitOfMeasure;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MaterialPriceHistoryTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('leathercost_sv_test', DB::connection()->getDatabaseName());
    }

    public function test_show_page_displays_price_history(): void
    {
        $material = $this->createMaterial();
        MaterialPriceHistory::create([
            'material_id' => $material->id,
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'purchase_price' => 12.5,
            'effective_at' => '2026-02-01 09:00:00',
            'notes' => 'Compra de proveedor A',
        ]);

        $this->get(route('materials.show', $material))
            ->assertOk()
            ->assertSee('Historial de precios')
            ->assertSee('12.5000')
            ->assertSee('Compra de proveedor A');
    }

    public function test_store_price_uses_latest_effective_date_and_recalculates_cost(): void
    {
        $material = $this->createMaterial();

        $this->post(route('materials.prices.store', $material), [
            'purchase_price' => 10,
            'effective_at' => '2026-01-15T10:00',
            'notes' => 'Precio enero',
        ])->assertRedirect(route('materials.show', $material));

        $this->assertSame('0.0108', $material->fresh()->current_unit_cost);

        $this->post(route('materials.prices.store', $material), [
            'purchase_price' => 20,
            'effective_at' => '2026-02-15T10:00',
            'notes' => 'Precio febrero',
        ]);

        $this->assertSame('0.0215', $material->fresh()->current_unit_cost);

        $this->post(route('materials.prices.store', $material), [
            'purchase_price' => 99,
            'effective_at' => '2025-12-15T10:00',
            'notes' => 'Precio atrasado',
        ]);

        $this->assertSame('0.0215', $material->fresh()->current_unit_cost);
        $this->assertSame(3, $material->priceHistory()->count());
        $this->assertSame(
            ['Precio febrero', 'Precio enero', 'Precio atrasado'],
            $material->priceHistory()->pluck('notes')->all()
        );
    }

    public function test_destroy_price_restores_previous_cost(): void
    {
        $material = $this->createMaterial();
        $older = MaterialPriceHistory::create([
            'material_id' => $material->id,
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'purchase_price' => 10,
            'effective_at' => '2026-01-15 10:00:00',
        ]);
        $newer = MaterialPriceHistory::create([
            'material_id' => $material->id,
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'purchase_price' => 20,
            'effective_at' => '2026-02-15 10:00:00',
        ]);
        $material->refresh();
        $material->syncCurrentCostFromLatestPrice();
        $this->assertSame('0.0215', $material->fresh()->current_unit_cost);

        $this->delete(route('materials.prices.destroy', [$material, $newer]))
            ->assertRedirect(route('materials.show', $material));

        $this->assertDatabaseMissing('material_price_history', ['id' => $newer->id]);
        $this->assertSame('0.0108', $material->fresh()->current_unit_cost);

        $this->delete(route('materials.prices.destroy', [$material, $older]));

        $this->assertSame('0.0000', $material->fresh()->current_unit_cost);
    }

    public function test_price_validation_and_cross_material_delete(): void
    {
        $material = $this->createMaterial();
        $other = $this->createMaterial('Otro material');
        $price = MaterialPriceHistory::create([
            'material_id' => $material->id,
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'purchase_price' => 15,
            'effective_at' => '2026-02-15 10:00:00',
        ]);

        $this->post(route('materials.prices.store', $material), [
            'purchase_price' => -1,
        ])->assertSessionHasErrors('purchase_price');

        $this->post(route('materials.prices.store', $material), [])
            ->assertSessionHasErrors('purchase_price');

        $this->delete(route('materials.prices.destroy', [$other, $price]))
            ->assertNotFound();

        $this->assertDatabaseHas('material_price_history', ['id' => $price->id]);
    }

    private function createMaterial(string $name = 'Cuero de prueba'): Material
    {
        return Material::create([
            'name' => $name,
            'unit_dimension' => 'area',
            'purchase_unit_id' => $this->unit('ft²')->id,
            'usage_unit_id' => $this->unit('cm²')->id,
            'usage_per_purchase_unit' => 929.0304,
            'current_unit_cost' => 0,
            'waste_method' => 'percentage',
            'default_waste_percentage' => 5,
        ]);
    }

    private function unit(string $symbol): UnitOfMeasure
    {
        return UnitOfMeasure::where('symbol', $symbol)->firstOrFail();
    }
}
