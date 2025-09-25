<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('area_settings', function (Blueprint $table) {
            if (!Schema::hasColumn('area_settings', 'position')) {
                $table->integer('position')->nullable()->after('show_sms')->index();
            }
        });
    }

    public function down(): void
    {
        Schema::table('area_settings', function (Blueprint $table) {
            if (Schema::hasColumn('area_settings', 'position')) {
                $table->dropColumn('position');
            }
        });
    }
};
