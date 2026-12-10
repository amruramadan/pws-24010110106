<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\Province;
use App\Models\District;

class CitySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $province = Province::where('code', 'BKL')->firstOrFail();

        City::create([
            'code' => '17.71',
            'name' => 'Kota Bengkulu',
            'province_id' => $province->id,
        ]);
        City::create([
            'code' => '17.05',
            'name' => 'Kabupaten Seluma',
            'province_id' => $province->id,
        ]);
         City::create([
            'code' => '17.07',
            'name' => 'Kabupaten Lebong',
            'province_id' => $province->id,
        ]);
         City::create([
            'code' => '17.06',
            'name' => 'Kabupaten Mukomuko',
            'province_id' => $province->id,
        ]);
        
    }
}
