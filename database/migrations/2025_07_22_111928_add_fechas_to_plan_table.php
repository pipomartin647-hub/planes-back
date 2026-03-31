<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddFechasToPlanTable extends Migration
{
    public function up()
    {
        Schema::table('plan', function (Blueprint $table) {
            $table->date('fecha_presentacion')->nullable()->after('id_catalogo');
            $table->timestamp('ultima_modificacion')->nullable()->after('fecha_presentacion');
        });
    }

    public function down()
    {
        Schema::table('plan', function (Blueprint $table) {
            $table->dropColumn(['fecha_presentacion', 'ultima_modificacion']);
        });
    }
}
