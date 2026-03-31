<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AlterUbicacionNullableOnPlanTable extends Migration
{
    public function up()
    {
        DB::statement('ALTER TABLE plan ALTER COLUMN "Ubicacion" DROP NOT NULL');
    }

    public function down()
    {
        DB::statement('ALTER TABLE plan ALTER COLUMN "Ubicacion" SET NOT NULL');
    }
}
