@extends('layouts.app')

@section('title', 'Categorías de materiales | LeatherCost SV')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold tracking-tight text-stone-900">Categorías de materiales</h1>
            <p class="mt-1 text-sm text-stone-600">Agrupa cueros, herrajes, hilos, pegamentos y otros insumos.</p>
        </div>
        <a href="{{ route('material-categories.create') }}" class="inline-flex items-center rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-amber-900">
            Nueva categoría
        </a>
    </div>

    @if ($categories->isEmpty())
        <div class="rounded-lg border border-dashed border-stone-300 bg-white px-6 py-12 text-center">
            <p class="text-sm text-stone-600">Todavía no hay categorías de materiales registradas.</p>
            <a href="{{ route('material-categories.create') }}" class="mt-4 inline-flex items-center rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-amber-900">
                Crear la primera categoría
            </a>
        </div>
    @else
        <div class="overflow-hidden rounded-lg border border-stone-200 bg-white shadow-sm">
            <table class="min-w-full divide-y divide-stone-200 text-left text-sm">
                <thead class="bg-stone-50 text-xs uppercase tracking-wide text-stone-500">
                    <tr>
                        <th scope="col" class="px-4 py-3 font-medium">Nombre</th>
                        <th scope="col" class="px-4 py-3 font-medium">Descripción</th>
                        <th scope="col" class="px-4 py-3 font-medium">Materiales</th>
                        <th scope="col" class="px-4 py-3 font-medium">Estado</th>
                        <th scope="col" class="px-4 py-3 text-right font-medium">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-200">
                    @foreach ($categories as $category)
                        <tr>
                            <td class="px-4 py-3 font-medium text-stone-900">{{ $category->name }}</td>
                            <td class="max-w-xs truncate px-4 py-3 text-stone-600">{{ $category->description ?: '—' }}</td>
                            <td class="px-4 py-3 text-stone-600">{{ $category->materials_count }}</td>
                            <td class="px-4 py-3">
                                @if ($category->is_active)
                                    <span class="inline-flex rounded-full bg-emerald-100 px-2 py-0.5 text-xs font-medium text-emerald-800">Activa</span>
                                @else
                                    <span class="inline-flex rounded-full bg-stone-200 px-2 py-0.5 text-xs font-medium text-stone-700">Inactiva</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="inline-flex items-center gap-3">
                                    <a href="{{ route('material-categories.edit', $category) }}" class="text-sm font-medium text-amber-800 hover:text-amber-950">Editar</a>
                                    <form action="{{ route('material-categories.destroy', $category) }}" method="POST" onsubmit="return confirm('¿Eliminar esta categoría?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-sm font-medium text-red-700 hover:text-red-900">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="mt-4">
            {{ $categories->links() }}
        </div>
    @endif
@endsection
