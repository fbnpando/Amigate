<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

// Report.php
class Report extends Model
{
    protected $fillable = ['user_id','type','name','description','latitude','longitude','radius','resolved'];

    public function comments() {
        return $this->hasMany(Comment::class);
    }

    public function notifications() {
        return $this->hasMany(Notification::class);
    }
}
