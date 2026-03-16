<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class BudgetImage extends Model
{
    protected $fillable = [
        'budget_id',
        'image_path'
    ];

    public function budget()
    {
        return $this->belongsTo(Budget::class);
    }
}