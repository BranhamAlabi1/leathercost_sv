<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reporte de costo #{{ $calculation->id }} · LeatherCost SV</title>
    <style>
        body { font-family: system-ui, -apple-system, "Segoe UI", sans-serif; color: #1c1917; margin: 0; background: #fafaf9; }
        .page { max-width: 900px; margin: 0 auto; padding: 32px 24px 48px; background: #fff; }
        h1 { font-size: 24px; margin: 0 0 4px; }
        h2 { font-size: 14px; text-transform: uppercase; letter-spacing: .05em; color: #78716c; margin: 28px 0 8px; }
        p { margin: 4px 0; font-size: 13px; color: #57534e; }
        .actions { display: flex; justify-content: flex-end; margin-bottom: 16px; }
        button { background: #92400e; color: #fff; border: 0; border-radius: 6px; padding: 8px 14px; font-size: 13px; cursor: pointer; }
        .grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-top: 16px; }
        .card { border: 1px solid #e7e5e4; border-radius: 8px; padding: 12px; }
        .label { font-size: 11px; text-transform: uppercase; letter-spacing: .05em; color: #78716c; }
        .value { font-size: 18px; font-weight: 600; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top: 8px; }
        th, td { border-bottom: 1px solid #e7e5e4; padding: 6px 8px; text-align: left; vertical-align: top; }
        th { background: #fafaf9; font-size: 11px; text-transform: uppercase; letter-spacing: .04em; color: #78716c; }
        .num { text-align: right; white-space: nowrap; }
        .footer { margin-top: 28px; font-size: 11px; color: #a8a29e; }
        @media print {
            body { background: #fff; }
            .page { max-width: none; padding: 0; }
            .actions { display: none; }
        }
    </style>
</head>
<body>
<div class="page">
    <div class="actions">
        <button type="button" onclick="window.print()">Imprimir / Guardar PDF</button>
    </div>

    <h1>Reporte de costo #{{ $calculation->id }}</h1>
    <p>
        {{ $calculation->product?->name ?? 'Sin producto' }}@if ($calculation->variant) · {{ $calculation->variant->name }}@endif
        · {{ $calculation->recipeVersion?->recipe?->name }} v{{ $calculation->recipeVersion?->version_number }}
    </p>
    <p>Cantidad producida: {{ rtrim(rtrim(number_format((float) $calculation->quantity, 4, '.', ''), '0'), '.') }} · Fecha: {{ $calculation->calculated_at?->format('d/m/Y H:i') }} · Moneda: {{ $calculation->currency }}</p>

    <div class="grid">
        <div class="card"><div class="label">Materiales</div><div class="value">$ {{ number_format((float) $calculation->material_cost, 4) }}</div></div>
        <div class="card"><div class="label">Mano de obra</div><div class="value">$ {{ number_format((float) $calculation->labor_cost, 4) }}</div></div>
        <div class="card"><div class="label">Gastos indirectos</div><div class="value">$ {{ number_format((float) $calculation->overhead_cost, 4) }}</div></div>
        <div class="card"><div class="label">Costo total</div><div class="value">$ {{ number_format((float) $calculation->total_cost, 4) }}</div></div>
        <div class="card"><div class="label">Costo unitario</div><div class="value">$ {{ number_format((float) $calculation->unit_cost, 4) }}</div></div>
        <div class="card"><div class="label">Precio detalle</div><div class="value">{{ $calculation->suggested_retail_price !== null ? '$ '.number_format((float) $calculation->suggested_retail_price, 4) : '—' }}</div></div>
        <div class="card"><div class="label">Precio mayoreo</div><div class="value">{{ $calculation->suggested_wholesale_price !== null ? '$ '.number_format((float) $calculation->suggested_wholesale_price, 4) : '—' }}</div></div>
    </div>

    @if ($calculation->retailPricingRule || $calculation->wholesalePricingRule)
        <h2>Reglas de precio aplicadas</h2>
        <p>Detalle: {{ $calculation->retailPricingRule ? $calculation->retailPricingRule->name.' ('.$calculation->retailPricingRule->pricing_method.')' : 'sin regla' }}</p>
        <p>Mayoreo: {{ $calculation->wholesalePricingRule ? $calculation->wholesalePricingRule->name.' ('.$calculation->wholesalePricingRule->pricing_method.')' : 'sin regla' }}</p>
    @endif

    @if ($calculation->notes)
        <h2>Notas</h2>
        <p>{{ $calculation->notes }}</p>
    @endif

    <h2>Desglose de costos</h2>
    <table>
        <thead>
        <tr>
            <th>Tipo</th>
            <th>Descripción</th>
            <th class="num">Cantidad</th>
            <th>Unidad</th>
            <th class="num">Costo unitario</th>
            <th class="num">Total</th>
        </tr>
        </thead>
        <tbody>
        @forelse ($calculation->lines as $line)
            <tr>
                <td>{{ ['material' => 'Material', 'labor' => 'Mano de obra', 'overhead' => 'Gasto indirecto', 'other' => 'Otro'][$line->line_type] ?? $line->line_type }}</td>
                <td>{{ $line->description }}</td>
                <td class="num">{{ rtrim(rtrim(number_format((float) $line->quantity, 6, '.', ''), '0'), '.') }}</td>
                <td>{{ $line->unit_label }}</td>
                <td class="num">$ {{ number_format((float) $line->unit_cost, 4) }}</td>
                <td class="num">$ {{ number_format((float) $line->total_cost, 4) }}</td>
            </tr>
        @empty
            <tr><td colspan="6">Sin líneas de costo.</td></tr>
        @endforelse
        </tbody>
    </table>

    <p class="footer">Generado por LeatherCost SV · El cálculo es una instantánea de los costos y reglas vigentes al momento de calcular.</p>
</div>
</body>
</html>
