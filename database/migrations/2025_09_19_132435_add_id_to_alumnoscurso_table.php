<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up()
{
    Schema::table('AlumnosCurso', function (Blueprint $table) {
        // Si aún no existe, agregamos id como autoincremental
        $table->bigIncrements('id')->first();
    });
}

public function down()
{
    Schema::table('AlumnosCurso', function (Blueprint $table) {
        $table->dropColumn('id');
    });
}

};
