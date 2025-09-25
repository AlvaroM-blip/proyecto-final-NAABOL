<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Ingreso por CI</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">🎓 Ingreso de Alumno</h2>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="POST" action="{{ route('login.ci') }}" class="row g-3">
        @csrf
        <div class="col-md-6">
            <input type="text" name="ci" class="form-control" placeholder="Ingrese su CI" required>
        </div>
        <div class="col-md-2">
            <button type="submit" class="btn btn-primary">Ingresar</button>
        </div>
        <div class="col-md-4">
            <p class="mb-0">¿No tienes cuenta? <a href="{{ route('registro.alumno') }}" class="btn btn-outline-success btn-sm">Regístrate aquí</a></p>
        </div>
    </form>
</div>
</body>
</html>