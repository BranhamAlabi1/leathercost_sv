<?php

namespace Tests\Feature;

use App\Models\CostCalculation;
use App\Models\Material;
use App\Models\Product;
use App\Models\ProductMedia;
use App\Models\RecipeVersion;
use Database\Seeders\DemoDataSeeder;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class GuideAndDemoDataTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('leathercost_sv_test', DB::connection()->getDatabaseName());
    }

    public function test_guide_page_explains_sections_and_links(): void
    {
        $this->get(route('guide.index'))
            ->assertOk()
            ->assertSee('Cómo usar LeatherCost SV')
            ->assertSee('Recorrido recomendado')
            ->assertSee('¿Para qué sirve cada sección?')
            ->assertSee('Preguntas frecuentes')
            ->assertSee(route('materials.index'), false)
            ->assertSee(route('products.index'), false)
            ->assertSee(route('recipes.index'), false)
            ->assertSee(route('overhead-expenses.index'), false)
            ->assertSee(route('pricing-rules.index'), false)
            ->assertSee(route('cost-calculations.create'), false);

        $this->get(route('catalog.index'))
            ->assertOk()
            ->assertSee('Cómo usar');
    }

    public function test_demo_seeder_creates_complete_catalog_and_is_idempotent(): void
    {
        Storage::fake('public');

        $materialsBefore = Material::count();
        $productsBefore = Product::count();
        $mediaBefore = ProductMedia::count();
        $versionsBefore = RecipeVersion::count();
        $calculationsBefore = CostCalculation::count();

        $this->seed(DemoDataSeeder::class);

        $this->assertSame($materialsBefore + 10, Material::count());
        $this->assertSame($productsBefore + 4, Product::count());
        $this->assertSame($mediaBefore + 4, ProductMedia::count());
        $this->assertSame($versionsBefore + 4, RecipeVersion::count());
        $this->assertSame($calculationsBefore + 4, CostCalculation::count());

        $product = Product::where('sku', 'DEMO-BOLSO-001')->firstOrFail();
        $this->assertSame('Bolso Tote Santa Ana', $product->name);
        $this->assertCount(2, $product->variants);
        $this->assertCount(1, $product->media);
        $this->assertTrue($product->media->first()->is_primary);
        Storage::disk('public')->assertExists('products/bolso-santa-ana.svg');

        $version = RecipeVersion::whereHas('recipe', fn ($query) => $query->where('name', 'Receta Bolso Tote Santa Ana'))
            ->where('status', 'active')
            ->firstOrFail();
        $this->assertCount(8, $version->components);
        $this->assertCount(4, $version->operations);

        $calculation = CostCalculation::where('recipe_version_id', $version->id)
            ->where('notes', 'Cálculo de demostración')
            ->firstOrFail();
        $this->assertSame('10.0000', $calculation->quantity);
        $this->assertGreaterThan(0, (float) $calculation->unit_cost);
        $this->assertNotNull($calculation->suggested_retail_price);
        $this->assertNotNull($calculation->suggested_wholesale_price);
        $this->assertGreaterThan(0, $calculation->lines()->count());
        $this->assertDatabaseHas('overhead_rules', ['is_active' => true]);
        $this->assertDatabaseHas('pricing_rules', ['name' => 'Detalle estándar (demo)', 'is_default' => true]);

        $this->seed(DemoDataSeeder::class);

        $this->assertSame($materialsBefore + 10, Material::count());
        $this->assertSame($productsBefore + 4, Product::count());
        $this->assertSame($mediaBefore + 4, ProductMedia::count());
        $this->assertSame($versionsBefore + 4, RecipeVersion::count());
        $this->assertSame($calculationsBefore + 4, CostCalculation::count());
    }
}
