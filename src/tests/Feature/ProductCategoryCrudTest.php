<?php

namespace Tests\Feature;

use App\Models\Product;
use App\Models\ProductCategory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class ProductCategoryCrudTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('leathercost_sv_test', DB::connection()->getDatabaseName());
    }

    public function test_index_and_create_pages(): void
    {
        ProductCategory::create(['name' => 'Billeteras']);

        $this->get(route('product-categories.index'))
            ->assertOk()
            ->assertSee('Billeteras');

        $this->get(route('product-categories.create'))
            ->assertOk()
            ->assertSee('Nueva categoría de producto');
    }

    public function test_store_creates_category(): void
    {
        $this->post(route('product-categories.store'), [
            'name' => 'Cinturones',
            'description' => 'Cinturones de cuero',
            'is_active' => '1',
        ])->assertRedirect(route('product-categories.index'));

        $category = ProductCategory::where('name', 'Cinturones')->firstOrFail();
        $this->assertTrue($category->is_active);
        $this->assertSame('Cinturones de cuero', $category->description);
    }

    public function test_store_validates_required_and_unique_name(): void
    {
        ProductCategory::create(['name' => 'Carteras']);

        $this->post(route('product-categories.store'), [
            'name' => 'Carteras',
        ])->assertSessionHasErrors('name');

        $this->post(route('product-categories.store'), [])
            ->assertSessionHasErrors('name');
    }

    public function test_update_allows_keeping_own_name(): void
    {
        $category = ProductCategory::create(['name' => 'Bolsos']);

        $this->put(route('product-categories.update', $category), [
            'name' => 'Bolsos',
            'description' => 'Actualizada',
            'is_active' => '1',
        ])->assertRedirect(route('product-categories.index'));

        $this->assertSame('Actualizada', $category->fresh()->description);

        $this->put(route('product-categories.update', $category), [
            'name' => 'Bolsos',
        ])->assertRedirect(route('product-categories.index'));

        $this->assertFalse($category->fresh()->is_active);
    }

    public function test_destroy_blocks_category_with_products_and_deletes_empty_category(): void
    {
        $used = ProductCategory::create(['name' => 'Con productos']);
        Product::create(['name' => 'Producto', 'category_id' => $used->id]);

        $this->delete(route('product-categories.destroy', $used))
            ->assertRedirect(route('product-categories.index'))
            ->assertSessionHas('error');
        $this->assertDatabaseHas('product_categories', ['id' => $used->id]);

        $empty = ProductCategory::create(['name' => 'Vacía']);

        $this->delete(route('product-categories.destroy', $empty))
            ->assertRedirect(route('product-categories.index'))
            ->assertSessionHas('status');
        $this->assertDatabaseMissing('product_categories', ['id' => $empty->id]);
    }
}
