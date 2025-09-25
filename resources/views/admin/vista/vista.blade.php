@extends('admin.layout')

@section('contenido')
    <div class="container mt-4">
        <h2 class="mb-4">Área <strong>{{ strtoupper($area) }}</strong> – Regional <strong>{{ strtoupper($regional) }}</strong></h2>

        @forelse ($alumnosFiltrados as $data)
            <div class="card mb-3">
                <div class="card-header bg-primary text-white">
                    {{ $data['usuario']->NOMBRE }} (CI: {{ $data['usuario']->CI }})
                </div>
                <div class="card-body">
                    <ul class="list-group">
                        @foreach ($data['cursos'] as $curso)
                            <li class="list-group-item">
                                {{ $curso->NOMBRE_CURSO }} – {{ \Carbon\Carbon::parse($curso->FECHA)->format('d/m/Y') }}
                                <br><small>{{ $curso->CODIGO_CURSO }}</small>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        @empty
            <div class="alert alert-warning">No se encontraron alumnos en esta área.</div>
        @endforelse
    </div>
@endsection
