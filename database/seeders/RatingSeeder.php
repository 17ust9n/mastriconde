<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class RatingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('ratings')->insert([
            [
                'rating_id' => 1,
                'name' => 'Bebés',
                'abbreviation' => 'BBY',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'rating_id' => 2,
                'name' => 'Niños de 5 años',
                'abbreviation' => 'CHD',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'rating_id' => 3,
                'name' => 'Niños de 10 años',
                'abbreviation' => 'KID',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'rating_id' => 4,
                'name' => 'Adolescente',
                'abbreviation' => 'TEN',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'rating_id' => 5,
                'name' => 'Adulto',
                'abbreviation' => 'ADL',
                'created_at' => now(),
                'updated_at' => now()
            ],
        ]);
    }
}
