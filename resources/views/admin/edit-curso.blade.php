<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Editar Curso</title>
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
        </div>
    </nav>

    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card">
                    <div class="card-header">
                        <h4><i class="fas fa-book-open"></i> Editar Curso</h4>
                        <div class="alert alert-info mt-2 mb-0">
                            <i class="fas fa-info-circle"></i> 
                            <strong>Nota:</strong> Los datos personales (CI, Nombre, Cargo, Área Organizacional, Regional) se actualizarán automáticamente en todos los cursos de esta persona.
                        </div>
                    </div>
                    <div class="card-body">
                        <form method="POST" action="{{ route('admin.cursos.update', $curso->id) }}">
                            @csrf
                            @method('PUT')

                            <!-- DATOS PERSONALES (se actualizarán en todos los cursos de la persona) -->
<div class="card mb-4">
    <div class="card-header bg-primary text-white">
        <h5 class="mb-0"><i class="fas fa-user"></i> Datos Personales</h5>
        <small>Estos datos se actualizarán en todos los cursos de esta persona</small>
    </div>
    <div class="card-body">
        <div class="row">
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label"><strong>CI</strong></label>
                    <input type="text" name="CI" value="{{ $curso->CI }}" class="form-control" readonly>
                    <small class="form-text text-muted">El CI no se puede modificar</small>
                </div>
            </div>

            <div class="col-md-8">
                <div class="mb-3">
                    <label class="form-label"><strong>Nombre Completo</strong></label>
                    <input type="text" name="NOMBRE_ALUMNO" value="{{ $curso->NOMBRE_ALUMNO }}" class="form-control" required>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label"><strong>Fecha de Nacimiento</strong></label>
                    <input type="date" name="FECHA_NACIMIENTO" value="{{ $curso->FECHA_NACIMIENTO }}" class="form-control">
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label"><strong>Celular / Teléfono</strong></label>
                    <input type="text" name="CELULAR" value="{{ $curso->CELULAR }}" class="form-control">
                </div>
            </div>

            <div class="col-md-4">
                <div class="mb-3">
                    <label class="form-label"><strong>Área Organizacional</strong></label>
                    <input type="text" name="AREA_ORGANIZACIONAL" value="{{ $curso->AREA_ORGANIZACIONAL }}" class="form-control">
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label"><strong>Cargo</strong></label>
                    <input type="text" name="CARGO" value="{{ $curso->CARGO }}" class="form-control">
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label"><strong>Regional</strong></label>
                    <select name="REGIONAL" class="form-select" required>
                        <option value="">Seleccione una opción</option>
                        <option value="REGIONAL LA PAZ" {{ $curso->REGIONAL == 'REGIONAL LA PAZ' ? 'selected' : '' }}>REGIONAL LA PAZ</option>
                        <option value="REGIONAL SANTA CRUZ" {{ $curso->REGIONAL == 'REGIONAL SANTA CRUZ' ? 'selected' : '' }}>REGIONAL SANTA CRUZ</option>
                        <option value="REGIONAL COCHABAMBA" {{ $curso->REGIONAL == 'REGIONAL COCHABAMBA' ? 'selected' : '' }}>REGIONAL COCHABAMBA</option>
                        <option value="REGIONAL BENI" {{ $curso->REGIONAL == 'REGIONAL BENI' ? 'selected' : '' }}>REGIONAL BENI</option>
                    </select>
                </div>
            </div>
        </div>
    </div>
</div>


                            <!-- DATOS DEL CURSO (solo se actualizará este registro específico) -->
                            <div class="card mb-4">
                                <div class="card-header bg-success text-white">
                                    <h5 class="mb-0"><i class="fas fa-book"></i> Datos del Curso</h5>
                                    <small>Estos datos solo se actualizarán para este curso específico</small>
                                </div>
                                <div class="card-body">
                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label"><strong>Nombre del Curso</strong></label>
                                                <input type="text" name="NOMBRE_CURSO" value="{{ $curso->NOMBRE_CURSO }}" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label"><strong>Código del Curso</strong></label>
                                                <input type="text" name="CODIGO_CURSO" value="{{ $curso->CODIGO_CURSO }}" class="form-control" required>
                                            </div>
                                        </div>
                                    </div>

                                    <div class="row">
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label"><strong>Sigla</strong></label>
                                                <input type="text" name="SIGLA" value="{{ $curso->SIGLA }}" class="form-control" required>
                                            </div>
                                        </div>
                                        <div class="col-md-6">
                                            <div class="mb-3">
                                                <label class="form-label"><strong>Fecha</strong></label>
                                                <input type="date" name="FECHA" value="{{ $curso->FECHA }}" class="form-control" required>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.cursos') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-left"></i> Volver
                                </a>
                                <button type="submit" class="btn btn-warning">
                                    <i class="fas fa-save"></i> Actualizar Curso
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>