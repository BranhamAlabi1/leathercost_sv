<?php

namespace App\Http\Controllers;

use App\Http\Requests\LaborRateRequest;
use App\Models\LaborRate;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class LaborRateController extends Controller
{
    public function index(): View
    {
        $rates = LaborRate::query()
            ->withCount('recipeOperations')
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->paginate(15);

        return view('labor-rates.index', compact('rates'));
    }

    public function create(): View
    {
        return view('labor-rates.create');
    }

    public function store(LaborRateRequest $request): RedirectResponse
    {
        LaborRate::create($request->validated());

        return redirect()
            ->route('labor-rates.index')
            ->with('status', 'Tarifa de mano de obra creada correctamente.');
    }

    public function edit(LaborRate $laborRate): View
    {
        return view('labor-rates.edit', compact('laborRate'));
    }

    public function update(LaborRateRequest $request, LaborRate $laborRate): RedirectResponse
    {
        $laborRate->update($request->validated());

        return redirect()
            ->route('labor-rates.index')
            ->with('status', 'Tarifa de mano de obra actualizada correctamente.');
    }

    public function destroy(LaborRate $laborRate): RedirectResponse
    {
        if ($laborRate->recipeOperations()->exists()) {
            return redirect()
                ->route('labor-rates.index')
                ->with('error', 'No se puede eliminar la tarifa porque está siendo usada en recetas.');
        }

        $laborRate->delete();

        return redirect()
            ->route('labor-rates.index')
            ->with('status', 'Tarifa de mano de obra eliminada correctamente.');
    }
}
