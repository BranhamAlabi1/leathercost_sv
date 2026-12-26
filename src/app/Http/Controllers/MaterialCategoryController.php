<?php

namespace App\Http\Controllers;

use App\Http\Requests\MaterialCategoryRequest;
use App\Models\MaterialCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class MaterialCategoryController extends Controller
{
    public function index(): View
    {
        $categories = MaterialCategory::query()
            ->withCount('materials')
            ->orderBy('name')
            ->paginate(15);

        return view('material-categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('material-categories.create');
    }

    public function store(MaterialCategoryRequest $request): RedirectResponse
    {
        MaterialCategory::create($request->validated());

        return redirect()
            ->route('material-categories.index')
            ->with('status', 'Categoría de material creada correctamente.');
    }

    public function edit(MaterialCategory $materialCategory): View
    {
        return view('material-categories.edit', compact('materialCategory'));
    }

    public function update(MaterialCategoryRequest $request, MaterialCategory $materialCategory): RedirectResponse
    {
        $materialCategory->update($request->validated());

        return redirect()
            ->route('material-categories.index')
            ->with('status', 'Categoría de material actualizada correctamente.');
    }

    public function destroy(MaterialCategory $materialCategory): RedirectResponse
    {
        $materialCategory->delete();

        return redirect()
            ->route('material-categories.index')
            ->with('status', 'Categoría de material eliminada correctamente.');
    }
}
