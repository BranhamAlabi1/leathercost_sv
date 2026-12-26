<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\ProductVariant;
use App\Models\UnitOfMeasure;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProductCrudTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('leathercost_sv_test', DB::connection()->getDatabaseName());
    }

    public function test_index_and_create_page_load(): void
    {
        ProductCategory::create(['name' => 'Billeteras']);
        Product::create(['name' => 'Billetera clásica']);

        $this->get(route('products.index'))
            ->assertOk()
            ->assertSee('Billetera clásica');

        $this->get(route('products.create'))
            ->assertOk()
            ->assertSee('Nuevo producto')
            ->assertSee('Billeteras');
    }

    public function test_store_creates_product_with_attributes_and_unit(): void
    {
        $category = ProductCategory::create(['name' => 'Billeteras']);
        $unit = UnitOfMeasure::where('symbol', 'ud')->firstOrFail();

        $response = $this->post(route('products.store'), [
            'name' => 'Billetera de cuero',
            'category_id' => $category->id,
            'sku' => 'BIL-001',
            'description' => 'Billetera hecha a mano',
            'base_unit_id' => $unit->id,
            'attributes' => '{"material": "cuero", "linea": "clasica"}',
            'is_active' => '1',
        ]);

        $product = Product::where('sku', 'BIL-001')->firstOrFail();
        $response->assertRedirect(route('products.show', $product));

        $this->assertEquals(['material' => 'cuero', 'linea' => 'clasica'], $product->attributes);
        $this->assertTrue($product->is_active);
        $this->assertTrue($product->category->is($category));
        $this->assertTrue($product->baseUnit->is($unit));

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Billetera de cuero')
            ->assertSee('Variantes')
            ->assertSee('material: cuero');
    }

    public function test_store_validates_unique_sku_category_and_attributes(): void
    {
        Product::create(['name' => 'Existente', 'sku' => 'SKU-1']);

        $this->post(route('products.store'), [
            'name' => '',
            'sku' => 'SKU-1',
            'category_id' => 999999,
            'attributes' => '["no", "objeto"]',
        ])->assertSessionHasErrors(['name', 'sku', 'category_id', 'attributes']);

        $this->post(route('products.store'), [
            'name' => 'JSON inválido',
            'attributes' => '{no-json}',
        ])->assertSessionHasErrors('attributes');

        $this->assertDatabaseMissing('products', ['name' => 'JSON inválido']);
    }

    public function test_update_modifies_product(): void
    {
        $product = Product::create([
            'name' => 'Producto viejo',
            'sku' => 'SKU-EDIT',
            'attributes' => ['color' => 'negro'],
        ]);

        $this->put(route('products.update', $product), [
            'name' => 'Producto nuevo',
            'sku' => 'SKU-EDIT',
            'attributes' => '{"color": "café"}',
            'is_active' => '1',
        ])->assertRedirect(route('products.show', $product));

        $product->refresh();
        $this->assertSame('Producto nuevo', $product->name);
        $this->assertSame(['color' => 'café'], $product->attributes);
        $this->assertTrue($product->is_active);
    }

    public function test_destroy_deletes_product_and_variants(): void
    {
        $product = Product::create(['name' => 'Producto a borrar']);
        ProductVariant::create(['product_id' => $product->id, 'name' => 'Negro']);

        $this->delete(route('products.destroy', $product))
            ->assertRedirect(route('products.index'));

        $this->assertDatabaseMissing('products', ['id' => $product->id]);
        $this->assertDatabaseMissing('product_variants', ['product_id' => $product->id]);
    }
}
