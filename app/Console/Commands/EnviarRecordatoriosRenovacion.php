<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use App\Models\AlumnosCurso;
use App\Models\UsuariosAlumno;
use Illuminate\Support\Facades\Mail;
use Carbon\Carbon;

class EnviarRecordatoriosRenovacion extends Command
{
    protected $signature = 'notificar:renovaciones';
    protected $description = 'Notificar alumnos sobre renovaciones';

    public function handle()
    {
        $hoy = Carbon::today();
        $enviados = 0;

        // Obtener todos los cursos
        $cursos = AlumnosCurso::all();

        foreach ($cursos as $curso) {
            $renovacion = Carbon::parse($curso->FECHA)->addYears(2);
            $diasParaVencer = $hoy->diffInDays($renovacion, false);

            // Buscar el email del alumno
            $alumno = UsuariosAlumno::where('CI', $curso->CI)->first();
            
            if (!$alumno) {
                continue; // Si no tiene email registrado, saltar
            }

            $email = $alumno->EMAIL;

            // 6 meses antes (aproximadamente 180 días) - una vez por semana
            if ($diasParaVencer >= 150 && $diasParaVencer <= 180) {
                $this->enviarEmail($email, $curso, $renovacion, '6 meses');
                $enviados++;
            }

            // 3 meses antes (aproximadamente 90 días) - dos veces por semana
            if ($diasParaVencer >= 60 && $diasParaVencer <= 90) {
                $this->enviarEmail($email, $curso, $renovacion, '3 meses');
                $enviados++;
            }
        }

        $this->info("Notificaciones enviadas: {$enviados}");
    }

    private function enviarEmail($email, $curso, $renovacion, $periodo)
    {
        $asunto = "⚠️ Renovación de Curso - Faltan {$periodo}";
        
        $mensaje = "
        Hola {$curso->NOMBRE_ALUMNO},
        
        Te recordamos que tu curso está próximo a vencer:
        
        📚 Curso: {$curso->NOMBRE_CURSO}
        📅 Fecha de vencimiento: {$renovacion->format('d/m/Y')}
        ⏰ Tiempo restante: {$periodo}
        
        Por favor, gestiona tu renovación a tiempo.
        
        Saludos,
        Sistema de Cursos
        ";

        try {
            Mail::raw($mensaje, function ($message) use ($email, $asunto) {
                $message->to($email)->subject($asunto);
            });
            
            \Log::info("Email enviado a: {$email}");
        } catch (\Exception $e) {
            \Log::error("Error enviando email a {$email}: " . $e->getMessage());
        }
    }
}