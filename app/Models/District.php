<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;

#[Fillable([
        'city_id',
        'code',
        'name'
    ])]
class District extends Model
{
    public function city()
    {
        return $this->belongsTo(City::class);
    }
}
