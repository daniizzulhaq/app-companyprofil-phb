<?php

namespace Database\Seeders\Support;

trait Localized
{
    /**
     * l('title', ['Judul', 'Title', '标题']) => ['title_id' => ..., 'title_en' => ..., 'title_zh' => ...]
     */
    protected static function l(string $field, array $values): array
    {
        return array_combine(
            array_map(fn ($l) => "{$field}_{$l}", ['id', 'en', 'zh']),
            $values
        );
    }
}
