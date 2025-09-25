<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('area_settings', function (Blueprint $table) {
            $table->id();
            $table->string('area_name')->unique(); // nombre del área (ej. 'SSEI', 'SMS', ...)
            $table->boolean('show_sms')->default(true); // true = mostrar SMS; false = ocultar
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('area_settings');
    }
};
