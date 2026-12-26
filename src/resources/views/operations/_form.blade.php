@php $operation = $operation ?? null; $editing = $operation !== null; @endphp

<div class="space-y-5">
    <div>
        <label for="name" class="mb-1 block text-sm font-medium text-stone-700">Nombre</label>
        <input id="name" name="name" type="text" required value="{{ old('name', $operation?->name) }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
        @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="description" class="mb-1 block text-sm font-medium text-stone-700">Descripción</label>
        <textarea id="description" name="description" rows="3" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">{{ old('description', $operation?->description) }}</textarea>
        @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <div>
        <label for="default_duration_minutes" class="mb-1 block text-sm font-medium text-stone-700">Duración por defecto (minutos)</label>
        <input id="default_duration_minutes" name="default_duration_minutes" type="number" min="0" step="0.001" value="{{ old('default_duration_minutes', $operation?->default_duration_minutes) }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
        @error('default_duration_minutes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <label class="flex items-center gap-2 text-sm font-medium text-stone-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $operation?->is_active ?? true)) class="h-4 w-4 rounded border-stone-300 text-amber-800 focus:ring-amber-700">
        Operación activa
    </label>
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">{{ $editing ? 'Actualizar operación' : 'Guardar operación' }}</button>
    <a href="{{ route('operations.index') }}" class="text-sm text-stone-600 hover:text-stone-900">Cancelar</a>
</div>
