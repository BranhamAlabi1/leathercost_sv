<?php

namespace App\Http\Requests;

use App\Models\ManufacturingOperation;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class OperationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge(['is_active' => $this->boolean('is_active')]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var ManufacturingOperation|null $operation */
        $operation = $this->route('operation');

        return [
            'name' => [
                'required',
                'string',
                'max:150',
                Rule::unique('manufacturing_operations', 'name')->ignore($operation?->getKey()),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'default_duration_minutes' => ['nullable', 'numeric', 'min:0'],
            'is_active' => ['boolean'],
        ];
    }
}
