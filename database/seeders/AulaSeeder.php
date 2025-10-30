<?php

namespace Database\Seeders;

use App\Models\Aula;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class AulaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        

        for ($i=11; $i <=16 ; $i++) { 
            Aula::create(['estado' => 'Disponible',
        'id_piso' => 1
        ]);
        }
        for ($i=21; $i <=26 ; $i++) { 
            Aula::create(['estado' => 'Disponible',
        'id_piso' => 2
        ]);
        }
        for ($i=31; $i <=36 ; $i++) { 
            Aula::create(['estado' => 'Disponible',
        'id_piso' => 3
        ]);
        }
        for ($i=40; $i <=46 ; $i++) { 
            Aula::create(['estado' => 'Disponible',
        'id_piso' => 4
        ]);
        }
    }
}
