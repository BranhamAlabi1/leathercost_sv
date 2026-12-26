<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Reporte de costo #{{ $calculation->id }} · LeatherCost SV</title>
    <style>
        :root { color-scheme: dark; }
        * { box-sizing: border-box; }
        body { font-family: system-ui, -apple-system, "Segoe UI", sans-serif; color: #ecd8bd; margin: 0; background-color: #120b07; background-image: radial-gradient(ellipse at 12% -8%, rgba(196, 120, 63, 0.24), transparent 46%), linear-gradient(180deg, #17100b 0%, #120b07 45%, #0d0805 100%); }
        .page { max-width: 920px; margin: 28px auto; padding: 34px 34px 44px; background: linear-gradient(155deg, #2e1d13, #1c120b); border: 1px solid #5a3d28; border-radius: 14px; box-shadow: 0 28px 60px -30px #000; }
        h1 { font-family: Georgia, "Times New Roman", serif; color: #f9ecda; font-size: 26px; margin: 0 0 6px; }
        h2 { font-size: 12px; text-transform: uppercase; letter-spacing: .09em; color: #de9c63; margin: 28px 0 8px; }
        p { margin: 4px 0; font-size: 13px; color: #c6aa8c; }
        .actions { display: flex; justify-content: flex-end; margin-bottom: 18px; }
        button { background: linear-gradient(180deg, #b8733b, #97572a); color: #fff7ed; border: 1px solid rgba(255, 225, 190, 0.18); border-radius: 8px; padding: 9px 16px; font-size: 13px; font-weight: 600; cursor: pointer; box-shadow: 0 8px 18px -12px #000; }
        button:hover { background: #8e4e22; }
        .grid { display: grid; grid-template-columns: repeat(3, minmax(0, 1fr)); gap: 12px; margin-top: 16px; }
        .card { border: 1px solid #5a3d28; border-radius: 10px; padding: 14px; background: rgba(50, 31, 19, 0.7); }
        .label { font-size: 11px; text-transform: uppercase; letter-spacing: .07em; color: #ab8d6f; }
        .value { font-size: 18px; font-weight: 600; color: #f9ecda; margin-top: 4px; }
        table { width: 100%; border-collapse: collapse; font-size: 12px; margin-top: 8px; }
        th, td { border-bottom: 1px solid #3b2a1d; padding: 8px; text-align: left; vertical-align: top; color: #ecd8bd; }
        th { background: #342216; font-size: 11px; text-transform: uppercase; letter-spacing: .05em; color: #de9c63; }
        tbody tr:hover { background: rgba(201, 138, 82, 0.07); }
        .num { text-align: right; white-space: nowrap; }
        .footer { margin-top: 28px; font-size: 11px; color: #8c6a4e; }
        @media print {
            :root { color-scheme: light; }
            body { background: #fff; color: #1c1917; }
            .page { max-width: none; margin: 0; padding: 0; background: #fff; border: 0; border-radius: 0; box-shadow: none; }
            .actions { display: none; }
            h1 { color: #1c1917; }
            h2 { color: #57534e; }
            p { color: #44403c; }
            .card { border-color: #d6d3d1; background: #fff; }
            .label { color: #57534e; }
            .value { color: #1c1917; }
            th, td { border-bottom-color: #d6d3d1; color: #1c1917; }
            th { background: #fafaf9; color: #57534e; }
            tbody tr:hover { background: transparent; }
            .footer { color: #78716c; }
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
        <div class="card"><div class="label">Materiales</div><div class="value">{{ \App\Support\Money::format($calculation->material_cost) }}</div></div>
        <div class="card"><div class="label">Mano de obra</div><div class="value">{{ \App\Support\Money::format($calculation->labor_cost) }}</div></div>
        <div class="card"><div class="label">Gastos indirectos</div><div class="value">{{ \App\Support\Money::format($calculation->overhead_cost) }}</div></div>
        <div class="card"><div class="label">Costo total</div><div class="value">{{ \App\Support\Money::format($calculation->total_cost) }}</div></div>
        <div class="card"><div class="label">Costo unitario</div><div class="value">{{ \App\Support\Money::format($calculation->unit_cost) }}</div></div>
        <div class="card"><div class="label">Precio detalle</div><div class="value">{{ $calculation->suggested_retail_price !== null ? \App\Support\Money::format($calculation->suggested_retail_price) : '—' }}</div></div>
        <div class="card"><div class="label">Precio mayoreo</div><div class="value">{{ $calculation->suggested_wholesale_price !== null ? \App\Support\Money::format($calculation->suggested_wholesale_price) : '—' }}</div></div>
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
                <td class="num">{{ \App\Support\Money::format($line->unit_cost) }}</td>
                <td class="num">{{ \App\Support\Money::format($line->total_cost) }}</td>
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
