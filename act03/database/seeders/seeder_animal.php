<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\animal;

class seeder_animal extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $animales = [ //Para definir los datos
            [
                'nombre' => 'Bobby',
                'tipo' => 'perro',
                'peso' => 15.50,
                'enfermedad' => 'Infección de oído',
                'comentarios' => '',
                'dueno_id' => 1 
            ],
            [
                'nombre' => 'Misifú',
                'tipo' => 'gato',
                'peso' => 4.20,
                'enfermedad' => 'Gastroenteritis',
                'comentarios' => 'Requiere dieta blanda durante 5 días',
                'dueno_id' => 1
            ],
            [
                'nombre' => 'Tambor',
                'tipo' => 'conejo',
                'peso' => 2.10,
                'enfermedad' => 'Crecimiento dental excesivo',
                'comentarios' => 'Necesita morder madera natural',
                'dueno_id' => 2
            ],
            [
                'nombre' => 'Pelusa',
                'tipo' => 'hámster',
                'peso' => 0.15,
                'enfermedad' => 'Resfriado',
                'comentarios' => '',
                'dueno_id' => 3 
            ],
            [
                'nombre' => 'Rex',
                'tipo' => 'perro',
                'peso' => 32.00,
                'enfermedad' => 'Displasia de cadera',
                'comentarios' => 'No puede subir escaleras',
                'dueno_id' => 4 
            ],
        ];

        foreach ($animales as $animal) { //Para crear los datos
            Animal::create($animal);
        }
    }
}
