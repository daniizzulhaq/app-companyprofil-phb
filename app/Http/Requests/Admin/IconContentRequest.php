<?php

namespace App\Http\Requests\Admin;

use App\Support\Icons;
use Illuminate\Validation\Rule;

/** Dipakai untuk Keunggulan & Alur Kerja (struktur sama). */
class IconContentRequest extends AdminFormRequest
{
    protected array $booleanFields = ['is_active'];

    public function rules(): array
    {
        return [
            'icon' => ['required', Rule::in(array_keys(Icons::CONTENT))],
            ...$this->localized('title', ['string', 'max:150'], true),
            ...$this->localized('description', ['string', 'max:1000']),
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['boolean'],
        ];
    }
}
