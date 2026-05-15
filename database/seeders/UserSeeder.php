<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
    $email = 'sara@za.com';

    // Verificamos si el correo ya existe
    if (!DB::table('users')->where('email', $email)->exists()) {
        DB::table('users')->insert([
            'name' => 'admin',
            'email' => $email,
            'password' => Hash::make('asdasd'),
            'created_at' => now(),
            'updated_at' => now()
        ]);
    }
}
}
