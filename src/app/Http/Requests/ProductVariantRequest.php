<?php

namespace App\Http\Requests;

use App\Models\Product;
use App\Models\ProductVariant;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class ProductVariantRequest extends FormRequest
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
        /** @var Product $product */
        $product = $this->route('product');
        /** @var ProductVariant|null $variant */
        $variant = $this->route('variant');

        return [
            'name' => [
                'required',
                'string',
                'max:180',
                Rule::unique('product_variants', 'name')
                    ->where('product_id', $product->id)
                    ->ignore($variant?->getKey()),
            ],
            'sku' => [
                'nullable',
                'string',
                'max:80',
                Rule::unique('product_variants', 'sku')->ignore($variant?->getKey()),
            ],
            'attributes' => [
                'nullable',
                'string',
                'json',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $decoded = json_decode((string) $value, true);

                    if (! is_array($decoded) || (array_is_list($decoded) && $decoded !== [])) {
                        $fail('Los atributos deben ser un objeto JSON, por ejemplo {"color": "negro", "talla": "M"}.');
                    }
                },
            ],
            'is_active' => ['boolean'],
        ];
    }
}
