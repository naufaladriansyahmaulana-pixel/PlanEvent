<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Task extends Model
{
    use HasFactory;

    protected $fillable =

        [
            'event_id',
            'assigned_to',
            'title',
            'description',
            'deadline',
            'status',
            'progress',
        ];

    protected function casts(): array
    {
        return [
            'deadline' => 'date',
        ];

    }

    public function event()
    {

        return $this->belongsTo(Event::class, 'event_id');

    }

    public function assigned()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    public function assignee()
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }
}
