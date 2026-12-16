<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    use HasTranslations, Sortable;

    protected $fillable = [
        'category', 'icon',
        'title_id', 'title_en', 'title_zh',
        'description_id', 'description_en', 'description_zh',
        'features_id', 'features_en', 'features_zh',
        'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'features_id' => 'array',
            'features_en' => 'array',
            'features_zh' => 'array',
            'is_active' => 'boolean',
        ];
    }

    public function pricingPlans(): HasMany
    {
        return $this->hasMany(PricingPlan::class);
    }
}
