<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddIdEstadoToDetallePlanTable extends Migration
{
    public function up()
    {
        Schema::table('detalle_plan', function (Blueprint $table) {
            $table->unsignedInteger('id_estado')->nullable()->after('version');

            $table->foreign('id_estado')
                ->references('id_estado')
                ->on('estado_plan')
                ->onDelete('set null');
        });
    }

    public function down()
    {
        Schema::table('detalle_plan', function (Blueprint $table) {
            $table->dropForeign(['id_estado']);
            $table->dropColumn('id_estado');
        });
    }
}
