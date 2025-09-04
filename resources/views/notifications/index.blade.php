@extends('layouts.app')

@section('content')
<h1>Notificaciones</h1>
<a href="{{ route('notifications.create') }}" class="btn btn-primary mb-3">Nueva Notificación</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Reporte</th>
            <th>Usuario</th>
            <th>Mensaje</th>
            <th>Estado</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($notifications as $notification)
        <tr>
            <td>{{ $notification->id }}</td>
            <td>{{ $notification->report->name ?? 'N/A' }}</td>
            <td>{{ $notification->user->name ?? 'N/A' }}</td>
            <td>{{ $notification->message }}</td>
            <td>{{ $notification->status }}</td>
            <td>
                <a href="{{ route('notifications.edit', $notification->id) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('notifications.destroy', $notification->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Eliminar esta notificación?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
