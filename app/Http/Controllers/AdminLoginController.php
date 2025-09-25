<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\UsuariosAdmin;
use Illuminate\Support\Facades\Session;

class AdminLoginController extends Controller
{
    public function login(Request $request)
    {
        $request->validate([
            'ci' => 'required',
            'password' => 'required'
        ]);

        // Buscar admin por CI
        $admin = UsuariosAdmin::where('CI', $request->ci)->first();

        // Verificar credenciales (en producción usar Hash::check)
        if ($admin && $admin->CONTRASEÑA === $request->password) {
            
            // Guardar datos completos en sesión
            Session::put('admin_ci', $admin->CI);
            Session::put('admin_nombre', $admin->NOMBRE);
            Session::put('admin_role', $admin->ROL);
            Session::put('admin_regional', $admin->REGIONAL);
            
            // Redirigir según el rol
            if ($admin->ROL === 'Administrador') {
                return redirect()->route('admin.cursos');
            } else {
                // Supervisor: redirigir directo a su regional
                switch ($admin->REGIONAL) {
                    case 'REGIONAL LA PAZ':
                        return redirect()->route('admin.regional.lapaz');
                    case 'REGIONAL SANTA CRUZ':
                        return redirect()->route('admin.regional.santacruz');
                    case 'REGIONAL COCHABAMBA':
                        return redirect()->route('admin.regional.cochabamba');
                    case 'REGIONAL BENI':
                        return redirect()->route('admin.regional.beni');
                    default:
                        return redirect()->route('admin.dashboard');
                }
            }
        }

        return back()->with('error', 'Credenciales incorrectas');
    }

    public function logout()
    {
        Session::flush();
        return redirect()->route('admin.login')->with('success', 'Sesión cerrada correctamente');
    }
}