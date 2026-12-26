@php
    $productCategory = $productCategory ?? null;
    $editing = $productCategory !== null;
@endphp

<div class="space-y-5">
    <div>
        <label for="name" class="mb-1 block text-sm font-medium text-stone-700">Nombre</label>
        <input id="name" name="name" type="text" required value="{{ old('name', $productCategory?->name) }}"
            class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div>
        <label for="description" class="mb-1 block text-sm font-medium text-stone-700">Descripción</label>
        <textarea id="description" name="description" rows="3"
            class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">{{ old('description', $productCategory?->description) }}</textarea>
        @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <label class="flex items-center gap-2 text-sm font-medium text-stone-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $productCategory?->is_active ?? true))
            class="h-4 w-4 rounded border-stone-300 text-amber-800 focus:ring-amber-700">
        Categoría activa
    </label>
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-amber-900">
        {{ $editing ? 'Actualizar categoría' : 'Guardar categoría' }}
    </button>
    <a href="{{ route('product-categories.index') }}" class="text-sm text-stone-600 hover:text-stone-900">Cancelar</a>
</div>
