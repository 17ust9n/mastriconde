<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class GenderSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('genders')->insert([
            ['gender_id'=> 1, 'name'=>'Mujer','created_at'=>now(), 'updated_at'=>now()],
            ['gender_id'=> 2, 'name'=>'Varón','created_at'=>now(), 'updated_at'=>now()],
        ]);

    }
}
