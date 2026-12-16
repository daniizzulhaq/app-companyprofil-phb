<?php

namespace App\Models;

use App\Models\Concerns\HasTranslations;
use App\Models\Concerns\Sortable;
use Illuminate\Database\Eloquent\Model;

class Faq extends Model
{
    use HasTranslations, Sortable;

    protected $fillable = [
        'question_id', 'question_en', 'question_zh',
        'answer_id', 'answer_en', 'answer_zh',
        'sort_order', 'is_active',
    ];

    protected function casts(): array
    {
        return ['is_active' => 'boolean'];
    }
}
