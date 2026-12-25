<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class AiChatMessage extends Model
{
    protected $fillable = [
        'user_id',
        'session_id',
        'role',
        'message',
        'is_from_cache',
        'tokens_saved',
    ];

    protected function casts(): array
    {
        return [
            'is_from_cache' => 'boolean',
            'tokens_saved' => 'integer',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function conversation()
    {
        return $this->belongsTo(AiChatConversation::class, 'session_id', 'session_id');
    }
}
