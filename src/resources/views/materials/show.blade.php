@extends('layouts.app')

@section('title', $material->name.' · Materiales · LeatherCost SV')

@php
    $wasteLabels = [
        'percentage' => 'Porcentaje',
        'fixed' => 'Cantidad fija',
        'both' => 'Porcentaje y cantidad fija',
        'none' => 'Sin desperdicio',
    ];
    $factor = rtrim(rtrim(number_format((float) $material->usage_per_purchase_unit, 4, '.', ''), '0'), '.');
@endphp

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <a href="{{ route('materials.index') }}" class="text-sm text-stone-500 hover:text-stone-800">← Volver a materiales</a>
            <h1 class="mt-2 text-2xl font-semibold text-stone-900">{{ $material->name }}</h1>
            <p class="mt-1 text-sm text-stone-600">{{ $material->category?->name ?? 'Sin categoría' }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('materials.edit', $material) }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 transition hover:bg-stone-50">
                Editar
            </a>
            <form method="POST" action="{{ route('materials.destroy', $material) }}" onsubmit="return confirm('¿Eliminar este registro?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-md border border-red-200 bg-white px-4 py-2 text-sm font-medium text-red-700 transition hover:bg-red-50">
                    Eliminar
                </button>
            </form>
        </div>
    </div>

    <div class="grid gap-6 lg:grid-cols-3">
        <section class="rounded-lg border border-stone-200 bg-white p-5 lg:col-span-2">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-500">Datos del material</h2>
            <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
                <div>
                    <dt class="text-stone-500">SKU / código</dt>
                    <dd class="mt-0.5 font-medium text-stone-900">{{ $material->sku ?: '—' }}</dd>
                </div>
                <div>
                    <dt class="text-stone-500">Dimensión</dt>
                    <dd class="mt-0.5 font-medium text-stone-900">{{ $material->unit_dimension }}</dd>
                </div>
                <div>
                    <dt class="text-stone-500">Unidad de compra</dt>
                    <dd class="mt-0.5 font-medium text-stone-900">{{ $material->purchaseUnit?->name }} ({{ $material->purchaseUnit?->symbol }})</dd>
                </div>
                <div>
                    <dt class="text-stone-500">Unidad de consumo</dt>
                    <dd class="mt-0.5 font-medium text-stone-900">{{ $material->usageUnit?->name }} ({{ $material->usageUnit?->symbol }})</dd>
                </div>
                <div>
                    <dt class="text-stone-500">Unidades de consumo por unidad de compra</dt>
                    <dd class="mt-0.5 font-medium text-stone-900">{{ $factor }}</dd>
                </div>
                <div>
                    <dt class="text-stone-500">Costo vigente por unidad de consumo</dt>
                    <dd class="mt-0.5 text-lg font-semibold text-stone-900">$ {{ number_format((float) $material->current_unit_cost, 4) }}</dd>
                </div>
                <div>
                    <dt class="text-stone-500">Desperdicio</dt>
                    <dd class="mt-0.5 font-medium text-stone-900">
                        {{ $wasteLabels[$material->waste_method] ?? $material->waste_method }}
                        @if (in_array($material->waste_method, ['percentage', 'both'], true))
                            · {{ rtrim(rtrim(number_format((float) $material->default_waste_percentage, 4, '.', ''), '0'), '.') }}%
                        @endif
                        @if (in_array($material->waste_method, ['fixed', 'both'], true))
                            · {{ rtrim(rtrim(number_format((float) $material->default_waste_quantity, 6, '.', ''), '0'), '.') }} {{ $material->usageUnit?->symbol }} fijos
                        @endif
                    </dd>
                </div>
                <div>
                    <dt class="text-stone-500">Estado</dt>
                    <dd class="mt-0.5 font-medium {{ $material->is_active ? 'text-emerald-700' : 'text-stone-600' }}">
                        {{ $material->is_active ? 'Activo' : 'Inactivo' }}
                    </dd>
                </div>
                @if ($material->description)
                    <div class="sm:col-span-2">
                        <dt class="text-stone-500">Descripción</dt>
                        <dd class="mt-0.5 whitespace-pre-line text-stone-800">{{ $material->description }}</dd>
                    </div>
                @endif
            </dl>
        </section>

        <section class="rounded-lg border border-stone-200 bg-white p-5">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-500">Registrar precio</h2>
            <p class="mt-1 text-xs text-stone-500">Precio de compra por {{ $material->purchaseUnit?->name }} ({{ $material->purchaseUnit?->symbol }}).</p>
            <form method="POST" action="{{ route('materials.prices.store', $material) }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="purchase_price" class="mb-1 block text-sm font-medium text-stone-700">Precio de compra ($)</label>
                    <input id="purchase_price" name="purchase_price" type="number" min="0" step="0.0001" required value="{{ old('purchase_price') }}"
                        class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                    @error('purchase_price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="effective_at" class="mb-1 block text-sm font-medium text-stone-700">Vigente desde</label>
                    <input id="effective_at" name="effective_at" type="datetime-local" value="{{ old('effective_at', now()->format('Y-m-d\TH:i')) }}"
                        class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                    @error('effective_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="notes" class="mb-1 block text-sm font-medium text-stone-700">Notas</label>
                    <textarea id="notes" name="notes" rows="2"
                        class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">{{ old('notes') }}</textarea>
                    @error('notes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <button type="submit" class="w-full rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-amber-900">
                    Registrar precio
                </button>
            </form>
        </section>
    </div>

    <section class="mt-6 rounded-lg border border-stone-200 bg-white">
        <div class="border-b border-stone-200 px-5 py-4">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-500">Historial de precios</h2>
            <p class="mt-1 text-xs text-stone-500">El precio con fecha de vigencia más reciente determina el costo actual del material.</p>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                    <tr>
                        <th class="px-4 py-3">Vigente desde</th>
                        <th class="px-4 py-3 text-right">Precio de compra</th>
                        <th class="px-4 py-3">Unidad</th>
                        <th class="px-4 py-3">Notas</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($prices as $price)
                        <tr>
                            <td class="px-4 py-3 text-stone-700">{{ $price->effective_at?->format('d/m/Y H:i') }}</td>
                            <td class="px-4 py-3 text-right font-medium text-stone-900">$ {{ number_format((float) $price->purchase_price, 4) }}</td>
                            <td class="px-4 py-3 text-stone-600">{{ $price->purchaseUnit?->symbol }} ({{ $price->purchaseUnit?->name }})</td>
                            <td class="px-4 py-3 text-stone-600">{{ $price->notes ?: '—' }}</td>
                            <td class="px-4 py-3 text-right">
                                <form method="POST" action="{{ route('materials.prices.destroy', [$material, $price]) }}" onsubmit="return confirm('¿Eliminar este registro?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-medium text-red-700 hover:text-red-900">Eliminar</button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-stone-500">Aún no hay precios registrados para este material.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
