<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use App\Models\OrderType;

class OrdertyprSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        OrderType::insert(
            ['DS_TIP_PED' => 'BOXE', 'CD_CATEGORIA' => 22],
            ['DS_TIP_PED' => 'RAIO X', 'CD_CATEGORIA' => 21],
            ['DS_TIP_PED' => 'MULETAS', 'CD_CATEGORIA' => 23],
            ['DS_TIP_PED' => 'HIDROGINASTICA', 'CD_CATEGORIA' => 22],
            ['DS_TIP_PED' => 'JIU-JITSU', 'CD_CATEGORIA' => 22],
            ['DS_TIP_PED' => 'FUNCIONAL KIDS', 'CD_CATEGORIA' => 22]
        );
    }
}
