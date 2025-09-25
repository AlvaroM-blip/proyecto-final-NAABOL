<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreateCodigosPrioritariosTable extends Migration
{
    public function up()
    {
        Schema::create('codigos_prioritarios', function (Blueprint $table) {
            $table->id();
            $table->string('area', 50)->index();
            $table->string('code', 255);
            $table->integer('recurrence_value')->default(2);
            $table->string('recurrence_unit')->default('años');
            $table->integer('position')->default(0)->index();
            $table->boolean('is_original')->default(false);
            $table->timestamps();

            $table->unique(['area', 'code']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('codigos_prioritarios');
    }
}
