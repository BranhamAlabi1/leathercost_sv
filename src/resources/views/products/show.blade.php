@extends('layouts.app')

@section('title', $product->name.' · Productos · LeatherCost SV')

@section('content')
    <div class="mb-6 flex flex-wrap items-start justify-between gap-4">
        <div>
            <a href="{{ route('products.index') }}" class="text-sm text-stone-500 hover:text-stone-800">← Volver a productos</a>
            <h1 class="mt-2 text-2xl font-semibold text-stone-900">{{ $product->name }}</h1>
            <p class="mt-1 text-sm text-stone-600">{{ $product->category?->name ?? 'Sin categoría' }}</p>
        </div>
        <div class="flex items-center gap-3">
            <a href="{{ route('products.edit', $product) }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 transition hover:bg-stone-50">Editar</a>
            <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('¿Eliminar este registro?')">
                @csrf
                @method('DELETE')
                <button type="submit" class="rounded-md border border-red-200 bg-white px-4 py-2 text-sm font-medium text-red-700 transition hover:bg-red-50">Eliminar</button>
            </form>
        </div>
    </div>

    <section class="rounded-lg border border-stone-200 bg-white p-5">
        <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-500">Datos del producto</h2>
        <dl class="mt-4 grid gap-4 text-sm sm:grid-cols-2">
            <div>
                <dt class="text-stone-500">SKU / código</dt>
                <dd class="mt-0.5 font-medium text-stone-900">{{ $product->sku ?: '—' }}</dd>
            </div>
            <div>
                <dt class="text-stone-500">Unidad base</dt>
                <dd class="mt-0.5 font-medium text-stone-900">
                    {{ $product->baseUnit ? $product->baseUnit->name.' ('.$product->baseUnit->symbol.')' : '—' }}
                </dd>
            </div>
            <div>
                <dt class="text-stone-500">Estado</dt>
                <dd class="mt-0.5 font-medium {{ $product->is_active ? 'text-emerald-700' : 'text-stone-600' }}">
                    {{ $product->is_active ? 'Activo' : 'Inactivo' }}
                </dd>
            </div>
            @if ($product->description)
                <div class="sm:col-span-2">
                    <dt class="text-stone-500">Descripción</dt>
                    <dd class="mt-0.5 whitespace-pre-line text-stone-800">{{ $product->description }}</dd>
                </div>
            @endif
            @if (! empty($product->attributes))
                <div class="sm:col-span-2">
                    <dt class="text-stone-500">Atributos generales</dt>
                    <dd class="mt-2 flex flex-wrap gap-2">
                        @foreach ($product->attributes as $key => $value)
                            <span class="rounded-full bg-stone-100 px-3 py-1 text-xs text-stone-700">{{ $key }}: {{ is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : (is_bool($value) ? ($value ? 'Sí' : 'No') : $value) }}</span>
                        @endforeach
                    </dd>
                </div>
            @endif
        </dl>
    </section>

    <section class="mt-6 rounded-lg border border-stone-200 bg-white">
        <div class="flex items-center justify-between gap-4 border-b border-stone-200 px-5 py-4">
            <div>
                <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-500">Variantes</h2>
                <p class="mt-1 text-xs text-stone-500">Combinaciones vendibles del producto (color, talla, etc.).</p>
            </div>
            <a href="{{ route('products.variants.create', $product) }}" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-amber-900">Nueva variante</a>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full divide-y divide-stone-200 text-sm">
                <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                    <tr>
                        <th class="px-4 py-3">Variante</th>
                        <th class="px-4 py-3">SKU</th>
                        <th class="px-4 py-3">Atributos</th>
                        <th class="px-4 py-3">Estado</th>
                        <th class="px-4 py-3 text-right">Acciones</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-stone-100">
                    @forelse ($variants as $variant)
                        <tr>
                            <td class="px-4 py-3 font-medium text-stone-900">{{ $variant->name }}</td>
                            <td class="px-4 py-3 text-stone-600">{{ $variant->sku ?: '—' }}</td>
                            <td class="px-4 py-3">
                                <div class="flex flex-wrap gap-1">
                                    @forelse ($variant->attributes ?? [] as $key => $value)
                                        <span class="rounded-full bg-stone-100 px-2 py-0.5 text-xs text-stone-700">
                                            {{ $key }}: {{ is_array($value) ? json_encode($value, JSON_UNESCAPED_UNICODE) : (is_bool($value) ? ($value ? 'Sí' : 'No') : $value) }}
                                        </span>
                                    @empty
                                        <span class="text-stone-500">—</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-4 py-3">
                                @if ($variant->is_active)
                                    <span class="rounded-full bg-emerald-50 px-2 py-1 text-xs font-medium text-emerald-700">Activa</span>
                                @else
                                    <span class="rounded-full bg-stone-100 px-2 py-1 text-xs font-medium text-stone-600">Inactiva</span>
                                @endif
                            </td>
                            <td class="px-4 py-3 text-right">
                                <div class="flex justify-end gap-3">
                                    <a href="{{ route('products.variants.edit', [$product, $variant]) }}" class="text-stone-600 hover:text-stone-900">Editar</a>
                                    <form method="POST" action="{{ route('products.variants.destroy', [$product, $variant]) }}" onsubmit="return confirm('¿Eliminar este registro?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="text-red-700 hover:text-red-900">Eliminar</button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-8 text-center text-stone-500">Este producto aún no tiene variantes.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
