<?php

namespace App\Http\Requests;

use App\Models\Product;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductRequest extends FormRequest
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
        /** @var Product|null $product */
        $product = $this->route('product');

        return [
            'name' => ['required', 'string', 'max:180'],
            'category_id' => ['nullable', 'integer', 'exists:product_categories,id'],
            'sku' => [
                'nullable',
                'string',
                'max:80',
                Rule::unique('products', 'sku')->ignore($product?->getKey()),
            ],
            'description' => ['nullable', 'string', 'max:2000'],
            'base_unit_id' => ['nullable', 'integer', 'exists:units_of_measure,id'],
            'attributes' => [
                'nullable',
                'string',
                'json',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $decoded = json_decode((string) $value, true);

                    if (! is_array($decoded) || (array_is_list($decoded) && $decoded !== [])) {
                        $fail('Los atributos deben ser un objeto JSON, por ejemplo {"color": "negro"}.');
                    }
                },
            ],
            'is_active' => ['boolean'],
        ];
    }
}
