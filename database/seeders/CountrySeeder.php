<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Seeder;

class CountrySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
         $countries = [
            'Россия', 'США', 'Великобритания', 'Франция', 'Германия',
            'Италия', 'Испания', 'Япония', 'Южная Корея', 'Китай',
            'Индия', 'Канада', 'Австралия', 'Казахстан', 'СССР',
        ];

        foreach ($countries as $name) {
            Country::create(['name' => $name]);
        }
    }
}
