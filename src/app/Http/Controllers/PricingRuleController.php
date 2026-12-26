<?php

namespace App\Http\Controllers;

use App\Http\Requests\PricingRuleRequest;
use App\Models\PricingRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PricingRuleController extends Controller
{
    public function index(): View
    {
        $rules = PricingRule::query()
            ->orderBy('sales_channel')
            ->orderByDesc('is_active')
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->paginate(15);

        return view('pricing-rules.index', compact('rules'));
    }

    public function create(): View
    {
        return view('pricing-rules.create');
    }

    public function store(PricingRuleRequest $request): RedirectResponse
    {
        DB::transaction(function () use ($request): void {
            $attributes = $this->ruleAttributes($request);
            $this->clearOtherDefaults($attributes);

            PricingRule::create($attributes);
        });

        return redirect()
            ->route('pricing-rules.index')
            ->with('status', 'Regla de precio creada correctamente.');
    }

    public function edit(PricingRule $pricingRule): View
    {
        return view('pricing-rules.edit', compact('pricingRule'));
    }

    public function update(PricingRuleRequest $request, PricingRule $pricingRule): RedirectResponse
    {
        DB::transaction(function () use ($request, $pricingRule): void {
            $attributes = $this->ruleAttributes($request);
            $this->clearOtherDefaults($attributes, $pricingRule->id);
            $pricingRule->update($attributes);
        });

        return redirect()
            ->route('pricing-rules.index')
            ->with('status', 'Regla de precio actualizada correctamente.');
    }

    public function destroy(PricingRule $pricingRule): RedirectResponse
    {
        $pricingRule->delete();

        return redirect()
            ->route('pricing-rules.index')
            ->with('status', 'Regla de precio eliminada correctamente.');
    }

    /**
     * @return array<string, mixed>
     */
    private function ruleAttributes(PricingRuleRequest $request): array
    {
        $method = $request->string('pricing_method')->toString();
        $isActive = $request->boolean('is_active');
        $isDefault = $isActive && $request->boolean('is_default');

        return [
            'name' => $request->string('name')->trim()->toString(),
            'pricing_method' => $method,
            'percentage' => in_array($method, ['markup', 'margin'], true) ? $request->input('percentage') : null,
            'fixed_amount' => $method === 'fixed_price' ? $request->input('fixed_amount') : null,
            'sales_channel' => $request->string('sales_channel')->toString(),
            'is_default' => $isDefault,
            'is_active' => $isActive,
        ];
    }

    /**
     * @param  array<string, mixed>  $attributes
     */
    private function clearOtherDefaults(array $attributes, ?int $ignoreId = null): void
    {
        if (! $attributes['is_default']) {
            return;
        }

        PricingRule::query()
            ->where('sales_channel', $attributes['sales_channel'])
            ->where('is_active', true)
            ->when($ignoreId, fn ($query) => $query->where('id', '!=', $ignoreId))
            ->update(['is_default' => false]);
    }
}
