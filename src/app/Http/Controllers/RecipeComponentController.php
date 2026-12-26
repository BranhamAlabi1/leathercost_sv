<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecipeComponentRequest;
use App\Models\Material;
use App\Models\RecipeVersion;
use Illuminate\Http\RedirectResponse;

class RecipeComponentController extends Controller
{
    public function store(RecipeComponentRequest $request, RecipeVersion $version): RedirectResponse
    {
        $recipe = $version->recipe;

        if ($version->status === 'archived') {
            return $this->redirectToVersion($version, 'error', 'No se puede modificar una versión archivada.');
        }

        $material = Material::findOrFail($request->integer('material_id'));

        $version->components()->create([
            'material_id' => $material->id,
            'unit_dimension' => $material->unit_dimension,
            'quantity' => $request->input('quantity'),
            'unit_id' => $request->integer('unit_id'),
            'waste_percentage' => $request->input('waste_percentage') ?? 0,
            'notes' => $request->filled('notes') ? $request->string('notes')->toString() : null,
            'sort_order' => $request->integer('sort_order', 0),
        ]);

        return $this->redirectToVersion($version, 'status', 'Componente agregado correctamente.', $recipe);
    }

    public function destroy(RecipeVersion $version, int $component): RedirectResponse
    {
        if ($version->status === 'archived') {
            return $this->redirectToVersion($version, 'error', 'No se puede modificar una versión archivada.');
        }

        $item = $version->components()->whereKey($component)->firstOrFail();
        $item->delete();

        return $this->redirectToVersion($version, 'status', 'Componente eliminado correctamente.');
    }

    private function redirectToVersion(RecipeVersion $version, string $key, string $message, ?\App\Models\Recipe $recipe = null): RedirectResponse
    {
        $recipe ??= $version->recipe;

        return redirect()
            ->route('recipes.versions.edit', [$recipe, $version])
            ->with($key, $message);
    }
}
