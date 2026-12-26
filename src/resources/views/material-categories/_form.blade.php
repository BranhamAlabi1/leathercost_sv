@php($editing = $materialCategory !== null)

<form
    action="{{ $editing ? route('material-categories.update', $materialCategory) : route('material-categories.store') }}"
    method="POST"
    class="space-y-6 rounded-lg border border-stone-200 bg-white p-6 shadow-sm"
>
    @csrf
    @if ($editing)
        @method('PUT')
    @endif

    <div>
        <label for="name" class="block text-sm font-medium text-stone-700">Nombre</label>
        <input
            id="name"
            name="name"
            type="text"
            value="{{ old('name', $materialCategory->name ?? '') }}"
            maxlength="120"
            required
            class="mt-1 block w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 shadow-sm focus:border-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-600/20"
        >
        @error('name')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div>
        <label for="description" class="block text-sm font-medium text-stone-700">Descripción</label>
        <textarea
            id="description"
            name="description"
            rows="3"
            maxlength="2000"
            class="mt-1 block w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm text-stone-900 shadow-sm focus:border-amber-600 focus:outline-none focus:ring-2 focus:ring-amber-600/20"
        >{{ old('description', $materialCategory->description ?? '') }}</textarea>
        @error('description')
            <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
        @enderror
    </div>

    <div class="flex items-center gap-2">
        <input type="hidden" name="is_active" value="0">
        <input
            id="is_active"
            name="is_active"
            type="checkbox"
            value="1"
            @checked(old('is_active', $materialCategory->is_active ?? true))
            class="h-4 w-4 rounded border-stone-300 text-amber-700 focus:ring-amber-600"
        >
        <label for="is_active" class="text-sm font-medium text-stone-700">Categoría activa</label>
    </div>

    <div class="flex items-center gap-3 border-t border-stone-200 pt-4">
        <button type="submit" class="inline-flex items-center rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-amber-900">
            Guardar categoría
        </button>
        <a href="{{ route('material-categories.index') }}" class="inline-flex items-center rounded-md border border-stone-300 bg-white px-4 py-2 text-sm font-medium text-stone-700 transition hover:bg-stone-50">
            Cancelar
        </a>
    </div>
</form>
