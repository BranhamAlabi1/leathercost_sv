@extends('layouts.app')

@section('title', 'Nuevo cálculo de costo · LeatherCost SV')

@section('content')
    <div class="mb-6">
        <a href="{{ route('cost-calculations.index') }}" class="text-sm text-stone-500 hover:text-stone-800">← Volver al historial</a>
        <h1 class="mt-2 text-2xl font-semibold text-stone-900">Nuevo cálculo de costo</h1>
        <p class="mt-1 text-sm text-stone-600">Usa una versión de receta, la cantidad a producir y las reglas de precio del canal.</p>
    </div>

    <form method="POST" action="{{ route('cost-calculations.store') }}" class="rounded-lg border border-stone-200 bg-white p-6">
        @csrf
        <div class="space-y-5">
            <div>
                <label for="recipe_version_id" class="mb-1 block text-sm font-medium text-stone-700">Versión de receta</label>
                <select id="recipe_version_id" name="recipe_version_id" required class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                    <option value="">Selecciona una versión</option>
                    @foreach ($versions as $version)
                        <option value="{{ $version->id }}" @selected((string) old('recipe_version_id') === (string) $version->id)>
                            {{ $version->recipe?->name }} · v{{ $version->version_number }} ({{ ['draft' => 'borrador', 'active' => 'activa', 'archived' => 'archivada'][$version->status] ?? $version->status }}) — {{ $version->recipe?->product?->name ?? 'Sin producto' }}@if ($version->recipe?->variant) · {{ $version->recipe->variant->name }}@endif · rendimiento {{ rtrim(rtrim(number_format((float) $version->yield_quantity, 4, '.', ''), '0'), '.') }}
                        </option>
                    @endforeach
                </select>
                @if ($versions->isEmpty())
                    <p class="mt-1 text-xs text-amber-700">No hay versiones de receta. <a href="{{ route('recipes.index') }}" class="underline">Crea una receta y su versión</a>.</p>
                @endif
                @error('recipe_version_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>

            <div class="grid gap-5 md:grid-cols-3">
                <div>
                    <label for="quantity" class="mb-1 block text-sm font-medium text-stone-700">Cantidad a producir</label>
                    <input id="quantity" name="quantity" type="number" min="0.0001" step="0.0001" required value="{{ old('quantity', 1) }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                    @error('quantity') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="retail_pricing_rule_id" class="mb-1 block text-sm font-medium text-stone-700">Regla de precio detalle</label>
                    <select id="retail_pricing_rule_id" name="retail_pricing_rule_id" class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                        <option value="">Usar regla predeterminada</option>
                        @foreach ($retailRules as $rule)
                            <option value="{{ $rule->id }}" @selected((string) old('retail_pricing_rule_id') === (string) $rule->id)>{{ $rule->name }} · {{ ['markup' => 'markup', 'margin' => 'margen', 'fixed_price' => 'precio fijo'][$rule->pricing_method] }} {{ $rule->pricing_method === 'fixed_price' ? '$'.number_format((float) $rule->fixed_amount, 4) : rtrim(rtrim(number_format((float) $rule->percentage, 4, '.', ''), '0'), '.').'%' }}</option>
                        @endforeach
                    </select>
                    @error('retail_pricing_rule_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
                <div>
                    <label for="wholesale_pricing_rule_id" class="mb-1 block text-sm font-medium text-stone-700">Regla de precio mayoreo</label>
                    <select id="wholesale_pricing_rule_id" name="wholesale_pricing_rule_id" class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                        <option value="">Usar regla predeterminada</option>
                        @foreach ($wholesaleRules as $rule)
                            <option value="{{ $rule->id }}" @selected((string) old('wholesale_pricing_rule_id') === (string) $rule->id)>{{ $rule->name }} · {{ ['markup' => 'markup', 'margin' => 'margen', 'fixed_price' => 'precio fijo'][$rule->pricing_method] }} {{ $rule->pricing_method === 'fixed_price' ? '$'.number_format((float) $rule->fixed_amount, 4) : rtrim(rtrim(number_format((float) $rule->percentage, 4, '.', ''), '0'), '.').'%' }}</option>
                        @endforeach
                    </select>
                    @error('wholesale_pricing_rule_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                </div>
            </div>

            <div>
                <label for="notes" class="mb-1 block text-sm font-medium text-stone-700">Notas (opcional)</label>
                <textarea id="notes" name="notes" rows="2" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">{{ old('notes') }}</textarea>
                @error('notes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>

        <div class="mt-8 flex items-center gap-3">
            <button type="submit" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">Calcular costo</button>
            <a href="{{ route('cost-calculations.index') }}" class="text-sm text-stone-600 hover:text-stone-900">Cancelar</a>
        </div>
    </form>
@endsection
