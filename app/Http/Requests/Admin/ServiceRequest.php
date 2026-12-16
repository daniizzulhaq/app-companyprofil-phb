<?php

namespace App\Http\Requests\Admin;

use App\Support\Icons;
use Illuminate\Validation\Rule;

class ServiceRequest extends AdminFormRequest
{
    protected array $lineFields = ['features'];

    protected array $booleanFields = ['is_active'];

    public function rules(): array
    {
        return [
            'category' => ['required', Rule::in(array_keys(config('site.service_categories')))],
            'icon' => ['required', Rule::in(array_keys(Icons::CONTENT))],
            ...$this->localized('title', ['string', 'max:150'], true),
            ...$this->localized('description', ['string', 'max:1000']),
            ...$this->localizedList('features'),
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['boolean'],
        ];
    }
}
