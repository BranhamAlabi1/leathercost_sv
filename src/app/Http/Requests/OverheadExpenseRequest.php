<?php

namespace App\Http\Requests;

use App\Models\OverheadExpense;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OverheadExpenseRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'currency' => strtoupper((string) $this->input('currency', 'USD')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var OverheadExpense|null $expense */
        $expense = $this->route('overheadExpense');

        return [
            'name' => ['required', 'string', 'max:180'],
            'expense_type' => ['required', Rule::in(['rent', 'utilities', 'maintenance', 'transport', 'machinery', 'supplies', 'other'])],
            'amount' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'frequency' => ['required', Rule::in(['daily', 'weekly', 'monthly', 'yearly'])],
            'effective_from' => ['required', 'date'],
            'effective_to' => ['nullable', 'date', 'after_or_equal:effective_from'],
            'notes' => ['nullable', 'string', 'max:2000'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'expense_type.in' => 'Selecciona un tipo de gasto válido.',
            'frequency.in' => 'La frecuencia debe ser diaria, semanal, mensual o anual.',
            'effective_to.after_or_equal' => 'La fecha final debe ser igual o posterior a la fecha inicial.',
        ];
    }
}
