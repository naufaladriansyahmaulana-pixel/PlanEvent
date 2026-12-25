<?php

namespace App\Models;

use Illuminate\Database\eloquent\factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class OrganizerRequests extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id',
        'status',
        'reason',
        'documents',
        'rejection_reason',
        'rejection_notes',
        'reviewed',
        'reviewed_by',
        'reviewed_at',
    ];

    protected function casts(): array
    {
        return [
            'documents' => 'array',
            'reviewed_at' => 'datetime',
        ];
    }

    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function reviewer()
    {
        return $this->belongsTo(User::class, 'reviewed_by');
    }
}
