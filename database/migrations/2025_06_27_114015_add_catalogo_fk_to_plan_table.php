<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCatalogoFkToPlanTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('plan', function (Blueprint $table) {
            // nuevo campo y su FK
            $table->unsignedInteger('id_catalogo')
                ->nullable()
                ->after('id_usuario');

            $table->foreign('id_catalogo')
                ->references('id_catalogo')
                ->on('catalogo')
                ->onDelete('set null');   // ajusta a cascade|restrict si lo prefieres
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
            $table->dropForeign(['id_catalogo']);
            $table->dropColumn('id_catalogo');
        });
    }
}
