<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Country;

class CountrySeeder extends Seeder
{
    public function run(): void
    {
        $countries = [
            ['name' => 'Indonesia', 'iso_code' => 'ID', 'is_active' => true],
            ['name' => 'Philippines', 'iso_code' => 'PH', 'is_active' => true],
            ['name' => 'Myanmar', 'iso_code' => 'MM', 'is_active' => true],
            ['name' => 'India', 'iso_code' => 'IN', 'is_active' => true],
            ['name' => 'Sri Lanka', 'iso_code' => 'LK', 'is_active' => true],
            ['name' => 'Bangladesh', 'iso_code' => 'BD', 'is_active' => true],
            ['name' => 'Cambodia', 'iso_code' => 'KH', 'is_active' => true],
        ];

        foreach ($countries as $country) {
            Country::firstOrCreate(
                ['iso_code' => $country['iso_code']],
                $country
            );
        }
    }
}
