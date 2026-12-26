<?php

namespace App\Http\Requests;

use App\Models\Material;
use App\Models\UnitOfMeasure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

class MaterialRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var Material|null $material */
        $material = $this->route('material');

        return [
            'name' => ['required', 'string', 'max:180'],
            'category_id' => ['nullable', 'integer', 'exists:material_categories,id'],
            'sku' => [
                'nullable',
                'string',
                'max:80',
                Rule::unique('materials', 'sku')->ignore($material?->getKey()),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'purchase_unit_id' => ['required', 'integer', 'exists:units_of_measure,id'],
            'usage_unit_id' => ['required', 'integer', 'exists:units_of_measure,id'],
            'waste_method' => ['required', Rule::in(['percentage', 'fixed', 'both', 'none'])],
            'default_waste_percentage' => [
                'nullable',
                'numeric',
                'min:0',
                'max:100',
                Rule::requiredIf(fn () => in_array($this->input('waste_method'), ['percentage', 'both'], true)),
            ],
            'default_waste_quantity' => [
                'nullable',
                'numeric',
                'min:0',
                Rule::requiredIf(fn () => in_array($this->input('waste_method'), ['fixed', 'both'], true)),
            ],
            'is_active' => ['boolean'],
            'purchase_price' => ['nullable', 'numeric', 'min:0'],
            'effective_at' => ['nullable', 'date'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'default_waste_percentage.required' => 'Indica el porcentaje de desperdicio para el método seleccionado.',
            'default_waste_quantity.required' => 'Indica la cantidad fija de desperdicio para el método seleccionado.',
            'usage_unit_id.required' => 'Selecciona la unidad de consumo.',
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->hasAny(['purchase_unit_id', 'usage_unit_id'])) {
                return;
            }

            $purchase = UnitOfMeasure::find($this->input('purchase_unit_id'));
            $usage = UnitOfMeasure::find($this->input('usage_unit_id'));

            if ($purchase && $usage && $purchase->dimension !== $usage->dimension) {
                $validator->errors()->add(
                    'usage_unit_id',
                    'La unidad de consumo debe tener la misma dimensión que la unidad de compra.'
                );

                return;
            }

            /** @var Material|null $material */
            $material = $this->route('material');

            if ($material && $purchase && $purchase->dimension !== $material->unit_dimension
                && ($material->priceHistory()->exists() || $material->recipeComponents()->exists())) {
                $validator->errors()->add(
                    'purchase_unit_id',
                    'No puedes cambiar la dimensión de un material con historial de precios o usado en recetas.'
                );
            }
        });
    }
}
