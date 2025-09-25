<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Administrador</title>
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
                        <h4><i class="fas fa-user-edit"></i> Editar Administrador</h4>
                    </div>
                    <div class="card-body">
                        @if ($errors->any())
                            <div class="alert alert-danger">
                                <ul class="mb-0">
                                    @foreach ($errors->all() as $error)
                                        <li>{{ $error }}</li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                        
                        <form method="POST" action="{{ route('admin.update', $admin->CI) }}" id="adminEditForm">
                            @csrf
                            @method('PUT')
                            <div class="mb-3">
                                <label class="form-label">CI</label>
                                <input type="text" value="{{ $admin->CI }}" class="form-control" disabled>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nombre</label>
                                <input type="text" name="NOMBRE" value="{{ old('NOMBRE', $admin->NOMBRE) }}" class="form-control" required>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Nueva Contraseña (opcional)</label>
                                <input type="password" name="CONTRASEÑA" class="form-control">
                                <small class="text-muted">Deja vacío para mantener la contraseña actual</small>
                            </div>
                            <div class="mb-3">
                                <label class="form-label">Rol</label>
                                <select name="ROL" class="form-control" id="rolSelect" required>
                                    <option value="Administrador" {{ old('ROL', $admin->ROL) == 'Administrador' ? 'selected' : '' }}>Administrador</option>
                                    <option value="Supervisor" {{ old('ROL', $admin->ROL) == 'Supervisor' ? 'selected' : '' }}>Supervisor</option>
                                </select>
                            </div>
                            <div class="mb-3" id="regionalDiv" style="display: none;">
                                <label class="form-label">Regional <span class="text-danger">*</span></label>
                                <select name="REGIONAL" class="form-control" id="regionalSelect">
                                    <option value="">Seleccionar Regional</option>
                                    <option value="REGIONAL LA PAZ" {{ old('REGIONAL', $admin->REGIONAL) == 'REGIONAL LA PAZ' ? 'selected' : '' }}>REGIONAL LA PAZ</option>
                                    <option value="REGIONAL SANTA CRUZ" {{ old('REGIONAL', $admin->REGIONAL) == 'REGIONAL SANTA CRUZ' ? 'selected' : '' }}>REGIONAL SANTA CRUZ</option>
                                    <option value="REGIONAL COCHABAMBA" {{ old('REGIONAL', $admin->REGIONAL) == 'REGIONAL COCHABAMBA' ? 'selected' : '' }}>REGIONAL COCHABAMBA</option>
                                    <option value="REGIONAL BENI" {{ old('REGIONAL', $admin->REGIONAL) == 'REGIONAL BENI' ? 'selected' : '' }}>REGIONAL BENI</option>
                                </select>
                                <small class="text-muted">Solo requerido para el rol Supervisor</small>
                            </div>
                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.admins') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Volver
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save"></i> Actualizar
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const rolSelect = document.getElementById('rolSelect');
            const regionalDiv = document.getElementById('regionalDiv');
            const regionalSelect = document.getElementById('regionalSelect');

            function toggleRegional() {
                if (rolSelect.value === 'Supervisor') {
                    regionalDiv.style.display = 'block';
                    regionalSelect.required = true;
                } else {
                    regionalDiv.style.display = 'none';
                    regionalSelect.required = false;
                    regionalSelect.value = '';
                }
            }

            // Ejecutar al cargar la página (para mantener estado actual)
            toggleRegional();

            // Ejecutar cuando cambie el rol
            rolSelect.addEventListener('change', toggleRegional);
        });
    </script>
</body>
</html>