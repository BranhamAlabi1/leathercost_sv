@php
    $pricingRule = $pricingRule ?? null;
    $editing = $pricingRule !== null;
    $channelLabels = ['retail' => 'Detalle', 'wholesale' => 'Mayoreo'];
    $methodLabels = ['markup' => 'Markup (ganancia sobre costo)', 'margin' => 'Margen (porcentaje del precio de venta)', 'fixed_price' => 'Precio fijo'];
@endphp

<div class="space-y-5">
    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="name" class="mb-1 block text-sm font-medium text-stone-700">Nombre</label>
            <input id="name" name="name" type="text" required value="{{ old('name', $pricingRule?->name) }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('name') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="sales_channel" class="mb-1 block text-sm font-medium text-stone-700">Canal de venta</label>
            <select id="sales_channel" name="sales_channel" required class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                @foreach ($channelLabels as $value => $label)
                    <option value="{{ $value }}" @selected(old('sales_channel', $pricingRule?->sales_channel ?? 'retail') === $value)>{{ $label }}</option>
                @endforeach
            </select>
            @error('sales_channel') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div>
        <label for="pricing_method" class="mb-1 block text-sm font-medium text-stone-700">Método de precio</label>
        <select id="pricing_method" name="pricing_method" required class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @foreach ($methodLabels as $value => $label)
                <option value="{{ $value }}" @selected(old('pricing_method', $pricingRule?->pricing_method ?? 'markup') === $value)>{{ $label }}</option>
            @endforeach
        </select>
        <p class="mt-1 text-xs text-stone-500">Markup = costo × (1 + porcentaje). Margen = costo ÷ (1 − porcentaje), con porcentaje menor a 100. Precio fijo = monto directo por unidad.</p>
        @error('pricing_method') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
    </div>

    <div class="grid gap-5 md:grid-cols-2">
        <div>
            <label for="percentage" class="mb-1 block text-sm font-medium text-stone-700">Porcentaje (%)</label>
            <input id="percentage" name="percentage" type="number" min="0" step="0.0001" value="{{ old('percentage', $pricingRule?->percentage) }}" placeholder="Ej. 35" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('percentage') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
        <div>
            <label for="fixed_amount" class="mb-1 block text-sm font-medium text-stone-700">Precio fijo ($)</label>
            <input id="fixed_amount" name="fixed_amount" type="number" min="0" step="0.0001" value="{{ old('fixed_amount', $pricingRule?->fixed_amount) }}" placeholder="Solo para precio fijo" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
            @error('fixed_amount') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
        </div>
    </div>

    <div class="flex flex-wrap gap-6">
        <label class="flex items-center gap-2 text-sm font-medium text-stone-700">
            <input type="checkbox" name="is_default" value="1" @checked(old('is_default', $pricingRule?->is_default ?? false)) class="h-4 w-4 rounded border-stone-300 text-amber-800 focus:ring-amber-700">
            Regla predeterminada del canal
        </label>
        <label class="flex items-center gap-2 text-sm font-medium text-stone-700">
            <input type="checkbox" name="is_active" value="1" @checked(old('is_active', $pricingRule?->is_active ?? true)) class="h-4 w-4 rounded border-stone-300 text-amber-800 focus:ring-amber-700">
            Regla activa
        </label>
    </div>
    <p class="text-xs text-stone-500">Solo puede haber una regla predeterminada activa por canal; al marcar esta, la anterior deja de ser predeterminada.</p>
</div>

<div class="mt-8 flex items-center gap-3">
    <button type="submit" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">{{ $editing ? 'Actualizar regla' : 'Guardar regla' }}</button>
    <a href="{{ route('pricing-rules.index') }}" class="text-sm text-stone-600 hover:text-stone-900">Cancelar</a>
</div>
