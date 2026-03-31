<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Usuario;
use Illuminate\Support\Facades\Hash;

class UsuarioSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * @return void
     */
    public function run()
    {
        // Usuario administrador
        $admin = Usuario::create([
            'Nombre'           => 'Admin',
            'ApellidoPaterno'  => 'Sistema',
            'ApellidoMaterno'  => 'Central',
            'Usuario'          => 'admin',
            'Email'            => 'admin@ejemplo.com',
            'Password'         => Hash::make('secret123'),
            'Foto'             => null,
            'Estado'           => true,
            'id_unidad'        => 1,
            'CreatorUserName'      => 'seeder',
            'CreatorFullUserName'  => 'Seeder Script',
            'CreatorIP'            => '127.0.0.1',
        ]);

        // Usuario operador
        $operador = Usuario::create([
            'Nombre'           => 'Operador',
            'ApellidoPaterno'  => 'Sistema',
            'ApellidoMaterno'  => 'Secundario',
            'Usuario'          => 'operador',
            'Email'            => 'operador@ejemplo.com',
            'Password'         => Hash::make('operador123'),
            'Foto'             => null,
            'Estado'           => true,
            'id_unidad'        => 2,
            'CreatorUserName'      => 'seeder',
            'CreatorFullUserName'  => 'Seeder Script',
            'CreatorIP'            => '127.0.0.1',
        ]);

        // Opcional: asignar roles en tabla pivote
        $admin->roles()->attach(1, [
            'CreatorUserName'     => 'seeder',
            'CreatorFullUserName' => 'Seeder Script',
            'CreatorIP'           => '127.0.0.1',
        ]);
        $operador->roles()->attach(2, [
            'CreatorUserName'     => 'seeder',
            'CreatorFullUserName' => 'Seeder Script',
            'CreatorIP'           => '127.0.0.1',
        ]);
    }
}
