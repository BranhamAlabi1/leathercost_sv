<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class RecipeOperationRequest extends FormRequest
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
            'operation_id' => ['required', 'integer', 'exists:manufacturing_operations,id'],
            'labor_rate_id' => ['nullable', 'integer', 'exists:labor_rates,id'],
            'duration_minutes' => ['nullable', 'numeric', 'min:0'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'direct_cost' => ['nullable', 'numeric', 'min:0'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->hasAny(['operation_id', 'labor_rate_id', 'direct_cost'])) {
                return;
            }

            $hasRate = filled($this->input('labor_rate_id'));
            $directCost = (float) ($this->input('direct_cost') ?? 0);

            if (! $hasRate && $directCost <= 0) {
                $validator->errors()->add(
                    'labor_rate_id',
                    'Selecciona una tarifa de mano de obra o indica un costo directo mayor que cero.'
                );
            }
        });
    }
}
