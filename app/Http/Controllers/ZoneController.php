<?php

namespace App\Http\Controllers;

use App\Models\Zone;
use Illuminate\Http\Request;

class ZoneController extends Controller
{
    public function index()
    {
        $zones = Zone::orderBy('created_at', 'desc')->get();
        return view('zones.index', compact('zones'));
    }

    public function create()
    {
        return view('zones.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius' => 'required|integer|min:1'
        ]);

        Zone::create($data);
        
        return redirect()->route('zones.index')
                        ->with('success', 'Zona creada exitosamente');
    }

    public function edit(Zone $zone)
    {
        return view('zones.edit', compact('zone'));
    }

    public function update(Request $request, Zone $zone)
    {
        $data = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'radius' => 'required|integer|min:1'
        ]);

        $zone->update($data);
        
        return redirect()->route('zones.index')
                        ->with('success', 'Zona actualizada exitosamente');
    }

    public function destroy(Zone $zone)
    {
        $zone->delete();
        
        return redirect()->route('zones.index')
                        ->with('success', 'Zona eliminada exitosamente');
    }
}