<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateUsuarioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */

    public function up()
    {
        Schema::create('usuario', function (Blueprint $table) {
            $table->increments('id_usuario');
            $table->string('Nombre', 100);
            $table->string('ApellidoPaterno', 100);
            $table->string('ApellidoMaterno', 100);
            $table->string('Usuario', 50)->unique();
            $table->string('Email', 150)->unique();
            $table->string('Password');
            $table->string('Foto', 250)->nullable();
            $table->boolean('Estado')->default(true);

            // FK a unidad organizativa
            $table->unsignedInteger('id_unidad')->nullable();
            $table->foreign('id_unidad')->references('id_unidad')->on('unidad_organizativa');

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
        Schema::dropIfExists('usuario');
    }
}
