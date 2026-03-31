<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\TipoPlan;

class TipoPlanSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        TipoPlan::insert([
            ['id_tipo' => 1, 'Nombre' => 'Preventivo', 'Estado' => 1],
            ['id_tipo' => 2, 'Nombre' => 'Correctivo', 'Estado' => 1],
            ['id_tipo' => 3, 'Nombre' => 'Detectivo', 'Estado' => 1],
        ]);
    }
}
