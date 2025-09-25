<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UsuariosAdmin;
use App\Models\UsuariosAlumno;
use App\Models\AlumnosCurso;
use Maatwebsite\Excel\Facades\Excel;
use Illuminate\Support\Facades\DB;
use Yajra\DataTables\Facades\DataTables;
use App\Exports\CursosExport;
use Carbon\Carbon;
use PhpOffice\PhpSpreadsheet\Shared\Date as ExcelDate;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Cache;

class DashboardController extends Controller
{
    public function index()
    {
        $totalAdmins = UsuariosAdmin::count();
        $totalAlumnos = UsuariosAlumno::count();
        $totalCursos = AlumnosCurso::count();
        
        return view('admin-dashboard', compact('totalAdmins', 'totalAlumnos', 'totalCursos'));
    }

    // USUARIOS ADMIN

    public function admins()
    {
        $admins = UsuariosAdmin::all();
        return view('admin.admins', compact('admins'));
    }

    public function createAdmin()
    {
        return view('admin.create-admin');
    }

    public function storeAdmin(Request $request)
{
    // Validación base
    $rules = [
        'CI' => 'required|unique:UsuariosAdmin,CI',
        'NOMBRE' => 'required',
        'CONTRASEÑA' => 'required|min:4',
        'ROL' => 'required',
    ];
    
    // Si el rol es Supervisor, REGIONAL es obligatorio
    if ($request->ROL === 'Supervisor') {
        $rules['REGIONAL'] = 'required|in:REGIONAL LA PAZ,REGIONAL SANTA CRUZ,REGIONAL COCHABAMBA,REGIONAL BENI';
    }
    
    $request->validate($rules);

    $data = [
        'CI' => $request->CI,
        'NOMBRE' => $request->NOMBRE,
        'CONTRASEÑA' => $request->CONTRASEÑA, // En producción usar Hash::make()
        'ROL' => $request->ROL,
    ];
    
    // Solo agregar REGIONAL si el rol es Supervisor
    if ($request->ROL === 'Supervisor') {
        $data['REGIONAL'] = $request->REGIONAL;
    }

    UsuariosAdmin::create($data);

    return redirect()->route('admin.admins')->with('success', 'Admin creado exitosamente');
}

    public function editAdmin($ci)
    {
        $admin = UsuariosAdmin::findOrFail($ci);
        return view('admin.edit-admin', compact('admin'));
    }

    public function updateAdmin(Request $request, $ci)
{
    // Validación base
    $rules = [
        'NOMBRE' => 'required',
        'CONTRASEÑA' => 'nullable|min:4',
        'ROL' => 'required',
    ];
    
    // Si el rol es Supervisor, REGIONAL es obligatorio
    if ($request->ROL === 'Supervisor') {
        $rules['REGIONAL'] = 'required|in:REGIONAL LA PAZ,REGIONAL SANTA CRUZ,REGIONAL COCHABAMBA,REGIONAL BENI';
    }
    
    $request->validate($rules);

    $admin = UsuariosAdmin::findOrFail($ci);
    
    $data = [
        'NOMBRE' => $request->NOMBRE,
        'CONTRASEÑA' => $request->CONTRASEÑA ?: $admin->CONTRASEÑA,
        'ROL' => $request->ROL,
    ];
    
    // Manejar REGIONAL según el rol
    if ($request->ROL === 'Supervisor') {
        $data['REGIONAL'] = $request->REGIONAL;
    } else {
        // Si cambia de Supervisor a Administrador, limpiar REGIONAL
        $data['REGIONAL'] = null;
    }
    
    $admin->update($data);

    return redirect()->route('admin.admins')->with('success', 'Admin actualizado exitosamente');
}

    public function deleteAdmin($ci)
    {
        $admin = UsuariosAdmin::findOrFail($ci);
        $admin->delete();

        return redirect()->route('admin.admins')->with('success', 'Admin eliminado exitosamente');
    }

    // USUARIOS ALUMNO

    public function alumnos()
    {
        $alumnos = UsuariosAlumno::all();
        return view('admin.alumnos', compact('alumnos'));
    }

    public function createAlumno()
    {
        return view('admin.create-alumno');
    }

    public function storeAlumno(Request $request)
    {
        $request->validate([
            'CI' => 'required|unique:UsuariosAlumno,CI',
            'NOMBRE' => 'required',
            'EMAIL' => 'required|email',
            'REGIONAL' => 'required|string',
        ]);

        UsuariosAlumno::create($request->all());

        return redirect()->route('admin.alumnos')->with('success', 'Alumno creado exitosamente');
    }

    public function editAlumno($ci)
    {
        $alumno = UsuariosAlumno::findOrFail($ci);
        return view('admin.edit-alumno', compact('alumno'));
    }

    public function updateAlumno(Request $request, $ci)
    {
        $request->validate([
            'NOMBRE' => 'required',
            'EMAIL' => 'required|email',
            'REGIONAL' => 'required|string',
        ]);

        $alumno = UsuariosAlumno::findOrFail($ci);
        $alumno->update($request->all());

        return redirect()->route('admin.alumnos')->with('success', 'Alumno actualizado exitosamente');
    }

    public function deleteAlumno($ci)
    {
        $alumno = UsuariosAlumno::findOrFail($ci);
        $alumno->delete();

        return redirect()->route('admin.alumnos')->with('success', 'Alumno eliminado exitosamente');
    }

    // ALUMNOS CURSO

    public function cursos()
    {
        $cursos = AlumnosCurso::all();
        return view('admin.cursos', compact('cursos'));
    }

    public function createCurso()
    {
        return view('admin.create-curso');
    }

    public function storeCurso(Request $request)
{
    $request->validate([
        'CI' => 'required',
        'NOMBRE_ALUMNO' => 'required',
        'NOMBRE_CURSO' => 'required',
        'CODIGO_CURSO' => 'required',
        'SIGLA' => 'required',
        'FECHA' => 'required|date',
        'REGIONAL' => 'nullable',
        'AREA_ORGANIZACIONAL' => 'nullable',
        'CARGO' => 'nullable',
        'FECHA_NACIMIENTO' => 'nullable|date',
        'CELULAR' => 'nullable|string',
    ]);

    AlumnosCurso::create($request->only([
        'CI','NOMBRE_ALUMNO','NOMBRE_CURSO','CODIGO_CURSO','SIGLA','FECHA',
        'REGIONAL','AREA_ORGANIZACIONAL','CARGO','FECHA_NACIMIENTO','CELULAR'
    ]));

    return redirect()->route('admin.cursos')->with('success', 'Curso creado exitosamente');
}


    // Antes: public function editCurso($ci) { $curso = AlumnosCurso::findOrFail($ci); ... }
// Después:
public function editCurso($id)
{
    $curso = AlumnosCurso::findOrFail($id);
    return view('admin.edit-curso', compact('curso'));
}

public function updateCurso(Request $request, $id)
{
    $request->validate([
        'CI' => 'required',
        'NOMBRE_ALUMNO' => 'required',
        'NOMBRE_CURSO' => 'required',
        'CODIGO_CURSO' => 'required',
        'SIGLA' => 'required',
        'FECHA' => 'required|date',
        'REGIONAL' => 'required',
        'AREA_ORGANIZACIONAL' => 'nullable',
        'CARGO' => 'nullable',
        'FECHA_NACIMIENTO' => 'nullable|date',
        'CELULAR' => 'nullable|string',
    ]);

    $curso = AlumnosCurso::findOrFail($id);
    $ci_persona = $curso->CI;

    // Actualizar el curso específico
    $curso->update($request->only([
        'CI','NOMBRE_ALUMNO','NOMBRE_CURSO','CODIGO_CURSO','SIGLA','FECHA',
        'REGIONAL','AREA_ORGANIZACIONAL','CARGO','FECHA_NACIMIENTO','CELULAR'
    ]));

    // Actualizar SOLO los datos personales en todos los demás registros de la misma persona
    AlumnosCurso::where('CI', $ci_persona)
        ->where('id', '!=', $id)
        ->update([
            'NOMBRE_ALUMNO' => $request->NOMBRE_ALUMNO,
            'REGIONAL' => $request->REGIONAL,
            'AREA_ORGANIZACIONAL' => $request->AREA_ORGANIZACIONAL,
            'CARGO' => $request->CARGO,
            'FECHA_NACIMIENTO' => $request->FECHA_NACIMIENTO,
            'CELULAR' => $request->CELULAR,
        ]);

    return redirect()->route('admin.cursos')->with('success', 'Curso actualizado exitosamente. Los datos personales se actualizaron en todos los cursos de esta persona.');
}


public function deleteCurso($id)
{
    $curso = AlumnosCurso::findOrFail($id);
    $curso->delete();

    return redirect()->route('admin.cursos')->with('success', 'Curso eliminado exitosamente');
}


    public function importExcel(Request $request)
{
    $request->validate([
        'archivo_excel' => 'required|file|mimes:xlsx,xls'
    ]);

    $file = $request->file('archivo_excel');

    // Leer el primer sheet a array
    $sheets = Excel::toArray([], $file);
    $rows = $sheets[0] ?? [];

    if (empty($rows)) {
        return redirect()->route('admin.cursos')
            ->with('error', 'El archivo Excel está vacío.');
    }

    // Encabezados normalizados
    $encabezados = array_map(function($h){ return trim(strtoupper($h)); }, $rows[0]);

    // Campos obligatorios y opcionales
    $camposObligatorios = ['CI', 'NOMBRE_ALUMNO', 'NOMBRE_CURSO', 'CODIGO_CURSO', 'SIGLA', 'FECHA'];
    $camposOpcionales = ['AREA_ORGANIZACIONAL', 'CARGO', 'REGIONAL'];

    // Mapear índices
    $mapeo = [];
    foreach ($camposObligatorios as $campo) {
        $indice = array_search($campo, $encabezados);
        if ($indice === false) {
            return redirect()->route('admin.cursos')
                ->with('error', "Falta el encabezado obligatorio: {$campo}");
        }
        $mapeo[$campo] = $indice;
    }
    foreach ($camposOpcionales as $campo) {
        $indice = array_search($campo, $encabezados);
        $mapeo[$campo] = $indice !== false ? $indice : null;
    }

    // Primero: recopilar todos los CI del archivo y valores entrantes por CI
    $cis = [];
    $incomingByCi = []; // para caso no exista en DB: contar valores entrantes
    foreach ($rows as $i => $row) {
        if ($i == 0) continue;
        $ci_val = isset($row[$mapeo['CI']]) ? (string)trim($row[$mapeo['CI']]) : null;
        if (!$ci_val) continue;
        $cis[] = $ci_val;
        if (!isset($incomingByCi[$ci_val])) {
            $incomingByCi[$ci_val] = [
                'REGIONAL' => [], 'AREA_ORGANIZACIONAL' => [], 'CARGO' => [], 'NOMBRE_ALUMNO' => []
            ];
        }
        foreach (['REGIONAL','AREA_ORGANIZACIONAL','CARGO','NOMBRE_ALUMNO'] as $op) {
            if ($mapeo[$op] !== null) {
                $val = isset($row[$mapeo[$op]]) ? trim((string)$row[$mapeo[$op]]) : null;
                if ($val !== null && $val !== '') {
                    if (!isset($incomingByCi[$ci_val][$op][$val])) $incomingByCi[$ci_val][$op][$val] = 0;
                    $incomingByCi[$ci_val][$op][$val]++;
                }
            }
        }
    }
    $cis = array_unique($cis);
    if (empty($cis)) {
        return redirect()->route('admin.cursos')
            ->with('error', 'No se encontraron CI válidos en el archivo.');
    }

    // Consultar DB para esos CI y calcular el modo (valor más frecuente) por cada campo opcional
    $existing = AlumnosCurso::whereIn('CI', $cis)->get();
    $modeByCi = []; // ['CI' => ['REGIONAL' => 'REGIONAL COCHABAMBA', ...]]

    foreach ($cis as $ci) {
        $modeByCi[$ci] = ['REGIONAL' => null, 'AREA_ORGANIZACIONAL' => null, 'CARGO' => null, 'NOMBRE_ALUMNO' => null];

        $rowsDb = $existing->where('CI', $ci);
        if ($rowsDb->count() > 0) {
            // contar frecuencias en DB
            $freq = ['REGIONAL'=>[], 'AREA_ORGANIZACIONAL'=>[], 'CARGO'=>[], 'NOMBRE_ALUMNO'=>[]];
            foreach ($rowsDb as $r) {
                foreach (['REGIONAL','AREA_ORGANIZACIONAL','CARGO','NOMBRE_ALUMNO'] as $f) {
                    $v = $r->{$f} ?? null;
                    if ($v !== null && $v !== '') {
                        if (!isset($freq[$f][$v])) $freq[$f][$v] = 0;
                        $freq[$f][$v]++;
                    }
                }
            }
            // seleccionar moda (si hay datos)
            foreach ($freq as $f => $map) {
                if (!empty($map)) {
                    arsort($map);
                    $top = array_key_first($map);
                    $modeByCi[$ci][$f] = $top;
                } else {
                    $modeByCi[$ci][$f] = null;
                }
            }
        } else {
            // si no hay en DB, intentar obtener moda de los datos entrantes
            if (isset($incomingByCi[$ci])) {
                foreach (['REGIONAL','AREA_ORGANIZACIONAL','CARGO','NOMBRE_ALUMNO'] as $f) {
                    $map = $incomingByCi[$ci][$f] ?? [];
                    if (!empty($map)) {
                        arsort($map);
                        $modeByCi[$ci][$f] = array_key_first($map);
                    } else {
                        $modeByCi[$ci][$f] = null;
                    }
                }
            }
        }
    }

    // Ahora procesar fila por fila, parsear fechas y guardar (create/update)
    $procesados = 0;
    $erroresFecha = [];
    $formatCandidates = [
        'd/m/Y', 'd-m-Y', 'Y-m-d', 'Y/m/d',
        'd.m.Y', 'm/d/Y', 'm-d-Y', 'Ymd',
        'd M Y', 'd F Y', 'j/n/Y'
    ];

    foreach ($rows as $index => $row) {
        if ($index == 0) continue;

        $ci_val = isset($row[$mapeo['CI']]) ? (string)trim($row[$mapeo['CI']]) : null;
        if (!$ci_val) continue;

        // Valores entrantes
        $incoming = [];
        foreach (['NOMBRE_ALUMNO','NOMBRE_CURSO','CODIGO_CURSO','SIGLA'] as $f) {
            $incoming[$f] = isset($row[$mapeo[$f]]) ? trim((string)$row[$mapeo[$f]]) : null;
        }
        $rawFecha = $row[$mapeo['FECHA']] ?? null;

        // Determinar valores finales para opcionales:
        // Si en DB existe una moda, la usamos (prioridad DB). Si no, usamos el valor entrante (si hay).
        $finalRegional = $modeByCi[$ci_val]['REGIONAL'] ?? null;
        $finalArea = $modeByCi[$ci_val]['AREA_ORGANIZACIONAL'] ?? null;
        $finalCargo = $modeByCi[$ci_val]['CARGO'] ?? null;
        $finalNombre = $modeByCi[$ci_val]['NOMBRE_ALUMNO'] ?? null;

        if (!$finalRegional) {
            $finalRegional = ($mapeo['REGIONAL'] !== null && isset($row[$mapeo['REGIONAL']]) && trim((string)$row[$mapeo['REGIONAL']]) !== '') ? trim((string)$row[$mapeo['REGIONAL']]) : null;
        }
        if (!$finalArea) {
            $finalArea = ($mapeo['AREA_ORGANIZACIONAL'] !== null && isset($row[$mapeo['AREA_ORGANIZACIONAL']]) && trim((string)$row[$mapeo['AREA_ORGANIZACIONAL']]) !== '') ? trim((string)$row[$mapeo['AREA_ORGANIZACIONAL']]) : null;
        }
        if (!$finalCargo) {
            $finalCargo = ($mapeo['CARGO'] !== null && isset($row[$mapeo['CARGO']]) && trim((string)$row[$mapeo['CARGO']]) !== '') ? trim((string)$row[$mapeo['CARGO']]) : null;
        }
        if (!$finalNombre) {
            $finalNombre = ($incoming['NOMBRE_ALUMNO']) ?: null;
        }

        // Parseo robusto de FECHA -> Y-m-d
        $fechaFormateada = null;
        if ($rawFecha instanceof \DateTime) {
            $fechaFormateada = $rawFecha->format('Y-m-d');
        } else {
            $rawTrim = is_string($rawFecha) ? trim($rawFecha) : $rawFecha;
            if ($rawTrim !== null && $rawTrim !== '') {
                if (is_numeric($rawTrim)) {
                    try {
                        $dt = ExcelDate::excelToDateTimeObject((float)$rawTrim);
                        $fechaFormateada = $dt->format('Y-m-d');
                    } catch (\Exception $e) {
                        Log::warning("Excel serial date parse failed: {$rawTrim}, row: {$index}");
                    }
                }
                if (!$fechaFormateada && is_string($rawTrim)) {
                    $try = str_replace(['/', '.'], '-', $rawTrim);
                    try {
                        $fechaFormateada = Carbon::parse($try)->format('Y-m-d');
                    } catch (\Exception $e) {
                        foreach ($formatCandidates as $fmt) {
                            try {
                                $dt = Carbon::createFromFormat($fmt, $rawTrim);
                                if ($dt !== false) {
                                    $fechaFormateada = $dt->format('Y-m-d');
                                    break;
                                }
                            } catch (\Exception $ex) {}
                        }
                        if (!$fechaFormateada) {
                            if (preg_match('/^(\d{4})[-\/]?(\d{2})[-\/]?(\d{2})$/', $rawTrim, $m)) {
                                $fechaFormateada = "{$m[1]}-{$m[2]}-{$m[3]}";
                            } elseif (preg_match('/^(\d{2})[-\/]?(\d{2})[-\/]?(\d{4})$/', $rawTrim, $m2)) {
                                $fechaFormateada = "{$m2[3]}-{$m2[2]}-{$m2[1]}";
                            }
                        }
                    }
                }
            }
        }

        if (!$fechaFormateada) {
            $erroresFecha[] = [
                'fila' => $index + 1,
                'CI' => $ci_val,
                'valor' => $rawFecha
            ];
            // dejamos null si no pudo parsear
            $fechaFormateada = null;
        }

        // Evitar duplicados: si existe curso con CI+CODIGO_CURSO+FECHA -> actualizar, si no -> crear
        $codigo = $incoming['CODIGO_CURSO'];
        $existingRecord = AlumnosCurso::where('CI', $ci_val)
            ->when($codigo, function($q) use ($codigo) { return $q->where('CODIGO_CURSO', $codigo); })
            ->when($fechaFormateada, function($q) use ($fechaFormateada) { return $q->where('FECHA', $fechaFormateada); })
            ->first();

        $dataToSave = [
            'AREA_ORGANIZACIONAL' => $finalArea,
            'CARGO' => $finalCargo,
            'NOMBRE_ALUMNO' => $finalNombre ?: $incoming['NOMBRE_ALUMNO'],
            'NOMBRE_CURSO' => $incoming['NOMBRE_CURSO'],
            'CODIGO_CURSO' => $incoming['CODIGO_CURSO'],
            'SIGLA' => $incoming['SIGLA'],
            'FECHA' => $fechaFormateada,
            'REGIONAL' => $finalRegional
        ];

        if ($existingRecord) {
            $existingRecord->update($dataToSave);
        } else {
            AlumnosCurso::create(array_merge(['CI' => $ci_val], $dataToSave));
        }

        $procesados++;
    }

    // Finalmente: unificar todos los registros existentes por CI usando la moda calculada (si existe)
    foreach ($modeByCi as $ci => $modes) {
        $updateData = [];
        if ($modes['REGIONAL'] !== null) $updateData['REGIONAL'] = $modes['REGIONAL'];
        if ($modes['AREA_ORGANIZACIONAL'] !== null) $updateData['AREA_ORGANIZACIONAL'] = $modes['AREA_ORGANIZACIONAL'];
        if ($modes['CARGO'] !== null) $updateData['CARGO'] = $modes['CARGO'];
        if ($modes['NOMBRE_ALUMNO'] !== null) $updateData['NOMBRE_ALUMNO'] = $modes['NOMBRE_ALUMNO'];

        if (!empty($updateData)) {
            AlumnosCurso::where('CI', $ci)->update($updateData);
        }
    }

    // Mensaje resultado
    $msg = "Importados {$procesados} registros correctamente.";
    if (!empty($erroresFecha)) {
        $cnt = count($erroresFecha);
        $muestra = array_slice($erroresFecha, 0, 8);
        $detalle = collect($muestra)->map(function($e){
            return "Fila {$e['fila']} (CI: {$e['CI']}) -> '{$e['valor']}'";
        })->implode('; ');
        $msg .= " Sin embargo, {$cnt} filas tuvieron FECHA no parseable. Ejemplos: {$detalle}. Revisa esas filas en el Excel.";
        Log::warning('Import fechas no parseadas', ['errores' => $erroresFecha]);
        return redirect()->route('admin.cursos')->with('warning', $msg);
    }

    return redirect()->route('admin.cursos')->with('success', $msg);
}

    public function dataAlumnosCurso(Request $request)
{
    $key = 'cursos_data_'.md5(json_encode($request->all()));
    $start = $request->input('start', 0);
    $length = $request->input('length', 25);

    $result = Cache::remember($key, 10, function() use ($request, $start, $length) {
        $query = AlumnosCurso::query()
            ->select('id','AREA_ORGANIZACIONAL','CARGO','CI','NOMBRE_ALUMNO','NOMBRE_CURSO','CODIGO_CURSO','SIGLA','FECHA','FECHA_NACIMIENTO','CELULAR','REGIONAL');

        if ($request->filled('filter_area_organizacional')) {
            $query->whereRaw('lower("AREA_ORGANIZACIONAL") ILIKE ?', ['%'.strtolower($request->input('filter_area_organizacional')).'%']);
        }
        if ($request->filled('filter_cargo')) {
            $query->whereRaw('lower("CARGO") ILIKE ?', ['%'.strtolower($request->input('filter_cargo')).'%']);
        }
        if ($request->filled('filter_ci')) {
            $query->whereRaw('lower("CI") ILIKE ?', ['%'.strtolower($request->input('filter_ci')).'%']);
        }
        if ($request->filled('filter_nombre_alumno')) {
            $query->whereRaw('lower("NOMBRE_ALUMNO") ILIKE ?', ['%'.strtolower($request->input('filter_nombre_alumno')).'%']);
        }
        if ($request->filled('filter_nombre_curso')) {
            $query->whereRaw('lower("NOMBRE_CURSO") ILIKE ?', ['%'.strtolower($request->input('filter_nombre_curso')).'%']);
        }
        if ($request->filled('filter_codigo_curso')) {
            $query->whereRaw('lower("CODIGO_CURSO") ILIKE ?', ['%'.strtolower($request->input('filter_codigo_curso')).'%']);
        }
        if ($request->filled('filter_sigla')) {
            $query->whereRaw('lower("SIGLA") ILIKE ?', ['%'.strtolower($request->input('filter_sigla')).'%']);
        }
        if ($request->filled('filter_fecha')) {
            $query->where('FECHA', 'ilike', '%' . $request->input('filter_fecha') . '%');
        }
        if ($request->filled('filter_fecha_nacimiento')) {
            $query->where('FECHA_NACIMIENTO', 'ilike', '%' . $request->input('filter_fecha_nacimiento') . '%');
        }
        if ($request->filled('filter_celular')) {
            $query->whereRaw('lower("CELULAR") ILIKE ?', ['%'.strtolower($request->input('filter_celular')).'%']);
        }
        if ($request->filled('filter_regional')) {
            $query->whereRaw('lower("REGIONAL") ILIKE ?', ['%'.strtolower($request->input('filter_regional')).'%']);
        }

        // Ordenamiento
        $orderColumnIndex = $request->input('order.0.column', 7);
        $orderDir = $request->input('order.0.dir', 'desc');
        $columns = ['AREA_ORGANIZACIONAL','CARGO','CI','NOMBRE_ALUMNO','NOMBRE_CURSO','CODIGO_CURSO','SIGLA','FECHA','FECHA_NACIMIENTO','CELULAR','REGIONAL'];
        $orderColumn = $columns[$orderColumnIndex] ?? 'FECHA';
        $query->orderBy($orderColumn, $orderDir);

        $total = $query->count();
        $data = $query->skip($start)->take($length)->get();

        return ['total' => $total, 'data' => $data];
    });

    return response()->json([
        'draw' => intval($request->input('draw')),
        'recordsTotal' => $result['total'],
        'recordsFiltered' => $result['total'],
        'data' => $result['data']
    ]);
}

public function exportExcel(Request $request)
{
    $columns = [
        0 => 'CI',
        1 => 'NOMBRE_ALUMNO',
        2 => 'NOMBRE_CURSO',
        3 => 'CODIGO_CURSO',
        4 => 'SIGLA',
        5 => 'FECHA',
        6 => 'FECHA_NACIMIENTO',
        7 => 'CELULAR',
        8 => 'REGIONAL'
    ];

    $query = AlumnosCurso::query();

    if ($request->input('export_type') === 'filtered') {
        if ($request->filled('filter_ci')) {
            $query->where('CI', 'ilike', '%' . $request->input('filter_ci') . '%');
        }
        if ($request->filled('filter_nombre_alumno')) {
            $query->where('NOMBRE_ALUMNO', 'ilike', '%' . $request->input('filter_nombre_alumno') . '%');
        }
        if ($request->filled('filter_nombre_curso')) {
            $query->where('NOMBRE_CURSO', 'ilike', '%' . $request->input('filter_nombre_curso') . '%');
        }
        if ($request->filled('filter_codigo_curso')) {
            $query->where('CODIGO_CURSO', 'ilike', '%' . $request->input('filter_codigo_curso') . '%');
        }
        if ($request->filled('filter_sigla')) {
            $query->where('SIGLA', 'ilike', '%' . $request->input('filter_sigla') . '%');
        }
        if ($request->filled('filter_fecha')) {
            $query->where('FECHA', 'ilike', '%' . $request->input('filter_fecha') . '%');
        }
        if ($request->filled('filter_fecha_nacimiento')) {
            $query->where('FECHA_NACIMIENTO', 'ilike', '%' . $request->input('filter_fecha_nacimiento') . '%');
        }
        if ($request->filled('filter_celular')) {
            $query->where('CELULAR', 'ilike', '%' . $request->input('filter_celular') . '%');
        }
        if ($request->filled('filter_regional')) {
            $query->where('REGIONAL', 'ilike', '%' . $request->input('filter_regional') . '%');
        }

        $orderColumnIndex = $request->input('order_column', 5);
        $orderDir = $request->input('order_dir', 'desc');
        $orderColumn = $columns[$orderColumnIndex] ?? 'FECHA';
        $query->orderBy($orderColumn, $orderDir);
    } else {
        $query->orderBy('FECHA', 'desc');
    }

    $data = $query->get();

    $exportData = [];
    $exportData[] = ['CI', 'NOMBRE ALUMNO', 'NOMBRE CURSO', 'CODIGO CURSO', 'SIGLA', 'FECHA', 'FECHA_NACIMIENTO', 'CELULAR', 'REGIONAL'];

    foreach ($data as $row) {
        $exportData[] = [
            $row->CI,
            $row->NOMBRE_ALUMNO,
            $row->NOMBRE_CURSO,
            $row->CODIGO_CURSO,
            $row->SIGLA,
            $row->FECHA,
            $row->FECHA_NACIMIENTO,
            $row->CELULAR,
            $row->REGIONAL
        ];
    }

    $tipo = $request->input('export_type') === 'filtered' ? 'filtrados' : 'completo';
    $filename = 'cursos_' . $tipo . '_' . date('Y-m-d_H-i-s') . '.xlsx';

    return Excel::download(new class($exportData) implements \Maatwebsite\Excel\Concerns\FromArray {
        private $data;
        public function __construct($data) { $this->data = $data; }
        public function array(): array { return $this->data; }
    }, $filename);
}

}