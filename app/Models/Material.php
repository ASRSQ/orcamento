<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Material extends Model
{
    protected $fillable = [
        'budget_id',
        'name',
        'quantity',
        'unit_price',
        'total_price'
    ];

    public function budget()
    {
        return $this->belongsTo(Budget::class);
    }
}