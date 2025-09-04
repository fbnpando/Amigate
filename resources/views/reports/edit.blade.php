@extends('layouts.app')

@section('content')
<h1>Editar Reporte</h1>
<form action="{{ route('reports.update', $report->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Tipo</label>
        <input type="text" name="type" value="{{ $report->type }}" class="form-control">
    </div>
    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="name" value="{{ $report->name }}" class="form-control">
    </div>
    <div class="mb-3">
        <label>Descripción</label>
        <textarea name="description" class="form-control">{{ $report->description }}</textarea>
    </div>
    <div class="mb-3">
        <label>Latitud</label>
        <input type="number" step="any" name="latitude" value="{{ $report->latitude }}" class="form-control">
    </div>
    <div class="mb-3">
        <label>Longitud</label>
        <input type="number" step="any" name="longitude" value="{{ $report->longitude }}" class="form-control">
    </div>
    <div class="mb-3">
        <label>Radio</label>
        <input type="number" name="radius" value="{{ $report->radius }}" class="form-control">
    </div>
    <div class="mb-3 form-check">
        <input type="checkbox" name="resolved" class="form-check-input" {{ $report->resolved ? 'checked' : '' }}>
        <label class="form-check-label">Resuelto</label>
    </div>
    <button type="submit" class="btn btn-success">Actualizar</button>
</form>
@endsection
