<?php

namespace App\Http\Requests\Admin;

use App\Models\Post;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PostRequest extends AdminFormRequest
{
    protected array $booleanFields = ['remove_thumbnail'];

    protected function prepareForValidation(): void
    {
        parent::prepareForValidation();

        $this->merge([
            'slug' => Str::slug((string) ($this->input('slug') ?: $this->input('title_id'))),
        ]);
    }

    public function rules(): array
    {
        return [
            ...$this->localized('title', ['string', 'max:200'], true),
            'slug' => ['required', 'string', 'max:220', 'alpha_dash', Rule::unique('posts', 'slug')->ignore($this->route('post'))],
            ...$this->localized('excerpt', ['string', 'max:500']),
            ...$this->localized('content', ['string', 'max:200000'], true),
            'status' => ['required', Rule::in([Post::STATUS_DRAFT, Post::STATUS_PUBLISHED])],
            'published_at' => ['nullable', 'date'],
            'meta_title' => ['nullable', 'string', 'max:255'],
            'meta_description' => ['nullable', 'string', 'max:300'],
            'thumbnail' => $this->imageRule(),
            'remove_thumbnail' => ['boolean'],
        ];
    }
}
