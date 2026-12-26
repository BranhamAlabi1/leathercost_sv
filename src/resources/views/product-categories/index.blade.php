@extends('layouts.app')

@section('title', 'Categorías de productos · LeatherCost SV')

@section('content')
    <div class="mb-6 flex flex-wrap items-center justify-between gap-4">
        <div>
            <h1 class="text-2xl font-semibold text-stone-900">Categorías de productos</h1>
            <p class="mt-1 text-sm text-stone-600">Agrupan productos y definen sus atributos.</p>
        </div>
        <div class="flex gap-3">
            <a href="{{ route('products.index') }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 transition hover:bg-stone-50">Productos</a>
            <a href="{{ route('product-categories.create') }}" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-amber-900">Nueva categoría</a>
        </div>
    </div>

    <div class="overflow-hidden rounded-lg border border-stone-200 bg-white">
        <table class="min-w-full divide-y divide-stone-200 text-sm">
            <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                <tr>
                    <th class="px-4 py-3">Nombre</th>
                    <th class="px-4 py-3">Descripción</th>
                    <th class="px-4 py-3 text-right">Productos</th>
                    <th class="px-4 py-3 text-right">Atributos</th>
                    <th class="px-4 py-3">Estado</th>
                    <th class="px-4 py-3 text-right">Acciones</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-stone-100">
                @forelse ($categories as $category)
                    <tr>
                        <td class="px-4 py-3 font-medium text-stone-900">{{ $category->name }}</td>
                        <td class="px-4 py-3 text-stone-600">{{ \Illuminate\Support\Str::limit($category->description, 80) ?: '—' }}</td>
                        <td class="px-4 py-3 text-right text-stone-600">{{ $category->products_count }}</td>
                        <td class="px-4 py-3 text-right text-stone-600">{{ $category->attributes_count }}</td>
                        <td class="px-4 py-3">
                            @if ($category->is_active)
                                <span class="rounded-full bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700">Activa</span>
                            @else
                                <span class="rounded-full bg-stone-100 px-2 py-1 text-xs font-medium text-stone-600">Inactiva</span>
                            @endif
                        </td>
                        <td class="px-4 py-3 text-right">
                            <div class="flex justify-end gap-3">
                                <a href="{{ route('product-categories.edit', $category) }}" class="text-stone-600 hover:text-stone-900">Editar</a>
                                <form method="POST" action="{{ route('product-categories.destroy', $category) }}" onsubmit="return confirm('¿Eliminar este registro?')">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-red-700 hover:text-red-900">Eliminar</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="px-4 py-10 text-center text-stone-500">No hay categorías de productos registradas.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    <div class="mt-4">{{ $categories->links() }}</div>
@endsection
