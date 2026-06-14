<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Aula;

class AulaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Aula::create(['nombre_sala' => 'Laboratorio 1']);
        Aula::create(['nombre_sala' => 'Biblioteca']);
        Aula::create(['nombre_sala' => 'Preceptoría']);
        Aula::create(['nombre_sala' => 'Secretaría']);
    }
}
