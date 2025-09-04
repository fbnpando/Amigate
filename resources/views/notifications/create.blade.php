@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Crear Notificación</h1>

    <form action="{{ route('notifications.store') }}" method="POST">
        @csrf
        
        <div class="mb-3">
            <label>Reporte</label>
            <select name="report_id" class="form-control">
                <option value="">Selecciona un reporte (opcional)</option>
                @foreach($reports as $report)
                    <option value="{{ $report->id }}">{{ $report->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Zona</label>
            <select name="zone_id" class="form-control">
                <option value="">Selecciona una zona (opcional)</option>
                @foreach($zones as $zone)
                    <option value="{{ $zone->id }}">{{ $zone->name ?? 'Zona #' . $zone->id }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Usuario que envía</label>
            <select name="user_id" class="form-control">
                <option value="">Selecciona usuario emisor (opcional)</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Destinatario *</label>
            <select name="recipient_id" class="form-control" required>
                <option value="">Selecciona un destinatario</option>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label>Estado</label>
            <select name="status" class="form-control" required>
                <option value="pendiente">Pendiente</option>
                <option value="enviado">Enviado</option>
                <option value="fallido">Fallido</option>
            </select>
        </div>

        <button type="submit" class="btn btn-success">Guardar</button>
        <a href="{{ route('notifications.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
</div>
@endsection