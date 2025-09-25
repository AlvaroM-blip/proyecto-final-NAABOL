<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AlumnosCurso;
use Carbon\Carbon;

class LoginAlumnoController extends Controller
{
    public function login(Request $request)
    {
        // Validar que se haya ingresado CI y que sea numérico
        $request->validate([
            'ci' => 'required|numeric',
        ]);

        $ci = $request->input('ci');

        $existe = AlumnosCurso::where('CI', $ci)->exists();

        if ($existe) {
            return redirect()->route('mis.cursos', ['ci' => $ci]);
        } else {
            return back()->with('error', 'CI no registrado');
        }
    }

    public function verCursos($ci)
    {
        $cursos = AlumnosCurso::where('CI', $ci)
                    ->orderBy('FECHA', 'desc')
                    ->get();

        return view('mis-cursos', compact('ci', 'cursos'));
    }
}
