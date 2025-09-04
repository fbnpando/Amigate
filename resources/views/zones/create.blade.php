@extends('layouts.app')

@section('content')
<h1>Crear Zona</h1>

<form action="{{ route('zones.store') }}" method="POST">
    @csrf
    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="name" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Latitud</label>
        <input type="number" step="any" name="latitude" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Longitud</label>
        <input type="number" step="any" name="longitude" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Radio</label>
        <input type="number" name="radius" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Guardar</button>
    <a href="{{ route('zones.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
