<?php

namespace App\Http\Controllers;

use App\Http\Requests\RecipeRequest;
use App\Models\Product;
use App\Models\Recipe;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class RecipeController extends Controller
{
    public function index(): View
    {
        $recipes = Recipe::query()
            ->with(['product', 'variant', 'activeVersion'])
            ->withCount('versions')
            ->orderBy('name')
            ->paginate(15);

        return view('recipes.index', compact('recipes'));
    }

    public function create(): View
    {
        return view('recipes.create', $this->formOptions());
    }

    public function store(RecipeRequest $request): RedirectResponse
    {
        $recipe = Recipe::create($this->recipeAttributes($request));

        return redirect()
            ->route('recipes.show', $recipe)
            ->with('status', 'Receta creada correctamente. Agrega su primera versión.');
    }

    public function show(Recipe $recipe): View
    {
        $recipe->load(['product', 'variant']);
        $versions = $recipe->versions()
            ->with([
                'components.material.usageUnit',
                'components.unit',
                'operations.operation',
                'operations.laborRate',
            ])
            ->orderByDesc('version_number')
            ->get();

        return view('recipes.show', compact('recipe', 'versions'));
    }

    public function edit(Recipe $recipe): View
    {
        return view('recipes.edit', [
            'recipe' => $recipe,
            ...$this->formOptions(),
        ]);
    }

    public function update(RecipeRequest $request, Recipe $recipe): RedirectResponse
    {
        $recipe->update($this->recipeAttributes($request));

        return redirect()
            ->route('recipes.show', $recipe)
            ->with('status', 'Receta actualizada correctamente.');
    }

    public function destroy(Recipe $recipe): RedirectResponse
    {
        $hasCalculations = $recipe->versions()->whereHas('costCalculations')->exists();

        if ($hasCalculations) {
            return redirect()
                ->route('recipes.index')
                ->with('error', 'No se puede eliminar la receta porque tiene cálculos de costo asociados.');
        }

        $recipe->delete();

        return redirect()
            ->route('recipes.index')
            ->with('status', 'Receta eliminada correctamente.');
    }

    /**
     * @return array<string, mixed>
     */
    private function recipeAttributes(RecipeRequest $request): array
    {
        return [
            'product_id' => $request->filled('product_id') ? $request->integer('product_id') : null,
            'product_variant_id' => $request->filled('product_variant_id') ? $request->integer('product_variant_id') : null,
            'name' => $request->string('name')->trim()->toString(),
            'description' => $request->filled('description') ? $request->string('description')->toString() : null,
            'is_reusable' => $request->boolean('is_reusable'),
            'is_active' => $request->boolean('is_active'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'products' => Product::query()->orderBy('name')->get(),
            'variants' => \App\Models\ProductVariant::query()->orderBy('name')->get(),
        ];
    }
}
