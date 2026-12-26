@php $version = $version ?? null; $editing = $version !== null; @endphp

<div class="space-y-5">
    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="yield_quantity" class="mb-1 block text-sm font-medium text-stone-700">Rendimiento (unidades producidas por lote)</label>
            <input id="yield_quantity" name="yield_quantity" type="number" min="0.0001" step="0.0001" required value="{{ old('yield_quantity', $version?->yield_quantity ?? 1) }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('yield_quantity') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="status" class="mb-1 block text-sm font-medium text-stone-700">Estado</label>
            <select id="status" name="status" class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                <option value="draft" @selected(old('status', $version?->status ?? 'draft') === 'draft')>Borrador</option>
                <option value="active" @selected(old('status', $version?->status) === 'active')>Activa</option>
                @if ($editing)
                    <option value="archived" @selected(old('status', $version?->status) === 'archived')>Archivada</option>
                @endif
            </select>
            <p class="mt-1 text-xs text-stone-500">Solo puede haber una versión activa por receta; al activar otra, la anterior se archiva.</p>
            @error('status') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>
    <div>
        <label for="notes" class="mb-1 block text-sm font-medium text-stone-700">Notas</label>
        <textarea id="notes" name="notes" rows="2" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">{{ old('notes', $version?->notes) }}</textarea>
        @error('notes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
</div>

<div class="mt-6 flex items-center gap-3">
    <button type="submit" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">{{ $editing ? 'Actualizar versión' : 'Crear versión' }}</button>
    <a href="{{ route('recipes.show', $recipe) }}" class="text-sm text-stone-600 hover:text-stone-900">Volver a la receta</a>
</div>
