@extends('layouts.app')

@section('content')
<h1>Editar Notificación</h1>

<form action="{{ route('notifications.update', $notification->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Reporte</label>
        <select name="report_id" class="form-control" required>
            @foreach($reports as $report)
                <option value="{{ $report->id }}" {{ $notification->report_id == $report->id ? 'selected' : '' }}>{{ $report->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Usuario</label>
        <select name="user_id" class="form-control" required>
            @foreach($users as $user)
                <option value="{{ $user->id }}" {{ $notification->user_id == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
            @endforeach
        </select>
    </div>
    <div class="mb-3">
        <label>Mensaje</label>
        <textarea name="message" class="form-control" required>{{ $notification->message }}</textarea>
    </div>
    <div class="mb-3">
        <label>Estado</label>
        <select name="status" class="form-control" required>
            <option value="pendiente" {{ $notification->status == 'pendiente' ? 'selected' : '' }}>Pendiente</option>
            <option value="enviado" {{ $notification->status == 'enviado' ? 'selected' : '' }}>Enviado</option>
            <option value="leído" {{ $notification->status == 'leído' ? 'selected' : '' }}>Leído</option>
        </select>
    </div>
    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="{{ route('notifications.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
