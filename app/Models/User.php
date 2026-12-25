<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'email_verified_at',
        'avatar',
        'phone',
        'location',
        'timezone',
        'account_status',
        'suspension_reason',
        'suspended_at',
        'suspended_by',
        'is_verified_badge',
        'verification_status',
        'verification_type',
        'verification_id_card',
        'verification_notes',
        'verification_applied_at',
        'subscription_tier',
        'subscription_expires_at',
    ];

    /**
     * Get the URL for the user's avatar.
     */
    public function getAvatarUrlAttribute(): ?string
    {
        if (! empty($this->avatar)) {
            // If already a full URL
            if (str_starts_with($this->avatar, 'http://') || str_starts_with($this->avatar, 'https://')) {
                return $this->avatar;
            }

            return asset('storage/'.ltrim($this->avatar, '/'));
        }

        return null;
    }

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'suspended_at' => 'datetime',
            'is_verified_badge' => 'boolean',
            'verification_applied_at' => 'datetime',
            'subscription_expires_at' => 'datetime',
        ];
    }

    public function events()
    {
        return $this->hasMany(Event::class, 'organizer_id');
    }

    public function registration()
    {
        return $this->hasMany(Registration::class, 'participant_id');
    }

    public function OrganizerRequests()
    {
        return $this->hasMany(OrganizerRequests::class, 'user_id');
    }

    public function reviewOrganizerRequests()
    {
        return $this->hasMany(OrganizerRequests::class, 'reviewed_by');
    }

    public function tasks()
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    public function activityLogs()
    {
        return $this->hasMany(AdminActivityLog::class, 'user_id');
    }

    public function isSuperAdmin(): bool
    {
        return in_array($this->role, ['superadmin', 'admin'], true);
    }

    public function isAdminCs(): bool
    {
        return $this->role === 'admin_cs';
    }

    public function isAdminVerifier(): bool
    {
        return $this->role === 'admin_verifier';
    }

    public function isStaffAdmin(): bool
    {
        return in_array($this->role, ['superadmin', 'admin', 'admin_cs', 'admin_verifier'], true);
    }

    public function isOrganizer(): bool
    {
        return $this->role === 'organizer';
    }

    public function followers()
    {
        return $this->belongsToMany(self::class, 'user_follows', 'following_id', 'follower_id')->withTimestamps();
    }

    public function following()
    {
        return $this->belongsToMany(self::class, 'user_follows', 'follower_id', 'following_id')->withTimestamps();
    }

    public function notificationsList()
    {
        return $this->hasMany(UserNotification::class)->latest();
    }

    public function suspendedByUser()
    {
        return $this->belongsTo(self::class, 'suspended_by');
    }

    public function isFollowedBy(?self $user): bool
    {
        if (! $user) {
            return false;
        }

        return $this->followers()->where('follower_id', $user->id)->exists();
    }

    public function isFollowing(self $user): bool
    {
        return $this->following()->where('following_id', $user->id)->exists();
    }

    public function isSuspended(): bool
    {
        return $this->account_status === 'suspended';
    }

    public function isUnderReview(): bool
    {
        return $this->account_status === 'under_review';
    }

    public function isActive(): bool
    {
        return $this->account_status === 'active' || empty($this->account_status);
    }

    public function hasVerifiedBadge(): bool
    {
        return (bool) $this->is_verified_badge;
    }

    public function vipSubscriptions()
    {
        return $this->hasMany(VipSubscription::class)->latest();
    }

    public function latestVipSubscription()
    {
        return $this->hasOne(VipSubscription::class)->latestOfMany();
    }

    public function hasActiveSubscription(): bool
    {
        if (empty($this->subscription_tier)) {
            return false;
        }

        return $this->subscription_expires_at === null || $this->subscription_expires_at->isFuture();
    }

    public function isVip(): bool
    {
        if ($this->subscription_tier !== 'vip') {
            return false;
        }

        return $this->subscription_expires_at === null || $this->subscription_expires_at->isFuture();
    }

    public function activateVip(int $months = 1, ?string $orderId = null, ?string $paymentType = 'midtrans', int $amount = 49000): VipSubscription
    {
        $baseDate = ($this->isVip() && $this->subscription_expires_at && $this->subscription_expires_at->isFuture())
            ? $this->subscription_expires_at
            : now();

        $expiresAt = $baseDate->copy()->addMonths($months);

        $this->update([
            'subscription_tier' => 'vip',
            'subscription_expires_at' => $expiresAt,
        ]);

        $orderId = $orderId ?? ('VIP-'.$this->id.'-'.date('YmdHis'));

        return VipSubscription::updateOrCreate(
            ['order_id' => $orderId],
            [
                'user_id' => $this->id,
                'plan_name' => "VIP Bulanan ({$months} Bulan)",
                'amount' => $amount,
                'period_months' => $months,
                'status' => 'paid',
                'payment_type' => $paymentType,
                'paid_at' => now(),
                'viewed_at' => $paymentType === 'admin_granted' ? now() : null,
            ]
        );
    }

    public function cancelVip(?User $admin = null, ?string $reason = null): void
    {
        $this->update([
            'subscription_tier' => null,
            'subscription_expires_at' => now(),
        ]);

        $latestSub = $this->vipSubscriptions()->where('status', 'paid')->first();
        if ($latestSub) {
            $latestSub->update([
                'status' => 'cancelled',
                'cancelled_at' => now(),
                'cancelled_by' => $admin?->id,
                'cancellation_reason' => $reason ?? 'Dibatalkan oleh administrator karena tidak sah/tidak valid.',
            ]);
        }
    }

    public function getFollowersCountAttribute(): int
    {
        return $this->followers()->count();
    }

    public function getFollowingCountAttribute(): int
    {
        return $this->following()->count();
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->account_status) {
            'suspended' => 'Dibekukan (Banned)',
            'under_review' => 'Sedang Ditinjau',
            default => 'Aktif',
        };
    }

    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->account_status) {
            'suspended' => 'bg-rose-50 text-rose-700 border border-rose-200',
            'under_review' => 'bg-amber-50 text-amber-700 border border-amber-200',
            default => 'bg-emerald-50 text-emerald-700 border border-emerald-200',
        };
    }

    public function getRoleLabelAttribute(): string
    {
        return match ($this->role) {
            'superadmin', 'admin' => 'Superadmin',
            'admin_cs' => 'Admin CS Support',
            'admin_verifier' => 'Admin Verifikasi Organizer',
            'organizer' => 'Organizer',
            default => 'Participant',
        };
    }
}
