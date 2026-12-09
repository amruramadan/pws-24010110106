<?php

namespace App\Models;

use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\District;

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
