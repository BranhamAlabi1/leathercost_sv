<?php

namespace App\Http\Requests;

use App\Models\Material;
use App\Models\UnitOfMeasure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class RecipeComponentRequest extends FormRequest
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
            'material_id' => ['required', 'integer', 'exists:materials,id'],
            'unit_id' => ['required', 'integer', 'exists:units_of_measure,id'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'waste_percentage' => ['nullable', 'numeric', 'min:0', 'max:100'],
            'sort_order' => ['nullable', 'integer', 'min:0'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            if ($validator->errors()->hasAny(['material_id', 'unit_id'])) {
                return;
            }

            $material = Material::find($this->input('material_id'));
            $unit = UnitOfMeasure::find($this->input('unit_id'));

            if ($material && $unit && $material->unit_dimension !== $unit->dimension) {
                $validator->errors()->add(
                    'unit_id',
                    'La unidad del componente debe tener la misma dimensión que el material ('.$material->unit_dimension.').'
                );
            }
        });
    }
}
