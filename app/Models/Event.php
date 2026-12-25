<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Str;

class Event extends Model
{
    use HasFactory;

    protected $fillable = [
        'organizer_id',
        'category_id',
        'name',
        'event_date',
        'start_time',
        'end_time',
        'location',
        'price',
        'quota',
        'description',
        'image',
        'guidebook_path',
        'status',
        'has_certificate',
        'certificate_template',
        'scanner_token',
        'scanner_passcode',
        'legal_documents',
        'pic_name',
        'pic_phone',
        'submission_notes',
        'rejection_reason',
        'rejection_notes',
        'verified_by',
        'verified_at',
        'started_at',
        'completed_at',
    ];

    /**
     * Get or generate unique scanner token and passcode for event staff
     */
    public function getOrCreateScannerToken(): string
    {
        if (empty($this->scanner_token)) {
            $this->scanner_token = Str::random(32);
            $this->scanner_passcode = (string) rand(100000, 999999);
            $this->save();
        }

        return $this->scanner_token;
    }

    protected function casts(): array
    {
        return [
            'event_date' => 'date',
            'price' => 'float',
            'quota' => 'integer',
            'has_certificate' => 'boolean',
            'legal_documents' => 'array',
            'verified_at' => 'datetime',
            'started_at' => 'datetime',
            'completed_at' => 'datetime',
        ];
    }

    public function isOngoing(): bool
    {
        return $this->status === 'ongoing';
    }

    public function isCompleted(): bool
    {
        return $this->status === 'completed';
    }

    public function hasCertificate(): bool
    {
        return (bool) $this->has_certificate;
    }

    public function feedbacks()
    {
        return $this->hasMany(EventFeedback::class, 'event_id');
    }

    public function hasQuota(): bool
    {
        return ! is_null($this->quota) && $this->quota > 0;
    }

    public function confirmedRegistrationsCount(): int
    {
        return $this->registrations()->where('status', 'confirmed')->count();
    }

    public function isSoldOut(): bool
    {
        if (! $this->hasQuota()) {
            return false;
        }

        return $this->confirmedRegistrationsCount() >= $this->quota;
    }

    public function remainingQuota(): ?int
    {
        if (! $this->hasQuota()) {
            return null;
        }

        return max(0, $this->quota - $this->confirmedRegistrationsCount());
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    public function isPendingReview(): bool
    {
        return $this->status === 'pending_review';
    }

    public function isPublished(): bool
    {
        return $this->status === 'published';
    }

    public function isRejected(): bool
    {
        return $this->status === 'rejected';
    }

    public function isDraft(): bool
    {
        return $this->status === 'draft';
    }

    public function hasLegalDocuments(): bool
    {
        return ! empty($this->legal_documents) && is_array($this->legal_documents) && count($this->legal_documents) > 0;
    }

    /**
     * Get the full URL for the event image banner.
     */
    public function getImageUrlAttribute(): string
    {
        if (! $this->image) {
            return asset('images/featured_event.jpg');
        }

        if (str_starts_with($this->image, 'http://') || str_starts_with($this->image, 'https://')) {
            return $this->image;
        }

        if (str_starts_with($this->image, 'images/')) {
            return asset($this->image);
        }

        return asset('images/'.$this->image);
    }

    public function hasGuidebook(): bool
    {
        return ! empty($this->guidebook_path);
    }

    /**
     * Get the full URL for the participant guidebook PDF.
     */
    public function getGuidebookUrlAttribute(): ?string
    {
        if (! $this->guidebook_path) {
            return null;
        }

        if (str_starts_with($this->guidebook_path, 'http://') || str_starts_with($this->guidebook_path, 'https://')) {
            return $this->guidebook_path;
        }

        return asset('storage/'.$this->guidebook_path);
    }

    public function category()
    {
        return $this->belongsTo(EventCategory::class, 'category_id');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'event_id');
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class, 'event_id');
    }

    public function BudgetRecords()
    {
        return $this->hasMany(BudgetRecord::class, 'event_id');
    }

    public function organizer()
    {
        return $this->belongsTo(User::class, 'organizer_id');
    }

    public function registration()
    {
        return $this->hasMany(Registration::class, 'event_id');
    }

    public function registrations()
    {
        return $this->hasMany(Registration::class, 'event_id');
    }

    public function tickets()
    {
        return $this->hasMany(EventTicket::class, 'event_id');
    }

    public function isMultiTier(): bool
    {
        return $this->tickets()->count() > 1;
    }

    public function minTicketPrice(): float
    {
        $min = $this->tickets()->min('price');

        return ! is_null($min) ? (float) $min : (float) ($this->price ?? 0);
    }

    public function maxTicketPrice(): float
    {
        $max = $this->tickets()->max('price');

        return ! is_null($max) ? (float) $max : (float) ($this->price ?? 0);
    }

    public function formattedPriceRange(): string
    {
        $min = $this->minTicketPrice();
        $max = $this->maxTicketPrice();

        if ($min === 0.0 && $max === 0.0) {
            return 'Gratis';
        }

        if ($min === $max) {
            return 'Rp '.number_format($min, 0, ',', '.');
        }

        if ($min === 0.0) {
            return 'Gratis – Rp '.number_format($max, 0, ',', '.');
        }

        return 'Rp '.number_format($min, 0, ',', '.').' – Rp '.number_format($max, 0, ',', '.');
    }

    public function totalCapacity(): ?int
    {
        $tickets = $this->tickets;
        if ($tickets->isEmpty()) {
            return $this->quota;
        }

        if ($tickets->contains(fn ($t) => is_null($t->quota))) {
            return null;
        }

        return (int) $tickets->sum('quota');
    }
}
