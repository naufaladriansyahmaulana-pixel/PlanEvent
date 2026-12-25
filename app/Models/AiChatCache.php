<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiChatCache extends Model
{
    protected $fillable = [
        'prompt_hash',
        'normalized_prompt',
        'question',
        'answer',
        'model',
        'hit_count',
        'is_faq',
        'category',
    ];

    protected function casts(): array
    {
        return [
            'hit_count' => 'integer',
            'is_faq' => 'boolean',
        ];
    }
}
