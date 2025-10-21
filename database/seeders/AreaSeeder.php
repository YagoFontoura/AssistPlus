<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\Area;

class AreaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {

        Area::insert(
            ['DS_AREA' => 'SAUDE'],
            ['DS_AREA' => 'SERVIÇO SOCIAL'],
            ['DS_AREA' => 'PROJETO'],
            ['DS_AREA' => 'EMPREGO'],
            ['DS_AREA' => 'PEDIDO DE RUA'],
            ['DS_AREA' => 'LIDERANÇAS']
        );
    }
}
