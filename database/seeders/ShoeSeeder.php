<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ShoeSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('shoes')->insert([
            [
                'rating_fk' => 5,
                'gender_fk' => 2,
                'title' => 'Louis Vuitton Marrón',
                'price' => 1799,
                'text' => 'Los zapatos marrones Louis Vuitton combinan elegancia clásica y lujo moderno. Confeccionados en cuero premium, son el detalle perfecto para un look impecable. Distinción en cada paso.',
                'created_at' => now(),
                'updated_at' => now()
                /*zapatillaHombre1*/
            ],
            [
                'rating_fk' => 5,
                'gender_fk' => 2,
                'title' => 'Zapatos H Azul',
                'price' => 1799,
                'text' => 'Los zapatos azules de Hermès fusionan artesanía francesa y diseño audaz. Confeccionados en cuero de alta gama, elevan cualquier look con un toque de color y distinción.',
                'created_at' => now(),
                'updated_at' => now()
                /*zapatillasNenes1*/
            ],
            [
                'rating_fk' => 5,
                'gender_fk' => 1,
                'title' => 'Saint Laurent Paris',
                'price' => 1799,
                'text' => 'Los zapatos grises de YSL redefinen la elegancia urbana. Líneas limpias, cuero refinado y un tono neutro que impone estilo sin esfuerzo.',
                'created_at' => now(),
                'updated_at' => now()
                /*zapatosMujer3*/
            ],
            [
                'rating_fk' => 5,
                'gender_fk' => 1,
                'title' => 'Paris Sweet',
                'price' => 1799,
                'text' => 'Las Paris Sweet negras de mujer son la fusión ideal entre comodidad y elegancia urbana. Versátiles, modernas y siempre listas para destacar.',
                'created_at' => now(),
                'updated_at' => now(),
                /* zapatosMujer */
            ],
            [
                'rating_fk' => 2,
                'gender_fk' => 2,
                'title' => 'H Shoe',
                'price' => 1799,
                'text' => 'Los zapatos Hermès en bordó combinan sofisticación y carácter. Un clásico renovado en un tono que impone presencia con elegancia.',
                'created_at' => now(),
                'updated_at' => now()
                /*zapatillasNenes*/
            ],
            [
                'rating_fk' => 2,
                'gender_fk' => 1,
                'title' => 'H Mujer',
                'price' => 1799,
                'text' => 'Los zapatos Hermès para mujer fusionan diseño atemporal con detalles de alta costura. Sofisticación sutil, hecha para destacar.',
                'created_at' => now(),
                'updated_at' => now()
                /*zapatillasNena*/
            ]
        ]);
    }
}
