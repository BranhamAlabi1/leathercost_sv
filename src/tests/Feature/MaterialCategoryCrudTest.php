<?php

namespace Tests\Feature;

use App\Models\MaterialCategory;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class MaterialCategoryCrudTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('leathercost_sv_test', DB::connection()->getDatabaseName());
    }

    public function test_index_lists_material_categories(): void
    {
        $category = MaterialCategory::create([
            'name' => 'Cueros',
            'description' => 'Cueros vacunos y de curtición vegetal',
        ]);

        $this->get(route('material-categories.index'))
            ->assertOk()
            ->assertSee('Categorías de materiales')
            ->assertSee($category->name)
            ->assertSee($category->description);
    }

    public function test_create_page_loads(): void
    {
        $this->get(route('material-categories.create'))
            ->assertOk()
            ->assertSee('Nueva categoría de material')
            ->assertSee('Guardar categoría');
    }

    public function test_store_creates_a_material_category(): void
    {
        $response = $this->post(route('material-categories.store'), [
            'name' => 'Herrajes',
            'description' => 'Hebillas, remaches y argollas',
            'is_active' => '1',
        ]);

        $response->assertRedirect(route('material-categories.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('material_categories', [
            'name' => 'Herrajes',
            'description' => 'Hebillas, remaches y argollas',
            'is_active' => true,
        ]);
    }

    public function test_store_validates_required_and_unique_name(): void
    {
        MaterialCategory::create(['name' => 'Hilos']);

        $this->post(route('material-categories.store'), [
            'name' => '',
            'is_active' => '1',
        ])->assertSessionHasErrors('name');

        $this->post(route('material-categories.store'), [
            'name' => 'Hilos',
            'is_active' => '1',
        ])->assertSessionHasErrors('name');
    }

    public function test_update_modifies_a_material_category(): void
    {
        $category = MaterialCategory::create([
            'name' => 'Cueros',
            'description' => 'Descripción original',
            'is_active' => true,
        ]);

        $response = $this->put(route('material-categories.update', $category), [
            'name' => 'Cueros y pieles',
            'description' => 'Descripción actualizada',
            'is_active' => '0',
        ]);

        $response->assertRedirect(route('material-categories.index'));
        $response->assertSessionHas('status');

        $this->assertDatabaseHas('material_categories', [
            'id' => $category->id,
            'name' => 'Cueros y pieles',
            'description' => 'Descripción actualizada',
            'is_active' => false,
        ]);
    }

    public function test_update_allows_keeping_its_own_name(): void
    {
        $category = MaterialCategory::create([
            'name' => 'Pegamentos',
            'is_active' => true,
        ]);

        $this->put(route('material-categories.update', $category), [
            'name' => 'Pegamentos',
            'description' => 'Adhesivos de contacto',
            'is_active' => '1',
        ])->assertRedirect(route('material-categories.index'));

        $this->assertDatabaseHas('material_categories', [
            'id' => $category->id,
            'description' => 'Adhesivos de contacto',
        ]);
    }

    public function test_destroy_deletes_a_material_category(): void
    {
        $category = MaterialCategory::create(['name' => 'Temporales']);

        $this->delete(route('material-categories.destroy', $category))
            ->assertRedirect(route('material-categories.index'))
            ->assertSessionHas('status');

        $this->assertDatabaseMissing('material_categories', [
            'id' => $category->id,
        ]);
    }
}
