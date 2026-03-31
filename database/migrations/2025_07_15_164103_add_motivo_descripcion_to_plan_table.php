<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddMotivoDescripcionToPlanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('plan', function (Blueprint $table) {
            // ===========================================
            // ✅ NUEVOS CAMPOS AÑADIDOS A LA TABLA PLAN
            // ===========================================
            $table->string('motivo', 250)->nullable()->after('Estado');
            $table->text('descripcion')->nullable()->after('motivo');
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('plan', function (Blueprint $table) {
            $table->dropColumn('motivo');
            $table->dropColumn('descripcion');
        });
    }
}
