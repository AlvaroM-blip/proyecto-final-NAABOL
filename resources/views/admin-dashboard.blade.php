<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Dashboard Admin - Café</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css" rel="stylesheet">
</head>
<body class="bg-light">
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('admin.dashboard') }}">
    <img src="{{ asset('images/LOGO NAABOL.jpg') }}" alt="Principal" class="rounded-circle me-2" style="width:70px; height:70px; object-fit:cover;">
    <span>Principal</span>
</a>
            <div class="navbar-nav ms-auto">
                <span class="navbar-text me-3">
                    👋 Hola, {{ session('admin_nombre') }}
                </span>
                <a href="{{ route('admin.logout') }}" class="btn btn-outline-light btn-sm">
                    <i class="fas fa-sign-out-alt"></i> Salir
                </a>
            </div>
        </div>
    </nav>

    <div class="container py-4">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show">
                {{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <!-- Estadísticas -->
        <div class="row mb-4">
            <div class="col-md-4">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5><i class="fas fa-user-shield"></i> Administradores</h5>
                        <h2>{{ $totalAdmins ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5><i class="fas fa-users"></i> Alumnos</h5>
                        <h2>{{ $totalAlumnos ?? 0 }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h5><i class="fas fa-book"></i> Cursos</h5>
                        <h2>{{ $totalCursos ?? 0 }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Menú de Gestión -->
        <div class="row">
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-user-shield fa-3x text-primary mb-3"></i>
                        <h5>Administradores</h5>
                        <p class="text-muted">Gestionar usuarios admin</p>
                        <a href="{{ route('admin.admins') }}" class="btn btn-primary">
                            <i class="fas fa-cog"></i> Gestionar
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-users fa-3x text-success mb-3"></i>
                        <h5>Alumnos</h5>
                        <p class="text-muted">Gestionar alumnos</p>
                        <a href="{{ route('admin.alumnos') }}" class="btn btn-success">
                            <i class="fas fa-cog"></i> Gestionar
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-book fa-3x text-warning mb-3"></i>
                        <h5>Cursos</h5>
                        <p class="text-muted">Gestionar cursos</p>
                        <a href="{{ route('admin.cursos') }}" class="btn btn-warning">
                            <i class="fas fa-cog"></i> Gestionar
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>