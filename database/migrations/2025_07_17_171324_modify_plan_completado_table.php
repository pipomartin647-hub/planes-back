<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class ModifyPlanCompletadoTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('plan_completado', function (Blueprint $table) {
            // Eliminar las columnas viejas
            $table->dropUnique('uq_plan_combinado');
            $table->dropForeign(['id_plan_origen_1']);
            $table->dropForeign(['id_plan_origen_2']);
            $table->dropColumn(['id_plan_origen_1', 'id_plan_origen_2']);

            // Agregar el nuevo campo id_plan_origen (reutilizable múltiples veces)
            $table->unsignedBigInteger('id_plan_origen')->after('id_plan_completado')->nullable();

            // Crear la nueva clave foránea
            $table->foreign('id_plan_origen')->references('id_plan')->on('plan')->onDelete('cascade');

            // Crear nueva combinación única
            $table->unique(['id_plan_origen', 'id_plan_final'], 'uq_plan_completado');
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('plan_completado', function (Blueprint $table) {
            $table->dropUnique('uq_plan_completado');
            $table->dropForeign(['id_plan_origen']);
            $table->dropColumn('id_plan_origen');

            // Restaurar los dos campos originales (si deseas)
            $table->unsignedBigInteger('id_plan_origen_1')->nullable();
            $table->unsignedBigInteger('id_plan_origen_2')->nullable();

            $table->foreign('id_plan_origen_1')->references('id_plan')->on('plan')->onDelete('cascade');
            $table->foreign('id_plan_origen_2')->references('id_plan')->on('plan')->onDelete('cascade');

            $table->unique(['id_plan_origen_1', 'id_plan_origen_2', 'id_plan_final'], 'uq_plan_combinado');
        });
    }
}
