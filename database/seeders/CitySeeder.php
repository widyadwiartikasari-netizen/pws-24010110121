<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\Province;
use Illuminate\Database\Seeder;

class CitySeeder extends Seeder
{
    public function run(): void
    {
        $province = Province::where('code', 'KALSEL')->firstOrFail();

        City::create(['province_id' => $province->id, 'code' => '63.01', 'name' => 'Kabupaten Tanah Laut']);
        City::create(['province_id' => $province->id, 'code' => '63.03', 'name' => 'Kabupaten Banjar']);
        City::create(['province_id' => $province->id, 'code' => '63.71', 'name' => 'Kota Banjarmasin']);
        City::create(['province_id' => $province->id, 'code' => '63.72', 'name' => 'Kota Banjarbaru']);
    }
}