@extends('layouts.app')

@section('content')
<h1>Editar Zona</h1>

<form action="{{ route('zones.update', $zone->id) }}" method="POST">
    @csrf
    @method('PUT')
    <div class="mb-3">
        <label>Nombre</label>
        <input type="text" name="name" value="{{ $zone->name }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Latitud</label>
        <input type="number" step="any" name="latitude" value="{{ $zone->latitude }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Longitud</label>
        <input type="number" step="any" name="longitude" value="{{ $zone->longitude }}" class="form-control" required>
    </div>
    <div class="mb-3">
        <label>Radio</label>
        <input type="number" name="radius" value="{{ $zone->radius }}" class="form-control" required>
    </div>
    <button type="submit" class="btn btn-success">Actualizar</button>
    <a href="{{ route('zones.index') }}" class="btn btn-secondary">Cancelar</a>
</form>
@endsection
