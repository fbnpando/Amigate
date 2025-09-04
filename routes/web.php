<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ReportController;
use App\Http\Controllers\ZoneController;
use App\Http\Controllers\NotificationController;
use App\Http\Controllers\CommentController;

// Página principal → redirige al índice de reportes
Route::get('/', function () {
    return redirect()->route('reports.index'); // Redirige a la vista correcta
});

// CRUD
Route::resource('reports', ReportController::class);
Route::resource('zones', ZoneController::class);
Route::resource('notifications', NotificationController::class);
Route::resource('comments', CommentController::class);

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
