<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class EventPass extends Model
{
    use HasFactory;

    protected $fillable = [
        'registration_id',
        'pass_code',
        'qr_token',
        'issued_at',
    ];

    protected function casts(): array
    {
        return [
            'issued_at' => 'datetime',
        ];
    }

    public function registration()
    {
        return $this->belongsTo(Registration::class, 'registration_id');
    }

    public function checkin()
    {
        return $this->hasOne(Checkin::class, 'event_pass_id');
    }
}
