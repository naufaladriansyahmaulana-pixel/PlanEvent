<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Registration extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'event_ticket_id',
        'ticket_name',
        'participant_id',
        'status',
        'order_id',
        'amount',
        'payment_status',
        'snap_token',
        'payment_type',
        'paid_at',
        'registered_at',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'paid_at' => 'datetime',
            'registered_at' => 'datetime',
            'created_at' => 'datetime',
            'updated_at' => 'datetime',
        ];
    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function participant()
    {
        return $this->belongsTo(User::class, 'participant_id');
    }

    public function ticket()
    {
        return $this->belongsTo(EventTicket::class, 'event_ticket_id');
    }

    public function eventPass()
    {
        return $this->hasOne(EventPass::class, 'registration_id');
    }

    public function feedback()
    {
        return $this->hasOne(EventFeedback::class, 'registration_id');
    }
}
