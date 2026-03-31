<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateDetallePlanTable extends Migration
{
    public function up()
    {
        Schema::create('detalle_plan', function (Blueprint $table) {
            $table->id('id_detalle');

            $table->unsignedInteger('id_plan');      // plan al que pertenece
            $table->unsignedInteger('id_tipo');      // tipo plan (ej. 2 = PISLEA)
            $table->unsignedInteger('version');      // versión del detalle

            // Fases 1 a 10 como JSON
            $table->jsonb('fase_1')->nullable();
            $table->jsonb('fase_2')->nullable();
            $table->jsonb('fase_3')->nullable();
            $table->jsonb('fase_4')->nullable();
            $table->jsonb('fase_5')->nullable();
            $table->jsonb('fase_6')->nullable();
            $table->jsonb('fase_7')->nullable();
            $table->jsonb('fase_8')->nullable();
            $table->jsonb('fase_9')->nullable();
            $table->jsonb('fase_10')->nullable();

            // Auditoría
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

            // Claves foráneas
            $table->foreign('id_plan')->references('id_plan')->on('plan')->onDelete('cascade');
            $table->foreign('id_tipo')->references('id_tipo')->on('tipo_plan')->onDelete('cascade');
        });
    }

    public function down()
    {
        Schema::dropIfExists('detalle_plan');
    }
}
