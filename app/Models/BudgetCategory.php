<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class BudgetCategory extends Model
{
    use HasFactory;

    protected $fillable =
        [
            'name',
            'description',

        ];

    public function budgetRecords()
    {
        return $this->hasMany(BudgetRecord::class, 'category_id');
    }
}
