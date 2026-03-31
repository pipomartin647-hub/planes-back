<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddCatalogoFkToUsuarioTable extends Migration
{
    /**
     * Run the migrations.
     *
     * @return void
     */
    public function up()
    {
        Schema::table('usuario', function (Blueprint $table) {
            // Nuevo campo y clave foránea
            $table->unsignedInteger('id_catalogo')->nullable()->after('id_unidad');
            $table->foreign('id_catalogo')
                ->references('id_catalogo')
                ->on('catalogo')
                ->onDelete('set null');   // ajusta la acción si prefieres cascade, restrict, etc.
        });
    }

    /**
     * Reverse the migrations.
     *
     * @return void
     */
    public function down()
    {
        Schema::table('usuario', function (Blueprint $table) {
            // Elimina la clave y la columna
            $table->dropForeign(['id_catalogo']);
            $table->dropColumn('id_catalogo');
        });
    }
}
