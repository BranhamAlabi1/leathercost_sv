<?php

namespace App\Http\Requests;

use App\Models\PricingRule;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Validator;

class CostCalculationRequest extends FormRequest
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
            'recipe_version_id' => ['required', 'integer', 'exists:recipe_versions,id'],
            'quantity' => ['required', 'numeric', 'gt:0'],
            'retail_pricing_rule_id' => ['nullable', 'integer', 'exists:pricing_rules,id'],
            'wholesale_pricing_rule_id' => ['nullable', 'integer', 'exists:pricing_rules,id'],
            'notes' => ['nullable', 'string', 'max:2000'],
        ];
    }

    public function withValidator(Validator $validator): void
    {
        $validator->after(function (Validator $validator): void {
            $this->validateRule($validator, 'retail_pricing_rule_id', 'retail');
            $this->validateRule($validator, 'wholesale_pricing_rule_id', 'wholesale');
        });
    }

    private function validateRule(Validator $validator, string $field, string $channel): void
    {
        if ($validator->errors()->has($field) || ! $this->filled($field)) {
            return;
        }

        $rule = PricingRule::find($this->input($field));

        if (! $rule) {
            return;
        }

        $label = $channel === 'retail' ? 'detalle' : 'mayoreo';

        if ($rule->sales_channel !== $channel) {
            $validator->errors()->add($field, 'La regla seleccionada debe pertenecer al canal de '.$label.'.');
        } elseif (! $rule->is_active) {
            $validator->errors()->add($field, 'La regla seleccionada debe estar activa.');
        }
    }
}
