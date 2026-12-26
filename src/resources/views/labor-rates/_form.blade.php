@php
    $laborRate = $laborRate ?? null;
    $editing = $laborRate !== null;
    $typeLabels = ['hour' => 'Por hora', 'minute' => 'Por minuto', 'piece' => 'Por pieza', 'operation' => 'Por operación'];
@endphp

<div class="space-y-5">
    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="name" class="mb-1 block text-sm font-medium text-stone-700">Nombre</label>
            <input id="name" name="name" type="text" required value="{{ old('name', $laborRate?->name) }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="rate_type" class="mb-1 block text-sm font-medium text-stone-700">Tipo de tarifa</label>
            <select id="rate_type" name="rate_type" required class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                @foreach ($typeLabels as $value => $label)
                    <option value="{{ $value }}" @selected(old('rate_type', $laborRate?->rate_type ?? 'hour') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('rate_type') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="rate_amount" class="mb-1 block text-sm font-medium text-stone-700">Monto</label>
            <input id="rate_amount" name="rate_amount" type="number" min="0" step="0.0001" required value="{{ old('rate_amount', $laborRate?->rate_amount) }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('rate_amount') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="currency" class="mb-1 block text-sm font-medium text-stone-700">Moneda</label>
            <input id="currency" name="currency" type="text" maxlength="3" required value="{{ old('currency', $laborRate?->currency ?? 'USD') }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm uppercase focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('currency') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="effective_from" class="mb-1 block text-sm font-medium text-stone-700">Vigente desde</label>
            <input id="effective_from" name="effective_from" type="date" required value="{{ old('effective_from', $laborRate?->effective_from?->format('Y-m-d') ?? now()->toDateString()) }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('effective_from') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="effective_to" class="mb-1 block text-sm font-medium text-stone-700">Vigente hasta (opcional)</label>
            <input id="effective_to" name="effective_to" type="date" value="{{ old('effective_to', $laborRate?->effective_to?->format('Y-m-d')) }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('effective_to') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>
    <label class="flex items-center gap-2 text-sm font-medium text-stone-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $laborRate?->is_active ?? true)) class="h-4 w-4 rounded border-stone-300 text-amber-800 focus:ring-amber-700">
        Tarifa activa
    </label>
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">{{ $editing ? 'Actualizar tarifa' : 'Guardar tarifa' }}</button>
    <a href="{{ route('labor-rates.index') }}" class="text-sm text-stone-600 hover:text-stone-900">Cancelar</a>
</div>
