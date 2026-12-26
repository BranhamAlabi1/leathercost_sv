<?php

namespace App\Http\Requests;

use App\Models\LaborRate;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class LaborRateRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    protected function prepareForValidation(): void
    {
        $this->merge([
            'is_active' => $this->boolean('is_active'),
            'currency' => strtoupper((string) $this->input('currency', 'USD')),
        ]);
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        /** @var LaborRate|null $laborRate */
        $laborRate = $this->route('laborRate');

        return [
            'name' => ['required', 'string', 'max:150'],
            'rate_type' => ['required', Rule::in(['hour', 'minute', 'piece', 'operation'])],
            'rate_amount' => ['required', 'numeric', 'min:0'],
            'currency' => ['required', 'string', 'size:3'],
            'effective_from' => ['required', 'date'],
            'effective_to' => ['nullable', 'date', 'after_or_equal:effective_from'],
            'is_active' => ['boolean'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'rate_type.in' => 'El tipo de tarifa debe ser por hora, minuto, pieza u operación.',
            'effective_to.after_or_equal' => 'La fecha final debe ser igual o posterior a la fecha inicial.',
        ];
    }
}
