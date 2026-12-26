@extends('layouts.app')

@section('title', 'Materiales · LeatherCost SV')

@section('content')
    <div class="mb-6 flex items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-stone-900">Materiales</h1>
            <p class="mt-1 text-sm text-stone-600">Insumos con su unidad de compra, unidad de consumo y costo vigente.</p>
        </div>
        <a href="{{ route('materials.create') }}" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-amber-900">
            Nuevo material
        </a>
    </div>

    <div class="overflow-hidden rounded-lg border border-stone-200 bg-white">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                <tr>
                    <th class="px-4 py-3">Material</th>
                    <th class="px-4 py-3">Categoría</th>
                    <th class="px-4 py-3">Compra → Consumo</th>
                    <th class="px-4 py-3 text-right">Costo por consumo</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($materials as $material)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-medium text-stone-900">{{ $material->name }}</div>
                            @if ($material->sku)
                                <div class="text-xs text-stone-500">SKU: {{ $material->sku }}</div>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-stone-600">{{ $material->category?->name ?? 'Sin categoría' }}</td>
                        <td class="px-4 py-3 text-stone-600">
                            {{ $material->purchaseUnit?->symbol }} → {{ $material->usageUnit?->symbol }}
                        </td>
                        <td class="px-4 py-3 text-right font-medium text-stone-900">
                            {{ \App\Support\Money::format($material->current_unit_cost) }}
                        </td>
                        <td class="px-4 py-3">
                            @if ($material->is_active)
                                <span class="rounded-full bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700">Activo</span>
                            @else
                                <span class="rounded-full bg-stone-100 px-2 py-1 text-xs font-medium text-stone-600">Inactivo</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('materials.show', $material) }}" class="text-amber-800 hover:text-amber-950">Ver</a>
                                <a href="{{ route('materials.edit', $material) }}" class="text-stone-600 hover:text-stone-900">Editar</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-stone-500">
                            No hay materiales registrados todavía.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">
        {{ $materials->links() }}
    </div>
@endsection
