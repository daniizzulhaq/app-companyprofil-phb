<?php

namespace App\Http\Requests\Admin;

use Illuminate\Foundation\Http\FormRequest;

abstract class AdminFormRequest extends FormRequest
{
    /** Field textarea "satu item per baris" yang diubah menjadi array per bahasa, mis. ['features']. */
    protected array $lineFields = [];

    /** Checkbox yang harus selalu bernilai true/false. */
    protected array $booleanFields = [];

    public function authorize(): bool
    {
        return (bool) $this->user()?->isAdmin();
    }

    protected function prepareForValidation(): void
    {
        $merge = [];

        foreach ($this->lineFields as $field) {
            foreach ($this->locales() as $locale) {
                $key = "{$field}_{$locale}";
                if (is_string($this->input($key)) || $this->input($key) === null) {
                    $merge[$key] = lines_to_array($this->input($key));
                }
            }
        }

        foreach ($this->booleanFields as $field) {
            $merge[$field] = $this->boolean($field);
        }

        $this->merge($merge);
    }

    protected function locales(): array
    {
        return array_keys(config('site.locales'));
    }

    /**
     * Aturan untuk kolom multi bahasa. Bahasa default (Indonesia) wajib jika $required.
     */
    protected function localized(string $field, array $rules, bool $required = false): array
    {
        $default = config('site.default_locale', 'id');
        $result = [];

        foreach ($this->locales() as $locale) {
            $result["{$field}_{$locale}"] = [($required && $locale === $default) ? 'required' : 'nullable', ...$rules];
        }

        return $result;
    }

    /** Aturan untuk field daftar (fitur) multi bahasa. */
    protected function localizedList(string $field, int $max = 20): array
    {
        $result = [];
        foreach ($this->locales() as $locale) {
            $result["{$field}_{$locale}"] = ['nullable', 'array', "max:{$max}"];
            $result["{$field}_{$locale}.*"] = ['string', 'max:255'];
        }

        return $result;
    }

    protected function imageRule(int $maxKb = 0): array
    {
        return ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:'.($maxKb ?: config('site.image.max_upload_kb', 4096))];
    }

    public function attributes(): array
    {
        $labels = config('site.locales');
        $attributes = [];

        foreach (array_keys($this->rules()) as $key) {
            if (preg_match('/^(.+)_(id|en|zh)$/', $key, $m)) {
                $attributes[$key] = str_replace('_', ' ', $m[1]).' ('.$labels[$m[2]].')';
            }
        }

        return $attributes;
    }
}
