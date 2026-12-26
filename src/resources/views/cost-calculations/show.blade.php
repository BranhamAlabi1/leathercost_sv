@extends('layouts.app')

@section('title', 'Cálculo #'.$calculation->id.' · LeatherCost SV')

@php
    $typeLabels = ['material' => 'Material', 'labor' => 'Mano de obra', 'overhead' => 'Gasto indirecto', 'other' => 'Otro'];
    $typeBadges = ['material' => 'bg-amber-50 text-amber-800', 'labor' => 'bg-sky-50 text-sky-800', 'overhead' => 'bg-purple-50 text-purple-800', 'other' => 'bg-stone-100 text-stone-700'];
@endphp

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <a href="{{ route('cost-calculations.index') }}" class="text-sm text-stone-500 hover:text-stone-800">← Volver al historial</a>
            <h1 class="mt-2 text-2xl font-semibold text-stone-900">Cálculo #{{ $calculation->id }}</h1>
            <p class="mt-1 text-sm text-stone-600">
                {{ $calculation->product?->name ?? 'Sin producto' }}@if ($calculation->variant) · {{ $calculation->variant->name }}@endif
                · {{ $calculation->recipeVersion?->recipe?->name }} v{{ $calculation->recipeVersion?->version_number }}
                · {{ $calculation->calculated_at?->format('d/m/Y H:i') }}
            </p>
        </div>
        <a href="{{ route('cost-calculations.report', $calculation) }}" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">Reporte imprimible</a>
    </div>

    <div class="grid gap-4 sm:grid-cols-2 lg:grid-cols-5">
        <div class="rounded-lg border border-stone-200 bg-white p-4"><p class="text-xs font-medium uppercase text-stone-500">Materiales</p><p class="mt-1 text-lg font-semibold text-stone-900">$ {{ number_format((float) $calculation->material_cost, 4) }}</p></div>
        <div class="rounded-lg border border-stone-200 bg-white p-4"><p class="text-xs font-medium uppercase text-stone-500">Mano de obra</p><p class="mt-1 text-lg font-semibold text-stone-900">$ {{ number_format((float) $calculation->labor_cost, 4) }}</p></div>
        <div class="rounded-lg border border-stone-200 bg-white p-4"><p class="text-xs font-medium uppercase text-stone-500">Gastos indirectos</p><p class="mt-1 text-lg font-semibold text-stone-900">$ {{ number_format((float) $calculation->overhead_cost, 4) }}</p></div>
        <div class="rounded-lg border border-stone-200 bg-white p-4"><p class="text-xs font-medium uppercase text-stone-500">Costo total ({{ rtrim(rtrim(number_format((float) $calculation->quantity, 4, '.', ''), '0'), '.') }} uds)</p><p class="mt-1 text-lg font-semibold text-stone-900">$ {{ number_format((float) $calculation->total_cost, 4) }}</p></div>
        <div class="rounded-lg border border-amber-200 bg-amber-50 p-4"><p class="text-xs font-medium uppercase text-amber-800">Costo unitario</p><p class="mt-1 text-lg font-semibold text-amber-950">$ {{ number_format((float) $calculation->unit_cost, 4) }}</p></div>
    </div>

    <div class="mt-6 grid gap-4 md:grid-cols-2">
        <section class="rounded-lg border border-stone-200 bg-white p-5">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-500">Precio detalle</h2>
            <p class="mt-2 text-2xl font-semibold text-stone-900">{{ $calculation->suggested_retail_price !== null ? '$ '.number_format((float) $calculation->suggested_retail_price, 4) : 'Sin regla' }}</p>
            <p class="mt-1 text-xs text-stone-500">{{ $calculation->retailPricingRule ? $calculation->retailPricingRule->name.' · '.$calculation->retailPricingRule->pricing_method : 'No se aplicó regla de detalle.' }}</p>
        </section>
        <section class="rounded-lg border border-stone-200 bg-white p-5">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-500">Precio mayoreo</h2>
            <p class="mt-2 text-2xl font-semibold text-stone-900">{{ $calculation->suggested_wholesale_price !== null ? '$ '.number_format((float) $calculation->suggested_wholesale_price, 4) : 'Sin regla' }}</p>
            <p class="mt-1 text-xs text-stone-500">{{ $calculation->wholesalePricingRule ? $calculation->wholesalePricingRule->name.' · '.$calculation->wholesalePricingRule->pricing_method : 'No se aplicó regla de mayoreo.' }}</p>
        </section>
    </div>

    @if ($calculation->notes)
        <p class="mt-6 whitespace-pre-line rounded-lg border border-stone-200 bg-white p-4 text-sm text-stone-700">{{ $calculation->notes }}</p>
    @endif

    <section class="mt-6 overflow-hidden rounded-lg border border-stone-200 bg-white">
        <div class="border-b border-stone-200 px-5 py-4">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-500">Desglose de líneas</h2>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                    <tr>
                        <th class="px-4 py-3">Tipo</th>
                        <th class="px-4 py-3">Descripción</th>
                        <th class="px-4 py-3 text-right">Cantidad</th>
                        <th class="px-4 py-3">Unidad</th>
                        <th class="px-4 py-3 text-right">Costo unitario</th>
                        <th class="px-4 py-3 text-right">Total</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($calculation->lines as $line)
                        <tr>
                            <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-medium {{ $typeBadges[$line->line_type] ?? 'bg-stone-100 text-stone-700' }}">{{ $typeLabels[$line->line_type] ?? $line->line_type }}</span></td>
                            <td class="px-4 py-3 text-stone-800">{{ $line->description }}</td>
                            <td class="px-4 py-3 text-right text-stone-700">{{ rtrim(rtrim(number_format((float) $line->quantity, 6, '.', ''), '0'), '.') }}</td>
                            <td class="px-4 py-3 text-stone-600">{{ $line->unit_label }}</td>
                            <td class="px-4 py-3 text-right text-stone-700">$ {{ number_format((float) $line->unit_cost, 4) }}</td>
                            <td class="px-4 py-3 text-right font-medium text-stone-900">$ {{ number_format((float) $line->total_cost, 4) }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="6" class="px-4 py-8 text-center text-stone-500">Este cálculo no tiene líneas de costo.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
