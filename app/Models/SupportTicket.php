<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class SupportTicket extends Model
{
    use HasFactory;

    protected $fillable = [
        'ticket_number',
        'user_id',
        'support_chat_id',
        'created_by_admin_id',
        'assigned_to_id',
        'category',
        'priority',
        'status',
        'subject',
        'description',
        'resolution_notes',
        'last_replied_at',
        'resolved_at',
    ];

    /**
     * Generate unique ticket number format: TKT-YYYYMMDD-XXXXX
     */
    public static function generateTicketNumber(): string
    {
        return 'TKT-'.date('Ymd').'-'.strtoupper(Str::random(5));
    }

    protected function casts(): array
    {
        return [
            'last_replied_at' => 'datetime',
            'resolved_at' => 'datetime',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    public function supportChat(): BelongsTo
    {
        return $this->belongsTo(SupportChat::class, 'support_chat_id');
    }

    public function createdByAdmin(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by_admin_id');
    }

    public function assignedTo(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to_id');
    }

    public function messages(): HasMany
    {
        return $this->hasMany(SupportTicketMessage::class, 'support_ticket_id')->oldest();
    }

    public function latestMessage(): HasOne
    {
        return $this->hasOne(SupportTicketMessage::class, 'support_ticket_id')->latestOfMany();
    }

    /**
     * Human-readable label for ticket status.
     */
    public function getStatusLabelAttribute(): string
    {
        return match ($this->status) {
            'open' => 'Menunggu Penanganan',
            'in_progress' => 'Sedang Ditangani',
            'resolved' => 'Selesai / Teratasi',
            'closed' => 'Ditutup',
            default => ucfirst($this->status),
        };
    }

    /**
     * Badge CSS class for status.
     */
    public function getStatusBadgeClassAttribute(): string
    {
        return match ($this->status) {
            'open' => 'bg-amber-100 text-amber-800 border border-amber-200',
            'in_progress' => 'bg-indigo-100 text-indigo-800 border border-indigo-200',
            'resolved' => 'bg-emerald-100 text-emerald-800 border border-emerald-200',
            'closed' => 'bg-slate-100 text-slate-600 border border-slate-200',
            default => 'bg-slate-100 text-slate-700',
        };
    }

    /**
     * Human-readable category label.
     */
    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'lupa_password' => 'Lupa / Reset Password Akun',
            'tiket_qr' => 'Kendala Tiket & QR Code',
            'verifikasi_organizer' => 'Verifikasi Dokumen Organizer',
            'pembayaran_refund' => 'Pembayaran & Refund Tiket',
            'kendala_akun' => 'Kendala Akun & Login',
            default => 'Pertanyaan / Bantuan Umum',
        };
    }

    /**
     * Priority label in Indonesian.
     */
    public function getPriorityLabelAttribute(): string
    {
        return match ($this->priority) {
            'urgent' => 'Mendesak / Darurat',
            'high' => 'Tinggi',
            'medium' => 'Sedang',
            'low' => 'Rendah',
            default => ucfirst($this->priority),
        };
    }

    /**
     * Priority Badge CSS.
     */
    public function getPriorityBadgeClassAttribute(): string
    {
        return match ($this->priority) {
            'urgent' => 'bg-rose-100 text-rose-800 border border-rose-200 font-extrabold',
            'high' => 'bg-orange-100 text-orange-800 border border-orange-200',
            'medium' => 'bg-blue-100 text-blue-800 border border-blue-200',
            'low' => 'bg-slate-100 text-slate-700 border border-slate-200',
            default => 'bg-slate-100 text-slate-700',
        };
    }
}
