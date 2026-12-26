@extends('layouts.app')

@section('title', 'Reglas de precio · LeatherCost SV')

@php
    $channelLabels = ['retail' => 'Detalle', 'wholesale' => 'Mayoreo'];
    $methodLabels = ['markup' => 'Markup', 'margin' => 'Margen', 'fixed_price' => 'Precio fijo'];
@endphp

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-stone-900">Reglas de precio</h1>
            <p class="mt-1 text-sm text-stone-600">Markup sin techo para ganancia sobre costo; margen menor al 100% para precio de venta deseado.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('overhead-expenses.index') }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Gastos indirectos</a>
            <a href="{{ route('pricing-rules.create') }}" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">Nueva regla</a>
        </div>
    </div>

    <div class="overflow-hidden rounded-lg border border-stone-200 bg-white">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                <tr>
                    <th class="px-4 py-3">Regla</th>
                    <th class="px-4 py-3">Canal</th>
                    <th class="px-4 py-3">Método</th>
                    <th class="px-4 py-3 text-right">Valor</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($rules as $rule)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-medium text-stone-900">{{ $rule->name }}</div>
                            @if ($rule->is_default && $rule->is_active)<span class="text-xs font-medium text-emerald-700">Predeterminada</span>@endif
                        </td>
                        <td class="px-4 py-3 text-stone-600">{{ $channelLabels[$rule->sales_channel] ?? $rule->sales_channel }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $methodLabels[$rule->pricing_method] ?? $rule->pricing_method }}</td>
                        <td class="px-4 py-3 text-right font-medium text-stone-900">
                            @if ($rule->pricing_method === 'fixed_price')
                                {{ \App\Support\Money::format($rule->fixed_amount) }}
                            @else
                                {{ rtrim(rtrim(number_format((float) $rule->percentage, 4, '.', ''), '0'), '.') }}%
                            @endif
                        </td>
                        <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-medium {{ $rule->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600' }}">{{ $rule->is_active ? 'Activa' : 'Inactiva' }}</span></td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('pricing-rules.edit', $rule) }}" class="text-stone-600 hover:text-stone-900">Editar</a>
                                <form method="POST" action="{{ route('pricing-rules.destroy', $rule) }}" onsubmit="return confirm('¿Eliminar este registro?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-700 hover:text-red-900">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-stone-500">No hay reglas de precio registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $rules->links() }}</div>
@endsection
