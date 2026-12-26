<?php

namespace App\Http\Controllers;

use App\Http\Requests\OverheadRuleRequest;
use App\Models\OverheadExpense;
use App\Models\OverheadRule;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\DB;

class OverheadRuleController extends Controller
{
    public function store(OverheadRuleRequest $request, OverheadExpense $overheadExpense): RedirectResponse
    {
        DB::transaction(function () use ($request, $overheadExpense): void {
            $overheadExpense->rules()->where('is_active', true)->update(['is_active' => false]);
            $overheadExpense->rules()->create([
                'allocation_method' => $request->string('allocation_method')->toString(),
                'allocation_value' => $request->input('allocation_value'),
                'is_active' => true,
            ]);
        });

        return redirect()
            ->route('overhead-expenses.show', $overheadExpense)
            ->with('status', 'Regla de distribución agregada y activada.');
    }

    public function activate(OverheadExpense $overheadExpense, OverheadRule $rule): RedirectResponse
    {
        $this->ensureRuleBelongs($overheadExpense, $rule);

        DB::transaction(function () use ($overheadExpense, $rule): void {
            $overheadExpense->rules()->where('id', '!=', $rule->id)->where('is_active', true)->update(['is_active' => false]);
            $rule->update(['is_active' => true]);
        });

        return redirect()
            ->route('overhead-expenses.show', $overheadExpense)
            ->with('status', 'Regla activada correctamente.');
    }

    public function destroy(OverheadExpense $overheadExpense, OverheadRule $rule): RedirectResponse
    {
        $this->ensureRuleBelongs($overheadExpense, $rule);
        $rule->delete();

        return redirect()
            ->route('overhead-expenses.show', $overheadExpense)
            ->with('status', 'Regla eliminada correctamente.');
    }

    private function ensureRuleBelongs(OverheadExpense $expense, OverheadRule $rule): void
    {
        if ($rule->overhead_expense_id !== $expense->id) {
            abort(404);
        }
    }
}
