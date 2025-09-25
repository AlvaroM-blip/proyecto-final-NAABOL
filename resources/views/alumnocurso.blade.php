<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Alumnos y Cursos</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">

    <h2 class="mb-4 text-primary">📋 Lista de Alumnos y Cursos</h2>

    <form method="GET" action="{{ url('/alumnocurso') }}" class="row g-3 mb-4">
        <div class="col-md-4">
            <input type="text" name="ci" class="form-control" placeholder="Buscar por CI" value="{{ request('ci') }}">
        </div>
        <div class="col-md-4">
            <input type="text" name="nombre" class="form-control" placeholder="Buscar por Nombre" value="{{ request('nombre') }}">
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-success w-100">Buscar</button>
        </div>
    </form>

    @if(count($alumnos) > 0)
    <table class="table table-bordered table-striped table-hover">
        <thead class="table-dark">
            <tr>
                <th>CI</th>
                <th>Nombre del Alumno</th>
                <th>Nombre del Curso</th>
                <th>Código del Curso</th>
                <th>Sigla</th>
                <th>Fecha</th>
                <th>Renovación</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($alumnos as $a)
                <tr>
                    <td>{{ $a->CI }}</td>
                    <td>{{ $a->NOMBRE_ALUMNO }}</td>
                    <td>{{ $a->NOMBRE_CURSO }}</td>
                    <td>{{ $a->CODIGO_CURSO }}</td>
                    <td>{{ $a->SIGLA }}</td>
                    <td>{{ \Carbon\Carbon::parse($a->FECHA)->format('d/m/Y') }}</td>
                    <td>{{ \Carbon\Carbon::parse($a->FECHA)->addYears(2)->format('d/m/Y') }}</td>
                </tr>
            @endforeach
        </tbody>
    </table>
    @else
        <div class="alert alert-info">🔍 No se encontraron registros.</div>
    @endif

</div>
</body>
</html>
