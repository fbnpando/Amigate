@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Zonas</h1>
        <a href="{{ route('zones.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nueva Zona
        </a>
    </div>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <div class="card">
        <div class="card-body">
            @if(isset($zones) && $zones->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead>
                            <tr>
                                <th>ID</th>
                                <th>Nombre</th>
                                <th>Descripción</th>
                                <th>Latitud</th>
                                <th>Longitud</th>
                                <th>Radio</th>
                                <th>Activa</th>
                                <th>Fecha Creación</th>
                                <th>Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($zones as $zone)
                                <tr>
                                    <td>{{ $zone->id }}</td>
                                    <td>{{ $zone->name ?? 'Sin nombre' }}</td>
                                    <td>{{ Str::limit($zone->description ?? 'Sin descripción', 50) }}</td>
                                    <td>{{ $zone->latitude ?? 'N/A' }}</td>
                                    <td>{{ $zone->longitude ?? 'N/A' }}</td>
                                    <td>{{ $zone->radius ?? 'N/A' }} m</td>
                                    <td>
                                        <span class="badge bg-{{ ($zone->active ?? true) ? 'success' : 'secondary' }}">
                                            {{ ($zone->active ?? true) ? 'Activa' : 'Inactiva' }}
                                        </span>
                                    </td>
                                    <td>{{ $zone->created_at ? $zone->created_at->format('d/m/Y H:i') : 'N/A' }}</td>
                                    <td>
                                        <div class="btn-group" role="group">
                                            <a href="{{ route('zones.edit', $zone) }}" class="btn btn-sm btn-warning">
                                                <i class="fas fa-edit"></i> Editar
                                            </a>
                                            <form action="{{ route('zones.destroy', $zone) }}" method="POST" style="display: inline;" 
                                                  onsubmit="return confirm('¿Estás seguro de eliminar esta zona?')">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-sm btn-danger">
                                                    <i class="fas fa-trash"></i> Eliminar
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <div class="text-center py-5">
                    <i class="fas fa-map-marker-alt fa-3x text-muted mb-3"></i>
                    <h4>No hay zonas registradas</h4>
                    <p class="text-muted">Crea tu primera zona para comenzar.</p>
                    <a href="{{ route('zones.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Crear Primera Zona
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection