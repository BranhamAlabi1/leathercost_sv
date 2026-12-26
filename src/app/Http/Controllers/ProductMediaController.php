<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductMediaRequest;
use App\Models\Product;
use App\Models\ProductMedia;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

class ProductMediaController extends Controller
{
    public function store(ProductMediaRequest $request, Product $product): RedirectResponse
    {
        $path = $request->file('image')->store('products', 'public');
        $hasMedia = $product->media()->exists();
        $makePrimary = $request->boolean('is_primary') || ! $hasMedia;

        DB::transaction(function () use ($request, $product, $path, $makePrimary): void {
            if ($makePrimary) {
                $product->media()->update(['is_primary' => false]);
            }

            $product->media()->create([
                'file_path' => $path,
                'alt_text' => $request->filled('alt_text') ? $request->string('alt_text')->toString() : null,
                'sort_order' => ((int) $product->media()->max('sort_order')) + 1,
                'is_primary' => $makePrimary,
            ]);
        });

        return redirect()
            ->route('products.show', $product)
            ->with('status', 'Imagen agregada correctamente.');
    }

    public function primary(Product $product, ProductMedia $media): RedirectResponse
    {
        $this->ensureMediaBelongs($product, $media);

        DB::transaction(function () use ($product, $media): void {
            $product->media()->where('id', '!=', $media->id)->update(['is_primary' => false]);
            $media->update(['is_primary' => true]);
        });

        return redirect()
            ->route('products.show', $product)
            ->with('status', 'Imagen principal actualizada correctamente.');
    }

    public function destroy(Product $product, ProductMedia $media): RedirectResponse
    {
        $this->ensureMediaBelongs($product, $media);

        DB::transaction(function () use ($product, $media): void {
            $wasPrimary = $media->is_primary;
            Storage::disk('public')->delete($media->file_path);
            $media->delete();

            if ($wasPrimary) {
                $next = $product->media()->orderBy('sort_order')->orderBy('id')->first();

                if ($next) {
                    $next->update(['is_primary' => true]);
                }
            }
        });

        return redirect()
            ->route('products.show', $product)
            ->with('status', 'Imagen eliminada correctamente.');
    }

    private function ensureMediaBelongs(Product $product, ProductMedia $media): void
    {
        if (! $media->product_id || $media->product_id !== $product->id) {
            abort(404);
        }
    }
}
