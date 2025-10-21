<?php

namespace Database\Seeders;

use App\Models\Categoria;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CategoriaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Categoria::insert(
            ['DS_CATEGORIA' => 'PARTICULAR'],
            ['DS_CATEGORIA' => 'RESSONANCIA MAGNETICA'],
            ['DS_CATEGORIA' => 'TOMOGRAFIA'],
            ['DS_CATEGORIA' => 'RAIO X'],
            ['DS_CATEGORIA' => 'DENSITOMETRIA'],
            ['DS_CATEGORIA' => 'CIRURGIA'],
            ['DS_CATEGORIA' => 'EXAME EM GERAL'],
            ['DS_CATEGORIA' => 'CONSULTA'],
            ['DS_CATEGORIA' => 'MATERIAL DE SAUDE'],
            ['DS_CATEGORIA' => 'EMPREGOS'],
            ['DS_CATEGORIA' => 'EXAME LABORATORIAL'],
            ['DS_CATEGORIA' => 'DOACAO'],
            ['DS_CATEGORIA' => 'ECOCARDIOGRAFIA'],
            ['DS_CATEGORIA' => 'MAMOGRAFIA'],
            ['DS_CATEGORIA' => 'SERVICO SOCIAL'],
            ['DS_CATEGORIA' => 'ENDOSCOPIA'],
            ['DS_CATEGORIA' => 'EXAME DE IMAGEM'],
            ['DS_CATEGORIA' => 'EXCURSIONISTAS'],
            ['DS_CATEGORIA' => 'SERVIÇO SOCIAL'],
            ['DS_CATEGORIA' => 'ULTRASSONOGRAFIA']
        );
    }
}
