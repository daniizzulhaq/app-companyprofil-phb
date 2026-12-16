<?php

namespace App\Http\Requests\Admin;

use Illuminate\Validation\Rule;

class AppearanceRequest extends AdminFormRequest
{
    protected array $booleanFields = ['reset_hero_image'];

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $sections = json_decode((string) $this->input('home_sections'), true);

        $this->merge([
            'home_sections' => is_array($sections) ? $sections : [],
            'hero_stats' => array_values(array_filter(
                (array) $this->input('hero_stats', []),
                fn ($row) => is_array($row) && filled($row['value'] ?? null)
            )),
        ]);
    }

    public function rules(): array
    {
        $fonts = array_keys(config('site.fonts'));
        $hex = ['required', 'string', 'regex:/^#[0-9A-Fa-f]{6}$/'];

        return [
            'color_primary' => $hex,
            'color_secondary' => $hex,
            'font_heading' => ['required', Rule::in($fonts)],
            'font_body' => ['required', Rule::in($fonts)],
            'hero_image' => $this->imageRule(),
            'reset_hero_image' => ['boolean'],
            ...$this->localized('hero_title', ['string', 'max:150'], true),
            ...$this->localized('hero_subtitle', ['string', 'max:400']),
            ...$this->localized('hero_cta1_text', ['string', 'max:40']),
            'hero_cta1_link' => ['nullable', 'string', 'max:255'],
            ...$this->localized('hero_cta2_text', ['string', 'max:40']),
            'hero_cta2_link' => ['nullable', 'string', 'max:255'],
            'hero_stats' => ['array', 'max:4'],
            'hero_stats.*.value' => ['required', 'string', 'max:20'],
            'hero_stats.*.label_id' => ['nullable', 'string', 'max:40'],
            'hero_stats.*.label_en' => ['nullable', 'string', 'max:40'],
            'hero_stats.*.label_zh' => ['nullable', 'string', 'max:40'],
            ...$this->localized('cta_title', ['string', 'max:120']),
            ...$this->localized('cta_subtitle', ['string', 'max:300']),
            'home_sections' => ['required', 'array'],
            'home_sections.*.key' => ['required', Rule::in(array_keys(config('site.sections')))],
            'home_sections.*.visible' => ['required', 'boolean'],
        ];
    }

    public function messages(): array
    {
        return [
            'color_primary.regex' => 'Warna primer harus berformat hex, mis. #D4A03C.',
            'color_secondary.regex' => 'Warna sekunder harus berformat hex, mis. #0B2E6F.',
        ];
    }
}
