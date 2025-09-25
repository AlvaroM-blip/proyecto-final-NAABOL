<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCargosPrioritariosTable extends Migration
{
    public function up()
    {
        Schema::create('cargos_prioritarios', function (Blueprint $table) {
            $table->id();
            $table->string('area', 50)->index();
            $table->string('cargo', 255);
            $table->integer('position')->default(0)->index();
            $table->boolean('is_original')->default(false);
            $table->timestamps();

            $table->unique(['area', 'cargo']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('cargos_prioritarios');
    }
}
