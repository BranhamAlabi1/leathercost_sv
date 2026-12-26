@php
    $product = $product ?? null;
    $editing = $product !== null;
    $defaultUnit = $units->firstWhere('symbol', 'ud');
    $selectedUnit = old('base_unit_id', $product?->base_unit_id ?? $defaultUnit?->id);
    $attributesJson = old('attributes', $product ? json_encode($product->attributes ?? [], JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE) : '');
@endphp

<div class="space-y-5">
    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="name" class="mb-1 block text-sm font-medium text-stone-700">Nombre</label>
            <input id="name" name="name" type="text" required value="{{ old('name', $product?->name) }}"
                class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="sku" class="mb-1 block text-sm font-medium text-stone-700">SKU / código</label>
            <input id="sku" name="sku" type="text" value="{{ old('sku', $product?->sku) }}"
                class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('sku') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="category_id" class="mb-1 block text-sm font-medium text-stone-700">Categoría</label>
            <select id="category_id" name="category_id"
                class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                <option value="">Sin categoría</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $product?->category_id) === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="base_unit_id" class="mb-1 block text-sm font-medium text-stone-700">Unidad base</label>
            <select id="base_unit_id" name="base_unit_id"
                class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                <option value="">Sin unidad base</option>
                @foreach ($units as $unit)
                    <option value="{{ $unit->id }}" @selected((string) $selectedUnit === (string) $unit->id)>
                        {{ $unit->symbol }} — {{ $unit->name }} ({{ $unit->dimension }})
                    </option>
                @endforeach
            </select>
            @error('base_unit_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="description" class="mb-1 block text-sm font-medium text-stone-700">Descripción</label>
        <textarea id="description" name="description" rows="3"
            class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">{{ old('description', $product?->description) }}</textarea>
        @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="attributes" class="mb-1 block text-sm font-medium text-stone-700">Atributos generales (JSON opcional)</label>
        <textarea id="attributes" name="attributes" rows="4" placeholder='{"material": "cuero", "linea": "clasica"}'
            class="w-full rounded-md border border-stone-300 font-mono px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">{{ $attributesJson }}</textarea>
        <p class="mt-1 text-xs text-stone-500">Debe ser un objeto JSON con pares clave/valor.</p>
        @error('attributes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <label class="flex items-center gap-2 text-sm font-medium text-stone-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $product?->is_active ?? true))
            class="h-4 w-4 rounded border-stone-300 text-amber-800 focus:ring-amber-700">
        Producto activo
    </label>
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-amber-900">
        {{ $editing ? 'Actualizar producto' : 'Guardar producto' }}
    </button>
    <a href="{{ $editing ? route('products.show', $product) : route('products.index') }}" class="text-sm text-stone-600 hover:text-stone-900">Cancelar</a>
</div>
