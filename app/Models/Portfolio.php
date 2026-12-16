<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Str;

class Portfolio extends Model
{
    use HasTranslations, Sortable;

    protected $fillable = [
        'slug', 'category', 'client', 'image',
        'title_id', 'title_en', 'title_zh',
        'excerpt_id', 'excerpt_en', 'excerpt_zh',
        'description_id', 'description_en', 'description_zh',
        'demo_url', 'technologies', 'project_date', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'technologies' => 'array',
            'project_date' => 'date',
            'is_active' => 'boolean',
        ];
    }

    public function images(): HasMany
    {
        return $this->hasMany(PortfolioImage::class)->orderBy('sort_order')->orderBy('id');
    }

    public static function uniqueSlug(string $title, ?int $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'portfolio';
        $slug = $base;
        $i = 2;

        while (static::where('slug', $slug)->when($ignoreId, fn ($q) => $q->whereKeyNot($ignoreId))->exists()) {
            $slug = $base.'-'.$i++;
        }

        return $slug;
    }
}
