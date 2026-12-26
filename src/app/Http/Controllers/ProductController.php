<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Models\ProductCategory;
use App\Models\UnitOfMeasure;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->with('category')
            ->withCount('variants')
            ->orderBy('name')
            ->paginate(15);

        return view('products.index', compact('products'));
    }

    public function create(): View
    {
        return view('products.create', $this->formOptions());
    }

    public function store(ProductRequest $request): RedirectResponse
    {
        $product = Product::create($this->productAttributes($request));

        return redirect()
            ->route('products.show', $product)
            ->with('status', 'Producto creado correctamente.');
    }

    public function show(Product $product): View
    {
        $product->load([
            'category',
            'baseUnit',
            'media' => fn ($query) => $query->orderByDesc('is_primary')->orderBy('sort_order')->orderBy('id'),
        ]);
        $variants = $product->variants()->orderBy('name')->get();

        return view('products.show', compact('product', 'variants'));
    }

    public function edit(Product $product): View
    {
        return view('products.edit', [
            'product' => $product,
            ...$this->formOptions(),
        ]);
    }

    public function update(ProductRequest $request, Product $product): RedirectResponse
    {
        $product->update($this->productAttributes($request));

        return redirect()
            ->route('products.show', $product)
            ->with('status', 'Producto actualizado correctamente.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        if ($product->recipes()->exists() || $product->costCalculations()->exists()) {
            return redirect()
                ->route('products.index')
                ->with('error', 'No se puede eliminar el producto porque tiene recetas o cálculos asociados.');
        }

        $product->delete();

        return redirect()
            ->route('products.index')
            ->with('status', 'Producto eliminado correctamente.');
    }

    /**
     * @return array<string, mixed>
     */
    private function productAttributes(ProductRequest $request): array
    {
        $rawAttributes = $request->input('attributes');
        $decoded = filled($rawAttributes) ? json_decode((string) $rawAttributes, true) : [];

        return [
            'category_id' => $request->filled('category_id') ? $request->integer('category_id') : null,
            'name' => $request->string('name')->trim()->toString(),
            'sku' => $request->filled('sku') ? $request->string('sku')->trim()->toString() : null,
            'description' => $request->filled('description') ? $request->string('description')->toString() : null,
            'base_unit_id' => $request->filled('base_unit_id') ? $request->integer('base_unit_id') : null,
            'attributes' => is_array($decoded) ? $decoded : [],
            'is_active' => $request->boolean('is_active'),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    private function formOptions(): array
    {
        return [
            'categories' => ProductCategory::query()->orderBy('name')->get(),
            'units' => UnitOfMeasure::query()
                ->where('dimension', 'count')
                ->orWhere('dimension', 'area')
                ->orderBy('dimension')
                ->orderBy('name')
                ->get(),
        ];
    }
}
