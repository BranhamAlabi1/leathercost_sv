<?php

namespace App\Http\Controllers;

use App\Http\Requests\OperationRequest;
use App\Models\ManufacturingOperation;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OperationController extends Controller
{
    public function index(): View
    {
        $operations = ManufacturingOperation::query()
            ->withCount('recipeOperations')
            ->orderBy('name')
            ->paginate(15);

        return view('operations.index', compact('operations'));
    }

    public function create(): View
    {
        return view('operations.create');
    }

    public function store(OperationRequest $request): RedirectResponse
    {
        ManufacturingOperation::create($request->validated());

        return redirect()
            ->route('operations.index')
            ->with('status', 'Operación creada correctamente.');
    }

    public function edit(ManufacturingOperation $operation): View
    {
        return view('operations.edit', compact('operation'));
    }

    public function update(OperationRequest $request, ManufacturingOperation $operation): RedirectResponse
    {
        $operation->update($request->validated());

        return redirect()
            ->route('operations.index')
            ->with('status', 'Operación actualizada correctamente.');
    }

    public function destroy(ManufacturingOperation $operation): RedirectResponse
    {
        if ($operation->recipeOperations()->exists()) {
            return redirect()
                ->route('operations.index')
                ->with('error', 'No se puede eliminar la operación porque está siendo usada en recetas.');
        }

        $operation->delete();

        return redirect()
            ->route('operations.index')
            ->with('status', 'Operación eliminada correctamente.');
    }
}
