<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AlumnosCurso;
use Carbon\Carbon;
use App\Models\UsuariosAlumno;

class LoginAlumnoController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'ci' => 'required|numeric',
        ]);

        $ci = $request->input('ci');

        $existeEnAlumnosCurso = AlumnosCurso::where('CI', $ci)->exists();
        $existeEnUsuariosAlumno = \App\Models\UsuariosAlumno::where('CI', $ci)->exists();

        if ($existeEnAlumnosCurso && $existeEnUsuariosAlumno) {
        return redirect()->route('mis.cursos', ['ci' => $ci]);
        } else {
        return back()->with('error', 'CI no registrado o no completó el registro');
        }
    }

    public function verCursos($ci)
{
    $cursos = AlumnosCurso::where('CI', $ci)
                ->orderBy('FECHA', 'desc')
                ->get();

    // Calcular cursos por vencer
    $hoy = Carbon::today();
    $cursosProximosVencer = [];

    // Calcular cursos por vencer con períodos específicos
$hoy = Carbon::today();
$cursosAlerta6Meses = [];      // 6 meses antes - AMARILLO
$cursosAlerta3Meses = [];      // 3 meses antes - URGENTE
$cursosVencidos = [];          // Hasta 1 mes después de vencido - ROJO
$cursosProximosVencer = [];    // Mantener para compatibilidad

foreach ($cursos as $curso) {
    $renovacion = Carbon::parse($curso->FECHA)->addYears(2);
    $diasParaVencer = $hoy->diffInDays($renovacion, false);

    // Mantener lógica original
    if ($diasParaVencer >= 0 && $diasParaVencer <= 180) {
        $cursosProximosVencer[] = [
            'curso' => $curso,
            'diasParaVencer' => $diasParaVencer,
            'fechaVencimiento' => $renovacion->format('d/m/Y')
        ];
    }

    // Nuevas categorías específicas
    if ($diasParaVencer < 0 && $diasParaVencer >= -30) {
        // Vencido pero dentro del mes posterior
        $cursosVencidos[] = $curso;
    } elseif ($diasParaVencer >= 0 && $diasParaVencer <= 90) {
        // Próximo a vencer en 3 meses (90 días) - URGENTE
        $cursosAlerta3Meses[] = $curso;
    } elseif ($diasParaVencer > 90 && $diasParaVencer <= 180) {
        // Próximo a vencer en 6 meses (180 días) - ADVERTENCIA
        $cursosAlerta6Meses[] = $curso;
    }
}

    return view('mis-cursos', compact('ci', 'cursos', 'cursosProximosVencer', 'cursosAlerta6Meses', 'cursosAlerta3Meses', 'cursosVencidos'));
}
}

