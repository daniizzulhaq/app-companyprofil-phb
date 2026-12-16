<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Model;

class Testimonial extends Model
{
    use HasTranslations, Sortable;

    protected $fillable = [
        'name', 'position', 'photo', 'rating',
        'content_id', 'content_en', 'content_zh',
        'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['rating' => 'integer', 'is_active' => 'boolean'];
    }
}
