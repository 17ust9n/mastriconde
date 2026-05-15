<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class UserProfileSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('userprofiles')->insert([
            [
                'user_id' => 1,
                'name' => 'Agustín',
                'gender_fk' => 2,
                'category' => 'Admin',
                'age' => 22,
                'text' => 'Hola Agustin, este es el usuario de Administrador. Con el tienes mas funciones que con los otros usuarios, como empleado o cliente. Usted es el jefe, usted decide como llevar adelante esta empresa, muchos exitos!!',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'user_id' => 2,
                'name' => 'Bianca',
                'gender_fk' => 1,
                'category' => 'Cliente',
                'age' => 30,
                'text' => 'Bienvenida Bianca. Estamos muy contentos que hayas elegido nuestra empresa de calzados. Esperamos poder complacerte, cualquier consulta, comuniquese con Agustin en la tienda.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'user_id' => 3,
                'name' => 'Carlos',
                'gender_fk' => 2,
                'category' => 'Empleado',
                'age' => 28,
                'text' => 'Hola Carlos, has iniciado sesion como el empleado de nuestro local. Agradecemos todo el trabajo que haces todos los dias, estamos contentos de poder trabajar contigo.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'user_id' => 4,
                'name' => 'Lucas',
                'gender_fk' => 1,
                'category' => 'Empleado',
                'age' => 25,
                'text' => 'Hola Lucas, has iniciado sesion como el empleado de nuestro local. Agradecemos todo el trabajo que haces todos los dias, estamos contentos de poder trabajar contigo.',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
