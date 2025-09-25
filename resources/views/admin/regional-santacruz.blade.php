@extends('admin.layout')

@section('title', 'Regional Santa Cruz - Admin Café')

@section('content')
<div class="container-fluid py-4">
    <!-- Header con gradiente -->
    <div class="header-section mb-4">
        <div class="d-flex align-items-center">
            <div class="icon-wrapper me-3">
                <i class="fas fa-map-marker-alt"></i>
            </div>
            <div>
                <h2 class="page-title mb-1">Regional {{ $regional ?? 'Santa Cruz' }}</h2>
                <p class="page-subtitle mb-0">Gestión de áreas y certificaciones</p>
            </div>
        </div>
    </div>

    {{-- Mensajes de estado --}}
    @foreach(['success' => 'alert-success', 'error' => 'alert-danger'] as $type => $class)
        @if(session($type))
            <div class="alert {{ $class }} alert-dismissible fade show modern-alert" role="alert">
                <i class="fas fa-{{ $type === 'success' ? 'check-circle' : 'exclamation-triangle' }} me-2"></i>
                {{ session($type) }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif
    @endforeach

    {{-- Tabs de áreas --}}
    <div class="tabs-container">
        <ul class="nav nav-tabs modern-tabs" id="areaTabs" role="tablist">
            @foreach($areas as $index => $area)
                <li class="nav-item" role="presentation">
                    <button class="nav-link {{ $index === 0 ? 'active' : '' }}" 
                            id="tab-{{ $area }}" 
                            data-bs-toggle="tab" 
                            data-bs-target="#area-{{ $area }}" 
                            type="button" 
                            role="tab">
                        <span class="tab-icon">📋</span>
                        {{ $area }}
                    </button>
                </li>
            @endforeach

            <!-- botón para agregar área -->
            <li class="nav-item" role="presentation">
                <button class="nav-link btn-add-area" type="button" id="tab-add-area" title="Agregar área">
                    <span class="tab-icon">➕</span>
                    Añadir
                </button>
            </li>
        </ul>

        {{-- Contenido de pestañas --}}
        <div class="tab-content mt-0" id="tabContent">
            @foreach($areas as $index => $area)
                <div class="tab-pane fade {{ $index === 0 ? 'show active' : '' }}" 
                     id="area-{{ $area }}" 
                     role="tabpanel">
                    <div class="card modern-card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <div class="area-badge">{{ $area }}</div>
                            <div class="d-flex gap-2">
                                <button type="button" class="btn btn-primary btn-sm" onclick="showConfigModal('{{ $area }}')">
                                    <i class="fas fa-cog me-2"></i>Configurar Códigos
                                </button>

                                <button type="button" class="btn btn-outline-secondary btn-sm" onclick="showCargoConfigModal('{{ $area }}')">
                                    <i class="fas fa-user-cog me-2"></i>Configurar Cargos
                                </button>

                                <button type="button" class="btn btn-success btn-sm" onclick="showExportModal('{{ $area }}')">
                                    <i class="fas fa-download me-2"></i>Exportar Excel
                                </button>
                            </div>
                        </div>

                        <div class="card-body">
                            <div class="table-responsive">
                                <table class="table table-modern tabla-area" 
                                       id="tabla-{{ $area }}" 
                                       style="width: 100%;">
                                    <thead id="thead-{{ $area }}">
                                        <!-- encabezados se generan dinámicamente -->
                                    </thead>
                                    <tbody>
                                        <!-- DataTables llenará -->
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>
</div>

{{-- MODAL: Crear / Editar área + Gestionar pestañas (integrado) --}}
<div class="modal fade" id="addAreaModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content modern-card">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-plus-circle me-2 text-success"></i>
                    <span id="addAreaModalTitle">Crear / Editar área</span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>

            <!-- NAV TABS dentro del modal -->
            <div class="modal-body">
                <ul class="nav nav-tabs mb-3" id="addAreaInnerTabs" role="tablist">
                    <li class="nav-item" role="presentation">
                        <button class="nav-link active" id="tab-create-area" data-bs-toggle="tab" data-bs-target="#pane-create-area" type="button" role="tab" aria-controls="pane-create-area" aria-selected="true">
                            <i class="fas fa-plus me-1"></i> Crear área
                        </button>
                    </li>
                    <li class="nav-item" role="presentation">
                        <button class="nav-link" id="tab-manage-areas" data-bs-toggle="tab" data-bs-target="#pane-manage-areas" type="button" role="tab" aria-controls="pane-manage-areas" aria-selected="false">
                            <i class="fas fa-list me-1"></i> Gestionar pestañas
                        </button>
                    </li>
                </ul>

                <div class="tab-content">
                    <!-- PESTAÑA 1: CREAR ÁREA (tu formulario original, SIN CAMBIOS en IDs) -->
                    <div class="tab-pane fade show active" id="pane-create-area" role="tabpanel" aria-labelledby="tab-create-area">
                        <form id="formAddArea">
                            <input type="hidden" id="editingArea" value="">
                            <div class="mb-3">
                                <label class="form-label">Nombre del área (código breve)</label>
                                <input type="text" class="form-control" id="newAreaName" placeholder="Ej: AVSEC" required maxlength="50">
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Cargos (uno por línea)</label>
                                <textarea class="form-control" id="newAreaCargos" rows="4" placeholder="ENCARGADO SMS"></textarea>
                                <div class="form-text">Cada línea = un cargo que definirá qué alumnos aparecen.</div>
                            </div>

                            <div class="mb-3">
                                <label class="form-label">Códigos prioritarios (uno por línea)</label>
                                <textarea class="form-control" id="newAreaCodes" rows="6" placeholder="NAABOL.SSEI.A3.BA"></textarea>
                                <div class="form-text">Opcional: puedes añadirlos ahora o editarlos luego desde la pestaña.</div>
                            </div>

                            <div class="form-check mb-3">
                                <input class="form-check-input" type="checkbox" id="newAreaShowSms">
                                <label class="form-check-label" for="newAreaShowSms">Activar SMS para esta área</label>
                            </div>

                            <div id="addAreaAlert" style="display:none;" class="alert alert-danger mt-2"></div>
                        </form>
                    </div>

                    <!-- PESTAÑA 2: GESTIONAR PESTAÑAS (editor: renombrar/eliminar/reordenar) -->
                    <div class="tab-pane fade" id="pane-manage-areas" role="tabpanel" aria-labelledby="tab-manage-areas">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle me-2"></i>
                            Reordena arrastrando, renombra en los campos, o elimina una pestaña (se pedirá confirmación).
                        </div>

                        <div id="manageTabsContainer" class="mb-3">
                            <!-- filas generadas dinámicamente por JS -->
                        </div>

                        <div class="small text-muted">Consejo: después de guardar, la página se recargará para reflejar los cambios.</div>
                    </div>
                </div>
            </div>

            <!-- FOOTER: mostramos/ocultamos botones según pestaña activa -->
            <div class="modal-footer d-flex justify-content-between align-items-center">
                <div class="small text-muted">Recurrencia solo en años. SMS es una propiedad por código.</div>
                <div>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>

                    <!-- Botón ORIGINAL que crea la área (mantener exactamente) -->
                    <button type="button" class="btn btn-success" id="btnCreateArea">
                        <i class="fas fa-save me-2"></i>Guardar
                    </button>

                    <!-- Botón de guardar cambios del editor (solo visible en pestaña Gestión) -->
                    <button type="button" class="btn btn-primary" id="btnSaveTabsChanges" style="display:none;">
                        <i class="fas fa-save me-2"></i>Guardar cambios y recargar
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Configurar Códigos (por área) --}}
<div class="modal fade" id="configModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content modern-card">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-cogs me-2 text-primary"></i>
                    Configurar Códigos Prioritarios - <span id="configAreaTitle" class="text-primary"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Instrucciones:</strong> Agrega, edita o reordena los códigos prioritarios. Recurrencia por defecto: 2 años (solo años). <strong>¡ADVERTENCIA!</strong> si no te deja guardar cambios es porque hay codigo duplicado
                </div>

                <div class="mb-2">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" id="showSmsSwitchModal">
                        <label class="form-check-label small ms-2" for="showSmsSwitchModal">Mostrar cursos SMS</label>
                    </div>
                    <div class="small text-muted">Activa/desactiva columnas SMS para esta área</div>
                </div>

                <div id="codesContainer">
                    <!-- Se generará dinámicamente -->
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <button type="button" class="btn btn-outline-primary" onclick="addNewCodeRow()">
                        <i class="fas fa-plus me-2"></i>Agregar Código
                    </button>
                    <div class="text-muted small">
                        Arrastra las filas para reordenar
                    </div>
                </div>
            </div>
            <div class="modal-footer d-flex justify-content-between align-items-center">
                <div class="small text-muted">Recurrencia solo en años. SMS es una propiedad por código.</div>
                <div>
                    <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                    <button type="button" class="btn btn-primary" id="btnSaveCodes">
                        <i class="fas fa-save me-2"></i>Guardar Cambios
                    </button>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Configurar Cargos --}}
<div class="modal fade" id="cargosModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg">
        <div class="modal-content modern-card">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-user-cog me-2 text-primary"></i>
                    Configurar Cargos - <span id="configCargoAreaTitle" class="text-primary"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <div class="alert alert-info">
                    <i class="fas fa-info-circle me-2"></i>
                    <strong>Instrucciones:</strong> Agrega, edita o reordena los cargos que pertenecen a esta área.
                </div>

                <div id="cargosContainer">
                    <!-- filas de cargos generadas por JS -->
                </div>

                <div class="d-flex justify-content-between mt-3">
                    <button type="button" class="btn btn-outline-primary" onclick="addNewCargoRow()">
                        <i class="fas fa-plus me-2"></i>Agregar Cargo
                    </button>
                    <div class="text-muted small">
                        Arrastra las filas para reordenar
                    </div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-primary" id="btnSaveCargos">
                    <i class="fas fa-save me-2"></i>Guardar Cambios
                </button>
            </div>
        </div>
    </div>
</div>

{{-- MODAL: Exportar --}}
<div class="modal fade" id="exportModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content modern-card">
            <div class="modal-header">
                <h5 class="modal-title">
                    <i class="fas fa-download me-2 text-success"></i>
                    Exportar Excel - <span id="exportAreaTitle"></span>
                </h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body">
                <p class="fw-bold">¿Qué datos desea exportar?</p>
                <div class="form-check mb-3">
                    <input class="form-check-input" type="radio" name="exportType" id="exportFiltered" value="filtered" checked>
                    <label class="form-check-label fw-bold" for="exportFiltered">
                        <i class="fas fa-filter me-2"></i>Solo datos filtrados actuales
                    </label>
                    <div class="form-text">Exportará únicamente los registros que se muestran con los filtros aplicados</div>
                </div>
                <div class="form-check">
                    <input class="form-check-input" type="radio" name="exportType" id="exportAll" value="all">
                    <label class="form-check-label fw-bold" for="exportAll">
                        <i class="fas fa-database me-2"></i>Todos los datos del área
                    </label>
                    <div class="form-text">Exportará todos los registros sin aplicar filtros</div>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-light" data-bs-dismiss="modal">Cancelar</button>
                <button type="button" class="btn btn-success" id="btnDoExport">
                    <i class="fas fa-download me-2"></i>Exportar
                </button>
            </div>
        </div>
    </div>
</div>

{{-- Estilos (mantengo tus clases modernas) --}}
<style>
/* Header moderno */
.header-section {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
    border-radius: 12px;
    padding: 2rem;
    color: white;
    position: relative;
    overflow: hidden;
}
.header-section::before { content: ''; position: absolute; top: 0; left: 0; right: 0; bottom: 0; background: rgba(255,255,255,0.1); backdrop-filter: blur(10px); }
.icon-wrapper { background: rgba(255,255,255,0.2); width: 60px; height: 60px; border-radius: 12px; display:flex; align-items:center; justify-content:center; font-size:1.5rem; position:relative; z-index:1; }
.page-title { font-weight:600; margin:0; position:relative; z-index:1; }
.page-subtitle { opacity:0.9; font-size:0.95rem; position:relative; z-index:1; }

/* Alertas modernas */
.modern-alert { border: none; border-radius: 10px; box-shadow: 0 4px 15px rgba(0,0,0,0.1); backdrop-filter: blur(10px); }

/* Tabs mejoradas */
.tabs-container { background: white; border-radius: 12px; padding: 0.5rem; box-shadow: 0 2px 10px rgba(0,0,0,0.08); margin-bottom: 1.5rem; }
.modern-tabs { border-bottom: none; }
.modern-tabs .nav-link { border: none; border-radius: 8px; margin: 0 0.25rem; padding: 0.75rem 1.25rem; color: #6c757d; font-weight: 500; transition: all 0.3s ease; position: relative; }
.modern-tabs .nav-link:hover { background: rgba(102, 126, 234, 0.1); color: #667eea; }
.modern-tabs .nav-link.active { background: linear-gradient(135deg, #667eea, #764ba2); color: white; box-shadow: 0 4px 15px rgba(102,126,234,0.3); }
.tab-icon { margin-right: 0.5rem; font-size: 0.9rem; }

/* Card moderna */
.modern-card { border: none; border-radius: 12px; box-shadow: 0 4px 20px rgba(0,0,0,0.08); overflow: hidden; }
.modern-card .card-header { background: linear-gradient(135deg, #f8f9ff 0%, #f1f3ff 100%); border-bottom:1px solid #e9ecef; padding:1.25rem; }

.area-badge { background: linear-gradient(135deg, #46afe0ff, #5955d9ff); color:white; padding:0.5rem 1rem; border-radius:20px; font-weight:600; font-size:0.9rem; }

/* Tabla moderna */
.table-modern { border-collapse: separate; border-spacing: 0; }
.table-modern th { background: linear-gradient(135deg, #f8f9fa, #e9ecef); border: none; color: #495057; font-weight: 600; font-size: 0.85rem; padding: 1rem 0.75rem; position: sticky; top: 0; z-index: 10; text-align:center; }
.table-modern td { border: none; border-bottom: 1px solid #f1f3f4; vertical-align: middle; padding: 0.5rem; }

/* --- AÑADIR: esconder buscador global de DataTables (mantiene la lógica) --- */
.dataTables_filter { display: none !important; }

/* ---------- REEMPLAZAR AQUÍ: estilos de depurado y botón (pegar en <style>) ---------- */

/* Estilo más sutil: no ocultes aquí (la regla .dataTables_filter la dejamos antes) */

/* Solo marcar las 4 primeras celdas (Área, Cargo, CI, Nombre) cuando estén depuradas */
.cell-depurada {
    background: linear-gradient(180deg, rgba(255,230,230,0.95), rgba(255,245,245,0.94)) !important;
    color: #6b0f12 !important;
    border-left: 3px solid rgba(204,50,50,0.22) !important;
    transition: background 220ms ease, transform 220ms ease, box-shadow 220ms ease;
    box-shadow: inset 0 0 0 1px rgba(204,50,50,0.03);
    border-radius: 6px;
    padding-top: 0.45rem; padding-bottom: 0.45rem;
}

/* Para clones (FixedColumns) aplicamos la misma apariencia */
.cell-depurada-left {
    background: linear-gradient(180deg, rgba(255,230,230,0.95), rgba(255,245,245,0.94)) !important;
    color: #6b0f12 !important;
    border-left: 3px solid rgba(204,50,50,0.22) !important;
    transition: background 220ms ease, box-shadow 220ms ease;
    box-shadow: inset 0 0 0 1px rgba(204,50,50,0.03);
}

/* Definitivamente NO pintamos toda la fila; si existe .tabla-depurada anterior, lo neutralizamos */
.tabla-depurada {
    background: transparent !important;
    box-shadow: none !important;
}

/* Botón elegante: transiciones, sombra sutil y hover refinado */
.btn-depurar {
    background: transparent;
    color: inherit;
    border: 1px solid rgba(0,0,0,0.06);
    padding: 0.35rem 0.55rem;
    border-radius: 6px;
    transition: transform 180ms ease, box-shadow 220ms ease, background 220ms ease;
    box-shadow: 0 2px 6px rgba(0,0,0,0.04);
    font-weight: 700;
}
.btn-depurar i { margin-right: 0.35rem; }

/* Hover: ligero levantamiento y tono cálido */
.btn-depurar:hover {
    transform: translateY(-2px) scale(1.01);
    background: rgba(255,230,230,0.35);
    box-shadow: 0 6px 18px rgba(0,0,0,0.06);
}

/* Focus accesible */
.btn-depurar:focus {
    outline: none;
    box-shadow: 0 0 0 4px rgba(204,50,50,0.07);
}

/* Si quieres un pequeño "pulse" al marcar (opcional, muy sutil) */
.cell-depurada.pulse {
    animation: subtle-pulse 1200ms ease-in-out 1;
}
@keyframes subtle-pulse {
    0% { transform: translateY(0); }
    50% { transform: translateY(-1px); }
    100% { transform: translateY(0); }
}


/* --- BADGES y ANIMACIONES --- */
/* Por Vencer: amarillo suave + pulso sutil */
.badge-porvencer {
  display:inline-block;
  background: linear-gradient(180deg,#fff9db,#fff4b8);
  color: #8a5400;
  padding: 0.35rem 0.6rem;
  border-radius: 6px;
  font-weight: 700;
  animation: pulse-yellow 2.6s ease-in-out infinite;
  box-shadow: 0 6px 18px rgba(255,193,7,0.08);
}

/* ¡RENOVAR URGENTE!: rojo suave + pulso más marcado */
.badge-renovar {
  display:inline-block;
  background: linear-gradient(180deg,#ffecec,#ffd7d7);
  color: #7a0b13;
  padding: 0.35rem 0.6rem;
  border-radius: 6px;
  font-weight: 800;
  animation: pulse-red 1.6s ease-in-out infinite;
  box-shadow: 0 8px 22px rgba(220,53,69,0.14);
}

/* Vigente: verde fuerte como pediste (sin animación) */
.badge-vigente {
  display:inline-block;
  background: linear-gradient(180deg,#e6fff0,#d4ffd9);
  color: #117a2b;
  padding: 0.35rem 0.6rem;
  border-radius: 6px;
  font-weight: 800;
  box-shadow: 0 6px 16px rgba(34,197,94,0.12);
}

/* Vencido: conservamos el rojo clásico (Bootstrap) si gustas lo cambiamos luego */
.badge-vencido {
  display:inline-block;
}

/* Animaciones */
@keyframes pulse-yellow {
  0% { transform: scale(1); }
  50% { transform: scale(1.03); }
  100% { transform: scale(1); }
}
@keyframes pulse-red {
  0% { transform: translateY(0); box-shadow: 0 8px 22px rgba(220,53,69,0.14); }
  50% { transform: translateY(-2px); box-shadow: 0 14px 34px rgba(220,53,69,0.20); }
  100% { transform: translateY(0); box-shadow: 0 8px 22px rgba(220,53,69,0.14); }
}

/* Utilidad: marcar la celda izquierda (en clones de FixedColumns también será aplicada) */
.cell-depurada-left { 
  /* agregado visual adicional si tu fixedcolumns muestra menos celdas */
  background: linear-gradient(90deg, rgba(255,204,204,0.98), rgba(255,230,230,0.9)) !important;
  border-left: 4px solid #cc3232 !important;
}


/* Curso info */
.curso-prioritario { background: linear-gradient(135deg, #e8f8e8, #f0fdf0) !important; border-left: 4px solid #22c55e !important; border-radius: 8px !important; }
.curso-sms { background: linear-gradient(135deg, #fff3cd, #fefce8) !important; border-left: 4px solid #f59e0b !important; border-radius: 8px !important; }
.curso-adicional { background: linear-gradient(135deg, #f8fafc, #f1f5f9) !important; border-left: 4px solid #64748b !important; border-radius: 8px !important; }
.curso-info { border-radius: 8px !important; min-height: 80px; display:flex; flex-direction:column; justify-content:space-between; transition: all 0.2s ease; }
.curso-info:hover { transform: translateY(-1px); box-shadow: 0 4px 12px rgba(0,0,0,0.1); }

/* Badges */
.badge { font-size: 0.65rem; padding: 0.4rem 0.7rem; border-radius: 6px; font-weight:600; text-transform:uppercase; letter-spacing:0.5px; }

/* Código rows (config modal) */
.code-row { background:#f8f9fa; border:1px solid #dee2e6; border-radius:8px; padding:0.75rem; margin-bottom:0.5rem; display:flex; align-items:center; gap:0.75rem; cursor:move; transition: all 0.2s ease; }
.code-row:hover { background:#e9ecef; transform: translateY(-1px); box-shadow: 0 2px 8px rgba(0,0,0,0.1); }
.drag-handle { color:#6c757d; cursor:move; font-size:1.2rem; }
.code-input { flex:1; border:1px solid #ced4da; border-radius:6px; padding:0.5rem; font-family: 'Courier New', monospace; font-size:0.9rem; }
.btn-remove-code { color:#dc3545; background:none; border:none; padding:0.25rem; border-radius:4px; transition: all 0.2s ease; }
.btn-remove-code:hover { background: rgba(220,53,69,0.1); transform: scale(1.1); }

/* Misc */
.dataTables_wrapper { font-size: 0.9rem; }
@media (max-width:768px) { .header-section { padding:1.5rem; } .modern-tabs .nav-link { padding:0.5rem 0.75rem; font-size:0.85rem; } .code-row { flex-direction:column; align-items:stretch; } }
</style>

@endsection

@push('scripts')
<!-- jQuery UI (sortable) - si no lo tienes ya -->
<script src="https://cdnjs.cloudflare.com/ajax/libs/jqueryui/1.12.1/jquery-ui.min.js"></script>

<script>
/*
  Vista: regional-lapaz.blade.php
  - Esta vista usa variables Blade: window.areas, window.codigosPrioridad, window.cargosPrioridad, window.showSmsPerArea
  - El controller debe pasar esas variables.
*/

// Inicialización global (datos del servidor)
window.areas = @json($areas ?? []);
window.codigosPrioridad = @json($codigosPrioridad ?? (object)[]);
window.cargosPrioridad = @json($cargosPrioridad ?? (object)[]);
window.showSmsPerArea = @json($showSmsPerArea ?? (object)[]);
window.depurados = {}; // CI marcados por área en memoria UI
window.currentConfigArea = '';
window.currentExportArea = '';
window.currentCargoConfigArea = '';

// Asegurar CSRF para AJAX (layout debe tener <meta name="csrf-token">)
$.ajaxSetup({
    headers: { 'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content') },
    xhrFields: { withCredentials: true }
});

console.log('Regional Santa Cruz view - datos áreas:', window.areas);

$(document).ready(function() {
    // Inicializar primera tabla si existe
    if (window.areas && window.areas.length > 0) {
        initializeAreaTable(window.areas[0]);
    }

    // Cargar área al mostrar pestaña (solo si no está ya DataTable)
    $('button[data-bs-toggle="tab"]').on('shown.bs.tab', function(e) {
        const area = $(e.target).text().trim().replace('📋','').trim();
        const tableId = `#tabla-${area}`;
        if (!$.fn.DataTable.isDataTable(tableId)) {
            console.log('Cargando tabla para área:', area);
            initializeAreaTable(area);
        }
    });

    // Botón "+" abrir modal combinado y por defecto mostrar "Crear área"
    $(document).on('click', '#tab-add-area', function() {
        const tabTriggerEl = document.querySelector('#tab-create-area');
        if (tabTriggerEl) {
            const tab = new bootstrap.Tab(tabTriggerEl);
            tab.show();
        }
        $('#btnCreateArea').show();
        $('#btnSaveTabsChanges').hide();
        $('#addAreaModal').modal('show');
    });

    // Crear área (tu comportamiento original)
    $(document).on('click', '#btnCreateArea', function() {
        const areaRaw = $('#newAreaName').val().trim();
        if (!areaRaw) {
            $('#addAreaAlert').show().text('Debes indicar un nombre para el área.');
            return;
        }
        const area = areaRaw.toUpperCase();
        const codesText = $('#newAreaCodes').val().trim();
        const cargosText = $('#newAreaCargos').val().trim();
        const showSms = $('#newAreaShowSms').is(':checked') ? 1 : 0;

        const codes = codesText ? codesText.split(/\r?\n/).map(s => s.trim()).filter(Boolean) : [];
        const cargos = cargosText ? cargosText.split(/\r?\n/).map(s => s.trim()).filter(Boolean) : [];

        $.ajax({
            url: '/admin/regional/santacruz/areas',
            method: 'POST',
            data: { area: area, codes: codes, cargos: cargos, show_sms: showSms, _token: $('meta[name="csrf-token"]').attr('content') },
            success: function(resp) {
                if (resp.success) {
                    $('#addAreaModal').modal('hide');
                    showSuccessMessage('Área creada correctamente: ' + resp.area);

                    // actualizar estado cliente
                    window.areas.push(resp.area);
                    window.codigosPrioridad[resp.area] = resp.codes || [];
                    window.cargosPrioridad[resp.area] = resp.cargos || [];
                    window.showSmsPerArea[resp.area] = !!showSms;

                    const areaId = resp.area.replace(/[^A-Za-z0-9]/g, '_');

                    // agregar tab
                    const tabButton = $(`
                        <li class="nav-item" role="presentation">
                            <button class="nav-link" id="tab-${areaId}" data-bs-toggle="tab" data-bs-target="#area-${resp.area}" type="button" role="tab">
                                <span class="tab-icon">📋</span>${resp.area}
                            </button>
                        </li>
                    `);
                    $('#areaTabs').append(tabButton);

                    // agregar contenido de pestaña
                    const tabContent = $(`
                        <div class="tab-pane fade" id="area-${resp.area}" role="tabpanel">
                            <div class="card modern-card">
                                <div class="card-header d-flex justify-content-between align-items-center">
                                    <div class="area-badge">${resp.area}</div>
                                    <div class="d-flex gap-2">
                                        <button type="button" class="btn btn-primary btn-sm" onclick="showConfigModal('${resp.area}')"><i class="fas fa-cog me-2"></i>Configurar Códigos</button>
                                        <button type="button" class="btn btn-outline-secondary btn-sm" onclick="showCargoConfigModal('${resp.area}')"><i class="fas fa-user-cog me-2"></i>Configurar Cargos</button>
                                        <button type="button" class="btn btn-success btn-sm" onclick="showExportModal('${resp.area}')"><i class="fas fa-download me-2"></i>Exportar Excel</button>
                                    </div>
                                </div>
                                <div class="card-body">
                                    <div class="table-responsive">
                                        <table class="table table-modern tabla-area" id="tabla-${resp.area}" style="width:100%;">
                                            <thead id="thead-${resp.area}"></thead>
                                            <tbody></tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                    `);
                    $('#tabContent').append(tabContent);

                    // generar headers e inicializar la tabla
                    regenerateTableHeaders(resp.area);
                    initializeAreaTable(resp.area, true);

                    // activar la pestaña nueva
                    const triggerEl = document.getElementById(`tab-${areaId}`);
                    if (triggerEl) {
                        const tab = new bootstrap.Tab(triggerEl);
                        tab.show();
                    }
                } else {
                    $('#addAreaAlert').show().text(resp.message || 'Error al crear área');
                }
            },
            error: function(xhr) {
                $('#addAreaAlert').show().text(xhr.responseJSON?.message || 'Error creando área');
            }
        });
    });

    // Guardar códigos desde modal
    $(document).on('click', '#btnSaveCodes', function() {
        saveCodesConfiguration();
    });

    // Guardar cargos desde modal
    $(document).on('click', '#btnSaveCargos', function() {
        saveCargosConfiguration();
    });

    // Exportar
    $(document).on('click', '#btnDoExport', function() {
        realizarExportacion();
    });
});

/* -------------------------
   Helpers UI: mensajes
   ------------------------- */
function showSuccessMessage(message) {
    const alertHtml = `
        <div class="alert alert-success alert-dismissible fade show modern-alert" role="alert">
            <i class="fas fa-check-circle me-2"></i>
            ${message}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    `;
    $('.container-fluid').prepend(alertHtml);
    setTimeout(() => { $('.container-fluid .alert').first().fadeOut(); }, 4000);
}

/* -------------------------
   Config: Códigos (modal)
   ------------------------- */
function showConfigModal(area) {
    window.currentConfigArea = area;
    $('#configAreaTitle').text(area);
    loadCodesForArea(area);
    initShowSmsSwitchForArea(area);
    $('#configModal').modal('show');
}

function initShowSmsSwitchForArea(area) {
    const switchEl = $('#showSmsSwitchModal');

    // aplicar valor local si existe
    if (window.showSmsPerArea && typeof window.showSmsPerArea[area] !== 'undefined') {
        switchEl.prop('checked', !!window.showSmsPerArea[area]);
    }

    // obtener valor del servidor (si quieres confirmar)
    $.get(`/admin/area/${encodeURIComponent(area)}/setting`).done(function(resp){
        if (resp && typeof resp.show_sms !== 'undefined') {
            switchEl.prop('checked', !!resp.show_sms);
            window.showSmsPerArea[area] = !!resp.show_sms;
        }
    }).fail(function(){
        // fallback: mantener lo que haya
    });

    // cambiar preferencia (persistente)
    switchEl.off('change').on('change', function() {
        const newVal = $(this).is(':checked') ? 1 : 0;
        $.post('/admin/area/toggle-sms', { area_name: area, show_sms: newVal, _token: $('meta[name="csrf-token"]').attr('content') })
            .done(function(res) {
                if (res && res.success) {
                    window.showSmsPerArea[area] = !!res.show_sms;
                    showSuccessMessage('Preferencia guardada');
                    // regenerar encabezados y recargar tabla para reflejar columnas visibles
                    regenerateTableHeaders(area);
                    const tableId = `#tabla-${area}`;
                    if ($.fn.DataTable.isDataTable(tableId)) {
                        try {
                            $(tableId).DataTable().destroy();
                        } catch(e){}
                    }
                    initializeAreaTable(area, true);
                } else {
                    alert('No se pudo guardar preferencia');
                }
            }).fail(function() {
                alert('Error guardando preferencia');
            });
    });
}

function loadCodesForArea(area) {
    const codes = (window.codigosPrioridad && window.codigosPrioridad[area]) ? window.codigosPrioridad[area] : [];
    const container = $('#codesContainer');
    container.empty();

    if (Array.isArray(codes) && codes.length > 0) {
        codes.forEach((c, idx) => {
            // cada c puede ser objeto {code, code_key, recurrence_value, is_sms}
            const code = (c.code) ? c.code : (typeof c === 'string' ? c : '');
            const recurrence = (c.recurrence_value) ? c.recurrence_value : 2;
            const isSms = (c.is_sms) ? 1 : 0;
            addCodeRow(code, recurrence, isSms, idx, !!c.is_original);
        });
    } else {
        addCodeRow('', 2, 0, 0, false);
    }

    makeSortable();
}

function addCodeRow(code = '', recurrenceValue = 2, isSms = 0, index = null, isOriginal = false) {
    const container = $('#codesContainer');
    const newIndex = index !== null ? index : container.children().length;

    const deleteButton = isOriginal ? '' : `
        <button type="button" class="btn-remove-code" onclick="removeCodeRow(this)" title="Eliminar código">
            <i class="fas fa-trash"></i>
        </button>`;

    const checkedSms = isSms ? 'checked' : '';

    const html = `
        <div class="code-row" data-index="${newIndex}" data-original="${isOriginal}">
            <i class="fas fa-grip-vertical drag-handle"></i>
            <div style="flex: 2;">
                <input type="text" class="form-control code-input" value="${escapeHtml(code)}" placeholder="Ej: NAABOL.SSEI.A3.BA">
            </div>
            <div style="flex: 1; display: flex; gap: 0.5rem; align-items: center;">
                <label class="form-label small mb-0">Años:</label>
                <input type="number" class="form-control form-control-sm recurrence-value" value="${recurrenceValue}" min="1" max="10" style="width:60px;">
            </div>
            <div style="display:flex; align-items:center; gap:0.5rem;">
                <div class="form-check form-switch mb-0">
                    <input class="form-check-input is-sms-checkbox" type="checkbox" ${checkedSms} title="Marcar como SMS">
                </div>
                ${deleteButton}
            </div>
        </div>
    `;

    container.append(html);
    makeSortable();
}

function addNewCodeRow() { addCodeRow(); }

function removeCodeRow(button) {
    $(button).closest('.code-row').fadeOut(200, function(){ $(this).remove(); });
}

function makeSortable() {
    $('#codesContainer').sortable({
        handle: '.drag-handle',
        axis: 'y',
        helper: 'clone',
        opacity: 0.9,
        update: function() {
            $('#codesContainer .code-row').each(function(i){
                $(this).attr('data-index', i);
            });
        }
    });
}

function saveCodesConfiguration() {
    const codes = [];
    $('#codesContainer .code-row').each(function() {
        const codeValue = $(this).find('.code-input').val().trim();
        const recurrenceValue = parseInt($(this).find('.recurrence-value').val()) || 2;
        const isSms = $(this).find('.is-sms-checkbox').is(':checked') ? 1 : 0;
        if (codeValue) {
            codes.push({
                code: codeValue,
                recurrence_value: recurrenceValue,
                recurrence_unit: 'años',
                is_sms: isSms
            });
        }
    });

    if (codes.length === 0) {
        alert('Debe agregar al menos un código prioritario (o eliminar todos si realmente desea vaciar).');
        return;
    }

    // actualizar memoria cliente
    window.codigosPrioridad[window.currentConfigArea] = codes;

    $.ajax({
        url: `/admin/regional/santacruz/${encodeURIComponent(window.currentConfigArea)}/codes`,
        method: 'PUT',
        data: { codes: codes, _token: $('meta[name="csrf-token"]').attr('content') },
        success: function(response) {
            if (response.success) {
                $('#configModal').modal('hide');
                showSuccessMessage('Códigos actualizados correctamente. Recargando tabla...');
                // destruir y recrear tabla
                const tableId = `#tabla-${window.currentConfigArea}`;
                if ($.fn.DataTable.isDataTable(tableId)) {
                    try { $(tableId).DataTable().destroy(); } catch(e){ console.warn(e); }
                }
                $(tableId).html(`<thead id="thead-${window.currentConfigArea}"></thead><tbody></tbody>`);
                regenerateTableHeaders(window.currentConfigArea);
                initializeAreaTable(window.currentConfigArea, true);
            } else {
                alert('Error guardando códigos: ' + (response.message || 'sin mensaje'));
            }
        },
        error: function(xhr) {
    const msg = xhr.responseJSON?.message || 'Error al guardar configuración';
    if (xhr.status === 409) {
        // mensaje de negocio: duplicados
        showErrorMessage(msg); // o alert(msg)
    } else {
        showErrorMessage('Error: ' + msg);
    }
}

    });
}

/* -------------------------
   Config: Cargos (modal)
   ------------------------- */
function showCargoConfigModal(area) {
    window.currentCargoConfigArea = area;
    $('#configCargoAreaTitle').text(area);
    loadCargosForArea(area);
    $('#cargosModal').modal('show');
}

function loadCargosForArea(area) {
    const cargos = (window.cargosPrioridad && window.cargosPrioridad[area]) ? window.cargosPrioridad[area] : [];
    const container = $('#cargosContainer');
    container.empty();

    if (Array.isArray(cargos) && cargos.length > 0) {
        cargos.forEach((c, idx) => addCargoRow(c, idx, false));
    } else {
        addCargoRow('', 0, false);
    }
    makeSortableContainer('#cargosContainer');
}

function addCargoRow(cargo = '', index = null, isOriginal = false) {
    const container = $('#cargosContainer');
    const newIndex = index !== null ? index : container.children().length;
    const deleteButton = isOriginal ? '' : `
        <button type="button" class="btn-remove-code" onclick="removeCargoRow(this)" title="Eliminar cargo">
            <i class="fas fa-trash"></i>
        </button>`;
    const html = `
        <div class="code-row" data-index="${newIndex}" data-original="${isOriginal}">
            <i class="fas fa-grip-vertical drag-handle"></i>
            <div style="flex: 1;">
                <input type="text" class="form-control code-input cargo-input" value="${escapeHtml(cargo)}" placeholder="Ej: ENCARGADO SMS" />
            </div>
            ${deleteButton}
        </div>
    `;
    container.append(html);
    makeSortableContainer('#cargosContainer');
}
function addNewCargoRow() { addCargoRow(); }
function removeCargoRow(button) { $(button).closest('.code-row').fadeOut(200, function(){ $(this).remove(); }); }
function makeSortableContainer(selector) {
    $(selector).sortable({
        handle: '.drag-handle',
        axis: 'y',
        helper: 'clone',
        opacity: 0.9,
        update: function() {
            $(selector + ' .code-row').each(function(i){ $(this).attr('data-index', i); });
        }
    });
}

function saveCargosConfiguration() {
    const cargos = [];
    $('#cargosContainer .code-row').each(function() {
        const cargoValue = $(this).find('.cargo-input').val().trim();
        if (cargoValue) cargos.push(cargoValue);
    });

    if (cargos.length === 0) {
        alert('Debe agregar al menos un cargo para esta área.');
        return;
    }

    // actualizar memoria cliente
    window.cargosPrioridad[window.currentCargoConfigArea] = cargos;

    $.ajax({
        url: `/admin/regional/santacruz/${encodeURIComponent(window.currentCargoConfigArea)}/cargos`,
        method: 'PUT',
        data: { cargos: cargos, _token: $('meta[name="csrf-token"]').attr('content') },
        success: function(response) {
            if (response.success) {
                $('#cargosModal').modal('hide');
                showSuccessMessage('Cargos actualizados correctamente. Recargando tabla...');
                const tableId = `#tabla-${window.currentCargoConfigArea}`;
                if ($.fn.DataTable.isDataTable(tableId)) {
                    try { $(tableId).DataTable().destroy(); } catch(e){ console.warn(e); }
                }
                $(tableId).html(`<thead id="thead-${window.currentCargoConfigArea}"></thead><tbody></tbody>`);
                regenerateTableHeaders(window.currentCargoConfigArea);
                initializeAreaTable(window.currentCargoConfigArea, true);
            } else {
                alert('Error: ' + (response.message || 'sin mensaje'));
            }
        },
        error: function(xhr) {
            alert('Error guardando cargos: ' + (xhr.responseJSON?.message || 'Error'));
        }
    });
}

/* -------------------------
   Render de celdas y columnas
   ------------------------- */
// ... (las funciones generateStaticColumns, renderCourseCell, regenerateTableHeaders e initializeAreaTable quedan exactamente igual)
function renderCourseCell(courseData) {
    const curso = courseData.curso || 'No tiene';
    const fecha = courseData.fecha || '-';
    const renovacion = courseData.renovacion || '-';
    const estado = courseData.estado || '-';
    const estado_class = courseData.estado_class || '';

    if (!curso || curso === 'No tiene') {
        return '<div class="text-muted text-center p-2">No tiene</div>';
    }

    let estadoBadge = '';
    switch(estado) {
        case 'Vencido':
            // Utiliza bootstrap para Vencido (si quieres cambiar estilalo con .badge-vencido)
            estadoBadge = '<span class="badge bg-danger">Vencido</span>';
            break;
        case '¡RENOVAR URGENTE!':
            estadoBadge = '<span class="badge-renovar">¡RENOVAR URGENTE!</span>';
            break;
        case 'Por Vencer':
            estadoBadge = '<span class="badge-porvencer">Por Vencer</span>';
            break;
        case 'Vigente':
            estadoBadge = '<span class="badge-vigente">Vigente</span>';
            break;
        default:
            estadoBadge = '<span class="badge bg-secondary">-</span>';
    }

    return `
        <div class="curso-info p-2">
            <div class="fw-bold text-dark mb-1" title="${escapeHtml(curso)}">${escapeHtml(curso)}</div>
            <div class="text-muted small mb-1">📅 ${escapeHtml(fecha)}</div>
            <div class="text-muted small mb-1">🔄 ${escapeHtml(renovacion)}</div>
            <div class="text-center">${estadoBadge}</div>
        </div>
    `;
}


function generateStaticColumns(area) {
    const columns = [
        { data: 'AREA_ORGANIZACIONAL', title: 'Área Organizacional', width: '150px' },
        { data: 'CARGO', title: 'Cargo', width: '150px' },
        { data: 'CI', title: 'CI', width: '100px' },
        { 
            data: null, 
            title: 'Nombre', 
            width: '200px',
            render: function(data, type, row) {
                const depurado = window.depurados[area] && window.depurados[area].includes(row.CI);
                const btnClass = depurado ? 'btn-depurar depurado' : 'btn-depurar';
                const btnText = depurado ? 'Quitar Marca' : 'Depurar';
                return `
                    <div>
                        <div class="fw-bold">${escapeHtml(row.NOMBRE)}</div>
                        <button type="button" class="${btnClass}" onclick="toggleDepurar('${escapeJs(area)}','${escapeJs(row.CI)}')">
                            <i class="fas fa-flag me-1"></i>${btnText}
                        </button>
                    </div>
                `;
            }
        }
    ];

    // prioritarios (no SMS)
    const codigosPrior = (window.codigosPrioridad && window.codigosPrioridad[area]) ? window.codigosPrioridad[area].filter(c=>!c.is_sms) : [];
    codigosPrior.forEach((codigoData, index) => {
        const i = index + 1;
        const codigoCompleto = codigoData.code || `P${i}`;
        const codeKey = (codigoData.code_key) ? codigoData.code_key : codigoCompleto.replace(/[^A-Za-z0-9]/g,'_');
        columns.push({
            data: null,
            title: codigoCompleto,
            width: '250px',
            className: 'curso-prioritario',
            render: (data, type, row) => {
                const cellData = row[codeKey] || {
                    curso: row[`curso_prioritario_${i}`],
                    fecha: row[`fecha_prioritario_${i}`],
                    renovacion: row[`renovacion_prioritario_${i}`],
                    estado: row[`estado_prioritario_${i}`],
                    estado_class: row[`estado_class_prioritario_${i}`]
                };
                return renderCourseCell(cellData);
            }
        });
    });

    // SMS (visibles según setting por área)
    const smsCodes = (window.codigosPrioridad && window.codigosPrioridad[area]) ? window.codigosPrioridad[area].filter(c=>c.is_sms) : [];
    const showSmsForArea = (window.showSmsPerArea && typeof window.showSmsPerArea[area] !== 'undefined') ? !!window.showSmsPerArea[area] : false;

    smsCodes.forEach((codeData, idx) => {
        const i = idx + 1;
        const codigoCompleto = codeData.code || `SMS${i}`;
        const codeKey = codeData.code_key || codigoCompleto.replace(/[^A-Za-z0-9]/g,'_');
        columns.push({
            data: null,
            title: codigoCompleto,
            width: '200px',
            className: 'curso-sms',
            visible: showSmsForArea,
            render: (data, type, row) => {
                const cellData = row[codeKey] || {
                    curso: row[`curso_sms_${i}`],
                    fecha: row[`fecha_sms_${i}`],
                    renovacion: row[`renovacion_sms_${i}`],
                    estado: row[`estado_sms_${i}`],
                    estado_class: row[`estado_class_sms_${i}`]
                };
                return renderCourseCell(cellData);
            }
        });
    });

    // Adicionales A1..A10
    for (let i = 1; i <= 10; i++) {
        columns.push({
            data: null,
            title: `A${i}`,
            width: '200px',
            className: 'curso-adicional',
            render: (data, type, row) => renderCourseCell({
                curso: row[`curso_adicional_${i}`],
                fecha: row[`fecha_adicional_${i}`],
                renovacion: row[`renovacion_adicional_${i}`],
                estado: row[`estado_adicional_${i}`],
                estado_class: row[`estado_class_adicional_${i}`]
            })
        });
    }

    return columns;
}

function regenerateTableHeaders(area) {
    const tableId = `#tabla-${area}`;
    const columns = generateStaticColumns(area);
    let headerHtml = '<tr>';
    columns.forEach(col => { headerHtml += `<th>${escapeHtml(col.title)}</th>`; });
    headerHtml += '</tr>';
    $(`#thead-${area}`).html(headerHtml);
}

function initializeAreaTable(area, resetState = false) {
    const tableId = `#tabla-${area}`;
    const ajaxUrl = `/admin/regional/santacruz/${encodeURIComponent(area)}/data`;

    console.log('Inicializando DataTable para', area);

    const tableEl = $(tableId);
    if (tableEl.length === 0) { console.error('Tabla no encontrada:', tableId); return; }
    if (tableEl.find('thead').length === 0) {
        tableEl.html(`<thead id="thead-${area}"></thead><tbody></tbody>`);
    }

    // regenerar encabezados
    regenerateTableHeaders(area);

    if ($.fn.DataTable.isDataTable(tableId)) {
        try { $(tableId).DataTable().destroy(); } catch(e){ console.warn(e); }
    }

    $(tableId).DataTable({
        processing: true,
        serverSide: true,
        deferRender: true,
        stateSave: !resetState,
        ajax: {
            url: ajaxUrl,
            type: 'GET',
            error: function(xhr, status, thrown) {
                console.error('Error AJAX DataTable:', status, xhr.status);
            }
        },
        columns: generateStaticColumns(area),
        pageLength: 25,
        order: [[2, 'asc']],
        scrollX: true,
        scrollY: '485px',
        fixedColumns: { leftColumns: 4 },
        searching: true,
        language: {
            processing: "Procesando...",
            loadingRecords: "Cargando...",
            emptyTable: "No hay datos disponibles",
            info: "Mostrando _START_ a _END_ de _TOTAL_ registros",
            infoEmpty: "Mostrando 0 a 0 de 0 registros",
            infoFiltered: "(filtrado de _MAX_ registros totales)",
            lengthMenu: "Mostrar _MENU_ registros",
            search: "Buscar:",
            zeroRecords: "No se encontraron registros coincidentes",
            paginate: { first: "Primero", last: "Último", next: "Siguiente", previous: "Anterior" }
        },
        rowCallback: function(row, data) {
            if (window.depurados[area] && window.depurados[area].includes(data.CI)) {
                $(row).addClass('tabla-depurada');
            }
        },
        drawCallback: function() {
    // sincronizar filas depuradas con clone de FixedColumns
    const wrapper = $(tableId).closest('.dataTables_wrapper');
    const visibleRows = $(`${tableId} tbody tr`);
    const leftBodyRows = wrapper.find('.DTFC_LeftBodyWrapper table tbody tr');

    // limpiar clases en clones primero
    leftBodyRows.removeClass('tabla-depurada').find('td').removeClass('cell-depurada-left');

    visibleRows.each(function(index) {
        if ($(this).hasClass('tabla-depurada')) {
            // add class to left clone row
            const clone = leftBodyRows.eq(index);
            clone.addClass('tabla-depurada');
            clone.find('td').slice(0,4).addClass('cell-depurada-left');
        }
    });
},

        initComplete: function() {
            const api = this.api();
            api.columns().every(function() {
                this.search('');
            });

            api.columns([0,1,2,3]).every(function() {
                const column = this;
                let placeholder = '';
                switch(column.index()) {
                    case 0: placeholder = 'Buscar área...'; break;
                    case 1: placeholder = 'Buscar cargo...'; break;
                    case 2: placeholder = 'Buscar CI...'; break;
                    case 3: placeholder = 'Buscar nombre...'; break;
                }
                const input = $(`<input type="text" placeholder="${placeholder}" class="form-control form-control-sm" />`)
                    .appendTo($(column.header()))
                    .on('input keyup', function() {
                        const search_term = this.value;
                        clearTimeout($(this).data('timer'));
                        $(this).data('timer', setTimeout(function() {
                            if (column.search() !== search_term) {
                                column.search(search_term).draw();
                            }
                        }, 250));
                    });
            });

            api.draw();
        }
    });
}

/* -------------------------
   Depurar (marcar / desmarcar)
   ------------------------- */
function toggleDepurar(area, ci) {
    if (!window.depurados[area]) window.depurados[area] = [];

    const index = window.depurados[area].indexOf(ci);
    const depurado = index === -1;

    if (depurado) window.depurados[area].push(ci);
    else window.depurados[area].splice(index, 1);

    // intentar guardar en servidor (endpoint del controller)
    $.post('/admin/regional/marcar-depurado', { ci: ci, area: area, depurado: depurado ? 1 : 0, _token: $('meta[name="csrf-token"]').attr('content') })
    .fail(function(){ /* No crítico para UI */ });

    const tableId = `#tabla-${area}`;
    const rows = $(`${tableId} tbody tr`);
    const row = rows.filter(function() {
        return $(this).find('td').eq(2).text().trim() === String(ci).trim();
    }).first();

    const button = row.find('.btn-depurar');

    if (depurado) {
        // mantener el botón sin volverse rojo (solo texto cambia)
        button.html('<i class="fas fa-flag me-1"></i>Quitar Marca');
        row.addClass('tabla-depurada');
        // resaltar primeras 4 celdas
        row.find('td').slice(0,4).addClass('cell-depurada-left');
    } else {
        button.html('<i class="fas fa-flag me-1"></i>Depurar');
        row.removeClass('tabla-depurada');
        row.find('td').slice(0,4).removeClass('cell-depurada-left');
    }

    // sincronizar fixed columns (si existe)
    const wrapper = $(tableId).closest('.dataTables_wrapper');
    const pos = $(`${tableId} tbody tr`).index(row);
    if (pos >= 0) {
        const cloneRow = wrapper.find('.DTFC_LeftBodyWrapper table tbody tr').eq(pos);
        if (depurado) {
            cloneRow.addClass('tabla-depurada');
            cloneRow.find('td').slice(0,4).addClass('cell-depurada-left');
        } else {
            cloneRow.removeClass('tabla-depurada');
            cloneRow.find('td').slice(0,4).removeClass('cell-depurada-left');
        }
    }
}


/* -------------------------
   Exportar
   ------------------------- */
function showExportModal(area) {
    window.currentExportArea = area;
    $('#exportAreaTitle').text(area);
    $('#exportModal').modal('show');
}

function realizarExportacion() {
    const exportType = $('input[name="exportType"]:checked').val();
    const area = window.currentExportArea;
    const params = { export_type: exportType, _token: $('meta[name="csrf-token"]').attr('content') };

    if (exportType === 'filtered') {
        try {
            const table = $(`#tabla-${area}`).DataTable();
            const searchData = table.ajax.params();
            params.search_area = searchData.columns?.[0]?.search?.value || '';
            params.search_cargo = searchData.columns?.[1]?.search?.value || '';
            params.search_ci = searchData.columns?.[2]?.search?.value || '';
            params.search_nombre = searchData.columns?.[3]?.search?.value || '';
        } catch(e) {
            console.warn('No se pudo obtener filtros de la tabla:', e);
        }
    }

    // crear formulario y enviar POST para descargar
    const form = $('<form>', { method: 'POST', action: `/admin/regional/santacruz/${encodeURIComponent(area)}/export`, target: '_blank' });
    $.each(params, function(k,v){ form.append($('<input>', { type:'hidden', name: k, value: v })); });
    form.appendTo('body').submit().remove();
    $('#exportModal').modal('hide');
    showSuccessMessage('Descarga iniciada. El archivo se generará en breve.');
}

/* -------------------------
   Utilidades
   ------------------------- */
function escapeHtml(unsafe) {
    if (unsafe === null || unsafe === undefined) return '';
    return String(unsafe).replace(/[&<>"'`=\/]/g, function (s) { return ({'&':'&amp;','<':'&lt;','>':'&gt;','"':'&quot;',"'":'&#39;','/':'&#x2F;','`':'&#x60;','=':'&#x3D;'})[s]; });
}
function escapeJs(s) { return String(s).replace(/'/g, "\\'").replace(/"/g, '\\"'); }

/* -------------------------
   Integración: Gestionar pestañas DENTRO del modal addAreaModal
   ------------------------- */
$('#addAreaInnerTabs button[data-bs-toggle="tab"]').on('shown.bs.tab', function (e) {
    const target = $(e.target).attr('data-bs-target'); // e.g. "#pane-manage-areas"
    if (target === '#pane-manage-areas') {
        // mostrar botón guardar del editor y ocultar el botón crear
        $('#btnCreateArea').hide();
        $('#btnSaveTabsChanges').show();

        // cargar la UI de gestión (solo si no cargada)
        if ($('#manageTabsContainer').children().length === 0) {
            loadManageTabsInModal();
        }
    } else {
        // pestaña Crear
        $('#btnCreateArea').show();
        $('#btnSaveTabsChanges').hide();
    }
});

function loadManageTabsInModal() {
    const container = $('#manageTabsContainer');
    container.empty();

    const areas = window.areas || [];
    if (!Array.isArray(areas) || areas.length === 0) {
        container.append('<div class="text-muted">No hay áreas definidas.</div>');
        return;
    }

    areas.forEach((a, idx) => {
        const html = `
            <div class="code-row manage-tab-row" data-area="${escapeHtml(a)}" data-index="${idx}">
                <i class="fas fa-grip-vertical drag-handle"></i>
                <div style="flex: 1;">
                    <input type="text" class="form-control code-input manage-area-name" value="${escapeHtml(a)}" />
                </div>
                <div style="display:flex; gap:0.5rem; align-items:center;">
                    <button type="button" class="btn btn-sm btn-outline-secondary btn-rename" title="Renombrar">
                        <i class="fas fa-pen"></i>
                    </button>
                    <button type="button" class="btn btn-sm btn-outline-danger btn-delete" title="Eliminar">
                        <i class="fas fa-trash"></i>
                    </button>
                </div>
            </div>
        `;
        container.append(html);
    });

    // hacer sortable
    $('#manageTabsContainer').sortable({
        handle: '.drag-handle',
        axis: 'y',
        helper: 'clone',
        opacity: 0.9,
        update: function() {
            $('#manageTabsContainer .manage-tab-row').each(function(i){
                $(this).attr('data-index', i);
            });
        }
    });

    // handlers
    $('.manage-area-name').off('change').on('change', function() {
        const row = $(this).closest('.manage-tab-row');
        row.attr('data-dirty', '1');
    });

    $('.btn-rename').off('click').on('click', function() {
        const row = $(this).closest('.manage-tab-row');
        const oldName = row.data('area');
        const newName = row.find('.manage-area-name').val().trim();
        if (!newName) { alert('El nombre no puede estar vacío.'); return; }
        if (oldName === newName) { showSuccessMessage('No hay cambios.'); return; }

        if (!confirm(`Renombrar "${oldName}" => "${newName}" ?`)) return;

        $.ajax({
            url: `/admin/regional/santacruz/${encodeURIComponent(oldName)}/rename`,
            method: 'PUT',
            data: { new_name: newName, _token: $('meta[name="csrf-token"]').attr('content') },
            success: function(resp) {
                if (resp.success) {
                    showSuccessMessage(`"${oldName}" renombrado a "${newName}"`);
                    updateAreaNameInUI(oldName, newName);
                    row.attr('data-area', newName);
                    row.data('area', newName);
                } else {
                    alert(resp.message || 'No se pudo renombrar');
                }
            },
            error: function(xhr) {
                alert(xhr.responseJSON?.message || 'Error renombrando');
            }
        });
    });

    $('.btn-delete').off('click').on('click', function() {
        const row = $(this).closest('.manage-tab-row');
        const area = row.data('area');
        if (!area) return;
        if (!confirm(`¿Está seguro de que desea eliminar la pestaña "${area}"? Esta acción eliminará su configuración.`)) return;

        $.ajax({
            url: `/admin/regional/santacruz/${encodeURIComponent(area)}`,
            method: 'DELETE',
            data: { _token: $('meta[name="csrf-token"]').attr('content') },
            success: function(resp) {
                if (resp.success) {
                    showSuccessMessage(`Pestaña "${area}" eliminada`);
                    row.fadeOut(200, function(){ $(this).remove(); });
                    removeAreaFromClientState(area);
                } else {
                    alert(resp.message || 'Error eliminando');
                }
            },
            error: function(xhr) {
                alert(xhr.responseJSON?.message || 'Error eliminando');
            }
        });
    });
}

// reutiliza la función de guardar orden: #btnSaveTabsChanges
$(document).off('click', '#btnSaveTabsChanges').on('click', '#btnSaveTabsChanges', function() {
    const areasOrdered = [];
    $('#manageTabsContainer .manage-tab-row').each(function() {
        const n = $(this).find('.manage-area-name').val().trim();
        if (n) areasOrdered.push(n);
    });

    const uniq = Array.from(new Set(areasOrdered));
    if (uniq.length !== areasOrdered.length) {
        alert('Hay nombres duplicados. Asegúrate de que cada pestaña tenga un nombre único.');
        return;
    }

    if (!confirm('Guardar cambios en el orden y nombres de las pestañas. La página se recargará al finalizar.')) return;

    $.ajax({
        url: '/admin/regional/santacruz/areas/reorder',
        method: 'POST',
        data: { areas: areasOrdered, _token: $('meta[name="csrf-token"]').attr('content') },
        success: function(resp) {
            if (resp.success) {
                location.reload();
            } else {
                alert(resp.message || 'No se pudo guardar orden');
            }
        },
        error: function(xhr) {
            alert(xhr.responseJSON?.message || 'Error guardando orden');
        }
    });
});

/* -------------------------
   Gestión cliente: actualizar/remover áreas en UI
   ------------------------- */
function removeAreaFromClientState(area) {
    // quitar del array window.areas y objetos relacionados
    window.areas = (window.areas || []).filter(a => a !== area);
    if (window.codigosPrioridad && window.codigosPrioridad[area]) delete window.codigosPrioridad[area];
    if (window.cargosPrioridad && window.cargosPrioridad[area]) delete window.cargosPrioridad[area];
    if (window.showSmsPerArea && typeof window.showSmsPerArea[area] !== 'undefined') delete window.showSmsPerArea[area];

    // quitar tab DOM si existe
    const safeId = area.replace(/[^A-Za-z0-9]/g, '_');
    $(`#tab-${safeId}`).closest('li').remove();
    $(`#area-${area}`).remove();
}

function updateAreaNameInUI(oldName, newName) {
    // 1) actualizar window.areas
    window.areas = (window.areas || []).map(a => a === oldName ? newName : a);

    // 2) mover keys en codigosPrioridad y cargosPrioridad y showSmsPerArea
    if (window.codigosPrioridad && window.codigosPrioridad[oldName]) {
        window.codigosPrioridad[newName] = window.codigosPrioridad[oldName];
        delete window.codigosPrioridad[oldName];
    }
    if (window.cargosPrioridad && window.cargosPrioridad[oldName]) {
        window.cargosPrioridad[newName] = window.cargosPrioridad[oldName];
        delete window.cargosPrioridad[oldName];
    }
    if (window.showSmsPerArea && typeof window.showSmsPerArea[oldName] !== 'undefined') {
        window.showSmsPerArea[newName] = window.showSmsPerArea[oldName];
        delete window.showSmsPerArea[oldName];
    }

    // 3) actualizar DOM de tabs (nombre y id)
    const safeOldId = oldName.replace(/[^A-Za-z0-9]/g, '_');
    const safeNewId = newName.replace(/[^A-Za-z0-9]/g, '_');

    const oldTabBtn = document.getElementById(`tab-${safeOldId}`);
    if (oldTabBtn) {
        oldTabBtn.id = `tab-${safeNewId}`;
        oldTabBtn.innerHTML = `<span class="tab-icon">📋</span>${newName}`;
        oldTabBtn.setAttribute('data-bs-target', `#area-${newName}`);
    }
    const oldPane = document.getElementById(`area-${oldName}`);
    if (oldPane) oldPane.id = `area-${newName}`;
}

</script>
@endpush
