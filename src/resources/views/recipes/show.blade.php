@extends('layouts.app')

@section('title', $recipe->name.' · Recetas · LeatherCost SV')

@php
    $statusLabels = ['draft' => 'Borrador', 'active' => 'Activa', 'archived' => 'Archivada'];
    $statusClasses = ['draft' => 'bg-amber-50 text-amber-700', 'active' => 'bg-emerald-50 text-emerald-700', 'archived' => 'bg-stone-100 text-stone-600'];
@endphp

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <a href="{{ route('recipes.index') }}" class="text-sm text-stone-500 hover:text-stone-800">← Volver a recetas</a>
            <h1 class="mt-2 text-2xl font-semibold text-stone-900">{{ $recipe->name }}</h1>
            <p class="mt-1 text-sm text-stone-600">
                {{ $recipe->product?->name ?? 'Sin producto' }}@if ($recipe->variant) · {{ $recipe->variant->name }}@endif
                · {{ $recipe->is_active ? 'Activa' : 'Inactiva' }}
            </p>
        </div>
        <div class="flex flex-wrap items-center gap-3">
            <a href="{{ route('recipes.versions.create', $recipe) }}" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">Nueva versión</a>
            <a href="{{ route('recipes.edit', $recipe) }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Editar</a>
            <form method="POST" action="{{ route('recipes.destroy', $recipe) }}" onsubmit="return confirm('¿Eliminar este registro?')">
                @csrf @method('DELETE')
                <button type="submit" class="rounded-md border border-red-200 bg-white px-4 py-2 text-sm font-medium text-red-700 hover:bg-red-50">Eliminar</button>
            </form>
        </div>
    </div>

    @if ($recipe->description)
        <p class="mb-6 whitespace-pre-line rounded-lg border border-stone-200 bg-white p-4 text-sm text-stone-700">{{ $recipe->description }}</p>
    @endif

    <div class="space-y-5">
        @forelse ($versions as $version)
            <section class="rounded-lg border border-stone-200 bg-white">
                <div class="flex flex-wrap items-center justify-between gap-4 border-b border-stone-200 px-5 py-4">
                    <div class="flex flex-wrap items-center gap-3">
                        <h2 class="text-lg font-semibold text-stone-900">Versión {{ $version->version_number }}</h2>
                        <span class="rounded-full px-2 py-1 text-xs font-medium {{ $statusClasses[$version->status] ?? 'bg-stone-100 text-stone-600' }}">{{ $statusLabels[$version->status] ?? $version->status }}</span>
                        <span class="text-sm text-stone-600">Rendimiento: {{ rtrim(rtrim(number_format((float) $version->yield_quantity, 4, '.', ''), '0'), '.') }} unidades</span>
                    </div>
                    <div class="flex flex-wrap items-center gap-3 text-sm">
                        <a href="{{ route('recipes.versions.edit', [$recipe, $version]) }}" class="text-amber-800 hover:text-amber-950">Editar versión y contenido</a>
                        @if ($version->status !== 'active')
                            <form method="POST" action="{{ route('recipes.versions.activate', [$recipe, $version]) }}">
                                @csrf
                                <button type="submit" class="text-emerald-700 hover:text-emerald-900">Activar</button>
                            </form>
                        @endif
                        <form method="POST" action="{{ route('recipes.versions.destroy', [$recipe, $version]) }}" onsubmit="return confirm('¿Eliminar este registro?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="text-red-700 hover:text-red-900">Eliminar</button>
                        </form>
                    </div>
                </div>
                @if ($version->notes)
                    <p class="border-b border-stone-100 px-5 py-3 text-sm text-stone-600">{{ $version->notes }}</p>
                @endif
                <div class="grid gap-0 lg:grid-cols-2">
                    <div class="p-5 lg:border-r lg:border-stone-100">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-stone-500">Componentes ({{ $version->components->count() }})</h3>
                        @if ($version->components->isEmpty())
                            <p class="mt-2 text-sm text-stone-500">Sin componentes.</p>
                        @else
                            <ul class="mt-2 space-y-1 text-sm text-stone-700">
                                @foreach ($version->components as $component)
                                    <li>{{ rtrim(rtrim(number_format((float) $component->quantity, 6, '.', ''), '0'), '.') }} {{ $component->unit?->symbol }} de {{ $component->material?->name }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                    <div class="p-5">
                        <h3 class="text-xs font-semibold uppercase tracking-wide text-stone-500">Operaciones ({{ $version->operations->count() }})</h3>
                        @if ($version->operations->isEmpty())
                            <p class="mt-2 text-sm text-stone-500">Sin operaciones.</p>
                        @else
                            <ul class="mt-2 space-y-1 text-sm text-stone-700">
                                @foreach ($version->operations as $operation)
                                    <li>{{ $operation->operation?->name }} · {{ rtrim(rtrim(number_format((float) $operation->duration_minutes, 3, '.', ''), '0'), '.') }} min × {{ rtrim(rtrim(number_format((float) $operation->quantity, 4, '.', ''), '0'), '.') }}</li>
                                @endforeach
                            </ul>
                        @endif
                    </div>
                </div>
            </section>
        @empty
            <div class="rounded-lg border border-stone-200 bg-white px-5 py-10 text-center text-sm text-stone-500">
                Esta receta aún no tiene versiones. Crea la primera para agregar componentes y operaciones.
            </div>
        @endforelse
    </div>
@endsection
