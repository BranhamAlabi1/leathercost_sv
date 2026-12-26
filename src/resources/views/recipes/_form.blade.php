@php $recipe = $recipe ?? null; $editing = $recipe !== null; @endphp

<div class="space-y-5">
    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="name" class="mb-1 block text-sm font-medium text-stone-700">Nombre de la receta</label>
            <input id="name" name="name" type="text" required value="{{ old('name', $recipe?->name) }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="product_id" class="mb-1 block text-sm font-medium text-stone-700">Producto</label>
            <select id="product_id" name="product_id" class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                <option value="">Sin producto</option>
                @foreach ($products as $product)
                    <option value="{{ $product->id }}" @selected((string) old('product_id', $recipe?->product_id) === (string) $product->id)>{{ $product->name }}</option>
                @endforeach
            </select>
            @error('product_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="product_variant_id" class="mb-1 block text-sm font-medium text-stone-700">Variante (opcional)</label>
            <select id="product_variant_id" name="product_variant_id" class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                <option value="">Sin variante (aplica al producto)</option>
                @foreach ($variants as $variant)
                    <option value="{{ $variant->id }}" @selected((string) old('product_variant_id', $recipe?->product_variant_id) === (string) $variant->id)>{{ $variant->product?->name }} — {{ $variant->name }}</option>
                @endforeach
            </select>
            <p class="mt-1 text-xs text-stone-500">La variante debe pertenecer al producto seleccionado.</p>
            @error('product_variant_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>
    <div>
        <label for="description" class="mb-1 block text-sm font-medium text-stone-700">Descripción</label>
        <textarea id="description" name="description" rows="3" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-700">{{ old('description', $recipe?->description) }}</textarea>
        @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div class="flex flex-wrap gap-6">
        <label class="flex items-center gap-2 text-sm font-medium text-stone-700">
            <input type="checkbox" name="is_reusable" value="1" @checked(old('is_reusable', $recipe?->is_reusable ?? true)) class="h-4 w-4 rounded border-stone-300 text-amber-800 focus:ring-amber-700">
            Receta reutilizable
        </label>
        <label class="flex items-center gap-2 text-sm font-medium text-stone-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $recipe?->is_active ?? true)) class="h-4 w-4 rounded border-stone-300 text-amber-800 focus:ring-amber-700">
            Receta activa
        </label>
    </div>
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">{{ $editing ? 'Actualizar receta' : 'Guardar receta' }}</button>
    <a href="{{ $editing ? route('recipes.show', $recipe) : route('recipes.index') }}" class="text-sm text-stone-600 hover:text-stone-900">Cancelar</a>
</div>
