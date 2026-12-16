<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Model;

class Advantage extends Model
{
    use HasTranslations, Sortable;

    protected $fillable = [
        'icon',
        'title_id', 'title_en', 'title_zh',
        'description_id', 'description_en', 'description_zh',
        'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
