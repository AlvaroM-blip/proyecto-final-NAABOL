<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>@yield('title', 'Panel de Administración')</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/fixedcolumns/4.3.0/css/fixedColumns.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <style>
        body { overflow-x: hidden; }
        #sidebar { height: 100vh; position: fixed; width: 220px; background-color: #343a40; padding-top: 20px; }
        #sidebar a { color: #fff; display: block; padding: 10px; text-decoration: none; }
        #sidebar a:hover { background-color: #495057; }
        #sidebar .collapse.show { background-color: #495057; }
        #content { margin-left: 220px; padding: 20px; }
    </style>

    @php
        // Variables de sesión globales para el layout
        $isSupervisor = session('admin_role') === 'Supervisor';
        $adminRegional = session('admin_regional') ?? null;

        // Mapear nombres de session => rutas y label (ajusta si tus session names cambian)
        $regionalRoutes = [
            'REGIONAL LA PAZ' => ['route' => 'admin.regional.lapaz', 'label' => 'La Paz'],
            'REGIONAL SANTA CRUZ' => ['route' => 'admin.regional.santacruz', 'label' => 'Santa Cruz'],
            'REGIONAL COCHABAMBA' => ['route' => 'admin.regional.cochabamba', 'label' => 'Cochabamba'],
            'REGIONAL BENI' => ['route' => 'admin.regional.beni', 'label' => 'Beni'],
        ];
    @endphp

    <!-- Exponer variables al JS globalmente -->
    <script>
        window.isSupervisor = @json($isSupervisor);
        window.adminRegional = @json($adminRegional);
        window.regionalRoutes = @json($regionalRoutes);
    </script>
</head>
<body>
    <div id="sidebar">
        <h4 class="text-center text-white mb-4">
            <a class="navbar-brand d-flex align-items-center" href="{{ route('admin.dashboard') }}">
                <img src="{{ asset('images/LOGO NAABOL.jpg') }}" alt="Principal" class="rounded-circle me-2" style="width:70px; height:70px; object-fit:cover;">
                <span>Principal</span>
            </a>
        </h4>

        {{-- Si es supervisor, mostramos menú mínimo (regional asignada + cerrar sesión + logo) --}}
        @if($isSupervisor)
            @if(isset($regionalRoutes[$adminRegional]))
                <a href="{{ route($regionalRoutes[$adminRegional]['route']) }}" class="nav-link">
                    <i class="fas fa-map-marker-alt"></i> Regional {{ $regionalRoutes[$adminRegional]['label'] }}
                </a>
            @else
                {{-- Fallback: si no hay regional, mostrar solo dashboard --}}
                <a href="{{ route('admin.dashboard') }}" class="nav-link">
                    <i class="fas fa-tachometer-alt"></i> Dashboard
                </a>
            @endif

            <a href="{{ route('admin.logout') }}" class="nav-link text-danger mt-4">
                <i class="fas fa-sign-out-alt"></i> Cerrar sesión
            </a>

        @else
            {{-- Usuario admin normal: menú completo --}}
            <a href="{{ route('admin.cursos') }}" class="nav-link">
                <i class="fas fa-book"></i> Gestionar Cursos
            </a>

            <div class="accordion accordion-flush" id="accordionSidebar">
                <div class="accordion-item bg-transparent border-0">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-transparent text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseRegional" aria-expanded="false">
                            Regionales
                        </button>
                    </h2>
                    <div id="collapseRegional" class="accordion-collapse collapse {{ request()->is('admin/regional/*') ? 'show' : '' }}">
                        <div class="accordion-body p-0">
                            <a href="{{ route('admin.regional.lapaz') }}" class="nav-link">La Paz</a>
                            <a href="{{ route('admin.regional.santacruz') }}" class="nav-link">Santa Cruz</a>
                            <a href="{{ route('admin.regional.cochabamba') }}" class="nav-link">Cochabamba</a>
                            <a href="{{ route('admin.regional.beni') }}" class="nav-link">Beni</a>
                        </div>
                    </div>
                </div>

                <div class="accordion-item bg-transparent border-0">
                    <h2 class="accordion-header">
                        <button class="accordion-button collapsed bg-transparent text-white" type="button" data-bs-toggle="collapse" data-bs-target="#collapseNotificaciones" aria-expanded="false">
                            Notificaciones
                        </button>
                    </h2>
                    <div id="collapseNotificaciones" class="accordion-collapse collapse {{ request()->is('admin/notificaciones/*') ? 'show' : '' }}">
                        <div class="accordion-body p-0">
                            <a href="{{ route('admin.notificaciones.3meses') }}" class="nav-link">Cursos por vencer en 3 meses</a>
                            <a href="{{ route('admin.notificaciones.6meses') }}" class="nav-link">Cursos por vencer en 6 meses</a>
                            <a href="{{ route('admin.notificaciones.vencidos') }}" class="nav-link">Cursos vencidos</a>
                        </div>
                    </div>
                </div>
            </div>

            <a href="{{ route('admin.logout') }}" class="nav-link text-danger mt-4">
                <i class="fas fa-sign-out-alt"></i> Cerrar sesión
            </a>
        @endif

    </div>

    <div id="content">
        @yield('content')
    </div>

    {{-- Scripts comunes --}}
    <script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
    <script src="https://cdn.datatables.net/fixedcolumns/4.3.0/js/dataTables.fixedColumns.min.js"></script>

    {{-- Fallback JS para ocultar botones dinámicos si hiciera falta (no sustituye lo del blade) --}}
    <script>
        (function(){
            if (window.isSupervisor) {
                // oculta elementos que por descuido se muestren
                $(document).on('ready turbolinks:load DOMContentLoaded', function(){
                    $('.btn-add-area').closest('li').hide();
                    // textos exactos en botones para mayor robustez
                    $('button').filter(function(){ return $(this).text().trim().includes('Configurar Códigos'); }).hide();
                    $('button').filter(function(){ return $(this).text().trim().includes('Configurar Cargos'); }).hide();
                    // ocultar pestaña gestión en modal
                    $('#tab-manage-areas').closest('li').hide();
                });
            }
        })();
    </script>

    @stack('scripts')
</body>
</html>

