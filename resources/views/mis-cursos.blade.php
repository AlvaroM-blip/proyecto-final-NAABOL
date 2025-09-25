<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Mis Cursos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        .alert-custom {
            border-left: 4px solid;
            border-radius: 8px;
        }
        .badge-vencido {
            background-color: #dc3545;
            animation: parpadeo 1s infinite;
        }
        .badge-urgente {
            background-color: #dc3545;
            animation: parpadeo 1.5s infinite;
        }
        .badge-advertencia {
            background-color: #ffc107;
            animation: parpadeo 2s infinite;
        }
        @keyframes parpadeo {
            0%, 50% { opacity: 1; }
            51%, 100% { opacity: 0.3; }
        }
    </style>
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">📚 Cursos de CI: {{ $ci }}</h2>

    @php
        use Carbon\Carbon;
        $now = Carbon::now();

        // Arrays resultantes sin duplicados
        $vencidos_list = [];
        $urgentes_list = [];
        $advertencia_list = [];

        // Helpers para crear clave única
        $makeKey = function($curso, $fechaRenovacion) {
            $ci = isset($curso->CI) ? $curso->CI : 'no-ci';
            $codigo = isset($curso->CODIGO_CURSO) ? $curso->CODIGO_CURSO : 'no-codigo';
            return $ci . '|' . $codigo . '|' . $fechaRenovacion->format('Y-m-d');
        };

        // Procesar vencidos (evita duplicados)
        if(isset($cursosVencidos) && is_iterable($cursosVencidos)) {
            $seen = [];
            foreach($cursosVencidos as $curso) {
                // asegurar que FECHA parseable
                try {
                    $fechaRenovacion = Carbon::parse($curso->FECHA)->addYears(2);
                } catch (\Exception $e) {
                    continue;
                }
                $key = $makeKey($curso, $fechaRenovacion);
                if(!in_array($key, $seen) && $fechaRenovacion->lte($now)) {
                    $seen[] = $key;
                    $vencidos_list[] = [
                        'curso' => $curso,
                        'fechaRenovacion' => $fechaRenovacion,
                    ];
                }
            }
        }

        // Procesar urgentes (< 3 meses) — solo si la renovación está en el futuro
        if(isset($cursosAlerta3Meses) && is_iterable($cursosAlerta3Meses)) {
            $seen = [];
            foreach($cursosAlerta3Meses as $curso) {
                try {
                    $fechaRenovacion = Carbon::parse($curso->FECHA)->addYears(2);
                } catch (\Exception $e) {
                    continue;
                }
                $key = $makeKey($curso, $fechaRenovacion);
                // incluir solo si está en el futuro (no mostrar vencidos aquí) y no repetido
                if($fechaRenovacion->gt($now) && !in_array($key, $seen)) {
                    $seen[] = $key;
                    $urgentes_list[] = [
                        'curso' => $curso,
                        'fechaRenovacion' => $fechaRenovacion,
                    ];
                }
            }
        }

        // Procesar advertencia (6 meses) — similar a urgentes pero para 6 meses
        if(isset($cursosAlerta6Meses) && is_iterable($cursosAlerta6Meses)) {
            $seen = [];
            foreach($cursosAlerta6Meses as $curso) {
                try {
                    $fechaRenovacion = Carbon::parse($curso->FECHA)->addYears(2);
                } catch (\Exception $e) {
                    continue;
                }
                $key = $makeKey($curso, $fechaRenovacion);
                if($fechaRenovacion->gt($now) && !in_array($key, $seen)) {
                    $seen[] = $key;
                    $advertencia_list[] = [
                        'curso' => $curso,
                        'fechaRenovacion' => $fechaRenovacion,
                    ];
                }
            }
        }
    @endphp

    {{-- BLOQUE: CURSOS VENCIDOS --}}
    @if(count($vencidos_list) > 0)
        <div class="alert alert-danger alert-custom mb-4">
            <h5 class="alert-heading">🚨 CURSOS VENCIDOS</h5>
            <p class="mb-2"><strong>¡ATENCIÓN!</strong> Los siguientes cursos ya han vencido:</p>
            <ul class="mb-0">
                @foreach($vencidos_list as $item)
                    @php
                        $curso = $item['curso'];
                        $fechaRenovacion = $item['fechaRenovacion'];
                    @endphp
                    <li>
                        <strong>{{ $curso->NOMBRE_CURSO }}</strong> -
                        Venció el {{ $fechaRenovacion->format('d/m/Y') }}
                        <span class="badge badge-vencido text-white ms-2">VENCIDO</span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- BLOQUE: RECURRENCIA URGENTE (menos de 3 meses) --}}
    @if(count($urgentes_list) > 0)
        <div class="alert alert-danger alert-custom mb-4">
            <h5 class="alert-heading">⚠️ RECURRENCIA URGENTE</h5>
            <p class="mb-2"><strong>¡URGENTE!</strong> Los siguientes cursos vencerán en menos de 3 meses:</p>
            <ul class="mb-0">
                @foreach($urgentes_list as $item)
                    @php
                        $curso = $item['curso'];
                        $fechaRenovacion = $item['fechaRenovacion'];
                        $diasRestantes = $now->diffInDays($fechaRenovacion); // entero >= 0
                        $semanas = intdiv($diasRestantes, 7);
                        $diasSobrantes = $diasRestantes % 7;
                        $textoSemanas = $semanas === 1 ? '1 semana' : $semanas . ' semanas';
                        $textoDias = $diasSobrantes === 1 ? '1 día' : $diasSobrantes . ' días';
                    @endphp
                    <li>
                        <strong>{{ $curso->NOMBRE_CURSO }}</strong> -
                        Vence el {{ $fechaRenovacion->format('d/m/Y') }}
                        @if($diasRestantes < 7)
                            <span class="badge badge-urgente text-white ms-2">Menos de una semana</span>
                        @elseif($semanas > 0 && $diasSobrantes > 0)
                            <span class="badge badge-urgente text-white ms-2">{{ $textoSemanas }} y {{ $textoDias }}</span>
                        @else
                            <span class="badge badge-urgente text-white ms-2">{{ $textoSemanas }}</span>
                        @endif
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- BLOQUE: ADVERTENCIA (menos de 6 meses) --}}
    @if(count($advertencia_list) > 0)
        <div class="alert alert-warning alert-custom mb-4">
            <h5 class="alert-heading">🔔 ADVERTENCIA - RECURRENCIA PRÓXIMA</h5>
            <p class="mb-2">Los siguientes cursos vencerán en menos de 6 meses:</p>
            <ul class="mb-0">
                @foreach($advertencia_list as $item)
                    @php
                        $curso = $item['curso'];
                        $fechaRenovacion = $item['fechaRenovacion'];
                        $diasRestantes = $now->diffInDays($fechaRenovacion); // entero
                        $mesesCompletos = intdiv($diasRestantes, 30);
                        $diasParaSemanas = $diasRestantes % 30;
                        $semanasRestantes = intdiv($diasParaSemanas, 7);
                        $textoMeses = $mesesCompletos === 1 ? '1 mes' : $mesesCompletos . ' meses';
                        $textoSemanas = $semanasRestantes === 1 ? '1 semana' : $semanasRestantes . ' semanas';
                    @endphp
                    <li>
                        <strong>{{ $curso->NOMBRE_CURSO }}</strong> -
                        Vence el {{ $fechaRenovacion->format('d/m/Y') }}
                        <span class="badge badge-advertencia text-dark ms-2">
                            @if($mesesCompletos > 0 && $semanasRestantes > 0)
                                {{ $textoMeses }} y {{ $textoSemanas }}
                            @elseif($mesesCompletos > 0)
                                {{ $textoMeses }}
                            @else
                                {{ $textoSemanas }}
                            @endif
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- TABLA DE CURSOS --}}
    @if(isset($cursos) && count($cursos) > 0)
        <table class="table table-striped table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Nombre del Alumno</th>
                    <th>Curso</th>
                    <th>Código</th>
                    <th>Sigla</th>
                    <th>Fecha</th>
                    <th>Renovación</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($cursos as $curso)
                    @php
                    
                        try {
                            $fechaCurso = Carbon::parse($curso->FECHA);
                            $fechaRenovacion = $fechaCurso->copy()->addYears(2);
                        } catch (\Exception $e) {
                            $fechaCurso = null;
                            $fechaRenovacion = null;
                        }
                    @endphp
                    <tr>
                        <td>{{ $curso->NOMBRE_ALUMNO }}</td>
                        <td>{{ $curso->NOMBRE_CURSO }}</td>
                        <td>{{ $curso->CODIGO_CURSO }}</td>
                        <td>{{ $curso->SIGLA }}</td>
                        <td>{{ $fechaCurso ? $fechaCurso->format('d/m/Y') : '—' }}</td>
                        <td>{{ $fechaRenovacion ? $fechaRenovacion->format('d/m/Y') : '—' }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
    @else
        <div class="alert alert-info">No tienes cursos registrados.</div>
    @endif

    <a href="{{ url('/') }}" class="btn btn-secondary mt-3">Volver al Login</a>
</div>
</body>
</html>
