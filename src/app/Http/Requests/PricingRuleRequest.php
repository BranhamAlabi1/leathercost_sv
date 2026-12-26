<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class PricingRuleRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_default' => $this->boolean('is_default'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:120'],
            'pricing_method' => ['required', Rule::in(['markup', 'margin', 'fixed_price'])],
            'sales_channel' => ['required', Rule::in(['retail', 'wholesale'])],
            'percentage' => ['nullable', 'numeric'],
            'fixed_amount' => ['nullable', 'numeric'],
            'is_default' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->has('pricing_method')) {
                return;
            }

            $method = $this->input('pricing_method');
            $percentage = $this->input('percentage');
            $fixedAmount = $this->input('fixed_amount');

            if (in_array($method, ['markup', 'margin'], true)) {
                if ($percentage === null || $percentage === '' || ! is_numeric($percentage)) {
                    $validator->errors()->add('percentage', 'Indica el porcentaje para este método de precio.');
                } elseif ((float) $percentage < 0) {
                    $validator->errors()->add('percentage', 'El porcentaje no puede ser negativo.');
                } elseif ($method === 'margin' && (float) $percentage >= 100) {
                    $validator->errors()->add('percentage', 'El margen debe ser menor que 100%.');
                }

                if ($fixedAmount !== null && $fixedAmount !== '') {
                    $validator->errors()->add('fixed_amount', 'El monto fijo solo aplica al método de precio fijo.');
                }
            }

            if ($method === 'fixed_price') {
                if ($fixedAmount === null || $fixedAmount === '' || ! is_numeric($fixedAmount)) {
                    $validator->errors()->add('fixed_amount', 'Indica el precio fijo para este método.');
                } elseif ((float) $fixedAmount < 0) {
                    $validator->errors()->add('fixed_amount', 'El precio fijo no puede ser negativo.');
                }

                if ($percentage !== null && $percentage !== '') {
                    $validator->errors()->add('percentage', 'El porcentaje no aplica al precio fijo.');
                }
            }
        });
    }
}
