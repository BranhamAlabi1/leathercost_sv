<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductVariantRequest;
use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class ProductVariantController extends Controller
{
    public function create(Product $product): View
    {
        return view('product-variants.create', compact('product'));
    }

    public function store(ProductVariantRequest $request, Product $product): RedirectResponse
    {
        $product->variants()->create($this->variantAttributes($request));

        return redirect()
            ->route('products.show', $product)
            ->with('status', 'Variante creada correctamente.');
    }

    public function edit(Product $product, ProductVariant $variant): View
    {
        $this->ensureVariantBelongsToProduct($product, $variant);

        return view('product-variants.edit', compact('product', 'variant'));
    }

    public function update(ProductVariantRequest $request, Product $product, ProductVariant $variant): RedirectResponse
    {
        $this->ensureVariantBelongsToProduct($product, $variant);

        $variant->update($this->variantAttributes($request));

        return redirect()
            ->route('products.show', $product)
            ->with('status', 'Variante actualizada correctamente.');
    }

    public function destroy(Product $product, ProductVariant $variant): RedirectResponse
    {
        $this->ensureVariantBelongsToProduct($product, $variant);

        if ($variant->recipes()->exists() || $variant->costCalculations()->exists()) {
            return redirect()
                ->route('products.show', $product)
                ->with('error', 'No se puede eliminar la variante porque tiene recetas o cálculos asociados.');
        }

        $variant->delete();

        return redirect()
            ->route('products.show', $product)
            ->with('status', 'Variante eliminada correctamente.');
    }

    private function ensureVariantBelongsToProduct(Product $product, ProductVariant $variant): void
    {
        if ($variant->product_id !== $product->id) {
            abort(404);
        }
    }

    /**
     * @return array<string, mixed>
     */
    private function variantAttributes(ProductVariantRequest $request): array
    {
        $rawAttributes = $request->input('attributes');
        $decoded = filled($rawAttributes) ? json_decode((string) $rawAttributes, true) : [];

        return [
            'name' => $request->string('name')->trim()->toString(),
            'sku' => $request->filled('sku') ? $request->string('sku')->trim()->toString() : null,
            'attributes' => is_array($decoded) ? $decoded : [],
            'is_active' => $request->boolean('is_active'),
        ];
    }
}
