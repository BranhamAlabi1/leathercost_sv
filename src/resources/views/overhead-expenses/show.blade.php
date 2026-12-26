@extends('layouts.app')

@section('title', $expense->name.' · Gastos indirectos · LeatherCost SV')

@php
    $typeLabels = ['rent' => 'Alquiler', 'utilities' => 'Servicios', 'maintenance' => 'Mantenimiento', 'transport' => 'Transporte', 'machinery' => 'Maquinaria', 'supplies' => 'Insumos generales', 'other' => 'Otro'];
    $frequencyLabels = ['daily' => 'Diario', 'weekly' => 'Semanal', 'monthly' => 'Mensual', 'yearly' => 'Anual'];
    $methodLabels = [
        'per_unit' => 'Por unidad',
        'labor_time' => 'Por tiempo de mano de obra',
        'material_cost_percentage' => '% del costo de materiales',
        'production_cost_percentage' => '% del costo de producción',
        'per_batch' => 'Por lote',
        'fixed_amount' => 'Monto fijo por lote',
    ];
@endphp

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <a href="{{ route('overhead-expenses.index') }}" class="text-sm text-stone-500 hover:text-stone-800">← Volver a gastos indirectos</a>
            <h1 class="mt-2 text-2xl font-semibold text-stone-900">{{ $expense->name }}</h1>
            <p class="mt-1 text-sm text-stone-600">{{ $typeLabels[$expense->expense_type] ?? $expense->expense_type }} · {{ \App\Support\Money::format($expense->amount) }} {{ $expense->currency }} · {{ $frequencyLabels[$expense->frequency] ?? $expense->frequency }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('overhead-expenses.edit', $expense) }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Editar</a>
            <form method="POST" action="{{ route('overhead-expenses.destroy', $expense) }}" onsubmit="return confirm('¿Eliminar este registro?')">
                @csrf @method('DELETE')
                <button type="submit" class="rounded-md border border-red-200 bg-white px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50">Eliminar</button>
            </form>
        </div>
    </div>

    <section class="rounded-lg border border-stone-200 bg-white p-5">
        <dl class="grid gap-4 text-sm sm:grid-cols-2">
            <div><dt class="text-stone-500">Vigencia</dt><dd class="mt-0.5 font-medium text-stone-900">{{ $expense->effective_from?->format('d/m/Y') }} — {{ $expense->effective_to?->format('d/m/Y') ?? 'sin fin' }}</dd></div>
            <div><dt class="text-stone-500">Estado</dt><dd class="mt-0.5 font-medium {{ $expense->is_active ? 'text-emerald-700' : 'text-stone-600' }}">{{ $expense->is_active ? 'Activo' : 'Inactivo' }}</dd></div>
            @if ($expense->notes)<div class="sm:col-span-2"><dt class="text-stone-500">Notas</dt><dd class="mt-0.5 whitespace-pre-line text-stone-800">{{ $expense->notes }}</dd></div>@endif
        </dl>
    </section>

    <div class="mt-6 grid gap-6 lg:grid-cols-2">
        <section class="rounded-lg border border-stone-200 bg-white p-5">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-500">Reglas de distribución</h2>
            <div class="mt-3 overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                        <tr><th class="px-3 py-2">Método</th><th class="px-3 py-2 text-right">Valor</th><th class="px-3 py-2">Estado</th><th class="px-3 py-2 text-right">Acciones</th></tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($expense->rules as $rule)
                            <tr>
                                <td class="px-3 py-2 text-stone-800">{{ $methodLabels[$rule->allocation_method] ?? $rule->allocation_method }}</td>
                                <td class="px-3 py-2 text-right text-stone-700">{{ rtrim(rtrim(number_format((float) $rule->allocation_value, 6, '.', ''), '0'), '.') }}</td>
                                <td class="px-3 py-2"><span class="rounded-full px-2 py-1 text-xs font-medium {{ $rule->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600' }}">{{ $rule->is_active ? 'Activa' : 'Inactiva' }}</span></td>
                                <td class="px-3 py-2 text-right">
                                    <div class="flex justify-end gap-3">
                                        @if (! $rule->is_active)
                                            <form method="POST" action="{{ route('overhead-expenses.rules.activate', [$expense, $rule]) }}">
                                                @csrf
                                                <button type="submit" class="text-emerald-700 hover:text-emerald-900">Activar</button>
                                            </form>
                                        @endif
                                        <form method="POST" action="{{ route('overhead-expenses.rules.destroy', [$expense, $rule]) }}" onsubmit="return confirm('¿Eliminar este registro?')">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="text-red-700 hover:text-red-900">Eliminar</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-3 py-6 text-center text-stone-500">Sin reglas. Agrega una para que este gasto se incluya en los cálculos.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <section class="rounded-lg border border-stone-200 bg-white p-5">
            <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-500">Agregar regla</h2>
            <p class="mt-1 text-xs text-stone-500">Al agregar una regla, la regla activa anterior se desactiva automáticamente.</p>
            <form method="POST" action="{{ route('overhead-expenses.rules.store', $expense) }}" class="mt-4 space-y-4">
                @csrf
                <div>
                    <label for="allocation_method" class="mb-1 block text-sm font-medium text-stone-700">Método de distribución</label>
                    <select id="allocation_method" name="allocation_method" required class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                        @foreach ($methodLabels as $value => $label)
                            <option value="{{ $value }}" @selected(old('allocation_method') === $value)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('allocation_method') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="allocation_value" class="mb-1 block text-sm font-medium text-stone-700">Valor de distribución</label>
                    <input id="allocation_value" name="allocation_value" type="number" min="0" step="0.000001" required value="{{ old('allocation_value') }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-700">
                    @error('allocation_value') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div class="rounded-md bg-stone-50 p-3 text-xs text-stone-600">
                    <p class="font-medium text-stone-700">Cómo se interpreta el valor:</p>
                    <ul class="mt-1 list-inside list-disc space-y-0.5">
                        <li>Por unidad / por lote / por tiempo de mano de obra: actividad mensual esperada (unidades, lotes o minutos). El gasto mensual se divide entre ese valor.</li>
                        <li>Porcentaje de materiales o de producción: porcentaje a aplicar sobre el costo correspondiente.</li>
                        <li>Monto fijo por lote: monto en dólares que se suma por cada lote calculado.</li>
                    </ul>
                </div>
                <button type="submit" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">Agregar regla</button>
            </form>
        </section>
    </div>
@endsection
