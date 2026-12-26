<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaterialRequest;
use App\Models\Material;
use App\Models\MaterialCategory;
use App\Models\UnitOfMeasure;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MaterialController extends Controller
{
    public function index(): View
    {
        $materials = Material::query()
            ->with(['category', 'purchaseUnit', 'usageUnit'])
            ->orderBy('name')
            ->paginate(15);

        return view('materials.index', compact('materials'));
    }

    public function create(): View
    {
        return view('materials.create', $this->formOptions());
    }

    public function store(MaterialRequest $request): RedirectResponse
    {
        $material = DB::transaction(function () use ($request): Material {
            $material = Material::create($this->materialAttributes($request));

            if ($request->filled('purchase_price')) {
                $material->priceHistory()->create([
                    'unit_dimension' => $material->unit_dimension,
                    'purchase_unit_id' => $material->purchase_unit_id,
                    'purchase_price' => $request->input('purchase_price'),
                    'effective_at' => $request->filled('effective_at') ? $request->date('effective_at') : now(),
                    'notes' => 'Precio inicial',
                ]);

                $material->refresh();
                $material->syncCurrentCostFromLatestPrice();
            }

            return $material;
        });

        return redirect()
            ->route('materials.show', $material)
            ->with('status', 'Material creado correctamente.');
    }

    public function show(Material $material): View
    {
        $material->load(['category', 'purchaseUnit', 'usageUnit']);
        $prices = $material->priceHistory()->with('purchaseUnit')->get();

        return view('materials.show', compact('material', 'prices'));
    }

    public function edit(Material $material): View
    {
        return view('materials.edit', [
            'material' => $material,
            ...$this->formOptions(),
        ]);
    }

    public function update(MaterialRequest $request, Material $material): RedirectResponse
    {
        DB::transaction(function () use ($request, $material): void {
            $material->update($this->materialAttributes($request));
            $material->refresh();
            $material->syncCurrentCostFromLatestPrice();
        });

        return redirect()
            ->route('materials.show', $material)
            ->with('status', 'Material actualizado correctamente.');
    }

    public function destroy(Material $material): RedirectResponse
    {
        if ($material->recipeComponents()->exists()) {
            return redirect()
                ->route('materials.index')
                ->with('error', 'No se puede eliminar el material porque está siendo usado en recetas.');
        }

        $material->delete();

        return redirect()
            ->route('materials.index')
            ->with('status', 'Material eliminado correctamente.');
    }

    /**
     * @return array<string, mixed>
     */
    private function materialAttributes(MaterialRequest $request): array
    {
        $purchase = UnitOfMeasure::findOrFail($request->integer('purchase_unit_id'));
        $usage = UnitOfMeasure::findOrFail($request->integer('usage_unit_id'));
        $method = $request->string('waste_method')->toString();
        $hasPercentage = in_array($method, ['percentage', 'both'], true);
        $hasQuantity = in_array($method, ['fixed', 'both'], true);

        return [
            'category_id' => $request->filled('category_id') ? $request->integer('category_id') : null,
            'name' => $request->string('name')->trim()->toString(),
            'sku' => $request->filled('sku') ? $request->string('sku')->trim()->toString() : null,
            'description' => $request->filled('description') ? $request->string('description')->toString() : null,
            'unit_dimension' => $purchase->dimension,
            'purchase_unit_id' => $purchase->id,
            'usage_unit_id' => $usage->id,
            'usage_per_purchase_unit' => bcdiv(
                (string) $purchase->conversion_factor,
                (string) $usage->conversion_factor,
                10
            ),
            'waste_method' => $method,
            'default_waste_percentage' => $hasPercentage ? $request->input('default_waste_percentage') : 0,
            'default_waste_quantity' => $hasQuantity ? $request->input('default_waste_quantity') : 0,
            'is_active' => $request->boolean('is_active'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'categories' => MaterialCategory::query()->orderBy('name')->get(),
            'units' => UnitOfMeasure::query()->orderBy('dimension')->orderBy('name')->get(),
        ];
    }
}
