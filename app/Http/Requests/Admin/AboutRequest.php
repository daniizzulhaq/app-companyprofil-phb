<?php

namespace App\Http\Requests\Admin;

class AboutRequest extends AdminFormRequest
{
    protected array $booleanFields = ['remove_about_image'];

    public function rules(): array
    {
        return [
            ...$this->localized('about_headline', ['string', 'max:150'], true),
            ...$this->localized('about_description', ['string', 'max:3000'], true),
            ...$this->localized('about_vision', ['string', 'max:1000']),
            ...$this->localized('about_mission', ['string', 'max:2000']),
            ...$this->localized('about_values', ['string', 'max:2000']),
            'about_image' => $this->imageRule(),
            'remove_about_image' => ['boolean'],
        ];
    }
}
