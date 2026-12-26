@extends('layouts.app')

@section('title', 'Productos · LeatherCost SV')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-stone-900">Productos</h1>
            <p class="mt-1 text-sm text-stone-600">Productos terminados, sus variantes y la base para calcular costos.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('product-categories.index') }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 transition hover:bg-stone-50">Categorías</a>
            <a href="{{ route('products.create') }}" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-amber-900">Nuevo producto</a>
        </div>
    </div>

    <div class="overflow-hidden rounded-lg border border-stone-200 bg-white">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                <tr>
                    <th class="px-4 py-3">Producto</th>
                    <th class="px-4 py-3">Categoría</th>
                    <th class="px-4 py-3 text-right">Variantes</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($products as $product)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-medium text-stone-900">{{ $product->name }}</div>
                            @if ($product->sku)
                                <div class="text-xs text-stone-500">SKU: {{ $product->sku }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-stone-600">{{ $product->category?->name ?? 'Sin categoría' }}</td>
                        <td class="px-4 py-3 text-right text-stone-600">{{ $product->variants_count }}</td>
                        <td class="px-4 py-3">
                            @if ($product->is_active)
                                <span class="rounded-full bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700">Activo</span>
                            @else
                                <span class="rounded-full bg-stone-100 px-2 py-1 text-xs font-medium text-stone-600">Inactivo</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('products.show', $product) }}" class="text-amber-800 hover:text-amber-950">Ver</a>
                                <a href="{{ route('products.edit', $product) }}" class="text-stone-600 hover:text-stone-900">Editar</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="px-4 py-10 text-center text-stone-500">No hay productos registrados todavía.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $products->links() }}</div>
@endsection
