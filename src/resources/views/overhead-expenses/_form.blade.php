@php
    $expense = $expense ?? null;
    $editing = $expense !== null;
    $typeLabels = ['rent' => 'Alquiler', 'utilities' => 'Servicios', 'maintenance' => 'Mantenimiento', 'transport' => 'Transporte', 'machinery' => 'Maquinaria', 'supplies' => 'Insumos generales', 'other' => 'Otro'];
    $frequencyLabels = ['daily' => 'Diario', 'weekly' => 'Semanal', 'monthly' => 'Mensual', 'yearly' => 'Anual'];
@endphp

<div class="space-y-5">
    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="name" class="mb-1 block text-sm font-medium text-stone-700">Nombre</label>
            <input id="name" name="name" type="text" required value="{{ old('name', $expense?->name) }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="expense_type" class="mb-1 block text-sm font-medium text-stone-700">Tipo de gasto</label>
            <select id="expense_type" name="expense_type" required class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                @foreach ($typeLabels as $value => $label)
                    <option value="{{ $value }}" @selected(old('expense_type', $expense?->expense_type ?? 'other') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('expense_type') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="amount" class="mb-1 block text-sm font-medium text-stone-700">Monto del gasto</label>
            <input id="amount" name="amount" type="number" min="0" step="0.0001" required value="{{ old('amount', $expense?->amount) }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('amount') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div class="grid grid-cols-2 gap-4">
            <div>
                <label for="currency" class="mb-1 block text-sm font-medium text-stone-700">Moneda</label>
                <input id="currency" name="currency" type="text" maxlength="3" required value="{{ old('currency', $expense?->currency ?? 'USD') }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm uppercase focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                @error('currency') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
            <div>
                <label for="frequency" class="mb-1 block text-sm font-medium text-stone-700">Frecuencia</label>
                <select id="frequency" name="frequency" required class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                    @foreach ($frequencyLabels as $value => $label)
                        <option value="{{ $value }}" @selected(old('frequency', $expense?->frequency ?? 'monthly') === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                @error('frequency') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
            </div>
        </div>
        <div>
            <label for="effective_from" class="mb-1 block text-sm font-medium text-stone-700">Vigente desde</label>
            <input id="effective_from" name="effective_from" type="date" required value="{{ old('effective_from', $expense?->effective_from?->format('Y-m-d') ?? now()->toDateString()) }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('effective_from') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="effective_to" class="mb-1 block text-sm font-medium text-stone-700">Vigente hasta (opcional)</label>
            <input id="effective_to" name="effective_to" type="date" value="{{ old('effective_to', $expense?->effective_to?->format('Y-m-d')) }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('effective_to') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>
    <div>
        <label for="notes" class="mb-1 block text-sm font-medium text-stone-700">Notas</label>
        <textarea id="notes" name="notes" rows="2" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">{{ old('notes', $expense?->notes) }}</textarea>
        @error('notes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>
    <label class="flex items-center gap-2 text-sm font-medium text-stone-700">
        <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $expense?->is_active ?? true)) class="h-4 w-4 rounded border-stone-300 text-amber-800 focus:ring-amber-700">
        Gasto activo
    </label>
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">{{ $editing ? 'Actualizar gasto' : 'Guardar gasto' }}</button>
    <a href="{{ $editing ? route('overhead-expenses.show', $expense) : route('overhead-expenses.index') }}" class="text-sm text-stone-600 hover:text-stone-900">Cancelar</a>
</div>
