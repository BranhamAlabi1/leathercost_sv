<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'LeatherCost SV')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-stone-100 text-stone-800 antialiased">
    <header class="border-b border-stone-200 bg-white">
        <div class="mx-auto flex max-w-5xl items-center justify-between px-4 py-4">
            <a href="{{ route('catalog.index') }}" class="text-lg font-semibold tracking-tight text-stone-900">LeatherCost SV</a>
            <nav class="flex flex-wrap items-center gap-x-4 gap-y-1 text-sm font-medium">
                <a href="{{ route('catalog.index') }}" class="text-stone-600 transition hover:text-stone-900">Catálogo</a>
                <a href="{{ route('material-categories.index') }}" class="text-stone-600 transition hover:text-stone-900">Categorías</a>
                <a href="{{ route('materials.index') }}" class="text-stone-600 transition hover:text-stone-900">Materiales</a>
                <a href="{{ route('products.index') }}" class="text-stone-600 transition hover:text-stone-900">Productos</a>
                <a href="{{ route('recipes.index') }}" class="text-stone-600 transition hover:text-stone-900">Recetas</a>
                <a href="{{ route('cost-calculations.index') }}" class="text-amber-800 transition hover:text-amber-950">Costos</a>
                <a href="{{ route('guide.index') }}" class="rounded-md border border-stone-300 px-2 py-1 text-stone-600 transition hover:bg-stone-50 hover:text-stone-900">Cómo usar</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto max-w-5xl px-4 py-8">
        @if (session('status'))
            <div class="mb-6 rounded-lg border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>
</body>
</html>
