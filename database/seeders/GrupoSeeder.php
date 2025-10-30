<?php

namespace Database\Seeders;

use App\Models\Grupo;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class GrupoSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $codigos=['SA','SX','SC','Z1','Z2','Z3','Z4','Z5','R1','SM','SB','SD','SY','SP','NW','F1','SI','NX','SG','SZ','SE','I1','SF','BI','SN','I2',
    'Z6','SS','SH','SK','C1','ER','SR','W1','CI'];
        
        foreach($codigos as $key => $codigo){
            Grupo::create([
                'codigo' => $codigo
            
            ]);
        }
    }
}
