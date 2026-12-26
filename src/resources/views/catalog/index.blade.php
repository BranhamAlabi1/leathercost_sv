@extends('layouts.app')

@section('title', 'Catálogo de productos · LeatherCost SV')

@section('content')
    <div class="leather-hero mb-8 rounded-xl border border-stone-200 bg-white p-6 sm:p-10">
        <div class="flex flex-wrap items-center justify-between gap-6">
            <div>
                <p class="inline-flex items-center gap-2 rounded-full border border-amber-700 px-3 py-1 text-[11px] font-semibold uppercase tracking-[0.22em] text-amber-800">
                    <span class="h-1.5 w-1.5 rounded-full bg-amber-800"></span>
                    LeatherCost SV
                </p>
                <h1 class="mt-3 text-3xl font-semibold tracking-tight text-stone-900 sm:text-4xl">Catálogo de productos</h1>
                <p class="mt-3 max-w-2xl text-sm leading-relaxed text-stone-600">
                    Empieza por un producto: define sus materiales, receta, mano de obra y gastos indirectos para conocer su costo real y sus precios sugeridos.
                </p>
            </div>
            <div class="flex flex-wrap gap-3">
                <a href="{{ route('products.create') }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Nuevo producto</a>
                <a href="{{ route('guide.index') }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Cómo usar</a>
                <a href="{{ route('cost-calculations.create') }}" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">Calcular costo</a>
            </div>
        </div>
    </div>

    @if ($products->isEmpty())
        <div class="rounded-lg border border-dashed border-stone-300 bg-white px-6 py-14 text-center">
            <h2 class="text-lg font-semibold text-stone-900">Tu catálogo está vacío</h2>
            <p class="mx-auto mt-2 max-w-md text-sm text-stone-600">
                Crea tu primer producto, agrégale una imagen y arma su receta para comenzar a calcular costos y precios.
            </p>
            <div class="mt-5 flex justify-center gap-3">
                <a href="{{ route('products.create') }}" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">Crear producto</a>
                <a href="{{ route('recipes.index') }}" class="rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 hover:bg-stone-50">Ver recetas</a>
            </div>
        </div>
    @else
        <div class="grid gap-6 sm:grid-cols-2 lg:grid-cols-3">
            @foreach ($products as $product)
                @php
                    $cover = $product->media->firstWhere('is_primary', true) ?? $product->media->first();
                    $latest = $latestCalculations->get($product->id);
                @endphp
                <article class="product-card flex flex-col overflow-hidden rounded-xl border border-stone-200 bg-white">
                    <div class="relative aspect-[4/3] overflow-hidden bg-stone-100">
                        <div class="absolute inset-x-0 top-0 z-10 h-1 bg-gradient-to-r from-amber-700 via-amber-500 to-amber-700 opacity-80"></div>
                        @if ($cover)
                            <img src="{{ asset('storage/'.$cover->file_path) }}" alt="{{ $cover->alt_text ?: $product->name }}" class="h-full w-full object-cover">
                        @else
                            <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-stone-100 to-stone-200">
                                <span class="font-serif text-4xl font-semibold text-stone-400">{{ mb_strtoupper(mb_substr($product->name, 0, 2)) }}</span>
                            </div>
                        @endif
                    </div>
                    <div class="flex flex-1 flex-col p-4">
                        <div class="flex items-start justify-between gap-2">
                            <div>
                                <h2 class="font-semibold text-stone-900">{{ $product->name }}</h2>
                                <p class="text-xs text-stone-500">{{ $product->category?->name ?? 'Sin categoría' }} @if ($product->sku) · {{ $product->sku }} @endif</p>
                            </div>
                            @if ($product->is_active)
                                <span class="rounded-full bg-emerald-50 px-2 py-0.5 text-xs font-medium text-emerald-700">Activo</span>
                            @endif
                        </div>

                        @if ($product->description)
                            <p class="mt-2 text-sm text-stone-600">{{ \Illuminate\Support\Str::limit($product->description, 110) }}</p>
                        @endif

                        @if ($product->variants->isNotEmpty())
                            <div class="mt-3 flex flex-wrap gap-1">
                                @foreach ($product->variants->take(4) as $variant)
                                    <span class="rounded-full bg-stone-100 px-2 py-0.5 text-xs text-stone-600">{{ $variant->name }}</span>
                                @endforeach
                                @if ($product->variants->count() > 4)
                                    <span class="px-1 text-xs text-stone-500">+{{ $product->variants->count() - 4 }}</span>
                                @endif
                            </div>
                        @endif

                        <div class="mt-4 border-t border-stone-100 pt-3 text-sm">
                            @if ($latest)
                                <div class="flex items-center justify-between gap-2">
                                    <span class="text-stone-500">Costo unitario</span>
                                    <span class="font-semibold text-stone-900">{{ \App\Support\Money::format($latest->unit_cost) }}</span>
                                </div>
                                <div class="mt-1 flex items-center justify-between gap-2 text-xs text-stone-600">
                                    <span>Detalle</span>
                                    <span>{{ $latest->suggested_retail_price !== null ? \App\Support\Money::format($latest->suggested_retail_price) : '—' }}</span>
                                </div>
                                <div class="mt-0.5 flex items-center justify-between gap-2 text-xs text-stone-600">
                                    <span>Mayoreo</span>
                                    <span>{{ $latest->suggested_wholesale_price !== null ? \App\Support\Money::format($latest->suggested_wholesale_price) : '—' }}</span>
                                </div>
                            @else
                                <p class="text-xs text-stone-500">Sin cálculo de costo todavía.</p>
                            @endif
                        </div>

                        <div class="mt-4 flex items-center gap-3 text-sm">
                            <a href="{{ route('products.show', $product) }}" class="rounded-md bg-amber-800 px-3 py-1.5 font-medium text-white hover:bg-amber-900">Ver producto</a>
                            <a href="{{ route('cost-calculations.create') }}" class="text-stone-600 hover:text-stone-900">Calcular</a>
                        </div>
                    </div>
                </article>
            @endforeach
        </div>
        <div class="mt-6">{{ $products->links() }}</div>
    @endif
@endsection
