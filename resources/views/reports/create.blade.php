@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Crear Reporte</h1>

    <form action="{{ route('reports.store') }}" method="POST">
        @csrf
        <div class="mb-3">
            <label>Tipo</label>
            <input type="text" name="type" class="form-control">
        </div>
        <div class="mb-3">
            <label>Nombre</label>
            <input type="text" name="name" class="form-control">
        </div>
        <div class="mb-3">
            <label>Latitud</label>
            <input type="number" step="any" name="latitude" class="form-control">
        </div>
        <div class="mb-3">
            <label>Longitud</label>
            <input type="number" step="any" name="longitude" class="form-control">
        </div>
        <div class="mb-3">
            <label>Radio</label>
            <input type="number" name="radius" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Guardar</button>
    </form>
</div>
@endsection
