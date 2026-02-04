<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Paciente;

class PacienteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Paciente::create([
            'Apodo'=> 'Spark',
            'Edad'=> 10,
            'Peso'=> 20.5,
            'UltimaCita'=> '2026-03-20',
        ]);

        Paciente::create([
            'Apodo'=> 'Kina',
            'Edad'=> 6,
            'Peso'=> 33.24,
            'UltimaCita'=> '2024-06-08',
        ]);

        Paciente::create([
            'Apodo'=> 'Sam',
            'Edad'=> 20,
            'Peso'=> 40.12,
            'UltimaCita'=> '2020-04-12',
        ]);
    }
}
