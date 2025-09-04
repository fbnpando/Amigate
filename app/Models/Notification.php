<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Notification extends Model
{
    protected $fillable = [
        'user_id',        // Usuario que envía (opcional)
        'recipient_id',   // Usuario que recibe (requerido)
        'report_id',      // Reporte relacionado (opcional)
        'zone_id',        // Zona relacionada (opcional)
        'status'          // Estado: pendiente, enviado, fallido
    ];

    // Usuario que envía la notificación
    public function user()
    {
        return $this->belongsTo(User::class, 'user_id');
    }

    // Usuario que recibe la notificación
    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    // Reporte relacionado
    public function report()
    {
        return $this->belongsTo(Report::class);
    }

    // Zona relacionada
    public function zone()
    {
        return $this->belongsTo(Zone::class);
    }
}