<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\City;
use App\Models\District;

class DistrictSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $districts = [
            [ 'city_code' => '17.05',
              'code' => '17.05.08',
              'name' => 'Seluma Barat'
            ],
             [ 'city_code' => '17.05',
              'code' => '17.05.09',
              'name' => 'Seluma Timur'
            ],
            [ 'city_code' => '17.06',
              'code' => '17.06.01',
              'name' => 'Lubuk Pinang'
            ],
            [ 'city_code' => '17.06',
              'code' => '17.06.02',
              'name' => 'Kota Mukomuko'
            ],
            [ 'city_code' => '17.07',
              'code' => '17.07.01',
              'name' => 'Lebong Utara'
            ],
            [ 'city_code' => '17.07',
              'code' => '17.07.02',
              'name' => 'Lebong Atas'
            ],
            [ 'city_code' => '17.71',
              'code' => '17.71.01',
              'name' => 'Selebar'
            ],
            [ 'city_code' => '17.71',
              'code' => '17.71.02',
              'name' => 'Gading Cempaka'
            ],
        ];
        foreach ($districts as $data) {
            $city = City::where('code', $data['city_code'])->firstOrFail();
            District::create([
                'city_id' => $city->id,
                'code' => $data['code'],
                'name' => $data['name'],
            ]);
        }
    }
}
