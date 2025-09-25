?>
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Crear Alumno</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="{{ route('admin.dashboard') }}">
                <i class="fas fa-coffee"></i> Admin Café
            </a>
        </div>
    </nav>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-user-plus"></i> Crear Alumno</h4>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.alumnos.store') }}">
                            @csrf
                            <div class="mb-3">
                                <label class="form-label">CI</label>
                                <input type="text" name="CI" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" name="NOMBRE" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Email</label>
                                <input type="email" name="EMAIL" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Regional</label>
                                <select name="REGIONAL" class="form-control" required>
                                    <option value="">Seleccione una regional</option>
                                    <option value="REGIONAL LA PAZ">REGIONAL LA PAZ</option>
                                    <option value="REGIONAL COCHABAMBA">REGIONAL COCHABAMBA</option>
                                    <option value="REGIONAL SANTA CRUZ">REGIONAL SANTA CRUZ</option>
                                    <option value="REGIONAL BENI">REGIONAL BENI</option>
                                    <option value="OFICINA CENTRAL">OFICINA CENTRAL</option>
                                </select>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.alumnos') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Volver
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-save"></i> Guardar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>