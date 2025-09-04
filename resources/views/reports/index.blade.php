@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Lista de Reportes</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <a href="{{ route('reports.create') }}" class="btn btn-primary mb-3">Crear Reporte</a>

    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Tipo</th>
                <th>Nombre</th>
                <th>Descripción</th>
                <th>Latitud</th>
                <th>Longitud</th>
                <th>Radio</th>
                <th>Acciones</th>
            </tr>
        </thead>
        <tbody>
            @foreach($reports as $report)
                <tr>
                    <td>{{ $report->id }}</td>
                    <td>{{ $report->type }}</td>
                    <td>{{ $report->name }}</td>
                    <td>{{ $report->description }}</td>
                    <td>{{ $report->latitude }}</td>
                    <td>{{ $report->longitude }}</td>
                    <td>{{ $report->radius }}</td>
                    <td>
                        <a href="{{ route('reports.edit', $report) }}" class="btn btn-sm btn-warning">Editar</a>
                        <form action="{{ route('reports.destroy', $report) }}" method="POST" style="display:inline-block">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger" onclick="return confirm('¿Eliminar?')">Eliminar</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection
