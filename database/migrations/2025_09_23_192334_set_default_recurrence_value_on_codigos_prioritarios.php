<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

class SetDefaultRecurrenceValueOnCodigosPrioritarios extends Migration
{
    /**
     * Run the migrations.
     *
     * - Actualiza registros existentes con NULL -> 2
     * - Establece DEFAULT 2 en la columna recurrence_value
     * - (Opcional comentado) marca NOT NULL si estás seguro
     */
    public function up()
    {
        // 1) actualizar registros existentes con NULL
        DB::table('codigos_prioritarios')->whereNull('recurrence_value')->update(['recurrence_value' => 2]);

        // 2) establecer DEFAULT 2 (Postgres y otros DB funcionan con esta instrucción raw)
        DB::statement("ALTER TABLE codigos_prioritarios ALTER COLUMN recurrence_value SET DEFAULT 2");

        // 3) (opcional) forzar NOT NULL: DESCOMENTAR SI estás 100% seguro de que no hay NULLs
        // DB::statement("ALTER TABLE codigos_prioritarios ALTER COLUMN recurrence_value SET NOT NULL");
    }

    /**
     * Reverse the migrations.
     *
     * - Quita el DEFAULT (no toca datos existentes)
     */
    public function down()
    {
        // Quitar DEFAULT
        DB::statement("ALTER TABLE codigos_prioritarios ALTER COLUMN recurrence_value DROP DEFAULT");

        // (opcional) permitir NULL de nuevo si previamente se puso NOT NULL
        // DB::statement("ALTER TABLE codigos_prioritarios ALTER COLUMN recurrence_value DROP NOT NULL");
    }
}

