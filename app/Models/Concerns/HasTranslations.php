<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

/**
 * Kolom multi bahasa memakai suffix locale: title_id, title_en, title_zh.
 * $model->t('title') mengembalikan nilai sesuai bahasa aktif, fallback ke Indonesia.
 */
trait HasTranslations
{
    public function t(string $field, ?string $locale = null): mixed
    {
        $locale ??= app()->getLocale();
        $value = $this->getAttribute("{$field}_{$locale}");

        if (blank($value)) {
            $value = $this->getAttribute($field.'_'.config('site.default_locale', 'id'));
        }

        return $value;
    }

    /**
     * Daftar nama kolom untuk sebuah field di semua bahasa, mis. ['title_id', 'title_en', 'title_zh'].
     */
    public static function localizedColumns(string $field): array
    {
        return array_map(fn ($l) => "{$field}_{$l}", array_keys(config('site.locales')));
    }

    /**
     * Pencarian di kolom multi bahasa (mis. ['title'] => title_id/en/zh) + kolom biasa.
     */
    public function scopeSearch(Builder $query, ?string $term, array $fields, array $plain = []): Builder
    {
        $term = trim((string) $term);
        if ($term === '') {
            return $query;
        }

        $columns = collect($fields)->flatMap(fn ($f) => static::localizedColumns($f))->merge($plain);

        return $query->where(function (Builder $q) use ($columns, $term) {
            foreach ($columns as $column) {
                $q->orWhere($column, 'like', '%'.addcslashes($term, '%_\\').'%');
            }
        });
    }
}
