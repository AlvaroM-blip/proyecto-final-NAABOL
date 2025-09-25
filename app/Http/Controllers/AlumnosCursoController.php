<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\AlumnosCurso;
use Carbon\Carbon;

class AlumnosCursoController extends Controller
{
    public function index(Request $request)
    {
        $query = AlumnosCurso::query();

        if ($request->filled('ci')) {
            $query->where('CI', $request->ci);
        }

        if ($request->filled('nombre')) {
            $query->where('NOMBRE_ALUMNO', 'ILIKE', '%' . $request->nombre . '%');
        }

        $alumnos = $query->orderBy('NOMBRE_ALUMNO')->get();

        return view('alumnocurso', compact('alumnos'));
    }  
}
