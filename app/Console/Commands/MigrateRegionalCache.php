<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Cache;
use App\Models\CodigoPrioritario;
use App\Models\CargoPrioritario;

class MigrateRegionalCache extends Command
{
    protected $signature = 'regional:cache-to-db';
    protected $description = 'Migrar codigos_prioritarios_x y cargos_prioritarios_x desde cache a la BD';

    public function handle()
    {
        $areas = ['SSEI','SAT','SMS','MET','CNS','ATC','AIS','AVSEC'];
        foreach ($areas as $area) {
            $this->info("Procesando área: {$area}");

            $cacheCodes = Cache::get("codigos_prioritarios_{$area}", null);
            if (is_array($cacheCodes) && count($cacheCodes)) {
                CodigoPrioritario::where('area', $area)->delete();
                foreach ($cacheCodes as $pos => $cd) {
                    $code = is_array($cd) ? ($cd['code'] ?? $cd) : $cd;
                    $recurrence = is_array($cd) ? ($cd['recurrence_value'] ?? 2) : 2;
                    $unit = is_array($cd) ? ($cd['recurrence_unit'] ?? 'años') : 'años';
                    CodigoPrioritario::create([
                        'area' => $area,
                        'code' => $code,
                        'recurrence_value' => (int)$recurrence,
                        'recurrence_unit' => $unit,
                        'position' => (int)$pos,
                        'is_original' => false
                    ]);
                }
                $this->info("  -> Migrados " . count($cacheCodes) . " códigos a DB");
            } else {
                $this->info("  -> No hay códigos en cache para {$area}");
            }

            $cacheCargos = Cache::get("cargos_prioritarios_{$area}", null);
            if (is_array($cacheCargos) && count($cacheCargos)) {
                CargoPrioritario::where('area', $area)->delete();
                foreach ($cacheCargos as $pos => $cargo) {
                    CargoPrioritario::create([
                        'area' => $area,
                        'cargo' => $cargo,
                        'position' => (int)$pos,
                        'is_original' => false
                    ]);
                }
                $this->info("  -> Migrados " . count($cacheCargos) . " cargos a DB");
            } else {
                $this->info("  -> No hay cargos en cache para {$area}");
            }
        }

        $this->info("Migración de cache a BD completa.");
        return 0;
    }
}

