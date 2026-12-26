@extends('layouts.app')

@section('title', 'Gastos indirectos · LeatherCost SV')

@php
    $typeLabels = ['rent' => 'Alquiler', 'utilities' => 'Servicios', 'maintenance' => 'Mantenimiento', 'transport' => 'Transporte', 'machinery' => 'Maquinaria', 'supplies' => 'Insumos generales', 'other' => 'Otro'];
    $frequencyLabels = ['daily' => 'Diario', 'weekly' => 'Semanal', 'monthly' => 'Mensual', 'yearly' => 'Anual'];
    $methodLabels = ['per_unit' => 'Por unidad', 'labor_time' => 'Por tiempo de mano de obra', 'material_cost_percentage' => '% del costo de materiales', 'production_cost_percentage' => '% del costo de producción', 'per_batch' => 'Por lote', 'fixed_amount' => 'Monto fijo por lote'];
@endphp

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-stone-900">Gastos indirectos</h1>
            <p class="mt-1 text-sm text-stone-600">Alquiler, servicios, mantenimiento y otros costos que se distribuyen entre productos.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('pricing-rules.index') }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Reglas de precio</a>
            <a href="{{ route('overhead-expenses.create') }}" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">Nuevo gasto</a>
        </div>
    </div>

    <div class="overflow-hidden rounded-lg border border-stone-200 bg-white">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                <tr>
                    <th class="px-4 py-3">Gasto</th>
                    <th class="px-4 py-3">Tipo</th>
                    <th class="px-4 py-3 text-right">Monto</th>
                    <th class="px-4 py-3">Frecuencia</th>
                    <th class="px-4 py-3">Regla activa</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($expenses as $expense)
                    <tr>
                        <td class="px-4 py-3 font-medium text-stone-900">{{ $expense->name }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $typeLabels[$expense->expense_type] ?? $expense->expense_type }}</td>
                        <td class="px-4 py-3 text-right font-medium text-stone-900">$ {{ number_format((float) $expense->amount, 4) }} {{ $expense->currency }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $frequencyLabels[$expense->frequency] ?? $expense->frequency }}</td>
                        <td class="px-4 py-3 text-stone-600">
                            @if ($expense->activeRule)
                                {{ $methodLabels[$expense->activeRule->allocation_method] ?? $expense->activeRule->allocation_method }} ({{ rtrim(rtrim(number_format((float) $expense->activeRule->allocation_value, 6, '.', ''), '0'), '.') }})
                            @else
                                <span class="text-amber-700">Sin regla activa</span>
                            @endif
                        </td>
                        <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-medium {{ $expense->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600' }}">{{ $expense->is_active ? 'Activo' : 'Inactivo' }}</span></td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('overhead-expenses.show', $expense) }}" class="text-amber-800 hover:text-amber-950">Ver</a>
                                <a href="{{ route('overhead-expenses.edit', $expense) }}" class="text-stone-600 hover:text-stone-900">Editar</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7" class="px-4 py-10 text-center text-stone-500">No hay gastos indirectos registrados.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $expenses->links() }}</div>
@endsection
