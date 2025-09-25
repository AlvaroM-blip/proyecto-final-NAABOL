@extends('admin.layout')

@section('title', 'Gestionar Cursos - Admin Café')

@section('content')
<div class="container-fluid py-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h2 class="mb-0"><i class="fas fa-book"></i> Gestionar Cursos</h2>
        <div>
            <button class="btn btn-primary me-2" data-bs-toggle="modal" data-bs-target="#exportModal">
                <i class="fas fa-file-excel"></i> Exportar Excel
            </button>
            <button class="btn btn-success" data-bs-toggle="modal" data-bs-target="#importModal">
                <i class="fas fa-file-excel"></i> Importar Excel
            </button>
        </div>
    </div>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="card">
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-striped table-bordered" id="tabla-cursos" style="width:100%">
                    <thead>
    <tr>
        <th>AREA ORGANIZACIONAL</th>
        <th>CARGO</th>
        <th>CI</th>
        <th>NOMBRE ALUMNO</th>
        <th>NOMBRE CURSO</th>
        <th>CODIGO CURSO</th>
        <th>SIGLA</th>
        <th>FECHA</th>
        <th>FECHA NACIMIENTO</th> <!-- nueva -->
        <th>CELULAR</th>         <!-- nueva -->
        <th>REGIONAL</th>
        <th>Acciones</th>
    </tr>
    <tr>
        <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" id="filter_area_organizacional" /></th>
        <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" id="filter_cargo" /></th>
        <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" id="filter_ci" /></th>
        <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" id="filter_nombre_alumno" /></th>
        <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" id="filter_nombre_curso" /></th>
        <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" id="filter_codigo_curso" /></th>
        <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" id="filter_sigla" /></th>
        <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" id="filter_fecha" /></th>
        <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" id="filter_fecha_nacimiento" /></th>
        <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" id="filter_celular" /></th>
        <th><input type="text" placeholder="Buscar..." class="form-control form-control-sm" id="filter_regional" /></th>
        <th></th>
    </tr>
</thead>

                </table>
            </div>
        </div>
    </div>
</div>

<!-- Modal Importar -->
<div class="modal fade" id="importModal" tabindex="-1" aria-labelledby="importModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-lg">
    <form method="POST" action="{{ route('admin.cursos.import') }}" enctype="multipart/form-data" class="modal-content">
      @csrf
      <div class="modal-header">
        <h5 class="modal-title">Importar Excel</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <div class="mb-3">
          <label class="form-label">Archivo Excel:</label>
          <input type="file" name="archivo_excel" class="form-control" required>
        </div>

        <div class="alert alert-warning">
          <h6><i class="fas fa-exclamation-triangle"></i> FORMATO DEL EXCEL:</h6>
          
          <p><strong>ENCABEZADOS OBLIGATORIOS:</strong></p>
          <code>CI | NOMBRE_ALUMNO | NOMBRE_CURSO | CODIGO_CURSO | FECHA</code>
          
          <p class="mt-3"><strong>ENCABEZADOS OPCIONALES (puedes omitirlos):</strong></p>
          <code>AREA_ORGANIZACIONAL | CARGO | REGIONAL | SIGLA</code>
          
          <hr>
          
          <p><strong>EJEMPLO COMPLETO:</strong></p>
          <div class="table-responsive">
            <table class="table table-sm table-bordered">
              <thead class="table-dark">
                <tr style="font-size: 11px;">
                  <th>AREA_ORGANIZACIONAL</th>
                  <th>CARGO</th>
                  <th>CI</th>
                  <th>NOMBRE_ALUMNO</th>
                  <th>NOMBRE_CURSO</th>
                  <th>CODIGO_CURSO</th>
                  <th>SIGLA</th>
                  <th>FECHA</th>
                  <th>REGIONAL</th>
                </tr>
              </thead>
              <tbody>
                <tr style="font-size: 10px;">
                  <td>Administración</td>
                  <td>Gerente</td>
                  <td>12345678</td>
                  <td>Juan Pérez</td>
                  <td>Excel Avanzado</td>
                  <td>EXC001</td>
                  <td>EA</td>
                  <td>2025-01-15</td>
                  <td>La Paz</td>
                </tr>
              </tbody>
            </table>
          </div>
          
          <p><strong>NOTAS IMPORTANTES:</strong></p>
          <ul class="mb-0">
            <li>Primera fila debe tener los encabezados exactos</li>
            <li>CI, NOMBRE_ALUMNO, NOMBRE_CURSO, CODIGO_CURSO, FECHA son obligatorios</li>
            <li>FECHA formato: YYYY-MM-DD (ej: 2025-01-15)</li>
            <li>Puedes omitir las columnas opcionales si no las tienes</li>
          </ul>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="submit" class="btn btn-success">
          <i class="fas fa-file-excel"></i> Importar
        </button>
      </div>
    </form>
  </div>
</div>
<!-- Modal Exportar -->
<div class="modal fade" id="exportModal" tabindex="-1" aria-labelledby="exportModalLabel" aria-hidden="true">
  <div class="modal-dialog">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">Exportar a Excel</h5>
        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
      </div>
      <div class="modal-body">
        <p>¿Qué datos deseas exportar?</p>
        <div class="form-check mb-2">
          <input class="form-check-input" type="radio" name="exportType" id="exportFiltered" value="filtered" checked>
          <label class="form-check-label" for="exportFiltered">
            <strong>Solo datos filtrados</strong> - Exportar únicamente los registros que se muestran según los filtros aplicados
          </label>
        </div>
        <div class="form-check">
          <input class="form-check-input" type="radio" name="exportType" id="exportAll" value="all">
          <label class="form-check-label" for="exportAll">
            <strong>Toda la base de datos</strong> - Exportar todos los registros sin filtros
          </label>
        </div>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancelar</button>
        <button type="button" class="btn btn-primary" onclick="realizarExportacion()">Exportar</button>
      </div>
    </div>
  </div>
</div>

@push('scripts')
<script>
var table;

// Debounce util — evita disparos por cada tecla
function debounce(func, wait) {
    let timeout;
    return function() {
        const context = this, args = arguments;
        clearTimeout(timeout);
        timeout = setTimeout(function(){ func.apply(context, args); }, wait);
    };
}

$(document).ready(function() {
    // Inicializar DataTable con envío de filtros vía ajax.data
    table = $('#tabla-cursos').DataTable({
        processing: true,
        serverSide: true,
        ajax: {
            url: "{{ route('admin.cursos.data') }}",
            data: function(d) {
                // Enviamos todos los filtros desde los inputs del header
                d.filter_area_organizacional = $('#filter_area_organizacional').val();
                d.filter_cargo = $('#filter_cargo').val();
                d.filter_ci = $('#filter_ci').val();
                d.filter_nombre_alumno = $('#filter_nombre_alumno').val();
                d.filter_nombre_curso = $('#filter_nombre_curso').val();
                d.filter_codigo_curso = $('#filter_codigo_curso').val();
                d.filter_sigla = $('#filter_sigla').val();
                d.filter_fecha = $('#filter_fecha').val();
                d.filter_fecha_nacimiento = $('#filter_fecha_nacimiento').val();
                d.filter_celular = $('#filter_celular').val();
                d.filter_regional = $('#filter_regional').val();
            }
        },
        pageLength: 25,
        order: [[7, 'desc']],
        dom: 'lrtip',
        columns: [
            { data: 'AREA_ORGANIZACIONAL' },
            { data: 'CARGO' },
            { data: 'CI' },
            { data: 'NOMBRE_ALUMNO' },
            { data: 'NOMBRE_CURSO' },
            { data: 'CODIGO_CURSO' },
            { data: 'SIGLA' },
            { data: 'FECHA' },
            { data: 'FECHA_NACIMIENTO' },
            { data: 'CELULAR' },
            { data: 'REGIONAL' },
            {
                data: null,
                orderable: false,
                searchable: false,
                render: function(data, type, row) {
                    return `
                        <a href="/admin/cursos/${row.id}/edit" class="btn btn-sm btn-warning me-1">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form method="POST" action="/admin/cursos/${row.id}" style="display:inline;" onsubmit="return confirm('¿Estás seguro de eliminar este curso?');">
                            <input type="hidden" name="_token" value="{{ csrf_token() }}">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    `;
                }
            }
        ],
        // Evitamos el initComplete original y manejamos los filtros manualmente
        initComplete: function () {
            // Si necesitás lógica extra al terminar la inicialización, la puedes incluir aquí.
        },
        language: {
            // opcional: ajustar textos si lo deseas
        }
    });

    // Listener con debounce para todos los inputs de filtro del thead
    // Seleccionamos específicamente los inputs que tienen id (los tuyos)
    const filterInputs = [
        '#filter_area_organizacional',
        '#filter_cargo',
        '#filter_ci',
        '#filter_nombre_alumno',
        '#filter_nombre_curso',
        '#filter_codigo_curso',
        '#filter_sigla',
        '#filter_fecha',
        '#filter_fecha_nacimiento',
        '#filter_celular',
        '#filter_regional'
    ];

    // Delay recomendado (ms). Puedes probar con 300-500 ms; 400 es buen punto de partida.
    const debounceDelay = 400;

    filterInputs.forEach(function(selector) {
        $(selector).on('keyup change input', debounce(function(e) {
            // Al cambiar un filtro, volver a la página 0 y dibujar
            table.page(0).draw(false);
        }, debounceDelay));
        // También permitir ejecución inmediata al pulsar Enter
        $(selector).on('keypress', function(e) {
            if (e.which === 13) { // Enter
                table.page(0).draw(false);
            }
        });
    });

    // Opcional: limpiar filtros con ESC en cualquier input
    filterInputs.forEach(function(selector) {
        $(selector).on('keydown', function(e){
            if (e.key === 'Escape') {
                $(this).val('');
                table.page(0).draw(false);
            }
        });
    });
});


function realizarExportacion() {
    var exportType = $('input[name="exportType"]:checked').val();
    var filtros = {
        export_type: exportType,
        _token: '{{ csrf_token() }}'
    };

    // Si es exportación filtrada, agregar los filtros actuales
    if (exportType === 'filtered') {
        filtros.filter_area_organizacional = $('#filter_area_organizacional').val();
        filtros.filter_cargo = $('#filter_cargo').val();
        filtros.filter_ci = $('#filter_ci').val();
        filtros.filter_nombre_alumno = $('#filter_nombre_alumno').val();
        filtros.filter_nombre_curso = $('#filter_nombre_curso').val();
        filtros.filter_codigo_curso = $('#filter_codigo_curso').val();
        filtros.filter_sigla = $('#filter_sigla').val();
        filtros.filter_fecha = $('#filter_fecha').val();
        filtros.filter_regional = $('#filter_regional').val();
        filtros.order_column = table.order()[0][0];
        filtros.order_dir = table.order()[0][1];
        filtros.filter_fecha_nacimiento = $('#filter_fecha_nacimiento').val();
filtros.filter_celular = $('#filter_celular').val();

    }

    // Crear formulario y enviar
    var form = $('<form>', {
        'method': 'POST',
        'action': '{{ route("admin.cursos.export") }}',
        'target': '_blank'
    });

    $.each(filtros, function(key, value) {
        form.append($('<input>', {
            'type': 'hidden',
            'name': key,
            'value': value
        }));
    });

    form.appendTo('body').submit().remove();
    
    // Cerrar modal
    $('#exportModal').modal('hide');
}
</script>
@endpush

@endsection