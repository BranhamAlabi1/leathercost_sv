@extends('layouts.app')

@section('title', 'Recetas · LeatherCost SV')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-stone-900">Recetas</h1>
            <p class="mt-1 text-sm text-stone-600">Estructura de materiales y operaciones para fabricar cada producto.</p>
        </div>
        <div class="flex flex-wrap gap-3">
            <a href="{{ route('operations.index') }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Operaciones</a>
            <a href="{{ route('labor-rates.index') }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Tarifas</a>
            <a href="{{ route('recipes.create') }}" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">Nueva receta</a>
        </div>
    </div>

    <div class="overflow-hidden rounded-lg border border-stone-200 bg-white">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                <tr>
                    <th class="px-4 py-3">Receta</th>
                    <th class="px-4 py-3">Producto / variante</th>
                    <th class="px-4 py-3">Versión activa</th>
                    <th class="px-4 py-3 text-right">Versiones</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($recipes as $recipe)
                    <tr>
                        <td class="px-4 py-3">
                            <div class="font-medium text-stone-900">{{ $recipe->name }}</div>
                            @if ($recipe->description)<div class="text-xs text-stone-500">{{ \Illuminate\Support\Str::limit($recipe->description, 80) }}</div>@endif
                        </td>
                        <td class="px-4 py-3 text-stone-600">
                            {{ $recipe->product?->name ?? 'Sin producto' }}@if ($recipe->variant) · {{ $recipe->variant->name }}@endif
                        </td>
                        <td class="px-4 py-3 text-stone-600">
                            @if ($recipe->activeVersion)
                                <span class="rounded-full bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700">v{{ $recipe->activeVersion->version_number }}</span>
                            @else
                                <span class="text-stone-500">Sin versión activa</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right text-stone-600">{{ $recipe->versions_count }}</td>
                        <td class="px-4 py-3"><span class="rounded-full px-2 py-1 text-xs font-medium {{ $recipe->is_active ? 'bg-emerald-50 text-emerald-700' : 'bg-stone-100 text-stone-600' }}">{{ $recipe->is_active ? 'Activa' : 'Inactiva' }}</span></td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('recipes.show', $recipe) }}" class="text-amber-800 hover:text-amber-950">Ver</a>
                                <a href="{{ route('recipes.edit', $recipe) }}" class="text-stone-600 hover:text-stone-900">Editar</a>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="6" class="px-4 py-10 text-center text-stone-500">No hay recetas registradas.</td></tr>
                @endforelse
            </tbody>
        </table>
    </div>
    <div class="mt-4">{{ $recipes->links() }}</div>
@endsection
