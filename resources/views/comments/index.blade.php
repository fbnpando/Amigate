@extends('layouts.app')

@section('content')
<h1>Comentarios</h1>
<a href="{{ route('comments.create') }}" class="btn btn-primary mb-3">Nuevo Comentario</a>

<table class="table table-bordered">
    <thead>
        <tr>
            <th>ID</th>
            <th>Reporte</th>
            <th>Usuario</th>
            <th>Mensaje</th>
            <th>Acciones</th>
        </tr>
    </thead>
    <tbody>
        @foreach($comments as $comment)
        <tr>
            <td>{{ $comment->id }}</td>
            <td>{{ $comment->report->name ?? 'N/A' }}</td>
            <td>{{ $comment->user->name ?? 'N/A' }}</td>
            <td>{{ $comment->message }}</td>
            <td>
                <a href="{{ route('comments.edit', $comment->id) }}" class="btn btn-warning btn-sm">Editar</a>
                <form action="{{ route('comments.destroy', $comment->id) }}" method="POST" class="d-inline">
                    @csrf
                    @method('DELETE')
                    <button class="btn btn-danger btn-sm" onclick="return confirm('Eliminar este comentario?')">Eliminar</button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>
@endsection
