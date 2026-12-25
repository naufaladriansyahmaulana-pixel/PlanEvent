<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EventTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'event_id',
        'name',
        'price',
        'quota',
        'description',
    ];

    protected function casts(): array
    {
        return [
            'price' => 'decimal:2',
            'quota' => 'integer',
        ];
    }

    public function event(): BelongsTo
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function registrations(): HasMany
    {
        return $this->hasMany(Registration::class, 'event_ticket_id');
    }

    public function soldCount(): int
    {
        return $this->registrations()->where('status', 'confirmed')->count();
    }

    public function totalRegistrationsCount(): int
    {
        return $this->registrations()->whereIn('status', ['confirmed', 'pending'])->count();
    }

    public function hasQuota(): bool
    {
        return ! is_null($this->quota) && $this->quota > 0;
    }

    public function remainingQuota(): ?int
    {
        if (! $this->hasQuota()) {
            return null;
        }

        return max(0, $this->quota - $this->soldCount());
    }

    public function isSoldOut(): bool
    {
        if (! $this->hasQuota()) {
            return false;
        }

        return $this->soldCount() >= $this->quota;
    }

    /**
     * Check if ticket tier can be safely deleted.
     * Cannot be deleted if participants have already registered / bought this ticket.
     */
    public function canDelete(): bool
    {
        return $this->registrations()->count() === 0;
    }
}
