<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TurnoController;

// Pantalla cliente (sacar turno)
Route::get('/', function () {
    return view('cliente');
});

// Crear turno
Route::post('/turno/crear/{tipo}', [TurnoController::class, 'crear']);

// Llamar siguiente turno
Route::post('/turno/llamar/{tipo}', [TurnoController::class, 'llamarSiguiente']);

// Marcar turno como atendido
Route::post('/turno/atender/{tipo}', [TurnoController::class, 'atender']);

// Consultas de estado
Route::get('/turno/actual/{tipo}', [TurnoController::class, 'turnoActual']);
Route::get('/turno/pendientes/{tipo}', [TurnoController::class, 'pendientes']);

// Ticket
Route::get('/ticket/{turno}', function ($turno) {
    return view('ticket', ['turno' => $turno]);
});

// Pantalla TV
Route::get('/tv', function () {
    return view('tv');
});

// Endpoints lectura para TV
Route::get('/api/turno/actual', [TurnoController::class, 'actual']);
Route::get('/api/turno/ultimos', [TurnoController::class, 'ultimos']);

// Cartel
Route::get('/cartel', function () {
    return view('cartel');
});

// Admin — solo una ruta (corregido duplicado)
Route::get('/admin', [TurnoController::class, 'admin']);

// Endpoint unificado para la TV (un solo fetch en vez de 6)
Route::get('/api/tv/estado', [\App\Http\Controllers\TurnoController::class, 'estadoTV']);