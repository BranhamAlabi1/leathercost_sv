@extends('layouts.app')

@section('title', 'Operaciones · LeatherCost SV')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-stone-900">Operaciones de fabricación</h1>
            <p class="mt-1 text-sm text-stone-600">Corte, costura, acabado y otras actividades del proceso.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('labor-rates.index') }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Tarifas de mano de obra</a>
            <a href="{{ route('operations.create') }}" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">Nueva operación</a>
        </div>
    </div>

    <div class="overflow-hidden rounded-lg border border-stone-200 bg-white">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                <tr>
                    <th class="px-4 py-3">Operación</th>
                    <th class="px-4 py-3 text-right">Duración por defecto (min)</th>
                    <th class="px-4 py-3 text-right">Usos</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($operations as $operation)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-medium text-stone-900">{{ $operation->name }}</div>
                            @if ($operation->description)<div class="text-xs text-stone-500">{{ \Illuminate\Support\Str::limit($operation->description, 80) }}</div>@endif
                        </td>
                        <td class="px-4 py-3 text-right text-stone-600">{{ $operation->default_duration_minutes !== null ? rtrim(rtrim(number_format((float) $operation->default_duration_minutes, 3, '.', ''), '0'), '.') : '—' }}</td>
                        <td class="px-4 py-3 text-right text-stone-600">{{ $operation->recipe_operations_count }}</td>
                        <td class="px-4 py-3">
                            <span class="rounded-full px-2 py-1 text-xs font-medium {{ $operation->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600' }}">{{ $operation->is_active ? 'Activa' : 'Inactiva' }}</span>
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('operations.edit', $operation) }}" class="text-stone-600 hover:text-stone-900">Editar</a>
                                <form method="POST" action="{{ route('operations.destroy', $operation) }}" onsubmit="return confirm('¿Eliminar este registro?')">
                                    @csrf @method('DELETE')
                                    <button type="submit" class="text-red-700 hover:text-red-900">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="5" class="px-4 py-10 text-center text-stone-500">No hay operaciones registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $operations->links() }}</div>
@endsection
