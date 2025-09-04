<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Zone extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'latitude',
        'longitude',
        'radius'
    ];

    // Relación con reportes que caen dentro de esta zona
    public function reports() {
        return $this->hasMany(Report::class);
    }
}
