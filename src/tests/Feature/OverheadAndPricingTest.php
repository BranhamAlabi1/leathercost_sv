<?php

namespace Tests\Feature;

use App\Models\OverheadExpense;
use App\Models\OverheadRule;
use App\Models\PricingRule;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class OverheadAndPricingTest extends TestCase
{
    use DatabaseTransactions;

    protected function setUp(): void
    {
        parent::setUp();

        $this->assertSame('leathercost_sv_test', DB::connection()->getDatabaseName());
    }

    public function test_overhead_expense_crud_and_rule_activation(): void
    {
        $this->post(route('overhead-expenses.store'), [
            'name' => 'Alquiler taller',
            'expense_type' => 'rent',
            'amount' => 600,
            'currency' => 'usd',
            'frequency' => 'monthly',
            'effective_from' => '2026-01-01',
            'is_active' => '1',
        ])->assertRedirect();

        $expense = OverheadExpense::where('name', 'Alquiler taller')->firstOrFail();
        $this->assertSame('USD', $expense->currency);

        $this->post(route('overhead-expenses.store'), [
            'name' => 'Gasto inválido',
            'expense_type' => 'otro',
            'amount' => -5,
            'frequency' => 'hourly',
            'effective_from' => '2026-01-01',
            'effective_to' => '2025-01-01',
            'currency' => 'USD',
        ])->assertSessionHasErrors(['expense_type', 'amount', 'frequency', 'effective_to']);

        $this->post(route('overhead-expenses.rules.store', $expense), [
            'allocation_method' => 'per_unit',
            'allocation_value' => 1200,
        ])->assertRedirect(route('overhead-expenses.show', $expense));

        $firstRule = OverheadRule::where('overhead_expense_id', $expense->id)->firstOrFail();
        $this->assertTrue($firstRule->is_active);

        $this->post(route('overhead-expenses.rules.store', $expense), [
            'allocation_method' => 'material_cost_percentage',
            'allocation_value' => 5,
        ]);

        $secondRule = OverheadRule::where('overhead_expense_id', $expense->id)
            ->where('allocation_method', 'material_cost_percentage')->firstOrFail();
        $this->assertFalse($firstRule->fresh()->is_active);
        $this->assertTrue($secondRule->is_active);
        $this->assertSame(1, $expense->rules()->where('is_active', true)->count());

        $this->post(route('overhead-expenses.rules.activate', [$expense, $firstRule]))
            ->assertRedirect(route('overhead-expenses.show', $expense));
        $this->assertTrue($firstRule->fresh()->is_active);
        $this->assertFalse($secondRule->fresh()->is_active);

        $other = OverheadExpense::create([
            'name' => 'Otro gasto',
            'expense_type' => 'other',
            'amount' => 10,
            'currency' => 'USD',
            'frequency' => 'monthly',
            'effective_from' => '2026-01-01',
        ]);
        $this->post(route('overhead-expenses.rules.activate', [$other, $firstRule]))->assertNotFound();

        $this->get(route('overhead-expenses.index'))->assertOk()->assertSee('Alquiler taller');
        $this->get(route('overhead-expenses.show', $expense))->assertOk()->assertSee('Reglas de distribución');

        $this->delete(route('overhead-expenses.destroy', $expense))->assertRedirect(route('overhead-expenses.index'));
        $this->assertDatabaseMissing('overhead_rules', ['overhead_expense_id' => $expense->id]);
    }

    public function test_pricing_rules_validation_and_single_default_per_channel(): void
    {
        $this->post(route('pricing-rules.store'), [
            'name' => 'Detalle 40%',
            'pricing_method' => 'markup',
            'percentage' => 40,
            'sales_channel' => 'retail',
            'is_default' => '1',
            'is_active' => '1',
        ])->assertRedirect(route('pricing-rules.index'));

        $first = PricingRule::where('name', 'Detalle 40%')->firstOrFail();
        $this->assertTrue($first->is_default);

        $this->post(route('pricing-rules.store'), [
            'name' => 'Detalle 30%',
            'pricing_method' => 'markup',
            'percentage' => 30,
            'sales_channel' => 'retail',
            'is_default' => '1',
            'is_active' => '1',
        ]);

        $second = PricingRule::where('name', 'Detalle 30%')->firstOrFail();
        $this->assertTrue($second->is_default);
        $this->assertFalse($first->fresh()->is_default);
        $this->assertSame(1, PricingRule::where('sales_channel', 'retail')->where('is_default', true)->where('is_active', true)->count());

        $this->post(route('pricing-rules.store'), [
            'name' => 'Mayoreo margen',
            'pricing_method' => 'margin',
            'percentage' => 25,
            'sales_channel' => 'wholesale',
            'is_default' => '1',
            'is_active' => '1',
        ])->assertRedirect(route('pricing-rules.index'));
        $this->assertTrue(PricingRule::where('name', 'Mayoreo margen')->firstOrFail()->is_default);

        $this->post(route('pricing-rules.store'), [
            'name' => 'Margen inválido',
            'pricing_method' => 'margin',
            'percentage' => 100,
            'sales_channel' => 'wholesale',
        ])->assertSessionHasErrors('percentage');

        $this->post(route('pricing-rules.store'), [
            'name' => 'Fijo inválido',
            'pricing_method' => 'fixed_price',
            'percentage' => 10,
            'sales_channel' => 'retail',
        ])->assertSessionHasErrors(['fixed_amount', 'percentage']);

        $this->post(route('pricing-rules.store'), [
            'name' => 'Precio fijo 25',
            'pricing_method' => 'fixed_price',
            'fixed_amount' => 25,
            'sales_channel' => 'retail',
            'is_active' => '1',
        ])->assertRedirect(route('pricing-rules.index'));

        $this->get(route('pricing-rules.index'))->assertOk()->assertSee('Detalle 30%')->assertSee('Precio fijo 25');
    }
}
