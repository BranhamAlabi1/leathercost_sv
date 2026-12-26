<?php

namespace App\Http\Controllers;

use App\Models\CostCalculation;
use App\Models\Product;
use Illuminate\View\View;

class CatalogController extends Controller
{
    public function index(): View
    {
        $products = Product::query()
            ->where('is_active', true)
            ->with([
                'category',
                'media' => fn ($query) => $query->orderByDesc('is_primary')->orderBy('sort_order')->orderBy('id'),
                'variants' => fn ($query) => $query->where('is_active', true)->orderBy('name'),
            ])
            ->withCount(['variants' => fn ($query) => $query->where('is_active', true)])
            ->orderBy('name')
            ->paginate(12);

        $productIds = $products->getCollection()->pluck('id');
        $latestCalculations = CostCalculation::query()
            ->whereIn('product_id', $productIds)
            ->orderByDesc('calculated_at')
            ->orderByDesc('id')
            ->get()
            ->unique('product_id')
            ->keyBy('product_id');

        return view('catalog.index', compact('products', 'latestCalculations'));
    }
}
