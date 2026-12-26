@extends('layouts.app')

@section('title', 'Tarifas de mano de obra · LeatherCost SV')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-stone-900">Tarifas de mano de obra</h1>
            <p class="mt-1 text-sm text-stone-600">Tarifas por hora, minuto, pieza u operación.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('operations.index') }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Operaciones</a>
            <a href="{{ route('labor-rates.create') }}" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">Nueva tarifa</a>
        </div>
    </div>

    <div class="overflow-hidden rounded-lg border border-stone-200 bg-white">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                <tr>
                    <th class="px-4 py-3">Tarifa</th>
                    <th class="px-4 py-3">Tipo</th>
                    <th class="px-4 py-3 text-right">Monto</th>
                    <th class="px-4 py-3">Vigencia</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @php $typeLabels = ['hour' => 'Por hora', 'minute' => 'Por minuto', 'piece' => 'Por pieza', 'operation' => 'Por operación']; @endphp
                @forelse ($rates as $rate)
                    <tr>
                        <td class="px-4 py-3 font-medium text-stone-900">{{ $rate->name }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $typeLabels[$rate->rate_type] ?? $rate->rate_type }}</td>
                        <td class="px-4 py-3 text-right font-medium text-stone-900">{{ \App\Support\Money::format($rate->rate_amount) }} {{ $rate->currency }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ $rate->effective_from?->format('d/m/Y') }} — {{ $rate->effective_to?->format('d/m/Y') ?? 'sin fin' }}</td>
                        <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-medium {{ $rate->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600' }}">{{ $rate->is_active ? 'Activa' : 'Inactiva' }}</span></td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('labor-rates.edit', $rate) }}" class="text-stone-600 hover:text-stone-900">Editar</a>
                                <form method="POST" action="{{ route('labor-rates.destroy', $rate) }}" onsubmit="return confirm('¿Eliminar este registro?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-700 hover:text-red-900">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-stone-500">No hay tarifas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $rates->links() }}</div>
@endsection
