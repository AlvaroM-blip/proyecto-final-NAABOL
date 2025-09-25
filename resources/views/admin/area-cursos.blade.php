@extends('admin.layout')

@section('content')
<div class="container mt-4">
    <h3>📍 Regional: {{ ucfirst($regional) }} — Área: {{ strtoupper($area) }}</h3>

    @if($cursos->isEmpty())
        <div class="alert alert-warning mt-4">No hay cursos registrados para esta combinación.</div>
    @else
    <div class="table-responsive mt-4">
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>CI</th>
                    <th>Nombre</th>
                    <th>Código Curso</th>
                    <th>Nombre Curso</th>
                    <th>Sigla</th>
                    <th>Fecha</th>
                </tr>
            </thead>
            <tbody>
                @foreach($cursos as $curso)
                <tr>
                    <td>{{ $curso->CI }}</td>
                    <td>{{ $curso->NOMBRE }}</td>
                    <td>{{ $curso->CODIGO_CURSO }}</td>
                    <td>{{ $curso->NOMBRE_CURSO }}</td>
                    <td>{{ $curso->SIGLA }}</td>
                    <td>{{ $curso->FECHA }}</td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>
    @endif

    <a href="{{ route('admin.cursos') }}" class="btn btn-secondary mt-3">⬅ Volver</a>
</div>
@endsection
