<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePlanCompletadoTable extends Migration
{
    public function up()
    {
        Schema::create('plan_completado', function (Blueprint $table) {
            $table->bigIncrements('id_plan_completado');

            $table->unsignedBigInteger('id_plan_origen_1');
            $table->unsignedBigInteger('id_plan_origen_2');
            $table->unsignedBigInteger('id_plan_final');

            // Auditoría
            $table->string('CreatorUserName', 100)->nullable();
            $table->string('CreatorFullUserName', 255)->nullable();
            $table->string('CreatorIP', 50)->nullable();

            $table->string('UpdaterUserName', 100)->nullable();
            $table->string('UpdaterFullUserName', 255)->nullable();
            $table->string('UpdaterIP', 50)->nullable();

            $table->string('DeleterUserName', 100)->nullable();
            $table->string('DeleterFullUserName', 255)->nullable();
            $table->string('DeleterIP', 50)->nullable();

            $table->timestamps();
            $table->softDeletes();

            // Claves foráneas
            $table->foreign('id_plan_origen_1')->references('id_plan')->on('plan')->onDelete('cascade');
            $table->foreign('id_plan_origen_2')->references('id_plan')->on('plan')->onDelete('cascade');
            $table->foreign('id_plan_final')->references('id_plan')->on('plan')->onDelete('cascade');

            // Restricción opcional para evitar duplicados exactos
            $table->unique(['id_plan_origen_1', 'id_plan_origen_2', 'id_plan_final'], 'uq_plan_combinado');
        });
    }

    public function down()
    {
        Schema::dropIfExists('plan_completado');
    }
}
