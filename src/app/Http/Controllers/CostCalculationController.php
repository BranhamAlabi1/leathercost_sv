<?php

namespace App\Http\Controllers;

use App\Http\Requests\CostCalculationRequest;
use App\Models\CostCalculation;
use App\Models\PricingRule;
use App\Models\RecipeVersion;
use App\Services\CostCalculationService;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CostCalculationController extends Controller
{
    public function __construct(private readonly CostCalculationService $service)
    {
    }

    public function index(): View
    {
        $calculations = CostCalculation::query()
            ->with(['product', 'variant', 'recipeVersion.recipe'])
            ->orderByDesc('calculated_at')
            ->orderByDesc('id')
            ->paginate(15);

        return view('cost-calculations.index', compact('calculations'));
    }

    public function create(): View
    {
        $versions = RecipeVersion::query()
            ->with(['recipe.product', 'recipe.variant'])
            ->orderByDesc('status')
            ->orderByDesc('version_number')
            ->get()
            ->sortBy(fn (RecipeVersion $version) => ($version->recipe?->name ?? '').' v'.$version->version_number)
            ->values();

        $retailRules = PricingRule::query()
            ->where('sales_channel', 'retail')
            ->where('is_active', true)
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();

        $wholesaleRules = PricingRule::query()
            ->where('sales_channel', 'wholesale')
            ->where('is_active', true)
            ->orderByDesc('is_default')
            ->orderBy('name')
            ->get();

        return view('cost-calculations.create', compact('versions', 'retailRules', 'wholesaleRules'));
    }

    public function store(CostCalculationRequest $request): RedirectResponse
    {
        $version = RecipeVersion::with(['recipe.product', 'recipe.variant'])->findOrFail($request->integer('recipe_version_id'));

        $retailRule = $request->filled('retail_pricing_rule_id')
            ? PricingRule::find($request->integer('retail_pricing_rule_id'))
            : $this->defaultRule('retail');

        $wholesaleRule = $request->filled('wholesale_pricing_rule_id')
            ? PricingRule::find($request->integer('wholesale_pricing_rule_id'))
            : $this->defaultRule('wholesale');

        $calculation = $this->service->calculate(
            $version,
            (float) $request->input('quantity'),
            $retailRule,
            $wholesaleRule,
            $request->filled('notes') ? $request->string('notes')->toString() : null,
        );

        return redirect()
            ->route('cost-calculations.show', $calculation)
            ->with('status', 'Cálculo de costo registrado correctamente.');
    }

    public function show(CostCalculation $calculation): View
    {
        $calculation->load([
            'product',
            'variant',
            'recipeVersion.recipe',
            'retailPricingRule',
            'wholesalePricingRule',
            'lines.material',
            'lines.operation',
            'lines.unit',
        ]);

        return view('cost-calculations.show', compact('calculation'));
    }

    public function report(CostCalculation $calculation): View
    {
        $calculation->load([
            'product',
            'variant',
            'recipeVersion.recipe',
            'retailPricingRule',
            'wholesalePricingRule',
            'lines.material',
            'lines.operation',
            'lines.unit',
        ]);

        return view('cost-calculations.report', compact('calculation'));
    }

    private function defaultRule(string $channel): ?PricingRule
    {
        return PricingRule::query()
            ->where('sales_channel', $channel)
            ->where('is_active', true)
            ->where('is_default', true)
            ->first();
    }
}
