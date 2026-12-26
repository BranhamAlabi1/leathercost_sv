<?php

namespace App\Http\Requests;

use App\Models\ProductVariant;
use App\Models\Recipe;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class RecipeRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_reusable' => $this->boolean('is_reusable'),
            'is_active' => $this->boolean('is_active'),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'product_id' => ['nullable', 'integer', 'exists:products,id'],
            'product_variant_id' => ['nullable', 'integer', 'exists:product_variants,id'],
            'name' => ['required', 'string', 'max:180'],
            'description' => ['nullable', 'string', 'max:2000'],
            'is_reusable' => ['boolean'],
            'is_active' => ['boolean'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $variantId = $this->input('product_variant_id');
            $productId = $this->input('product_id');

            if ($variantId && ! $productId) {
                $validator->errors()->add('product_id', 'Selecciona un producto para la variante.');

                return;
            }

            if ($variantId && $productId) {
                $variant = ProductVariant::find($variantId);

                if ($variant && (int) $variant->product_id !== (int) $productId) {
                    $validator->errors()->add('product_variant_id', 'La variante seleccionada no pertenece al producto.');
                }
            }
        });
    }
}
