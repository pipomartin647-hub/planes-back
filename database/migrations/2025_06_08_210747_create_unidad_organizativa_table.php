<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUnidadOrganizativaTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    // create_unidad_organizativa_table.php
    public function up()
    {
        Schema::create('unidad_organizativa', function (Blueprint $table) {
            $table->increments('id_unidad');
            $table->string('Nombre', 100);
            $table->string('Codigo', 50);
            $table->boolean('Estado')->default(true);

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
        Schema::dropIfExists('unidad_organizativa');
    }
}
