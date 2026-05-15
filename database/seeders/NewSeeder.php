<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class NewSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        DB::table('news')->insert([
            [
                'new_id' => 1,
                'title' => 'Llega al mercado una nueva colección para el invierno',
                'publicate_date' => '2025-06-13',
                'text' => 'Llega a nuestra empresa la colección de zapatillas invernales Zapatillas Nike con tecnología GORE-TEX. Ideales para climas húmedos, ventosos, con lluvia,
                aguanieve o incluso nieve que no permitirán que ingrese la humedad a tus pies. 
                Además, tienen una buena transpirabilidad, que permite que el sudor de tu piel se evapore y se expulse a través del material de la zapatilla.
                Si bien las zapatillas evitan que el agua ingrese a tus pies, no todos los modelos tienen aislamiento para el frío, por lo que se recomienda
                utilizar buenos calcetines. La tecnología GORE-TEX la tendrás en zapatillas para running, senderismo, e incluso urbanas.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'new_id' => 2,
                'title' => 'Botas de Walmart que parecen de Ugg',
                'publicate_date' => '2025-05-13',
                'text' => 'Recientemente, Walmart publicó en su web una oferta imperdible. Las zapatillas peludas de plataforma para mujeres y hombres de la marca Beranmey,
                un dupe que evoca el modelo Disquette de Ugg que se vende a US$110. Sin embargo, en la cadena de supermercados se puede conseguir por solo US$17.
                Según se detalla en el sitio de Walmart, las zapatillas Beranmey no solo son aptas para mujeres y hombres, sino que también poseen una suela antideslizante y están
                forradas con cálida gamuza peluda genuina, lo que las hace perfectas para uso tanto en interiores como en exteriores.
                Este modelo, idéntico al de Ugg, pero con un costo un 80% menor, se ofrece en cuatro tonos de color: marrón, crudo, gris y negro. Además, su peso es ideal para estar
                protegido y cómodo, ya que son ultralivianas y solo pesan un poco más de 250 gramos.',
                'created_at' => now(),
                'updated_at' => now()
            ],
            [
                'new_id' => 3,
                'title' => 'Qué objeto de cocina se puede usar para lustrar los zapatos?',
                'publicate_date' => '2024-11-12',
                'text' => 'Vivir en un departamento con pocos metros cuadrados puede ser todo un reto cuando se trata de mantener el orden. Con espacio limitado, cada centímetro cuenta,
                y hay que pensar bien cómo almacenar las pertenencias para que el lugar luzca limpio y acogedor. Ropa, libros, artículos de cocina: todo necesita su sitio, pero encontrar ese lugar
                puede ser más difícil de lo que parece. Sin dudas, uno de los mayores desafíos en este sentido es cómo organizar los zapatos, que muchas veces quedan en rincones inesperados,
                desparramados en el piso, o hasta ocupando de forma caótica espacio en el armario.
                En los últimos meses, se encontró una solución ingeniosa para este problema que se volvió viral en redes sociales: usar un botellero vertical, el mismo que suele verse lleno
                de botellas de vino o gaseosas, para almacenar el calzado de manera vertical y elegante. Esta técnica se popularizó por su sencillez y efectividad, y capta la atención de quienes buscan formas
                originales de optimizar el espacio.',
                'created_at' => now(),
                'updated_at' => now()
            ]
        ]);
    }
}
