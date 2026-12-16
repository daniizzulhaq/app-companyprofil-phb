<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PricingPlan extends Model
{
    use HasTranslations, Sortable;

    protected $fillable = [
        'service_id',
        'name_id', 'name_en', 'name_zh',
        'period_id', 'period_en', 'period_zh',
        'features_id', 'features_en', 'features_zh',
        'price', 'is_popular', 'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return [
            'features_id' => 'array',
            'features_en' => 'array',
            'features_zh' => 'array',
            'price' => 'integer',
            'is_popular' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    /** Kategori paket mengikuti kategori layanan terkait. */
    public function getCategoryAttribute(): string
    {
        return $this->service?->category ?? 'software';
    }
}
