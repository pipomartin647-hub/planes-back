<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class UpdateEstadoFieldInPlanTable extends Migration
{
    public function up()
    {
        Schema::table('plan', function (Blueprint $table) {
            // Eliminar el campo booleano anterior
            $table->dropColumn('Estado');

            // Agregar el nuevo campo de estado con FK
            $table->unsignedInteger('id_estado')->nullable()->after('id_usuario');
            $table->foreign('id_estado')->references('id_estado')->on('estado_plan');
        });
    }

    public function down()
    {
        Schema::table('plan', function (Blueprint $table) {
            // Eliminar la nueva relación
            $table->dropForeign(['id_estado']);
            $table->dropColumn('id_estado');

            // Volver a agregar el booleano anterior
            $table->boolean('Estado')->default(true);
        });
    }
}
