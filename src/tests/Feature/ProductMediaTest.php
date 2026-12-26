<?php

namespace Tests\Feature;

use App\Models\CostCalculation;
use App\Models\Product;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class ProductMediaTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('leathercost_sv_test', DB::connection()->getDatabaseName());
        Storage::fake('public');
    }

    public function test_product_media_upload_primary_switch_delete_and_validation(): void
    {
        $product = Product::create(['name' => 'Bolso de cuero']);

        $this->post(route('products.media.store', $product), [
            'image' => $this->png('frente.png'),
            'alt_text' => 'Bolso visto de frente',
            'is_primary' => '1',
        ])->assertRedirect(route('products.show', $product));

        $first = $product->media()->firstOrFail();
        $this->assertStringStartsWith('products/', $first->file_path);
        $this->assertTrue($first->is_primary);
        $this->assertSame('Bolso visto de frente', $first->alt_text);
        Storage::disk('public')->assertExists($first->file_path);

        $this->get(route('products.show', $product))
            ->assertOk()
            ->assertSee('Imágenes')
            ->assertSee('Bolso visto de frente')
            ->assertSee(route('products.media.store', $product), false);

        $this->post(route('products.media.store', $product), [
            'image' => $this->png('lado.png'),
            'alt_text' => 'Bolso de lado',
        ])->assertRedirect(route('products.show', $product));

        $second = $product->media()->orderByDesc('id')->firstOrFail();
        $this->assertFalse($second->is_primary);
        $this->assertTrue($first->fresh()->is_primary);
        Storage::disk('public')->assertExists($second->file_path);

        $this->post(route('products.media.primary', [$product, $second]))
            ->assertRedirect(route('products.show', $product));

        $this->assertFalse($first->fresh()->is_primary);
        $this->assertTrue($second->fresh()->is_primary);

        $secondPath = $second->file_path;
        $this->delete(route('products.media.destroy', [$product, $second]))
            ->assertRedirect(route('products.show', $product));

        $this->assertDatabaseMissing('product_media', ['id' => $second->id]);
        Storage::disk('public')->assertMissing($secondPath);
        $this->assertTrue($first->fresh()->is_primary);

        $otherProduct = Product::create(['name' => 'Cinturón de cuero']);
        $this->post(route('products.media.primary', [$otherProduct, $first]))->assertNotFound();
        $this->delete(route('products.media.destroy', [$otherProduct, $first]))->assertNotFound();

        $this->post(route('products.media.store', $product), [])->assertSessionHasErrors('image');
        $this->post(route('products.media.store', $product), [
            'image' => UploadedFile::fake()->create('archivo.txt', 5, 'text/plain'),
        ])->assertSessionHasErrors('image');
    }

    public function test_catalog_lists_active_products_with_cover_variants_and_latest_prices(): void
    {
        $active = Product::create([
            'name' => 'Billetera activa',
            'description' => 'Billetera hecha a mano',
            'is_active' => true,
        ]);
        $active->media()->create([
            'file_path' => 'products/billetera.png',
            'alt_text' => 'Billetera portada',
            'sort_order' => 1,
            'is_primary' => true,
        ]);
        $active->variants()->create(['name' => 'Café', 'is_active' => true]);
        $active->variants()->create(['name' => 'Negro', 'is_active' => true]);

        CostCalculation::create([
            'product_id' => $active->id,
            'quantity' => 20,
            'material_cost' => 7.2,
            'labor_cost' => 32,
            'overhead_cost' => 36.92,
            'total_cost' => 76.12,
            'unit_cost' => 3.806,
            'suggested_retail_price' => 5.709,
            'suggested_wholesale_price' => 5.0747,
        ]);

        $inactive = Product::create(['name' => 'Producto inactivo', 'is_active' => false]);
        $inactive->media()->create([
            'file_path' => 'products/inactivo.png',
            'sort_order' => 1,
            'is_primary' => true,
        ]);

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('Catálogo de productos')
            ->assertSee('Billetera activa')
            ->assertSee('Billetera hecha a mano')
            ->assertSee('products/billetera.png', false)
            ->assertSee('Café')
            ->assertSee('Negro')
            ->assertSee('$ 3.8060')
            ->assertSee('$ 5.7090')
            ->assertSee('$ 5.0747')
            ->assertDontSee('Producto inactivo')
            ->assertDontSee('products/inactivo.png', false);

        $this->get(route('products.show', $active))->assertOk()->assertSee('Ver catálogo');
    }

    private function png(string $name): UploadedFile
    {
        $content = base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAQAAAC1HAwCAAAAC0lEQVR42mP8/x8AAusB9Wl2nWQAAAAASUVORK5CYII=');

        return UploadedFile::fake()->createWithContent($name, $content);
    }
}
