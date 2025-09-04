<?php

namespace App\Http\Controllers;

use App\Models\Notification;
use App\Models\Report;
use App\Models\User;
use App\Models\Zone;
use Illuminate\Http\Request;

class NotificationController extends Controller
{
    public function index() {
        $notifications = Notification::with(['user', 'report', 'recipient', 'zone'])->get();
        return view('notifications.index', compact('notifications'));
    }

    public function create() {
        $reports = Report::all();
        $users = User::all();
        $zones = Zone::all();
        
        return view('notifications.create', compact('reports', 'users', 'zones'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'report_id' => 'nullable|exists:reports,id',
            'zone_id' => 'nullable|exists:zones,id', 
            'user_id' => 'nullable|exists:users,id',
            'recipient_id' => 'required|exists:users,id',
            'status' => 'required|in:pendiente,enviado,fallido'
        ]);
        
        Notification::create($data);
        return redirect()->route('notifications.index')->with('success', 'Notificación creada exitosamente');
    }

    public function edit(Notification $notification) {
        $reports = Report::all();
        $users = User::all(); 
        $zones = Zone::all();
        
        return view('notifications.edit', compact('notification', 'reports', 'users', 'zones'));
    }

    public function update(Request $request, Notification $notification) {
        $data = $request->validate([
            'report_id' => 'nullable|exists:reports,id',
            'zone_id' => 'nullable|exists:zones,id',
            'user_id' => 'nullable|exists:users,id', 
            'recipient_id' => 'required|exists:users,id',
            'status' => 'required|in:pendiente,enviado,fallido'
        ]);
        
        $notification->update($data);
        return redirect()->route('notifications.index')->with('success', 'Notificación actualizada exitosamente');
    }

    public function destroy(Notification $notification) {
        $notification->delete();
        return redirect()->route('notifications.index')->with('success', 'Notificación eliminada exitosamente');
    }
}