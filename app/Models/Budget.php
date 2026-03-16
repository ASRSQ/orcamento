<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Budget extends Model
{
    protected $fillable = [

'client_id',
'title',
'description',

'labor_cost',
'materials_cost',
'total_cost',

'status',

'budget_date',
'delivery_date'

];

    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function materials()
    {
        return $this->hasMany(Material::class);
    }

    public function images()
    {
        return $this->hasMany(BudgetImage::class);
    }
}