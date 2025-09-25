<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UsuariosAlumno;
use App\Models\AlumnosCurso;

class RegistroAlumnoController extends Controller
{
    public function showRegistroForm()
    {
        return view('registro-alumno');
    }

    public function registrar(Request $request)
    {
        $request->validate([
            'ci' => 'required|numeric',
            'email' => 'required|email',
            'regional' => 'required|string',
        ]);

        $ci = $request->input('ci');
        $email = $request->input('email');

        // Verificar si el CI existe en AlumnosCurso
        $alumno = AlumnosCurso::where('CI', $ci)->first();

        if (!$alumno) {
            return back()->with('error', 'CI no encontrado en el sistema');
        }

        // Verificar si ya está registrado
        $existeUsuario = UsuariosAlumno::where('CI', $ci)->exists();
        if ($existeUsuario) {
            return back()->with('error', 'Este CI ya está registrado');
        }

        // Crear el usuario alumno
        UsuariosAlumno::create([
            'CI' => $ci,
            'NOMBRE' => $alumno->NOMBRE_ALUMNO,
            'EMAIL' => $email,
            'REGIONAL' => $request->input('regional'),
        ]);

        // Redirigir a sus cursos
        return redirect()->route('mis.cursos', ['ci' => $ci])
               ->with('success', '¡Registro exitoso! Bienvenido ' . $alumno->NOMBRE_ALUMNO);
    }
}