<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddEstadoToUsuarioRolTable extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
    {
        Schema::table('usuario_rol', function (Blueprint $table) {
            // Estado: 1 = activo, 0 = inactivo
            $table->boolean('estado')->default(0)->after('id_rol');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down()
    {
        Schema::table('usuario_rol', function (Blueprint $table) {
            $table->dropColumn('estado');
        });
    }
}
