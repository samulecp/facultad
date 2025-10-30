<?php

namespace Database\Seeders;

use App\Models\Materia;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class MateriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $nombres=['Calculo I', 'Estructuras Discretas','Introduccion a la Informatica','Fisica I','Ingles Tecnico I','Calculo II','Algebra Lineal',
        'Programacion I','Fisica II','Ingles Tecnico II','Ecuaciones Diferenciales','Programacion II','Arquitectura de Computadoras','Fisica III',
        'Administracion','Contabilidad','Programacion Ensamblador','Estructura de Datos I','Metodos Numericos','Probabilidades y Estadisticas I',
        'Probabilidades y Estadisticas II','Programacion Logica y Funcional','Estructura de Datos II','Base de Datos I','Lenguajes Formales',
        'Compiladores','Base de Datos II','Sistemas Operativos I','Sistemas de Informacion I','Investigacion Operativa I','Sistemas Operativos II',
        'Sistemas de Informacion II','Investigacion Operativa II','Inteligencia Artificial','Redes I','Ingenieria de Software I','Redes II','Sistemas de Informacion Geografica',
        'Sistemas Expertos','Preparacion y Evaluacion de Proyectos','Taller de Grado I','Ingenieria de Software II','Tecnologia Web','Arquitectura de Software',
        'Modalidad de Titulacion Licenciatura','Criptografia y Seguridad','Control y Automatizacion','Interaccion Hombre-Computador','Sistemas Distribuidos',
        'Topicos Avanzados de Programacion','Programacion de Aplicaciones de Tiempo Real','Programacion Grafica','Modelacion y Simulacion de Sistemas'
    ];

        foreach($nombres as $key => $nombre){
            Materia::create([
                'nombre' => $nombre,
                'carga_horaria' => 90
            
            ]);
        }
    }
}
