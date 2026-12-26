<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductCategoryRequest;
use App\Models\ProductCategory;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductCategoryController extends Controller
{
    public function index(): View
    {
        $categories = ProductCategory::query()
            ->withCount(['products', 'attributes'])
            ->orderBy('name')
            ->paginate(15);

        return view('product-categories.index', compact('categories'));
    }

    public function create(): View
    {
        return view('product-categories.create');
    }

    public function store(ProductCategoryRequest $request): RedirectResponse
    {
        ProductCategory::create($request->validated());

        return redirect()
            ->route('product-categories.index')
            ->with('status', 'Categoría de producto creada correctamente.');
    }

    public function edit(ProductCategory $productCategory): View
    {
        return view('product-categories.edit', compact('productCategory'));
    }

    public function update(ProductCategoryRequest $request, ProductCategory $productCategory): RedirectResponse
    {
        $productCategory->update($request->validated());

        return redirect()
            ->route('product-categories.index')
            ->with('status', 'Categoría de producto actualizada correctamente.');
    }

    public function destroy(ProductCategory $productCategory): RedirectResponse
    {
        if ($productCategory->products()->exists() || $productCategory->attributes()->exists()) {
            return redirect()
                ->route('product-categories.index')
                ->with('error', 'No se puede eliminar la categoría porque tiene productos o atributos asociados.');
        }

        $productCategory->delete();

        return redirect()
            ->route('product-categories.index')
            ->with('status', 'Categoría de producto eliminada correctamente.');
    }
}
