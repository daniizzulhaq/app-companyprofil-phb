<?php

namespace App\Http\Requests\Admin;

use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PortfolioRequest extends AdminFormRequest
{
    protected array $booleanFields = ['is_active'];

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $this->merge([
            'slug' => Str::slug((string) ($this->input('slug') ?: $this->input('title_id'))),
            'technologies' => collect(explode(',', (string) $this->input('technologies')))
                ->map(fn ($t) => trim($t))->filter()->unique()->values()->all(),
        ]);
    }

    public function rules(): array
    {
        $portfolio = $this->route('portfolio');

        return [
            ...$this->localized('title', ['string', 'max:150'], true),
            'slug' => ['required', 'string', 'max:180', 'alpha_dash', Rule::unique('portfolios', 'slug')->ignore($portfolio)],
            'category' => ['required', Rule::in(array_keys(config('site.portfolio_categories')))],
            'client' => ['nullable', 'string', 'max:150'],
            ...$this->localized('excerpt', ['string', 'max:500']),
            ...$this->localized('description', ['string', 'max:20000']),
            'demo_url' => ['nullable', 'url:http,https', 'max:255'],
            'technologies' => ['array', 'max:15'],
            'technologies.*' => ['string', 'max:40'],
            'project_date' => ['nullable', 'date'],
            'sort_order' => ['required', 'integer', 'min:0', 'max:9999'],
            'is_active' => ['boolean'],
            'image' => [$portfolio ? 'nullable' : 'required', ...array_slice($this->imageRule(), 1)],
            'gallery' => ['nullable', 'array', 'max:12'],
            'gallery.*' => $this->imageRule(),
        ];
    }
}
