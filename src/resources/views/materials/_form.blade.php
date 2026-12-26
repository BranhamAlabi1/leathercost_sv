@php
    $material = $material ?? null;
    $editing = $material !== null;
    $wasteLabels = [
        'percentage' => 'Porcentaje',
        'fixed' => 'Cantidad fija',
        'both' => 'Porcentaje y cantidad fija',
        'none' => 'Sin desperdicio',
    ];
@endphp

<div class="space-y-5">
    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="name" class="mb-1 block text-sm font-medium text-stone-700">Nombre</label>
            <input id="name" name="name" type="text" value="{{ old('name', $material?->name) }}" required
                class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="sku" class="mb-1 block text-sm font-medium text-stone-700">SKU / código</label>
            <input id="sku" name="sku" type="text" value="{{ old('sku', $material?->sku) }}"
                class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('sku') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="category_id" class="mb-1 block text-sm font-medium text-stone-700">Categoría</label>
            <select id="category_id" name="category_id"
                class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                <option value="">Sin categoría</option>
                @foreach ($categories as $category)
                    <option value="{{ $category->id }}" @selected((string) old('category_id', $material?->category_id) === (string) $category->id)>
                        {{ $category->name }}
                    </option>
                @endforeach
            </select>
            @error('category_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="flex items-end">
            <label class="flex items-center gap-2 text-sm font-medium text-stone-700">
                <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $material?->is_active ?? true))
                    class="h-4 w-4 rounded border-stone-300 text-amber-800 focus:ring-amber-700">
                Material activo
            </label>
        </div>
    </div>

    <div>
        <label for="description" class="mb-1 block text-sm font-medium text-stone-700">Descripción</label>
        <textarea id="description" name="description" rows="3"
            class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">{{ old('description', $material?->description) }}</textarea>
        @error('description') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 rounded-lg border border-stone-200 bg-stone-50 p-4 md:grid-cols-2">
        <div>
            <label for="purchase_unit_id" class="mb-1 block text-sm font-medium text-stone-700">Unidad de compra</label>
            <select id="purchase_unit_id" name="purchase_unit_id" required
                class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                <option value="">Selecciona una unidad</option>
                @foreach ($units as $unit)
                    <option value="{{ $unit->id }}" @selected((string) old('purchase_unit_id', $material?->purchase_unit_id) === (string) $unit->id)>
                        {{ $unit->symbol }} — {{ $unit->name }} ({{ $unit->dimension }}){{ $unit->is_active ? '' : ' · inactiva' }}
                    </option>
                @endforeach
            </select>
            @error('purchase_unit_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="usage_unit_id" class="mb-1 block text-sm font-medium text-stone-700">Unidad de consumo</label>
            <select id="usage_unit_id" name="usage_unit_id" required
                class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                <option value="">Selecciona una unidad</option>
                @foreach ($units as $unit)
                    <option value="{{ $unit->id }}" @selected((string) old('usage_unit_id', $material?->usage_unit_id) === (string) $unit->id)>
                        {{ $unit->symbol }} — {{ $unit->name }} ({{ $unit->dimension }}){{ $unit->is_active ? '' : ' · inactiva' }}
                    </option>
                @endforeach
            </select>
            @error('usage_unit_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <p class="text-xs text-stone-500 md:col-span-2">
            Ambas unidades deben pertenecer a la misma dimensión (por ejemplo, área o longitud). El factor de conversión se calcula automáticamente.
        </p>
    </div>

    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="waste_method" class="mb-1 block text-sm font-medium text-stone-700">Método de desperdicio</label>
            <select id="waste_method" name="waste_method" required
                class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                @foreach ($wasteLabels as $value => $label)
                    <option value="{{ $value }}" @selected(old('waste_method', $material?->waste_method ?? 'percentage') === $value)>
                        {{ $label }}
                    </option>
                @endforeach
            </select>
            @error('waste_method') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div>
            <label for="default_waste_percentage" class="mb-1 block text-sm font-medium text-stone-700">Porcentaje de desperdicio (%)</label>
            <input id="default_waste_percentage" name="default_waste_percentage" type="number" min="0" max="100" step="0.0001"
                value="{{ old('default_waste_percentage', $material?->default_waste_percentage ?? 0) }}"
                class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('default_waste_percentage') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>

        <div class="md:col-span-2">
            <label for="default_waste_quantity" class="mb-1 block text-sm font-medium text-stone-700">Cantidad fija de desperdicio (unidades de consumo)</label>
            <input id="default_waste_quantity" name="default_waste_quantity" type="number" min="0" step="0.000001"
                value="{{ old('default_waste_quantity', $material?->default_waste_quantity ?? 0) }}"
                class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('default_waste_quantity') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    @unless ($editing)
        <div class="grid gap-5 rounded-lg border border-stone-200 bg-stone-50 p-4 md:grid-cols-2">
            <div class="md:col-span-2">
                <h2 class="text-sm font-semibold text-stone-800">Precio inicial (opcional)</h2>
                <p class="mt-1 text-xs text-stone-500">Se registrará en el historial de precios como precio de compra por la unidad de compra elegida.</p>
            </div>
            <div>
                <label for="purchase_price" class="mb-1 block text-sm font-medium text-stone-700">Precio de compra ($)</label>
                <input id="purchase_price" name="purchase_price" type="number" min="0" step="0.0001" value="{{ old('purchase_price') }}"
                    class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                @error('purchase_price') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="effective_at" class="mb-1 block text-sm font-medium text-stone-700">Vigente desde</label>
                <input id="effective_at" name="effective_at" type="datetime-local"
                    value="{{ old('effective_at', now()->format('Y-m-d\TH:i')) }}"
                    class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                @error('effective_at') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>
    @endunless
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white transition hover:bg-amber-900">
        {{ $editing ? 'Actualizar material' : 'Guardar material' }}
    </button>
    <a href="{{ $editing ? route('materials.show', $material) : route('materials.index') }}" class="text-sm text-stone-600 hover:text-stone-900">
        Cancelar
    </a>
</div>
