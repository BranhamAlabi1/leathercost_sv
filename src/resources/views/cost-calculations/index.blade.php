@extends('layouts.app')

@section('title', 'Cálculos de costo · LeatherCost SV')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-stone-900">Historial de cálculos de costo</h1>
            <p class="mt-1 text-sm text-stone-600">Cada cálculo guarda una instantánea de costos, precios y reglas usadas.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('overhead-expenses.index') }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Gastos indirectos</a>
            <a href="{{ route('pricing-rules.index') }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Reglas de precio</a>
            <a href="{{ route('cost-calculations.create') }}" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">Nuevo cálculo</a>
        </div>
    </div>

    <div class="overflow-hidden rounded-lg border border-stone-200 bg-white">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                <tr>
                    <th class="px-4 py-3">Fecha</th>
                    <th class="px-4 py-3">Producto / receta</th>
                    <th class="px-4 py-3 text-right">Cantidad</th>
                    <th class="px-4 py-3 text-right">Costo total</th>
                    <th class="px-4 py-3 text-right">Costo unitario</th>
                    <th class="px-4 py-3 text-right">Detalle / mayoreo</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($calculations as $calculation)
                    <tr>
                        <td class="px-4 py-3 text-stone-600">{{ $calculation->calculated_at?->format('d/m/Y H:i') }}</td>
                        <td class="px-4 py-3">
                            <div class="font-medium text-stone-900">{{ $calculation->product?->name ?? 'Sin producto' }}@if ($calculation->variant) · {{ $calculation->variant->name }}@endif</div>
                            <div class="text-xs text-stone-500">{{ $calculation->recipeVersion?->recipe?->name }} · v{{ $calculation->recipeVersion?->version_number }}</div>
                        </td>
                        <td class="px-4 py-3 text-right text-stone-700">{{ rtrim(rtrim(number_format((float) $calculation->quantity, 4, '.', ''), '0'), '.') }}</td>
                        <td class="px-4 py-3 text-right font-medium text-stone-900">$ {{ number_format((float) $calculation->total_cost, 4) }}</td>
                        <td class="px-4 py-3 text-right font-medium text-stone-900">$ {{ number_format((float) $calculation->unit_cost, 4) }}</td>
                        <td class="px-4 py-3 text-right text-stone-600">
                            {{ $calculation->suggested_retail_price !== null ? '$ '.number_format((float) $calculation->suggested_retail_price, 4) : '—' }}
                            /
                            {{ $calculation->suggested_wholesale_price !== null ? '$ '.number_format((float) $calculation->suggested_wholesale_price, 4) : '—' }}
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('cost-calculations.show', $calculation) }}" class="text-amber-800 hover:text-amber-950">Ver</a>
                                <a href="{{ route('cost-calculations.report', $calculation) }}" class="text-stone-600 hover:text-stone-900">Reporte</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-stone-500">Aún no hay cálculos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $calculations->links() }}</div>
@endsection
