<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProductVariantCrudTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('leathercost_sv_test', DB::connection()->getDatabaseName());
    }

    public function test_create_page_loads_and_store_creates_variant(): void
    {
        $product = Product::create(['name' => 'Billetera']);

        $this->get(route('products.variants.create', $product))
            ->assertOk()
            ->assertSee('Nueva variante')
            ->assertSee('Billetera');

        $this->post(route('products.variants.store', $product), [
            'name' => 'Negro / M',
            'sku' => 'BIL-NEG-M',
            'attributes' => '{"color": "negro", "talla": "M"}',
            'is_active' => '1',
        ])->assertRedirect(route('products.show', $product));

        $variant = ProductVariant::where('sku', 'BIL-NEG-M')->firstOrFail();
        $this->assertTrue($variant->product->is($product));
        $this->assertSame(['color' => 'negro', 'talla' => 'M'], $variant->attributes);
        $this->assertTrue($variant->is_active);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Negro / M')
            ->assertSee('color: negro');
    }

    public function test_variant_name_is_unique_per_product_and_sku_globally_unique(): void
    {
        $productA = Product::create(['name' => 'Producto A']);
        $productB = Product::create(['name' => 'Producto B']);
        ProductVariant::create(['product_id' => $productA->id, 'name' => 'Negro', 'sku' => 'VAR-1']);

        $this->post(route('products.variants.store', $productA), [
            'name' => 'Negro',
            'sku' => 'VAR-2',
        ])->assertSessionHasErrors('name');

        $this->post(route('products.variants.store', $productB), [
            'name' => 'Negro',
            'sku' => 'VAR-1',
        ])->assertSessionHasErrors('sku');

        $this->post(route('products.variants.store', $productB), [
            'name' => 'Negro',
            'sku' => 'VAR-3',
            'attributes' => '["invalido"]',
        ])->assertSessionHasErrors('attributes');

        $this->assertDatabaseMissing('product_variants', ['sku' => 'VAR-3']);

        $this->post(route('products.variants.store', $productB), [
            'name' => 'Negro',
            'sku' => 'VAR-4',
        ])->assertRedirect(route('products.show', $productB));

        $this->assertDatabaseHas('product_variants', [
            'product_id' => $productB->id,
            'name' => 'Negro',
            'sku' => 'VAR-4',
        ]);
    }

    public function test_update_and_destroy_variant_and_cross_product_access(): void
    {
        $productA = Product::create(['name' => 'Producto A']);
        $productB = Product::create(['name' => 'Producto B']);
        $variant = ProductVariant::create([
            'product_id' => $productA->id,
            'name' => 'Café',
            'sku' => 'V-CAFE',
            'attributes' => ['color' => 'café'],
        ]);

        $this->put(route('products.variants.update', [$productA, $variant]), [
            'name' => 'Café oscuro',
            'sku' => 'V-CAFE',
            'attributes' => '{"color": "café oscuro"}',
            'is_active' => '1',
        ])->assertRedirect(route('products.show', $productA));

        $variant->refresh();
        $this->assertSame('Café oscuro', $variant->name);
        $this->assertSame(['color' => 'café oscuro'], $variant->attributes);

        $this->get(route('products.variants.edit', [$productB, $variant]))->assertNotFound();
        $this->put(route('products.variants.update', [$productB, $variant]), [
            'name' => 'Hackeo',
        ])->assertNotFound();
        $this->delete(route('products.variants.destroy', [$productB, $variant]))->assertNotFound();

        $this->delete(route('products.variants.destroy', [$productA, $variant]))
            ->assertRedirect(route('products.show', $productA));
        $this->assertDatabaseMissing('product_variants', ['id' => $variant->id]);
    }
}
