<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Checkin extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_pass_id',
        'checked_in_at',
        'checkin_status',
    ];

    protected function casts(): array
    {
        return
        [
            'checked_in_at' => 'datetime',

        ];
    }

    public function EventPass()
    {
        return $this->belongsTo(EventPass::class, 'event_pass_id');
    }
}
