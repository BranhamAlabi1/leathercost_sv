<?php

namespace App\Http\Controllers;

use App\Http\Requests\OverheadExpenseRequest;
use App\Models\OverheadExpense;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class OverheadExpenseController extends Controller
{
    public function index(): View
    {
        $expenses = OverheadExpense::query()
            ->with('activeRule')
            ->withCount('rules')
            ->orderByDesc('is_active')
            ->orderBy('name')
            ->paginate(15);

        return view('overhead-expenses.index', compact('expenses'));
    }

    public function create(): View
    {
        return view('overhead-expenses.create');
    }

    public function store(OverheadExpenseRequest $request): RedirectResponse
    {
        $expense = OverheadExpense::create($request->validated());

        return redirect()
            ->route('overhead-expenses.show', $expense)
            ->with('status', 'Gasto indirecto creado correctamente. Define su regla de distribución.');
    }

    public function show(OverheadExpense $overheadExpense): View
    {
        $overheadExpense->load(['rules' => fn ($query) => $query->orderByDesc('is_active')->orderByDesc('id')]);

        return view('overhead-expenses.show', ['expense' => $overheadExpense]);
    }

    public function edit(OverheadExpense $overheadExpense): View
    {
        return view('overhead-expenses.edit', ['expense' => $overheadExpense]);
    }

    public function update(OverheadExpenseRequest $request, OverheadExpense $overheadExpense): RedirectResponse
    {
        $overheadExpense->update($request->validated());

        return redirect()
            ->route('overhead-expenses.show', $overheadExpense)
            ->with('status', 'Gasto indirecto actualizado correctamente.');
    }

    public function destroy(OverheadExpense $overheadExpense): RedirectResponse
    {
        $overheadExpense->delete();

        return redirect()
            ->route('overhead-expenses.index')
            ->with('status', 'Gasto indirecto eliminado correctamente.');
    }
}
