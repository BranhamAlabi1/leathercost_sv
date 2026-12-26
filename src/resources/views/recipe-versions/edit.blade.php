@extends('layouts.app')

@section('title', 'Versión '.$version->version_number.' · '.$recipe->name.' · LeatherCost SV')

@section('content')
    <div class="mb-6">
        <a href="{{ route('recipes.show', $recipe) }}" class="text-sm text-stone-500 hover:text-stone-800">← Volver a la receta</a>
        <h1 class="mt-2 text-2xl font-semibold text-stone-900">{{ $recipe->name }} · Versión {{ $version->version_number }}</h1>
        <p class="mt-1 text-sm text-stone-600">Rendimiento: {{ rtrim(rtrim(number_format((float) $version->yield_quantity, 4, '.', ''), '0'), '.') }} unidades · Estado: {{ ['draft' => 'Borrador', 'active' => 'Activa', 'archived' => 'Archivada'][$version->status] ?? $version->status }}</p>
    </div>

    <section class="rounded-lg border border-stone-200 bg-white p-6">
        <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-500">Datos de la versión</h2>
        <form method="POST" action="{{ route('recipes.versions.update', [$recipe, $version]) }}" class="mt-4">
            @csrf @method('PUT')
            @include('recipe-versions._form', ['version' => $version])
        </form>
    </section>

    @if ($version->status === 'archived')
        <div class="mt-6 rounded-lg border border-amber-200 bg-amber-50 px-4 py-3 text-sm text-amber-800">
            Esta versión está archivada y su contenido es de solo lectura. Actívala desde la receta o cámbiale el estado para editarla.
        </div>
    @endif

    <div class="mt-6 grid gap-6 xl:grid-cols-2">
        <section class="rounded-lg border border-stone-200 bg-white">
            <div class="border-b border-stone-200 px-5 py-4">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-500">Componentes</h2>
                <p class="mt-1 text-xs text-stone-500">Materiales necesarios para el rendimiento indicado.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                        <tr>
                            <th class="px-4 py-2">Material</th>
                            <th class="px-4 py-2 text-right">Cantidad</th>
                            <th class="px-4 py-2 text-right">Desperdicio</th>
                            <th class="px-4 py-2 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($version->components as $component)
                            <tr>
                                <td class="px-4 py-2 text-stone-800">{{ $component->material?->name }}</td>
                                <td class="px-4 py-2 text-right text-stone-700">{{ rtrim(rtrim(number_format((float) $component->quantity, 6, '.', ''), '0'), '.') }} {{ $component->unit?->symbol }}</td>
                                <td class="px-4 py-2 text-right text-stone-600">{{ rtrim(rtrim(number_format((float) $component->waste_percentage, 4, '.', ''), '0'), '.') }}%</td>
                                <td class="px-4 py-2 text-right">
                                    <form method="POST" action="{{ route('recipe-versions.components.destroy', [$version, $component->id]) }}" onsubmit="return confirm('¿Eliminar este registro?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-700 hover:text-red-900">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="px-4 py-6 text-center text-stone-500">Sin componentes.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($version->status !== 'archived')
                <form method="POST" action="{{ route('recipe-versions.components.store', $version) }}" class="space-y-4 border-t border-stone-200 bg-stone-50 p-5">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div class="sm:col-span-2">
                            <label for="material_id" class="mb-1 block text-sm font-medium text-stone-700">Material</label>
                            <select id="material_id" name="material_id" required class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                                <option value="">Selecciona un material</option>
                                @foreach ($materials as $material)
                                    <option value="{{ $material->id }}" @selected((string) old('material_id') === (string) $material->id)>{{ $material->name }} ({{ $material->usageUnit?->symbol }}, {{ $material->unit_dimension }})</option>
                                @endforeach
                            </select>
                            @error('material_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="quantity" class="mb-1 block text-sm font-medium text-stone-700">Cantidad</label>
                            <input id="quantity" name="quantity" type="number" min="0.000001" step="0.000001" required value="{{ old('quantity') }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                            @error('quantity') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="unit_id" class="mb-1 block text-sm font-medium text-stone-700">Unidad</label>
                            <select id="unit_id" name="unit_id" required class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                                <option value="">Selecciona una unidad</option>
                                @foreach ($units as $unit)
                                    <option value="{{ $unit->id }}" @selected((string) old('unit_id') === (string) $unit->id)>{{ $unit->symbol }} — {{ $unit->name }} ({{ $unit->dimension }})</option>
                                @endforeach
                            </select>
                            @error('unit_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="waste_percentage" class="mb-1 block text-sm font-medium text-stone-700">Desperdicio del componente (%)</label>
                            <input id="waste_percentage" name="waste_percentage" type="number" min="0" max="100" step="0.0001" value="{{ old('waste_percentage') }}" placeholder="Usar el del material" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                            <p class="mt-1 text-xs text-stone-500">Vacío o 0 usa el desperdicio predeterminado del material.</p>
                            @error('waste_percentage') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div class="sm:col-span-2">
                            <label for="component_notes" class="mb-1 block text-sm font-medium text-stone-700">Notas</label>
                            <input id="component_notes" name="notes" type="text" value="{{ old('notes') }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                        </div>
                    </div>
                    <button type="submit" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">Agregar componente</button>
                </form>
            @endif
        </section>

        <section class="rounded-lg border border-stone-200 bg-white">
            <div class="border-b border-stone-200 px-5 py-4">
                <h2 class="text-sm font-semibold uppercase tracking-wide text-stone-500">Operaciones y mano de obra</h2>
                <p class="mt-1 text-xs text-stone-500">Usa una tarifa por tiempo/unidad o un costo directo fijo por operación.</p>
            </div>
            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-stone-200 text-sm">
                    <thead class="bg-stone-50 text-left text-xs font-semibold uppercase tracking-wide text-stone-500">
                        <tr>
                            <th class="px-4 py-2">Operación</th>
                            <th class="px-4 py-2 text-right">Minutos</th>
                            <th class="px-4 py-2 text-right">Cantidad</th>
                            <th class="px-4 py-2">Costo</th>
                            <th class="px-4 py-2 text-right">Acciones</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-stone-100">
                        @forelse ($version->operations as $operation)
                            <tr>
                                <td class="px-4 py-2 text-stone-800">{{ $operation->operation?->name }}</td>
                                <td class="px-4 py-2 text-right text-stone-700">{{ rtrim(rtrim(number_format((float) $operation->duration_minutes, 3, '.', ''), '0'), '.') }}</td>
                                <td class="px-4 py-2 text-right text-stone-700">{{ rtrim(rtrim(number_format((float) $operation->quantity, 4, '.', ''), '0'), '.') }}</td>
                                <td class="px-4 py-2 text-stone-600">
                                    @if ((float) $operation->direct_cost > 0)
                                        Directo: {{ \App\Support\Money::format($operation->direct_cost) }}
                                    @else
                                        {{ $operation->laborRate?->name ?? 'Sin tarifa' }}
                                    @endif
                                </td>
                                <td class="px-4 py-2 text-right">
                                    <form method="POST" action="{{ route('recipe-versions.operations.destroy', [$version, $operation->id]) }}" onsubmit="return confirm('¿Eliminar este registro?')">
                                        @csrf @method('DELETE')
                                        <button type="submit" class="text-red-700 hover:text-red-900">Eliminar</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="5" class="px-4 py-6 text-center text-stone-500">Sin operaciones.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
            @if ($version->status !== 'archived')
                <form method="POST" action="{{ route('recipe-versions.operations.store', $version) }}" class="space-y-4 border-t border-stone-200 bg-stone-50 p-5">
                    @csrf
                    <div class="grid gap-4 sm:grid-cols-2">
                        <div>
                            <label for="operation_id" class="mb-1 block text-sm font-medium text-stone-700">Operación</label>
                            <select id="operation_id" name="operation_id" required class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                                <option value="">Selecciona una operación</option>
                                @foreach ($operations as $operation)
                                    <option value="{{ $operation->id }}" @selected((string) old('operation_id') === (string) $operation->id)>{{ $operation->name }}@if ($operation->default_duration_minutes !== null) ({{ rtrim(rtrim(number_format((float) $operation->default_duration_minutes, 3, '.', ''), '0'), '.') }} min)@endif</option>
                                @endforeach
                            </select>
                            @error('operation_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="labor_rate_id" class="mb-1 block text-sm font-medium text-stone-700">Tarifa de mano de obra</label>
                            <select id="labor_rate_id" name="labor_rate_id" class="w-full rounded-md border border-stone-300 bg-white px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                                <option value="">Sin tarifa (usar costo directo)</option>
                                @foreach ($laborRates as $rate)
                                    <option value="{{ $rate->id }}" @selected((string) old('labor_rate_id') === (string) $rate->id)>{{ $rate->name }} · {{ ['hour' => 'hora', 'minute' => 'minuto', 'piece' => 'pieza', 'operation' => 'operación'][$rate->rate_type] }} · {{ \App\Support\Money::format($rate->rate_amount) }}</option>
                                @endforeach
                            </select>
                            @error('labor_rate_id') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="duration_minutes" class="mb-1 block text-sm font-medium text-stone-700">Duración (min)</label>
                            <input id="duration_minutes" name="duration_minutes" type="number" min="0" step="0.001" value="{{ old('duration_minutes') }}" placeholder="Usar la de la operación" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                            @error('duration_minutes') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="operation_quantity" class="mb-1 block text-sm font-medium text-stone-700">Cantidad de operaciones</label>
                            <input id="operation_quantity" name="quantity" type="number" min="0.0001" step="0.0001" required value="{{ old('quantity', 1) }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                            @error('quantity') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="direct_cost" class="mb-1 block text-sm font-medium text-stone-700">Costo directo fijo ($ por operación)</label>
                            <input id="direct_cost" name="direct_cost" type="number" min="0" step="0.0001" value="{{ old('direct_cost') }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                            <p class="mt-1 text-xs text-stone-500">Si es mayor que cero, tiene prioridad sobre la tarifa.</p>
                            @error('direct_cost') <p class="mt-1 text-xs text-red-600">{{ $message }}</p> @enderror
                        </div>
                        <div>
                            <label for="operation_notes" class="mb-1 block text-sm font-medium text-stone-700">Notas</label>
                            <input id="operation_notes" name="notes" type="text" value="{{ old('notes') }}" class="w-full rounded-md border border-stone-300 px-3 py-2 text-sm focus:border-amber-700 focus:outline-none focus:ring-1 focus:ring-amber-700">
                        </div>
                    </div>
                    <button type="submit" class="rounded-md bg-amber-800 px-4 py-2 text-sm font-medium text-white hover:bg-amber-900">Agregar operación</button>
                </form>
            @endif
        </section>
    </div>
@endsection
