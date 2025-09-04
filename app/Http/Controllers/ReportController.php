<?php

namespace App\Http\Controllers;

use App\Models\Report;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class ReportController extends Controller
{
    // Mostrar todos los reportes
    public function index()
    {
        $reports = Report::all();
        return view('reports.index', compact('reports'));
    }

    // Mostrar formulario de creación
    public function create()
    {
        return view('reports.create');
    }

    // Guardar nuevo reporte
    public function store(Request $request)
    {
        $data = $request->validate([
            'type' => 'required|string|max:255',
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'required|integer'
        ]);

        $data['user_id'] = Auth::id() ?? 1; // Default 1 si no hay auth

        Report::create($data);

        return redirect()->route('reports.index')->with('success', 'Reporte creado correctamente.');
    }

    // Mostrar formulario de edición
    public function edit(Report $report)
    {
        return view('reports.edit', compact('report'));
    }

    // Actualizar reporte
    public function update(Request $request, Report $report)
    {
        $data = $request->validate([
            'type' => 'required|string|max:255',
            'name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'radius' => 'required|integer',
            'resolved' => 'sometimes|boolean' // 'sometimes' para que pueda no enviarse
        ]);

        $report->update($data);

        return redirect()->route('reports.index')->with('success', 'Reporte actualizado correctamente.');
    }

    // Eliminar reporte
    public function destroy(Report $report)
    {
        $report->delete();
        return redirect()->route('reports.index')->with('success', 'Reporte eliminado correctamente.');
    }
}
