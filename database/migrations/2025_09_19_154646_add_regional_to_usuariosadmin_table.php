<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class AddRegionalToUsuariosadminTable extends Migration
{
    public function up()
    {
        if (! Schema::hasColumn('UsuariosAdmin', 'REGIONAL')) {
            Schema::table('UsuariosAdmin', function (Blueprint $table) {
                $table->string('REGIONAL')->nullable();
            });
        }
    }

    public function down()
    {
        if (Schema::hasColumn('UsuariosAdmin', 'REGIONAL')) {
            Schema::table('UsuariosAdmin', function (Blueprint $table) {
                $table->dropColumn('REGIONAL');
            });
        }
    }
}
