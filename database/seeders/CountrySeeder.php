<?php

namespace Database\Seeders;

use App\Models\Country;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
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
            'Италия', 'Испания', 'Япония', 'Китай', 'Индия',
            'Канада', 'Австралия', 'Бразилия', 'Мексика', 'Южная Корея'
        ];

        foreach ($countries as $country) {
            Country::factory()->create(['name' => $country]);
        }
    }
}
