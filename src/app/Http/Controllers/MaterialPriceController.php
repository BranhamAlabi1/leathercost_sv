<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaterialPriceRequest;
use App\Models\Material;
use App\Models\MaterialPriceHistory;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class MaterialPriceController extends Controller
{
    public function store(MaterialPriceRequest $request, Material $material): RedirectResponse
    {
        DB::transaction(function () use ($request, $material): void {
            $material->priceHistory()->create([
                'unit_dimension' => $material->unit_dimension,
                'purchase_unit_id' => $material->purchase_unit_id,
                'purchase_price' => $request->input('purchase_price'),
                'effective_at' => $request->filled('effective_at') ? $request->date('effective_at') : now(),
                'notes' => $request->filled('notes') ? $request->string('notes')->toString() : null,
            ]);

            $material->refresh();
            $material->syncCurrentCostFromLatestPrice();
        });

        return redirect()
            ->route('materials.show', $material)
            ->with('status', 'Precio registrado correctamente.');
    }

    public function destroy(Material $material, MaterialPriceHistory $price): RedirectResponse
    {
        if ($price->material_id !== $material->id) {
            abort(404);
        }

        DB::transaction(function () use ($material, $price): void {
            $price->delete();
            $material->refresh();
            $material->syncCurrentCostFromLatestPrice();
        });

        return redirect()
            ->route('materials.show', $material)
            ->with('status', 'Registro de precio eliminado correctamente.');
    }
}
