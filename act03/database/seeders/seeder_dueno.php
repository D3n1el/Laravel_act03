<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\dueno;

class seeder_dueno extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $duenos = [ //Define datos
            ['nombre' => 'Juan', 'apellido' => 'Pérez'],
            ['nombre' => 'María', 'apellido' => 'García'],
            ['nombre' => 'Carlos', 'apellido' => 'Rodríguez'],
            ['nombre' => 'Ana', 'apellido' => 'Martínez'],
            ['nombre' => 'Luis', 'apellido' => 'Sánchez'],
        ];

        foreach ($duenos as $dueno) { //Crea datos
            Dueno::create($dueno);
        }
    }
}
