<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateTipoPlanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    // create_tipo_plan_table.php
    public function up()
    {
        Schema::create('tipo_plan', function (Blueprint $table) {
            $table->increments('id_tipo');
            $table->string('Nombre', 100);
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
        Schema::dropIfExists('tipo_plan');
    }
}
