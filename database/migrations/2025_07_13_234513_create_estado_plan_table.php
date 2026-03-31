<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class CreateEstadoPlanTable extends Migration
{
    public function up()
    {
        Schema::create('estado_plan', function (Blueprint $table) {
            $table->increments('id_estado');
            $table->string('nombre_estado', 50)->unique();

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
        });

        // Insertar valores por defecto
        DB::table('estado_plan')->insert([
            ['nombre_estado' => 'Borrador'],
            ['nombre_estado' => 'Completado'],
            ['nombre_estado' => 'Aprobado'],
            ['nombre_estado' => 'Correcciones'],
        ]);
    }

    public function down()
    {
        Schema::dropIfExists('estado_plan');
    }
}
