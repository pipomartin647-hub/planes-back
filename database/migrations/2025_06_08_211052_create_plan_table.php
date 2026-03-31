<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    public function up()
    {
        Schema::create('plan', function (Blueprint $table) {
            $table->increments('id_plan');
            $table->string('Nombre', 150);
            $table->string('Ubicacion', 200);
            $table->boolean('Estado')->default(true);

            // FKs
            $table->unsignedInteger('id_tipo')->nullable();
            $table->unsignedInteger('id_unidad')->nullable();
            $table->unsignedInteger('id_usuario')->nullable();
            $table->foreign('id_tipo')->references('id_tipo')->on('tipo_plan');
            $table->foreign('id_unidad')->references('id_unidad')->on('unidad_organizativa');
            $table->foreign('id_usuario')->references('id_usuario')->on('usuario');

            // auditoría
            $table->string('CreatorUserName', 250)->nullable();
            $table->string('CreatorFullUserName', 250)->nullable();
            $table->ipAddress('CreatorIP')->nullable();
            $table->string('UpdaterUserName', 250)->nullable();
            $table->string('UpdaterFullUserName', 250)->nullable();
            $table->ipAddress('UpdaterIP')->nullable();
            $table->string('DeleterUserName', 250)->nullable();
            $table->string('DeleterFullUserName', 250)->nullable();
            $table->ipAddress('DeleterIP')->nullable();

            $table->timestamps();
            $table->softDeletes();
        });
    }


    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::dropIfExists('plan');
    }
}
