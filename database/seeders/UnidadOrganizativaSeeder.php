<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\UnidadOrganizativa;

class UnidadOrganizativaSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        UnidadOrganizativa::insert([
            ['id_unidad' => 1, 'Nombre' => 'Planta Central', 'Codigo' => 'PC', 'Estado' => 1],
            ['id_unidad' => 2, 'Nombre' => 'Departamento TI', 'Codigo' => 'TI', 'Estado' => 1],
        ]);
    }
}
