<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

class AddCodeKeyAndIsSmsToCodigosPrioritarios extends Migration
{
    public function up()
    {
        Schema::table('codigos_prioritarios', function (Blueprint $table) {
            if (!Schema::hasColumn('codigos_prioritarios', 'code_key')) {
                $table->string('code_key', 255)->nullable()->after('code')->index();
            }
            if (!Schema::hasColumn('codigos_prioritarios', 'is_sms')) {
                $table->boolean('is_sms')->default(false)->after('position')->index();
            }
        });

        // Populate existing rows' code_key (sanitization)
        $rows = DB::table('codigos_prioritarios')->select('id', 'code')->get();
        foreach ($rows as $r) {
            $key = strtoupper(trim($r->code));
            $key = preg_replace('/[^A-Z0-9]+/', '_', $key);
            $key = preg_replace('/_+/', '_', $key);
            $key = trim($key, '_');
            DB::table('codigos_prioritarios')->where('id', $r->id)->update(['code_key' => $key]);
        }
    }

    public function down()
    {
        Schema::table('codigos_prioritarios', function (Blueprint $table) {
            if (Schema::hasColumn('codigos_prioritarios', 'code_key')) {
                $table->dropColumn('code_key');
            }
            if (Schema::hasColumn('codigos_prioritarios', 'is_sms')) {
                $table->dropColumn('is_sms');
            }
        });
    }
}
