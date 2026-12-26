<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OverheadRuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'allocation_method' => [
                'required',
                Rule::in(['per_unit', 'labor_time', 'material_cost_percentage', 'production_cost_percentage', 'per_batch', 'fixed_amount']),
            ],
            'allocation_value' => ['required', 'numeric', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'allocation_method.in' => 'Selecciona un método de distribución válido.',
            'allocation_value.required' => 'Indica el valor de distribución.',
        ];
    }
}
