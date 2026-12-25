<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetRecord extends Model
{
    use HasFactory;

    protected $fillable =
        [
            'event_id',
            'category_id',
            'type',
            'transaction_name',
            'amount',
            'description',
            'transaction_date',
        ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
        ];

    }

    public function event()
    {
        return $this->belongsTo(Event::class, 'event_id');
    }

    public function category()
    {
        return $this->belongsTo(BudgetCategory::class, 'category_id');
    }
}
