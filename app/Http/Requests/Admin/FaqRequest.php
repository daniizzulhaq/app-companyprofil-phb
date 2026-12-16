<?php

namespace App\Http\Requests\Admin;

class FaqRequest extends AdminFormRequest
{
    protected array $booleanFields = ['is_active'];

    public function rules(): array
    {
        return [
            ...$this->localized('question', ['string', 'max:500'], true),
            ...$this->localized('answer', ['string', 'max:3000'], true),
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['boolean'],
        ];
    }
}
