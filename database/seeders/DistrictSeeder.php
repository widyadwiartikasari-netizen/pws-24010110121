<?php

namespace Database\Seeders;

use App\Models\City;
use App\Models\District;
use Illuminate\Database\Seeder;

class DistrictSeeder extends Seeder
{
    public function run(): void
    {
        $tanahLaut = City::where('code', '63.01')->firstOrFail();
        District::create(['city_id' => $tanahLaut->id, 'code' => '63.01.03', 'name' => 'Pelaihari']);
        District::create(['city_id' => $tanahLaut->id, 'code' => '63.01.02', 'name' => 'Jorong']);

        $banjar = City::where('code', '63.03')->firstOrFail();
        District::create(['city_id' => $banjar->id, 'code' => '63.03.05', 'name' => 'Martapura']);
        District::create(['city_id' => $banjar->id, 'code' => '63.03.02', 'name' => 'Kertak Hanyar']);

        $banjarmasin = City::where('code', '63.71')->firstOrFail();
        District::create(['city_id' => $banjarmasin->id, 'code' => '63.71.01', 'name' => 'Banjarmasin Selatan']);
        District::create(['city_id' => $banjarmasin->id, 'code' => '63.71.03', 'name' => 'Banjarmasin Barat']);

        $banjarbaru = City::where('code', '63.72')->firstOrFail();
        District::create(['city_id' => $banjarbaru->id, 'code' => '63.72.02', 'name' => 'Landasan Ulin']);
        District::create(['city_id' => $banjarbaru->id, 'code' => '63.72.05', 'name' => 'Banjarbaru Selatan']);
    }
}