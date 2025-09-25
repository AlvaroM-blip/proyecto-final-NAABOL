<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Registro de Alumno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body class="bg-light">
<div class="container py-5">
    <h2 class="mb-4">📝 Registro de Alumno</h2>

    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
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

    <form method="POST" action="{{ route('registro.alumno.post') }}" class="row g-3">
        @csrf
        <div class="col-md-6">
            <label for="ci" class="form-label">CI</label>
            <input type="text" name="ci" id="ci" class="form-control" placeholder="Ingrese su CI" required>
        </div>
        <div class="col-md-6">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" class="form-control" placeholder="Ingrese su email" required>
        </div>
        <div class="col-md-6">
            <label for="regional" class="form-label">Regional</label>
            <select name="regional" id="regional" class="form-control" required>
                <option value="">Seleccione una regional</option>
                <option value="REGIONAL LA PAZ">REGIONAL LA PAZ</option>
                <option value="REGIONAL COCHABAMBA">REGIONAL COCHABAMBA</option>
                <option value="REGIONAL SANTA CRUZ">REGIONAL SANTA CRUZ</option>
                <option value="REGIONAL BENI">REGIONAL BENI</option>
                <option value="OFICINA CENTRAL">OFICINA CENTRAL</option>
            </select>
        </div>
        <div class="col-12">
            <button type="submit" class="btn btn-success">Registrarse</button>
            <a href="{{ url('/') }}" class="btn btn-secondary">Ya tengo cuenta</a>
        </div>
    </form>
</div>
</body>
</html>