<?php

namespace App\Http\Requests\Admin;

class TestimonialRequest extends AdminFormRequest
{
    protected array $booleanFields = ['is_active', 'remove_photo'];

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:100'],
            'position' => ['nullable', 'string', 'max:150'],
            'rating' => ['required', 'integer', 'between:1,5'],
            ...$this->localized('content', ['string', 'max:1500'], true),
            'photo' => $this->imageRule(2048),
            'remove_photo' => ['boolean'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['boolean'],
        ];
    }
}
