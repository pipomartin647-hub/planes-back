<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class EstadoPlanSeeder extends Seeder
{
    public function run()
    {
        $estados = [
            'Borrador',
            'Completado',
            'Correcciones',
            'Aprobado'
        ];

        foreach ($estados as $estado) {
            DB::table('estado_plan')->insert([
                'nombre_estado' => $estado,
                'created_at' => Carbon::now(),
                'updated_at' => Carbon::now()
            ]);
        }
    }
}
