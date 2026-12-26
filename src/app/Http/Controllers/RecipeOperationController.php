<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecipeOperationRequest;
use App\Models\ManufacturingOperation;
use App\Models\RecipeVersion;
use Illuminate\Http\RedirectResponse;

class RecipeOperationController extends Controller
{
    public function store(RecipeOperationRequest $request, RecipeVersion $version): RedirectResponse
    {
        $recipe = $version->recipe;

        if ($version->status === 'archived') {
            return $this->redirectToVersion($version, 'error', 'No se puede modificar una versión archivada.');
        }

        $operation = ManufacturingOperation::findOrFail($request->integer('operation_id'));
        $duration = $request->filled('duration_minutes')
            ? $request->input('duration_minutes')
            : ($operation->default_duration_minutes ?? 0);

        $version->operations()->create([
            'operation_id' => $operation->id,
            'labor_rate_id' => $request->filled('labor_rate_id') ? $request->integer('labor_rate_id') : null,
            'duration_minutes' => $duration,
            'quantity' => $request->input('quantity'),
            'direct_cost' => $request->input('direct_cost') ?? 0,
            'sort_order' => $request->integer('sort_order', 0),
            'notes' => $request->filled('notes') ? $request->string('notes')->toString() : null,
        ]);

        return $this->redirectToVersion($version, 'status', 'Operación agregada correctamente.', $recipe);
    }

    public function destroy(RecipeVersion $version, int $operation): RedirectResponse
    {
        if ($version->status === 'archived') {
            return $this->redirectToVersion($version, 'error', 'No se puede modificar una versión archivada.');
        }

        $item = $version->operations()->whereKey($operation)->firstOrFail();
        $item->delete();

        return $this->redirectToVersion($version, 'status', 'Operación eliminada correctamente.');
    }

    private function redirectToVersion(RecipeVersion $version, string $key, string $message, ?\App\Models\Recipe $recipe = null): RedirectResponse
    {
        $recipe ??= $version->recipe;

        return redirect()
            ->route('recipes.versions.edit', [$recipe, $version])
            ->with($key, $message);
    }
}
