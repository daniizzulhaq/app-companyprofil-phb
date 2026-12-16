<?php

namespace App\Http\Requests\Admin;

class PricingPlanRequest extends AdminFormRequest
{
    protected array $lineFields = ['features'];

    protected array $booleanFields = ['is_active', 'is_popular'];

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        // "Rp 3.500.000" -> 3500000
        if (is_string($this->input('price'))) {
            $this->merge(['price' => preg_replace('/\D+/', '', $this->input('price'))]);
        }
    }

    public function rules(): array
    {
        return [
            'service_id' => ['nullable', 'integer', 'exists:services,id'],
            ...$this->localized('name', ['string', 'max:150'], true),
            ...$this->localized('period', ['string', 'max:100']),
            ...$this->localizedList('features'),
            'price' => ['required', 'integer', 'min:0', 'max:999999999999'],
            'is_popular' => ['boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['boolean'],
        ];
    }
}
