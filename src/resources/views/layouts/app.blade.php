<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#120b07">
    <title>@yield('title', 'LeatherCost SV')</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="flex min-h-screen flex-col antialiased">
    <header class="site-header">
        <div class="mx-auto flex max-w-6xl flex-wrap items-center justify-between gap-x-6 gap-y-3 px-4 py-4 sm:px-6">
            <a href="{{ route('catalog.index') }}" class="group flex items-center gap-3" aria-label="LeatherCost SV - Ir al catálogo">
                <span class="brand-mark" aria-hidden="true">LC</span>
                <span class="flex flex-col leading-none">
                    <span class="font-serif text-xl font-semibold tracking-tight text-stone-900">LeatherCost <span class="text-amber-800">SV</span></span>
                    <span class="mt-1.5 text-[10px] font-semibold uppercase tracking-[0.28em] text-stone-500">Artesanía · Costos</span>
                </span>
            </a>

            <nav class="flex flex-wrap items-center gap-1 text-sm font-medium" aria-label="Navegación principal">
                <a href="{{ route('catalog.index') }}" class="nav-link {{ request()->routeIs('catalog.*') ? 'is-active' : '' }}" @if (request()->routeIs('catalog.*')) aria-current="page" @endif>Catálogo</a>
                <a href="{{ route('material-categories.index') }}" class="nav-link {{ request()->routeIs('material-categories.*') ? 'is-active' : '' }}" @if (request()->routeIs('material-categories.*')) aria-current="page" @endif>Categorías</a>
                <a href="{{ route('materials.index') }}" class="nav-link {{ request()->routeIs('materials.*') ? 'is-active' : '' }}" @if (request()->routeIs('materials.*')) aria-current="page" @endif>Materiales</a>
                <a href="{{ route('products.index') }}" class="nav-link {{ request()->routeIs('products.*', 'product-variants.*', 'product-categories.*') ? 'is-active' : '' }}" @if (request()->routeIs('products.*', 'product-variants.*', 'product-categories.*')) aria-current="page" @endif>Productos</a>
                <a href="{{ route('recipes.index') }}" class="nav-link {{ request()->routeIs('recipes.*', 'recipe-versions.*', 'operations.*', 'labor-rates.*') ? 'is-active' : '' }}" @if (request()->routeIs('recipes.*', 'recipe-versions.*', 'operations.*', 'labor-rates.*')) aria-current="page" @endif>Recetas</a>
                <a href="{{ route('cost-calculations.index') }}" class="nav-link {{ request()->routeIs('cost-calculations.*', 'overhead-expenses.*', 'pricing-rules.*') ? 'is-active' : '' }}" @if (request()->routeIs('cost-calculations.*', 'overhead-expenses.*', 'pricing-rules.*')) aria-current="page" @endif>Costos</a>
                <a href="{{ route('guide.index') }}" class="nav-guide {{ request()->routeIs('guide.*') ? 'is-active' : '' }}" @if (request()->routeIs('guide.*')) aria-current="page" @endif>Cómo usar</a>
            </nav>
        </div>
    </header>

    <main class="mx-auto w-full max-w-6xl flex-1 px-4 py-8 sm:px-6 lg:py-10">
        @if (session('status'))
            <div class="mb-6 rounded-lg border border-emerald-200 border-l-4 border-l-emerald-500 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 shadow-lg">
                {{ session('status') }}
            </div>
        @endif

        @if (session('error'))
            <div class="mb-6 rounded-lg border border-red-200 border-l-4 border-l-red-500 bg-red-50 px-4 py-3 text-sm text-red-800 shadow-lg">
                {{ session('error') }}
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="mx-auto mt-8 w-full max-w-6xl px-4 pb-8 sm:px-6">
        <div class="stitch-rule"></div>
        <p class="mt-5 text-center text-xs tracking-wide text-stone-500">LeatherCost SV · Costos claros para talleres de cuero</p>
    </footer>
</body>
</html>
