<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecipeVersionRequest;
use App\Models\Recipe;
use App\Models\RecipeVersion;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RecipeVersionController extends Controller
{
    public function create(Recipe $recipe): View
    {
        return view('recipe-versions.create', compact('recipe'));
    }

    public function store(RecipeVersionRequest $request, Recipe $recipe): RedirectResponse
    {
        $data = $request->validated();
        $data['version_number'] = ((int) $recipe->versions()->max('version_number')) + 1;
        $data['status'] = $data['status'] ?? 'draft';

        $version = DB::transaction(function () use ($recipe, $data): RecipeVersion {
            if ($data['status'] === 'active') {
                $recipe->versions()->where('status', 'active')->update(['status' => 'archived']);
            }

            return $recipe->versions()->create($data);
        });

        return redirect()
            ->route('recipes.versions.edit', [$recipe, $version])
            ->with('status', 'Versión creada correctamente.');
    }

    public function edit(Recipe $recipe, RecipeVersion $version): View
    {
        $this->ensureVersionBelongs($recipe, $version);

        $version->load(['components.material.usageUnit', 'components.unit', 'operations.operation', 'operations.laborRate']);

        return view('recipe-versions.edit', [
            'recipe' => $recipe,
            'version' => $version,
            'materials' => \App\Models\Material::query()->with('usageUnit')->orderBy('name')->get(),
            'units' => \App\Models\UnitOfMeasure::query()->where('is_active', true)->orderBy('dimension')->orderBy('name')->get(),
            'operations' => \App\Models\ManufacturingOperation::query()->orderBy('name')->get(),
            'laborRates' => \App\Models\LaborRate::query()->orderByDesc('is_active')->orderBy('name')->get(),
        ]);
    }

    public function update(RecipeVersionRequest $request, Recipe $recipe, RecipeVersion $version): RedirectResponse
    {
        $this->ensureVersionBelongs($recipe, $version);

        $data = $request->validated();
        $newStatus = $data['status'] ?? $version->status;
        $data['status'] = $newStatus;

        DB::transaction(function () use ($recipe, $version, $data, $newStatus): void {
            if ($newStatus === 'active') {
                $recipe->versions()
                    ->where('id', '!=', $version->id)
                    ->where('status', 'active')
                    ->update(['status' => 'archived']);
            }

            $version->update($data);
        });

        return redirect()
            ->route('recipes.versions.edit', [$recipe, $version])
            ->with('status', 'Versión actualizada correctamente.');
    }

    public function activate(Recipe $recipe, RecipeVersion $version): RedirectResponse
    {
        $this->ensureVersionBelongs($recipe, $version);

        DB::transaction(function () use ($recipe, $version): void {
            $recipe->versions()->where('id', '!=', $version->id)->where('status', 'active')->update(['status' => 'archived']);
            $version->update(['status' => 'active']);
        });

        return redirect()
            ->route('recipes.versions.edit', [$recipe, $version])
            ->with('status', 'Versión activada correctamente.');
    }

    public function destroy(Recipe $recipe, RecipeVersion $version): RedirectResponse
    {
        $this->ensureVersionBelongs($recipe, $version);

        if ($version->costCalculations()->exists()) {
            return redirect()
                ->route('recipes.show', $recipe)
                ->with('error', 'No se puede eliminar la versión porque tiene cálculos de costo asociados.');
        }

        $version->delete();

        return redirect()
            ->route('recipes.show', $recipe)
            ->with('status', 'Versión eliminada correctamente.');
    }

    private function ensureVersionBelongs(Recipe $recipe, RecipeVersion $version): void
    {
        if ($version->recipe_id !== $recipe->id) {
            abort(404);
        }
    }
}
