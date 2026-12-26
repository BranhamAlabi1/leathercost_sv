@php
    $variant = $variant ?? null;
    $editing = $variant !== null;
    $attributesJson = old('attributes', $variant ? json_encode($variant->attributes ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '');
@endphp

<div class="space-y-5">
    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="name" class="mb-1 block text-sm font-medium text-stone-700">Nombre de la variante</label>
            <input id="name" name="name" type="text" required value="{{ old('name', $variant?->name) }}" placeholder="Ej. Negro / M"
                class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="sku" class="mb-1 block text-sm font-medium text-stone-700">SKU / código</label>
            <input id="sku" name="sku" type="text" value="{{ old('sku', $variant?->sku) }}"
                class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('sku') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="attributes" class="mb-1 block text-sm font-medium text-stone-700">Atributos de la variante (JSON opcional)</label>
        <textarea id="attributes" name="attributes" rows="4" placeholder='{"color": "negro", "talla": "M"}'
            class="w-full rounded-md border border-stone-300 font-mono px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">{{ $attributesJson }}</textarea>
        <p class="mt-1 text-xs text-stone-500">Debe ser un objeto JSON con pares clave/valor.</p>
        @error('attributes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <label class="flex items-center gap-2 text-sm font-medium text-stone-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $variant?->is_active ?? true))
            class="h-4 w-4 rounded border-stone-300 text-amber-800 focus:ring-amber-700">
        Variante activa
    </label>
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-amber-900">
        {{ $editing ? 'Actualizar variante' : 'Guardar variante' }}
    </button>
    <a href="{{ route('products.show', $product) }}" class="text-sm text-stone-600 hover:text-stone-900">Cancelar</a>
</div>
