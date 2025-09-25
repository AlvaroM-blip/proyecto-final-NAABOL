<?php

namespace App\Http\Controllers;

use App\Models\AlumnosCurso;
use App\Models\CodigoPrioritario;
use App\Models\CargoPrioritario;
use App\Models\AreaSetting;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Database\QueryException;

class RegionalController extends Controller
{
    // Helper: sanitizar code_key
    private function sanitizeCodeKey($code)
    {
        $key = strtoupper(trim((string)$code));
        $key = preg_replace('/[^A-Z0-9]+/', '_', $key);
        $key = preg_replace('/_+/', '_', $key);
        return trim($key, '_');
    }

    // Estado (usa timezone La Paz)
    private function calcularEstadoCurso(Carbon $fechaRenovacion)
    {
        $ahora = Carbon::now(new \DateTimeZone('America/La_Paz'));
        $diasRestantes = $ahora->diffInDays($fechaRenovacion, false);

        if ($diasRestantes < 0) return ['texto' => 'Vencido', 'class' => 'bg-danger'];
        if ($diasRestantes <= 90) return ['texto' => '¡RENOVAR URGENTE!', 'class' => 'bg-danger-light'];
        if ($diasRestantes <= 180) return ['texto' => 'Por Vencer', 'class' => 'bg-warning'];
        return ['texto' => 'Vigente', 'class' => 'bg-success'];
    }

    // Buscar curso más reciente usando starts-with (case-insensitive)
    private function buscarCursoMasReciente($cursosAlumno, $codigoBase)
    {
        $codigoBase = trim((string)$codigoBase);
        if ($codigoBase === '') return null;

        $cursosCoincidentes = $cursosAlumno->filter(function ($curso) use ($codigoBase) {
            return stripos(trim($curso->CODIGO_CURSO), $codigoBase) === 0;
        });

        if ($cursosCoincidentes->isEmpty()) return null;
        return $cursosCoincidentes->sortByDesc('FECHA')->first();
    }

    // Vista principal
    public function lapaz()
    {
        $regional = 'La Paz';
        $regionales_db = 'REGIONAL LA PAZ';

        // Areas: union de settings, codigos y cargos
        // Areas: union de settings, codigos y cargos
        $areasFromCodigos = CodigoPrioritario::distinct()->pluck('area')->toArray();
        $areasFromCargos = CargoPrioritario::distinct()->pluck('area')->toArray();
        $areasFromSettings = AreaSetting::distinct()->pluck('area_name')->toArray();

        $areas = array_values(array_unique(array_merge($areasFromSettings, $areasFromCodigos, $areasFromCargos)));

        // Intentar ordenar por position en AreaSetting si existe
        $settingsPositions = AreaSetting::whereIn('area_name', array_map('strtoupper', $areas))
        ->pluck('position', 'area_name')
        ->toArray();

usort($areas, function($a, $b) use ($settingsPositions) {
    $au = strtoupper($a); $bu = strtoupper($b);
    $pa = isset($settingsPositions[$au]) ? (int)$settingsPositions[$au] : PHP_INT_MAX;
    $pb = isset($settingsPositions[$bu]) ? (int)$settingsPositions[$bu] : PHP_INT_MAX;
    if ($pa === $pb) return strcmp($a, $b);
    return $pa < $pb ? -1 : 1;
});


        // maps por area
        $codigosPrioridad = [];
        $cargosPrioridad = [];

        foreach ($areas as $area) {
            $codigos = CodigoPrioritario::where('area', $area)->orderBy('position')->get()
                ->map(function ($item) {
                    return [
                        'code' => $item->code,
                        'code_key' => $item->code_key ?: $this->sanitizeCodeKey($item->code),
                        'recurrence_value' => (int)$item->recurrence_value,
                        'recurrence_unit' => $item->recurrence_unit,
                        'is_sms' => (bool)($item->is_sms ?? false),
                        'position' => (int)$item->position,
                    ];
                })->values()->toArray();

            $codigosPrioridad[$area] = $codigos;
            $cargosPrioridad[$area] = CargoPrioritario::where('area', $area)->orderBy('position')->pluck('cargo')->toArray();
        }

        $showSmsPerArea = [];
        $settings = AreaSetting::whereIn('area_name', array_map('strtoupper', $areas))->get()->keyBy('area_name');
        foreach ($areas as $a) {
            $au = strtoupper(trim($a));
            $showSmsPerArea[$a] = $settings->has($au) ? (bool)$settings->get($au)->show_sms : false;
        }

        return view('admin.regional-lapaz', compact('regional', 'regionales_db', 'areas', 'codigosPrioridad', 'cargosPrioridad', 'showSmsPerArea'));
    }

    // DataTables endpoint
    public function lapazData($area, Request $request)
    {
        try {
            $start = (int)$request->get('start', 0);
            $length = (int)$request->get('length', 25);
            $draw = (int)$request->get('draw', 1);

            $columns = $request->get('columns', []);
            $searchArea = $columns[0]['search']['value'] ?? '';
            $searchCargo = $columns[1]['search']['value'] ?? '';
            $searchCI = $columns[2]['search']['value'] ?? '';
            $searchNombre = $columns[3]['search']['value'] ?? '';

            // cargos del area
            $cargos = CargoPrioritario::where('area', $area)->orderBy('position')->pluck('cargo')->toArray();

            if (empty($cargos)) {
                // intentar inferir desde AlumnosCurso (limitar)
                $areaLike = strtoupper(trim($area));
                $inferred = AlumnosCurso::where('REGIONAL', 'REGIONAL LA PAZ')
                    ->where(function ($q) use ($areaLike) {
                        $q->where('SIGLA', 'ilike', "%{$areaLike}%")
                            ->orWhere('AREA_ORGANIZACIONAL', 'ilike', "%{$areaLike}%")
                            ->orWhere('CARGO', 'ilike', "%{$areaLike}%");
                    })->distinct()->limit(500)->pluck('CARGO')->filter()->values()->toArray();

                if (!empty($inferred)) $cargos = $inferred;
            }

            if (empty($cargos)) {
                return response()->json(['draw' => $draw, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => []]);
            }

            // base query
            $cisBaseQuery = AlumnosCurso::query()->where('REGIONAL', 'REGIONAL LA PAZ')->whereIn('CARGO', $cargos);

            if ($searchArea) $cisBaseQuery->where('AREA_ORGANIZACIONAL', 'ilike', "%{$searchArea}%");
            if ($searchCargo) $cisBaseQuery->where('CARGO', 'ilike', "%{$searchCargo}%");
            if ($searchCI) $cisBaseQuery->where('CI', 'ilike', "%{$searchCI}%");
            if ($searchNombre) $cisBaseQuery->where('NOMBRE_ALUMNO', 'ilike', "%{$searchNombre}%");

            $totalRecords = AlumnosCurso::where('REGIONAL', 'REGIONAL LA PAZ')->whereIn('CARGO', $cargos)->distinct()->count('CI');
            $filteredRecords = (clone $cisBaseQuery)->distinct()->count('CI');

            $cis = (clone $cisBaseQuery)->select('CI')->distinct()->orderBy('CI')->skip($start)->take($length)->pluck('CI');
            if ($cis->isEmpty()) {
                return response()->json(['draw' => $draw, 'recordsTotal' => $totalRecords, 'recordsFiltered' => $filteredRecords, 'data' => []]);
            }

            // filas por CI
            $filasPorCI = AlumnosCurso::whereIn('CI', $cis)
                ->where('REGIONAL', 'REGIONAL LA PAZ')
                ->orderBy('CI')->orderBy('FECHA', 'desc')->get()->groupBy('CI');

            // codigos del area (incluyendo is_sms)
            $cursosPrioridadConfig = CodigoPrioritario::where('area', $area)->orderBy('position')->get()->map(function ($it) {
                return [
                    'code' => $it->code,
                    'code_key' => $it->code_key ?: $this->sanitizeCodeKey($it->code),
                    'recurrence_value' => (int)$it->recurrence_value,
                    'is_sms' => (bool)$it->is_sms,
                ];
            })->toArray();

            $prioritarios = array_values(array_filter($cursosPrioridadConfig, function ($c) {
                return !$c['is_sms'];
            }));
            $smsCodigos = array_values(array_filter($cursosPrioridadConfig, function ($c) {
                return $c['is_sms'];
            }));

            $resultado = [];
            foreach ($cis as $ci) {
                $filasCI = $filasPorCI->get($ci, collect());
                $firstRow = $filasCI->first();
                $rowBase = [
                    'AREA_ORGANIZACIONAL' => $firstRow->AREA_ORGANIZACIONAL ?? '-',
                    'CARGO' => $firstRow->CARGO ?? '-',
                    'CI' => $ci,
                    'NOMBRE' => $firstRow->NOMBRE_ALUMNO ?? '-',
                ];

                // prioritarios
                $idx = 1;
                foreach ($prioritarios as $cp) {
                    $codigoBase = $cp['code'];
                    $recurrenceValue = max(1, (int)($cp['recurrence_value'] ?? 2));
                    $cursoEncontrado = $this->buscarCursoMasReciente($filasCI, $codigoBase);
                    $codeKey = $cp['code_key'];

                    if ($cursoEncontrado) {
                        $fechaCurso = Carbon::createFromFormat('Y-m-d', Carbon::parse($cursoEncontrado->FECHA)->format('Y-m-d'), 'America/La_Paz');
                        $fechaRenovacion = $fechaCurso->copy()->addYears($recurrenceValue);
                        $estadoInfo = $this->calcularEstadoCurso($fechaRenovacion);

                        $rowBase["curso_prioritario_{$idx}"] = $cursoEncontrado->NOMBRE_CURSO;
                        $rowBase["fecha_prioritario_{$idx}"] = $fechaCurso->format('d/m/Y');
                        $rowBase["renovacion_prioritario_{$idx}"] = $fechaRenovacion->format('d/m/Y');
                        $rowBase["estado_prioritario_{$idx}"] = $estadoInfo['texto'];
                        $rowBase["estado_class_prioritario_{$idx}"] = $estadoInfo['class'];

                        $rowBase[$codeKey] = [
                            'curso' => $cursoEncontrado->NOMBRE_CURSO,
                            'fecha' => $fechaCurso->format('d/m/Y'),
                            'renovacion' => $fechaRenovacion->format('d/m/Y'),
                            'estado' => $estadoInfo['texto'],
                            'estado_class' => $estadoInfo['class'],
                        ];
                    } else {
                        $rowBase["curso_prioritario_{$idx}"] = 'No tiene';
                        $rowBase["fecha_prioritario_{$idx}"] = '-';
                        $rowBase["renovacion_prioritario_{$idx}"] = '-';
                        $rowBase["estado_prioritario_{$idx}"] = '-';
                        $rowBase["estado_class_prioritario_{$idx}"] = '';
                        $rowBase[$codeKey] = ['curso' => 'No tiene', 'fecha' => '-', 'renovacion' => '-', 'estado' => '-', 'estado_class' => ''];
                    }
                    $idx++;
                }

                // SMS por area
                // SMS por area
$idx = 1;
foreach ($smsCodigos as $sms) {
    $codigoBase = $sms['code'];
    $recurrenceValue = max(1, (int)($sms['recurrence_value'] ?? 2)); // <-- usar recurrence_value aquí
    $cursoEncontrado = $this->buscarCursoMasReciente($filasCI, $codigoBase);
    $codeKey = $sms['code_key'];

    if ($cursoEncontrado) {
        $fechaCurso = Carbon::createFromFormat('Y-m-d', Carbon::parse($cursoEncontrado->FECHA)->format('Y-m-d'), 'America/La_Paz');
        $fechaRenovacion = $fechaCurso->copy()->addYears($recurrenceValue); // <-- aplicar recurrenceValue
        $estadoInfo = $this->calcularEstadoCurso($fechaRenovacion);

        $rowBase["curso_sms_{$idx}"] = $cursoEncontrado->NOMBRE_CURSO;
        $rowBase["fecha_sms_{$idx}"] = $fechaCurso->format('d/m/Y');
        $rowBase["renovacion_sms_{$idx}"] = $fechaRenovacion->format('d/m/Y');
        $rowBase["estado_sms_{$idx}"] = $estadoInfo['texto'];
        $rowBase["estado_class_sms_{$idx}"] = $estadoInfo['class'];

        $rowBase[$codeKey] = [
            'curso' => $cursoEncontrado->NOMBRE_CURSO,
            'fecha' => $fechaCurso->format('d/m/Y'),
            'renovacion' => $fechaRenovacion->format('d/m/Y'),
            'estado' => $estadoInfo['texto'],
            'estado_class' => $estadoInfo['class'],
        ];
    } else {
        $rowBase["curso_sms_{$idx}"] = 'No tiene';
        $rowBase["fecha_sms_{$idx}"] = '-';
        $rowBase["renovacion_sms_{$idx}"] = '-';
        $rowBase["estado_sms_{$idx}"] = '-';
        $rowBase["estado_class_sms_{$idx}"] = '';
        $rowBase[$codeKey] = ['curso' => 'No tiene', 'fecha' => '-', 'renovacion' => '-', 'estado' => '-', 'estado_class' => ''];
    }
    $idx++;
}


                // adicionales
                $cursosAdicionales = $filasCI->filter(function ($curso) use ($prioritarios, $smsCodigos) {
                    foreach ($prioritarios as $cp) if (stripos($curso->CODIGO_CURSO, $cp['code']) === 0) return false;
                    foreach ($smsCodigos as $sc) if (stripos($curso->CODIGO_CURSO, $sc['code']) === 0) return false;
                    return true;
                })->values();

                $i = 1;
                foreach ($cursosAdicionales->take(10) as $curso) {
                    $fechaCurso = Carbon::createFromFormat('Y-m-d', Carbon::parse($curso->FECHA)->format('Y-m-d'), 'America/La_Paz');
                    $fechaRenov = $fechaCurso->copy()->addYears(2);
                    $estadoInfo = $this->calcularEstadoCurso($fechaRenov);

                    $rowBase["curso_adicional_{$i}"] = $curso->NOMBRE_CURSO;
                    $rowBase["fecha_adicional_{$i}"] = $fechaCurso->format('d/m/Y');
                    $rowBase["renovacion_adicional_{$i}"] = $fechaRenov->format('d/m/Y');
                    $rowBase["estado_adicional_{$i}"] = $estadoInfo['texto'];
                    $rowBase["estado_class_adicional_{$i}"] = $estadoInfo['class'];
                    $i++;
                }
                while ($i <= 10) {
                    $rowBase["curso_adicional_{$i}"] = 'No tiene';
                    $rowBase["fecha_adicional_{$i}"] = '-';
                    $rowBase["renovacion_adicional_{$i}"] = '-';
                    $rowBase["estado_adicional_{$i}"] = '-';
                    $rowBase["estado_class_adicional_{$i}"] = '';
                    $i++;
                }

                $resultado[] = $rowBase;
            }

            return response()->json(['draw' => $draw, 'recordsTotal' => $totalRecords, 'recordsFiltered' => $filteredRecords, 'data' => $resultado]);
        } catch (\Exception $e) {
            Log::error('lapazData error: ' . $e->getMessage());
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // EXPORT (POST)
    public function exportLapaz($area, Request $request)
    {
        try {
            $exportType = $request->input('export_type', 'all');
            $searchArea = $request->input('search_area', '');
            $searchCargo = $request->input('search_cargo', '');
            $searchCI = $request->input('search_ci', '');
            $searchNombre = $request->input('search_nombre', '');

            // cargos robustos
            $cargos = CargoPrioritario::where('area', $area)->orderBy('position')->pluck('cargo')->toArray();
            if (empty($cargos)) {
                $areaLike = strtoupper(trim($area));
                $inferred = AlumnosCurso::where('REGIONAL', 'REGIONAL LA PAZ')
                    ->where(function ($q) use ($areaLike) {
                        $q->where('SIGLA', 'ilike', "%{$areaLike}%")
                            ->orWhere('AREA_ORGANIZACIONAL', 'ilike', "%{$areaLike}%")
                            ->orWhere('CARGO', 'ilike', "%{$areaLike}%");
                    })->distinct()->limit(500)->pluck('CARGO')->filter()->values()->toArray();
                if (!empty($inferred)) $cargos = $inferred;
            }

            $cisQuery = AlumnosCurso::query()->where('REGIONAL', 'REGIONAL LA PAZ');
            if (!empty($cargos)) $cisQuery->whereIn('CARGO', $cargos);
            if ($exportType !== 'all') {
                if ($searchArea) $cisQuery->where('AREA_ORGANIZACIONAL', 'ilike', "%{$searchArea}%");
                if ($searchCargo) $cisQuery->where('CARGO', 'ilike', "%{$searchCargo}%");
                if ($searchCI) $cisQuery->where('CI', 'ilike', "%{$searchCI}%");
                if ($searchNombre) $cisQuery->where('NOMBRE_ALUMNO', 'ilike', "%{$searchNombre}%");
            }

            $cis = $cisQuery->distinct()->orderBy('CI')->pluck('CI')->toArray();
            if (empty($cis)) {
                $headers = [['AREA_ORGANIZACIONAL', 'CARGO', 'CI', 'NOMBRE']];
                return Excel::download(new class($headers) implements \Maatwebsite\Excel\Concerns\FromArray {
                    private $data;
                    public function __construct($data) { $this->data = $data; }
                    public function array(): array { return $this->data; }
                }, "Regional_LaPaz_{$area}_empty_" . date('Y-m-d_H-i-s') . '.xlsx');
            }

            $filas = AlumnosCurso::whereIn('CI', $cis)->where('REGIONAL', 'REGIONAL LA PAZ')->orderBy('CI')->orderBy('FECHA', 'desc')->get()->groupBy('CI');

            $cursosPrioridad = CodigoPrioritario::where('area', $area)->orderBy('position')->get()->map(function ($item) {
                return [
                    'code' => $item->code,
                    'code_key' => $item->code_key ?: $this->sanitizeCodeKey($item->code),
                    'recurrence_value' => (int)$item->recurrence_value,
                    'is_sms' => (bool)($item->is_sms ?? false),
                ];
            })->toArray();

            $prioritarios = array_values(array_filter($cursosPrioridad, function ($c) { return !$c['is_sms']; }));
            $smsCodigos = array_values(array_filter($cursosPrioridad, function ($c) { return $c['is_sms']; }));

            $header = ['AREA_ORGANIZACIONAL', 'CARGO', 'CI', 'NOMBRE'];
            foreach ($prioritarios as $p) $header[] = $p['code'];
            foreach ($smsCodigos as $s) $header[] = $s['code'];
            for ($i = 1; $i <= 10; $i++) $header[] = "A{$i}";

            $exportData = [];
            $exportData[] = $header;

            foreach ($cis as $ci) {
                $filasCI = $filas->get($ci, collect());
                $first = $filasCI->first();
                $areaOrg = $first->AREA_ORGANIZACIONAL ?? '-';
                $cargo = $first->CARGO ?? '-';
                $nombre = $first->NOMBRE_ALUMNO ?? '-';
                $ciCell = "'" . (string)$ci;

                $row = [$areaOrg, $cargo, $ciCell, $nombre];

                $addRecurrence = function (Carbon $fecha, $value, $unit) {
                    return $fecha->copy()->addYears((int)$value);
                };

                foreach ($prioritarios as $cp) {
                    $codigoBase = $cp['code'];
                    $recurrenceValue = max(1, (int)($cp['recurrence_value'] ?? 2));
                    $match = $filasCI->first(function ($f) use ($codigoBase) {
                        return stripos($f->CODIGO_CURSO, $codigoBase) === 0;
                    });

                    if ($match) {
                        $fechaCurso = Carbon::createFromFormat('Y-m-d', Carbon::parse($match->FECHA)->format('Y-m-d'), 'America/La_Paz');
                        $fechaRenov = $addRecurrence($fechaCurso, $recurrenceValue, 'years');
                        $estadoInfo = $this->calcularEstadoCurso($fechaRenov);
                        $cell = "{$match->NOMBRE_CURSO} | {$fechaCurso->format('d/m/Y')} | Renov: {$fechaRenov->format('d/m/Y')} | {$estadoInfo['texto']}";
                    } else {
                        $cell = 'No tiene';
                    }
                    $row[] = $cell;
                }

                foreach ($smsCodigos as $sms) {
    $recurrenceValue = max(1, (int)($sms['recurrence_value'] ?? 2));
    $match = $filasCI->first(function ($f) use ($sms) {
        return stripos($f->CODIGO_CURSO, $sms['code']) === 0;
    });
    if ($match) {
        $fechaCurso = Carbon::createFromFormat('Y-m-d', Carbon::parse($match->FECHA)->format('Y-m-d'), 'America/La_Paz');
        $fechaRenov = $fechaCurso->copy()->addYears($recurrenceValue); // usar recurrenceValue
        $estadoInfo = $this->calcularEstadoCurso($fechaRenov);
        $cell = "{$match->NOMBRE_CURSO} | {$fechaCurso->format('d/m/Y')} | Renov: {$fechaRenov->format('d/m/Y')} | {$estadoInfo['texto']}";
    } else {
        $cell = 'No tiene';
    }
    $row[] = $cell;
}


                $cursosAdicionales = $filasCI->filter(function ($curso) use ($prioritarios, $smsCodigos) {
                    foreach ($prioritarios as $cp) if (stripos($curso->CODIGO_CURSO, $cp['code']) === 0) return false;
                    foreach ($smsCodigos as $sc) if (stripos($curso->CODIGO_CURSO, $sc['code']) === 0) return false;
                    return true;
                })->values();

                $count = 0;
                foreach ($cursosAdicionales as $curso) {
                    if ($count >= 10) break;
                    $fechaCurso = Carbon::createFromFormat('Y-m-d', Carbon::parse($curso->FECHA)->format('Y-m-d'), 'America/La_Paz');
                    $fechaRenov = $fechaCurso->copy()->addYears(2);
                    $estadoInfo = $this->calcularEstadoCurso($fechaRenov);
                    $cell = "{$curso->NOMBRE_CURSO} | {$fechaCurso->format('d/m/Y')} | Renov: {$fechaRenov->format('d/m/Y')} | {$estadoInfo['texto']}";
                    $row[] = $cell;
                    $count++;
                }
                while ($count < 10) { $row[] = 'No tiene'; $count++; }

                $exportData[] = $row;
            }

            $safeArea = preg_replace('/[^A-Za-z0-9_-]/', '_', $area);
            $filename = "Regional_LaPaz_{$safeArea}_" . ($exportType === 'filtered' ? 'filtrados' : 'completo') . "_" . date('Y-m-d_H-i-s') . '.xlsx';

            return Excel::download(new class ($exportData) implements \Maatwebsite\Excel\Concerns\FromArray {
                private $data;
                public function __construct($data) { $this->data = $data; }
                public function array(): array { return $this->data; }
            }, $filename);
        } catch (\Exception $e) {
            Log::error("exportLapaz error: " . $e->getMessage());
            return response()->json(['error' => 'Error al exportar: ' . $e->getMessage()], 500);
        }
    }
    /**
 * Reordenar áreas según un array enviado desde UI.
 * Espera: request->areas = ['AREA1','AREA2', ...]
 */
public function reorderAreas(Request $request)
{
    $areas = $request->input('areas', []);
    if (!is_array($areas)) {
        return response()->json(['success' => false, 'message' => 'Formato inválido'], 400);
    }

    DB::transaction(function() use ($areas) {
        foreach ($areas as $idx => $area) {
            $areaUp = strtoupper(trim($area));
            // crea o actualiza el setting con position
            AreaSetting::updateOrCreate(
                ['area_name' => $areaUp],
                ['position' => (int)$idx]
            );
        }
    });

    return response()->json(['success' => true, 'message' => 'Orden actualizado']);
}


    // CRUD codes/cargos/areas ------------------------------------------------

    public function getCodigosPrioritarios($area)
    {
        $codigos = CodigoPrioritario::where('area', $area)->orderBy('position')->get()->map(function ($item) {
            return [
                'code' => $item->code,
                'code_key' => $item->code_key ?: $this->sanitizeCodeKey($item->code),
                'recurrence_value' => (int)$item->recurrence_value,
                'recurrence_unit' => $item->recurrence_unit,
                'is_sms' => (bool)($item->is_sms ?? false),
                'position' => (int)$item->position
            ];
        });
        return response()->json(['codes' => $codigos, 'area' => $area]);
    }

    public function getCargosPrioritarios($area)
    {
        $cargos = CargoPrioritario::where('area', $area)->orderBy('position')->pluck('cargo')->toArray();
        return response()->json(['cargos' => $cargos, 'area' => $area]);
    }

    public function updateCodigosPrioritarios(Request $request, $area)
{
    $codes = $request->input('codes', []);
    if (!is_array($codes)) return response()->json(['success' => false, 'message' => 'Formato inválido'], 400);

    // 1) detectar duplicados en el payload (normalizamos usando code_key)
    $seen = [];
    $duplicates = [];
    foreach ($codes as $cd) {
        $code = is_array($cd) ? trim($cd['code'] ?? '') : trim((string)$cd);
        if ($code === '') continue;
        $key = $this->sanitizeCodeKey($code);
        if (isset($seen[$key])) $duplicates[] = $code;
        $seen[$key] = true;
    }
    if (!empty($duplicates)) {
        $uniq = array_unique($duplicates);
        return response()->json([
            'success' => false,
            'message' => 'No se permiten códigos repetidos en la misma área: ' . implode(', ', $uniq)
        ], 409);
    }

    try {
        DB::transaction(function () use ($area, $codes) {
            CodigoPrioritario::where('area', $area)->delete();

            foreach ($codes as $pos => $cd) {
                $code = is_array($cd) ? trim($cd['code'] ?? '') : trim((string)$cd);
                if ($code === '') continue;
                $recurrence = is_array($cd) ? (int)($cd['recurrence_value'] ?? 2) : 2;
                $is_sms = is_array($cd) ? (!empty($cd['is_sms']) ? 1 : 0) : 0;
                $codeKey = $this->sanitizeCodeKey($code);

                CodigoPrioritario::create([
                    'area' => strtoupper(trim($area)),
                    'code' => $code,
                    'code_key' => $codeKey,
                    'recurrence_value' => $recurrence,
                    'recurrence_unit' => 'años',
                    'position' => (int)$pos,
                    'is_original' => false,
                    'is_sms' => $is_sms
                ]);
            }
        });

        return response()->json(['success' => true, 'codes' => $codes]);
    } catch (QueryException $e) {
        // Postgres unique violation: SQLSTATE 23505
        $sqlState = $e->errorInfo[0] ?? null;
        if ($sqlState === '23505') {
            // Devolver mensaje amigable
            return response()->json(['success' => false, 'message' => 'No se permiten códigos repetidos (violación de unicidad).'], 409);
        }
        Log::error('updateCodigosPrioritarios error: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Error al guardar códigos'], 500);
    } catch (\Exception $e) {
        Log::error('updateCodigosPrioritarios error: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Error inesperado al guardar códigos'], 500);
    }
}

    public function updateCargosPrioritarios(Request $request, $area)
    {
        $cargos = $request->input('cargos', []);
        if (!is_array($cargos)) return response()->json(['success' => false, 'message' => 'Formato inválido'], 400);

        DB::transaction(function () use ($area, $cargos) {
            CargoPrioritario::where('area', $area)->delete();
            foreach ($cargos as $pos => $cargo) {
                $c = trim($cargo);
                if ($c === '') continue;
                CargoPrioritario::create(['area' => strtoupper(trim($area)), 'cargo' => $c, 'position' => (int)$pos, 'is_original' => false]);
            }
        });

        return response()->json(['success' => true, 'cargos' => $cargos]);
    }

    public function createArea(Request $request)
{
    $request->validate(['area' => 'required|string|max:50']);
    $area = strtoupper(trim($request->input('area')));

    $exists = CodigoPrioritario::where('area', $area)->exists() || CargoPrioritario::where('area', $area)->exists() || AreaSetting::where('area_name', $area)->exists();
    if ($exists) return response()->json(['success' => false, 'message' => "El área {$area} ya existe."], 409);

    $codes = $request->input('codes', []);
    $cargos = $request->input('cargos', []);

    // validar códigos duplicados en el payload
    $seen = []; $duplicates = [];
    foreach ($codes as $cd) {
        $code = trim(is_array($cd) ? ($cd['code'] ?? $cd) : $cd);
        if ($code === '') continue;
        $key = $this->sanitizeCodeKey($code);
        if (isset($seen[$key])) $duplicates[] = $code;
        $seen[$key] = true;
    }
    if (!empty($duplicates)) {
        $uniq = array_unique($duplicates);
        return response()->json(['success' => false, 'message' => 'No se permiten códigos repetidos: ' . implode(', ', $uniq)], 409);
    }

    try {
        DB::transaction(function () use ($area, $codes, $cargos) {
            $maxPos = AreaSetting::max('position');
            $pos = is_null($maxPos) ? 0 : ($maxPos + 1);
            AreaSetting::create(['area_name' => $area, 'show_sms' => false, 'position' => $pos]);

            foreach ($codes as $pos => $code) {
                $c = trim($code);
                if ($c === '') continue;
                CodigoPrioritario::create([
                    'area' => $area,
                    'code' => $c,
                    'code_key' => $this->sanitizeCodeKey($c),
                    'recurrence_value' => 2,
                    'recurrence_unit' => 'años',
                    'position' => $pos,
                    'is_original' => false,
                    'is_sms' => 0
                ]);
            }
            foreach ($cargos as $pos => $cargo) {
                $ca = trim($cargo);
                if ($ca === '') continue;
                CargoPrioritario::create(['area' => $area, 'cargo' => $ca, 'position' => $pos, 'is_original' => false]);
            }
        });

        // construir respuestas como antes...
        $codesResp = CodigoPrioritario::where('area', $area)->orderBy('position')->get()->map(function ($item) {
            return [
                'code' => $item->code,
                'code_key' => $item->code_key,
                'recurrence_value' => $item->recurrence_value,
                'recurrence_unit' => $item->recurrence_unit,
                'is_sms' => (bool)$item->is_sms,
                'position' => $item->position
            ];
        });
        $cargosResp = CargoPrioritario::where('area', $area)->orderBy('position')->pluck('cargo')->toArray();

        return response()->json(['success' => true, 'area' => $area, 'codes' => $codesResp, 'cargos' => $cargosResp], 201);
    } catch (QueryException $e) {
        $sqlState = $e->errorInfo[0] ?? null;
        if ($sqlState === '23505') {
            return response()->json(['success' => false, 'message' => 'No se permiten códigos repetidos (violación de unicidad).'], 409);
        }
        Log::error('createArea error: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Error al crear área'], 500);
    } catch (\Exception $e) {
        Log::error('createArea error: ' . $e->getMessage());
        return response()->json(['success' => false, 'message' => 'Error inesperado al crear área'], 500);
    }
}


    public function renameArea(Request $request, $area)
    {
        $request->validate(['new_name' => 'required|string|max:50']);
        $old = strtoupper(trim($area));
        $new = strtoupper(trim($request->input('new_name')));

        DB::transaction(function () use ($old, $new) {
            CodigoPrioritario::where('area', $old)->update(['area' => $new]);
            CargoPrioritario::where('area', $old)->update(['area' => $new]);
            AreaSetting::where('area_name', $old)->update(['area_name' => $new]);
        });

        return response()->json(['success' => true, 'old' => $old, 'new' => $new]);
    }

    public function deleteArea(Request $request, $area)
    {
        $areaUp = strtoupper(trim($area));
        DB::transaction(function () use ($areaUp) {
            CodigoPrioritario::where('area', $areaUp)->delete();
            CargoPrioritario::where('area', $areaUp)->delete();
            AreaSetting::where('area_name', $areaUp)->delete();
        });
        return response()->json(['success' => true, 'area' => $areaUp]);
    }

    public function getAreaSetting($area)
    {
        try {
            $areaUp = strtoupper(trim($area));
            $setting = AreaSetting::firstOrCreate(['area_name' => $areaUp], ['show_sms' => false]);
            return response()->json(['success' => true, 'area' => $areaUp, 'show_sms' => (bool)$setting->show_sms]);
        } catch (\Exception $e) {
            Log::error('getAreaSetting error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error al obtener setting'], 500);
        }
    }

    public function toggleSMS(Request $request)
    {
        $request->validate(['area_name' => 'required|string', 'show_sms' => 'required|boolean']);
        $areaUp = strtoupper(trim($request->input('area_name')));
        $showSms = (bool)$request->input('show_sms');
        $setting = AreaSetting::updateOrCreate(['area_name' => $areaUp], ['show_sms' => $showSms]);
        return response()->json(['success' => true, 'area' => $areaUp, 'show_sms' => (bool)$setting->show_sms]);
    }

    public function marcarDepurado(Request $request)
    {
        $ci = $request->input('ci');
        $depurado = $request->input('depurado', true);
        return response()->json(['success' => true, 'message' => $depurado ? 'Persona marcada' : 'Marca removida']);
    }
    // --------- START: Helpers y endpoints reutilizables para multiples regionales ---------

/**
 * Construye variables comunes para la vista de una regional.
 * Devuelve array listo para pasar a view(..., $data)
 */
private function buildRegionalVars(string $regionalDisplay, string $regionales_db)
{
    // ÁREA: union de settings, codigos y cargos (misma lógica que lapaz)
    $areasFromCodigos = CodigoPrioritario::distinct()->pluck('area')->toArray();
    $areasFromCargos = CargoPrioritario::distinct()->pluck('area')->toArray();
    $areasFromSettings = AreaSetting::distinct()->pluck('area_name')->toArray();

    $areas = array_values(array_unique(array_merge($areasFromSettings, $areasFromCodigos, $areasFromCargos)));

    // Intentar ordenar por position en AreaSetting si existe
    $settingsPositions = AreaSetting::whereIn('area_name', array_map('strtoupper', $areas))
        ->pluck('position', 'area_name')
        ->toArray();

    usort($areas, function($a, $b) use ($settingsPositions) {
        $au = strtoupper($a); $bu = strtoupper($b);
        $pa = isset($settingsPositions[$au]) ? (int)$settingsPositions[$au] : PHP_INT_MAX;
        $pb = isset($settingsPositions[$bu]) ? (int)$settingsPositions[$bu] : PHP_INT_MAX;
        if ($pa === $pb) return strcmp($a, $b);
        return $pa < $pb ? -1 : 1;
    });

    $codigosPrioridad = [];
    $cargosPrioridad = [];

    foreach ($areas as $area) {
        $codigos = CodigoPrioritario::where('area', $area)->orderBy('position')->get()
            ->map(function ($item) {
                return [
                    'code' => $item->code,
                    'code_key' => $item->code_key ?: $this->sanitizeCodeKey($item->code),
                    'recurrence_value' => (int)$item->recurrence_value,
                    'recurrence_unit' => $item->recurrence_unit,
                    'is_sms' => (bool)($item->is_sms ?? false),
                    'position' => (int)$item->position,
                ];
            })->values()->toArray();

        $codigosPrioridad[$area] = $codigos;
        $cargosPrioridad[$area] = CargoPrioritario::where('area', $area)->orderBy('position')->pluck('cargo')->toArray();
    }

    $showSmsPerArea = [];
    $settings = AreaSetting::whereIn('area_name', array_map('strtoupper', $areas))->get()->keyBy('area_name');
    foreach ($areas as $a) {
        $au = strtoupper(trim($a));
        $showSmsPerArea[$a] = $settings->has($au) ? (bool)$settings->get($au)->show_sms : false;
    }

    return [
        'regional' => $regionalDisplay,
        'regionales_db' => $regionales_db,
        'areas' => $areas,
        'codigosPrioridad' => $codigosPrioridad,
        'cargosPrioridad' => $cargosPrioridad,
        'showSmsPerArea' => $showSmsPerArea
    ];
}

/**
 * Handler generalizado para devolver JSON DataTables filtrado por regional.
 * Muy similar a lapazData pero parametrizado por $regionales_db (ej. 'COCHABAMBA').
 */
private function regionalDataHandler(string $regionales_db, string $area, Request $request)
{
    try {
        $start = (int)$request->get('start', 0);
        $length = (int)$request->get('length', 25);
        $draw = (int)$request->get('draw', 1);

        $columns = $request->get('columns', []);
        $searchArea = $columns[0]['search']['value'] ?? '';
        $searchCargo = $columns[1]['search']['value'] ?? '';
        $searchCI = $columns[2]['search']['value'] ?? '';
        $searchNombre = $columns[3]['search']['value'] ?? '';

        // cargos del area
        $cargos = CargoPrioritario::where('area', $area)->orderBy('position')->pluck('cargo')->toArray();

        if (empty($cargos)) {
            $areaLike = strtoupper(trim($area));
            $inferred = AlumnosCurso::where('REGIONAL', $regionales_db)
                ->where(function ($q) use ($areaLike) {
                    $q->where('SIGLA', 'ilike', "%{$areaLike}%")
                        ->orWhere('AREA_ORGANIZACIONAL', 'ilike', "%{$areaLike}%")
                        ->orWhere('CARGO', 'ilike', "%{$areaLike}%");
                })->distinct()->limit(500)->pluck('CARGO')->filter()->values()->toArray();

            if (!empty($inferred)) $cargos = $inferred;
        }

        if (empty($cargos)) {
            return response()->json(['draw' => $draw, 'recordsTotal' => 0, 'recordsFiltered' => 0, 'data' => []]);
        }

        // base query
        $cisBaseQuery = AlumnosCurso::query()->where('REGIONAL', $regionales_db)->whereIn('CARGO', $cargos);

        if ($searchArea) $cisBaseQuery->where('AREA_ORGANIZACIONAL', 'ilike', "%{$searchArea}%");
        if ($searchCargo) $cisBaseQuery->where('CARGO', 'ilike', "%{$searchCargo}%");
        if ($searchCI) $cisBaseQuery->where('CI', 'ilike', "%{$searchCI}%");
        if ($searchNombre) $cisBaseQuery->where('NOMBRE_ALUMNO', 'ilike', "%{$searchNombre}%");

        $totalRecords = AlumnosCurso::where('REGIONAL', $regionales_db)->whereIn('CARGO', $cargos)->distinct()->count('CI');
        $filteredRecords = (clone $cisBaseQuery)->distinct()->count('CI');

        $cis = (clone $cisBaseQuery)->select('CI')->distinct()->orderBy('CI')->skip($start)->take($length)->pluck('CI');
        if ($cis->isEmpty()) {
            return response()->json(['draw' => $draw, 'recordsTotal' => $totalRecords, 'recordsFiltered' => $filteredRecords, 'data' => []]);
        }

        // filas por CI
        $filasPorCI = AlumnosCurso::whereIn('CI', $cis)
            ->where('REGIONAL', $regionales_db)
            ->orderBy('CI')->orderBy('FECHA', 'desc')->get()->groupBy('CI');

        // codigos del area (incluyendo is_sms)
        $cursosPrioridadConfig = CodigoPrioritario::where('area', $area)->orderBy('position')->get()->map(function ($it) {
            return [
                'code' => $it->code,
                'code_key' => $it->code_key ?: $this->sanitizeCodeKey($it->code),
                'recurrence_value' => (int)$it->recurrence_value,
                'is_sms' => (bool)$it->is_sms,
            ];
        })->toArray();

        $prioritarios = array_values(array_filter($cursosPrioridadConfig, function ($c) {
            return !$c['is_sms'];
        }));
        $smsCodigos = array_values(array_filter($cursosPrioridadConfig, function ($c) {
            return $c['is_sms'];
        }));

        $resultado = [];
        foreach ($cis as $ci) {
            $filasCI = $filasPorCI->get($ci, collect());
            $firstRow = $filasCI->first();
            $rowBase = [
                'AREA_ORGANIZACIONAL' => $firstRow->AREA_ORGANIZACIONAL ?? '-',
                'CARGO' => $firstRow->CARGO ?? '-',
                'CI' => $ci,
                'NOMBRE' => $firstRow->NOMBRE_ALUMNO ?? '-',
            ];

            // prioritarios
            $idx = 1;
            foreach ($prioritarios as $cp) {
                $codigoBase = $cp['code'];
                $recurrenceValue = max(1, (int)($cp['recurrence_value'] ?? 2));
                $cursoEncontrado = $this->buscarCursoMasReciente($filasCI, $codigoBase);
                $codeKey = $cp['code_key'];

                if ($cursoEncontrado) {
                    $fechaCurso = Carbon::createFromFormat('Y-m-d', Carbon::parse($cursoEncontrado->FECHA)->format('Y-m-d'), 'America/La_Paz');
                    $fechaRenovacion = $fechaCurso->copy()->addYears($recurrenceValue);
                    $estadoInfo = $this->calcularEstadoCurso($fechaRenovacion);

                    $rowBase["curso_prioritario_{$idx}"] = $cursoEncontrado->NOMBRE_CURSO;
                    $rowBase["fecha_prioritario_{$idx}"] = $fechaCurso->format('d/m/Y');
                    $rowBase["renovacion_prioritario_{$idx}"] = $fechaRenovacion->format('d/m/Y');
                    $rowBase["estado_prioritario_{$idx}"] = $estadoInfo['texto'];
                    $rowBase["estado_class_prioritario_{$idx}"] = $estadoInfo['class'];

                    $rowBase[$codeKey] = [
                        'curso' => $cursoEncontrado->NOMBRE_CURSO,
                        'fecha' => $fechaCurso->format('d/m/Y'),
                        'renovacion' => $fechaRenovacion->format('d/m/Y'),
                        'estado' => $estadoInfo['texto'],
                        'estado_class' => $estadoInfo['class'],
                    ];
                } else {
                    $rowBase["curso_prioritario_{$idx}"] = 'No tiene';
                    $rowBase["fecha_prioritario_{$idx}"] = '-';
                    $rowBase["renovacion_prioritario_{$idx}"] = '-';
                    $rowBase["estado_prioritario_{$idx}"] = '-';
                    $rowBase["estado_class_prioritario_{$idx}"] = '';
                    $rowBase[$codeKey] = ['curso' => 'No tiene', 'fecha' => '-', 'renovacion' => '-', 'estado' => '-', 'estado_class' => ''];
                }
                $idx++;
            }

            // SMS por area
            // SMS por area
$idx = 1;
foreach ($smsCodigos as $sms) {
    $codigoBase = $sms['code'];
    $recurrenceValue = max(1, (int)($sms['recurrence_value'] ?? 2));
    $cursoEncontrado = $this->buscarCursoMasReciente($filasCI, $codigoBase);
    $codeKey = $sms['code_key'];

    if ($cursoEncontrado) {
        $fechaCurso = Carbon::createFromFormat('Y-m-d', Carbon::parse($cursoEncontrado->FECHA)->format('Y-m-d'), 'America/La_Paz');
        $fechaRenovacion = $fechaCurso->copy()->addYears($recurrenceValue);
        $estadoInfo = $this->calcularEstadoCurso($fechaRenovacion);

        $rowBase["curso_sms_{$idx}"] = $cursoEncontrado->NOMBRE_CURSO;
        $rowBase["fecha_sms_{$idx}"] = $fechaCurso->format('d/m/Y');
        $rowBase["renovacion_sms_{$idx}"] = $fechaRenovacion->format('d/m/Y');
        $rowBase["estado_sms_{$idx}"] = $estadoInfo['texto'];
        $rowBase["estado_class_sms_{$idx}"] = $estadoInfo['class'];

        $rowBase[$codeKey] = [
            'curso' => $cursoEncontrado->NOMBRE_CURSO,
            'fecha' => $fechaCurso->format('d/m/Y'),
            'renovacion' => $fechaRenovacion->format('d/m/Y'),
            'estado' => $estadoInfo['texto'],
            'estado_class' => $estadoInfo['class'],
        ];
    } else {
        $rowBase["curso_sms_{$idx}"] = 'No tiene';
        $rowBase["fecha_sms_{$idx}"] = '-';
        $rowBase["renovacion_sms_{$idx}"] = '-';
        $rowBase["estado_sms_{$idx}"] = '-';
        $rowBase["estado_class_sms_{$idx}"] = '';
        $rowBase[$codeKey] = ['curso' => 'No tiene', 'fecha' => '-', 'renovacion' => '-', 'estado' => '-', 'estado_class' => ''];
    }
    $idx++;
}


            // adicionales
            $cursosAdicionales = $filasCI->filter(function ($curso) use ($prioritarios, $smsCodigos) {
                foreach ($prioritarios as $cp) if (stripos($curso->CODIGO_CURSO, $cp['code']) === 0) return false;
                foreach ($smsCodigos as $sc) if (stripos($curso->CODIGO_CURSO, $sc['code']) === 0) return false;
                return true;
            })->values();

            $i = 1;
            foreach ($cursosAdicionales->take(10) as $curso) {
                $fechaCurso = Carbon::createFromFormat('Y-m-d', Carbon::parse($curso->FECHA)->format('Y-m-d'), 'America/La_Paz');
                $fechaRenov = $fechaCurso->copy()->addYears(2);
                $estadoInfo = $this->calcularEstadoCurso($fechaRenov);

                $rowBase["curso_adicional_{$i}"] = $curso->NOMBRE_CURSO;
                $rowBase["fecha_adicional_{$i}"] = $fechaCurso->format('d/m/Y');
                $rowBase["renovacion_adicional_{$i}"] = $fechaRenov->format('d/m/Y');
                $rowBase["estado_adicional_{$i}"] = $estadoInfo['texto'];
                $rowBase["estado_class_adicional_{$i}"] = $estadoInfo['class'];
                $i++;
            }
            while ($i <= 10) {
                $rowBase["curso_adicional_{$i}"] = 'No tiene';
                $rowBase["fecha_adicional_{$i}"] = '-';
                $rowBase["renovacion_adicional_{$i}"] = '-';
                $rowBase["estado_adicional_{$i}"] = '-';
                $rowBase["estado_class_adicional_{$i}"] = '';
                $i++;
            }

            $resultado[] = $rowBase;
        }

        return response()->json(['draw' => $draw, 'recordsTotal' => $totalRecords, 'recordsFiltered' => $filteredRecords, 'data' => $resultado]);
    } catch (\Exception $e) {
        Log::error("regionalDataHandler ({$regionales_db}) error: " . $e->getMessage());
        return response()->json(['error' => $e->getMessage()], 500);
    }
}

/**
 * Export genérico equivalente a exportLapaz pero parametrizado por regional
 */
private function exportRegional(string $regionales_db, string $area, Request $request)
{
    try {
        $exportType = $request->input('export_type', 'all');
        $searchArea = $request->input('search_area', '');
        $searchCargo = $request->input('search_cargo', '');
        $searchCI = $request->input('search_ci', '');
        $searchNombre = $request->input('search_nombre', '');

        // cargos robustos
        $cargos = CargoPrioritario::where('area', $area)->orderBy('position')->pluck('cargo')->toArray();
        if (empty($cargos)) {
            $areaLike = strtoupper(trim($area));
            $inferred = AlumnosCurso::where('REGIONAL', $regionales_db)
                ->where(function ($q) use ($areaLike) {
                    $q->where('SIGLA', 'ilike', "%{$areaLike}%")
                        ->orWhere('AREA_ORGANIZACIONAL', 'ilike', "%{$areaLike}%")
                        ->orWhere('CARGO', 'ilike', "%{$areaLike}%");
                })->distinct()->limit(500)->pluck('CARGO')->filter()->values()->toArray();
            if (!empty($inferred)) $cargos = $inferred;
        }

        $cisQuery = AlumnosCurso::query()->where('REGIONAL', $regionales_db);
        if (!empty($cargos)) $cisQuery->whereIn('CARGO', $cargos);
        if ($exportType !== 'all') {
            if ($searchArea) $cisQuery->where('AREA_ORGANIZACIONAL', 'ilike', "%{$searchArea}%");
            if ($searchCargo) $cisQuery->where('CARGO', 'ilike', "%{$searchCargo}%");
            if ($searchCI) $cisQuery->where('CI', 'ilike', "%{$searchCI}%");
            if ($searchNombre) $cisQuery->where('NOMBRE_ALUMNO', 'ilike', "%{$searchNombre}%");
        }

        $cis = $cisQuery->distinct()->orderBy('CI')->pluck('CI')->toArray();
        if (empty($cis)) {
            $headers = [['AREA_ORGANIZACIONAL', 'CARGO', 'CI', 'NOMBRE']];
            return Excel::download(new class($headers) implements \Maatwebsite\Excel\Concerns\FromArray {
                private $data;
                public function __construct($data) { $this->data = $data; }
                public function array(): array { return $this->data; }
            }, "Regional_{$regionales_db}_{$area}_empty_" . date('Y-m-d_H-i-s') . '.xlsx');
        }

        $filas = AlumnosCurso::whereIn('CI', $cis)->where('REGIONAL', $regionales_db)->orderBy('CI')->orderBy('FECHA', 'desc')->get()->groupBy('CI');

        $cursosPrioridad = CodigoPrioritario::where('area', $area)->orderBy('position')->get()->map(function ($item) {
            return [
                'code' => $item->code,
                'code_key' => $item->code_key ?: $this->sanitizeCodeKey($item->code),
                'recurrence_value' => (int)$item->recurrence_value,
                'is_sms' => (bool)($item->is_sms ?? false),
            ];
        })->toArray();

        $prioritarios = array_values(array_filter($cursosPrioridad, function ($c) { return !$c['is_sms']; }));
        $smsCodigos = array_values(array_filter($cursosPrioridad, function ($c) { return $c['is_sms']; }));

        $header = ['AREA_ORGANIZACIONAL', 'CARGO', 'CI', 'NOMBRE'];
        foreach ($prioritarios as $p) $header[] = $p['code'];
        foreach ($smsCodigos as $s) $header[] = $s['code'];
        for ($i = 1; $i <= 10; $i++) $header[] = "A{$i}";

        $exportData = [];
        $exportData[] = $header;

        foreach ($cis as $ci) {
            $filasCI = $filas->get($ci, collect());
            $first = $filasCI->first();
            $areaOrg = $first->AREA_ORGANIZACIONAL ?? '-';
            $cargo = $first->CARGO ?? '-';
            $nombre = $first->NOMBRE_ALUMNO ?? '-';
            $ciCell = "'" . (string)$ci;

            $row = [$areaOrg, $cargo, $ciCell, $nombre];

            $addRecurrence = function (Carbon $fecha, $value, $unit) {
                return $fecha->copy()->addYears((int)$value);
            };

            foreach ($prioritarios as $cp) {
                $codigoBase = $cp['code'];
                $recurrenceValue = max(1, (int)($cp['recurrence_value'] ?? 2));
                $match = $filasCI->first(function ($f) use ($codigoBase) {
                    return stripos($f->CODIGO_CURSO, $codigoBase) === 0;
                });

                if ($match) {
                    $fechaCurso = Carbon::createFromFormat('Y-m-d', Carbon::parse($match->FECHA)->format('Y-m-d'), 'America/La_Paz');
                    $fechaRenov = $addRecurrence($fechaCurso, $recurrenceValue, 'years');
                    $estadoInfo = $this->calcularEstadoCurso($fechaRenov);
                    $cell = "{$match->NOMBRE_CURSO} | {$fechaCurso->format('d/m/Y')} | Renov: {$fechaRenov->format('d/m/Y')} | {$estadoInfo['texto']}";
                } else {
                    $cell = 'No tiene';
                }
                $row[] = $cell;
            }

            foreach ($smsCodigos as $sms) {
    $recurrenceValue = max(1, (int)($sms['recurrence_value'] ?? 2));
    $match = $filasCI->first(function ($f) use ($sms) {
        return stripos($f->CODIGO_CURSO, $sms['code']) === 0;
    });
    if ($match) {
        $fechaCurso = Carbon::createFromFormat('Y-m-d', Carbon::parse($match->FECHA)->format('Y-m-d'), 'America/La_Paz');
        $fechaRenov = $fechaCurso->copy()->addYears($recurrenceValue);
        $estadoInfo = $this->calcularEstadoCurso($fechaRenov);
        $cell = "{$match->NOMBRE_CURSO} | {$fechaCurso->format('d/m/Y')} | Renov: {$fechaRenov->format('d/m/Y')} | {$estadoInfo['texto']}";
    } else {
        $cell = 'No tiene';
    }
    $row[] = $cell;
}


            $cursosAdicionales = $filasCI->filter(function ($curso) use ($prioritarios, $smsCodigos) {
                foreach ($prioritarios as $cp) if (stripos($curso->CODIGO_CURSO, $cp['code']) === 0) return false;
                foreach ($smsCodigos as $sc) if (stripos($curso->CODIGO_CURSO, $sc['code']) === 0) return false;
                return true;
            })->values();

            $count = 0;
            foreach ($cursosAdicionales as $curso) {
                if ($count >= 10) break;
                $fechaCurso = Carbon::createFromFormat('Y-m-d', Carbon::parse($curso->FECHA)->format('Y-m-d'), 'America/La_Paz');
                $fechaRenov = $fechaCurso->copy()->addYears(2);
                $estadoInfo = $this->calcularEstadoCurso($fechaRenov);
                $cell = "{$curso->NOMBRE_CURSO} | {$fechaCurso->format('d/m/Y')} | Renov: {$fechaRenov->format('d/m/Y')} | {$estadoInfo['texto']}";
                $row[] = $cell;
                $count++;
            }
            while ($count < 10) { $row[] = 'No tiene'; $count++; }

            $exportData[] = $row;
        }

        $safeArea = preg_replace('/[^A-Za-z0-9_-]/', '_', $area);
        $safeRegional = preg_replace('/[^A-Za-z0-9_-]/', '_', $regionales_db);
        $filename = "Regional_{$safeRegional}_{$safeArea}_" . ($exportType === 'filtered' ? 'filtrados' : 'completo') . "_" . date('Y-m-d_H-i-s') . '.xlsx';

        return Excel::download(new class ($exportData) implements \Maatwebsite\Excel\Concerns\FromArray {
            private $data;
            public function __construct($data) { $this->data = $data; }
            public function array(): array { return $this->data; }
        }, $filename);
    } catch (\Exception $e) {
        Log::error("exportRegional ({$regionales_db}) error: " . $e->getMessage());
        return response()->json(['error' => 'Error al exportar: ' . $e->getMessage()], 500);
    }
}

// --------- END: Helpers y endpoints reutilizables para multiples regionales ---------


// --------- START: Wrappers / endpoints públicos para SANTA CRUZ ---------

/**
 * Vista principal - SANTA CRUZ
 */
public function santacruz()
{
    $data = $this->buildRegionalVars('Santa Cruz', 'REGIONAL SANTA CRUZ');
    // Asegúrate de que la vista exista en resources/views/admin/regional-santacruz.blade.php
    return view('admin.regional-santacruz', $data);
}

/**
 * DataTables endpoint - SANTA CRUZ
 */
public function santacruzData($area, Request $request)
{
    return $this->regionalDataHandler('REGIONAL SANTA CRUZ', $area, $request);
}

/**
 * Export endpoint - SANTA CRUZ
 */
public function exportSantacruz($area, Request $request)
{
    return $this->exportRegional('REGIONAL SANTA CRUZ', $area, $request);
}
// --------- START: Wrappers / endpoints públicos para COCHABAMBA ---------

/**
 * Vista principal - COCHABAMBA
 */
public function cochabamba()
{
    $data = $this->buildRegionalVars('Cochabamba', 'REGIONAL COCHABAMBA');
    return view('admin.regional-cochabamba', $data);
}

/**
 * DataTables endpoint - COCHABAMBA
 */
public function cochabambaData($area, Request $request)
{
    return $this->regionalDataHandler('REGIONAL COCHABAMBA', $area, $request);
}

/**
 * Export endpoint - COCHABAMBA
 */
public function exportCochabamba($area, Request $request)
{
    return $this->exportRegional('REGIONAL COCHABAMBA', $area, $request);
}

// --------- END: Wrappers / endpoints públicos para COCHABAMBA ---------


// --------- START: Wrappers / endpoints públicos para BENI ---------

/**
 * Vista principal - BENI
 */
public function beni()
{
    $data = $this->buildRegionalVars('Beni', 'REGIONAL BENI');
    return view('admin.regional-beni', $data);
}

/**
 * DataTables endpoint - BENI
 */
public function beniData($area, Request $request)
{
    return $this->regionalDataHandler('REGIONAL BENI', $area, $request);
}

/**
 * Export endpoint - BENI
 */
public function exportBeni($area, Request $request)
{
    return $this->exportRegional('REGIONAL BENI', $area, $request);
}

// --------- END: Wrappers / endpoints públicos para BENI ---------

}

