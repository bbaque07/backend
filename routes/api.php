<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ParqueaderoController;
use App\Http\Controllers\EspacioController;
use App\Http\Controllers\TarifaController;
use App\Http\Controllers\ReservaController;
use App\Http\Controllers\UsuarioController;


Route::get('/user', function (Request $request) {
    return $request->user();
})->middleware('auth:sanctum');

Route::post('/register', [AuthController::class, 'register']);
Route::post('/login', [AuthController::class, 'login']);

Route::middleware('auth:sanctum')->group(function () {
    // Perfil usuario
    Route::get('/perfil', [AuthController::class, 'getProfile']);
    Route::put('/perfil', [AuthController::class, 'updateProfile']);
});

Route::middleware('auth:sanctum')->group(function () {
    Route::get('/parqueaderos', [ParqueaderoController::class, 'index']);
    Route::get('/parqueaderos/todos', [ParqueaderoController::class, 'indexTodos']);
    Route::post('/parqueaderos', [ParqueaderoController::class, 'store']);
    Route::put('/parqueaderos/{id}', [ParqueaderoController::class, 'update']);
    Route::delete('/parqueaderos/{id}', [ParqueaderoController::class, 'destroy']);

    Route::get('/parqueaderos/{parqueadero}/espacios', [EspacioController::class, 'index']); // 🔥 ESTA ES LA QUE FALTABA
    Route::post('/parqueaderos/{parqueadero}/espacios', [EspacioController::class, 'store']);
    Route::put('/espacios/{id}', [EspacioController::class, 'update']);
    Route::delete('/espacios/{id}', [EspacioController::class, 'destroy']);

    
    Route::get('/parqueaderos/{id}/tarifas', [TarifaController::class, 'index']);
    Route::post('/parqueaderos/{id}/tarifas', [TarifaController::class, 'store']);
    Route::put('/tarifas/{id}', [TarifaController::class, 'update']);
    Route::delete('/tarifas/{id}', [TarifaController::class, 'destroy']);
    Route::patch('/tarifas/{id}/estado', [TarifaController::class, 'toggleEstado']);

});

Route::middleware('auth:sanctum')->group(function () {
    Route::post('/reservas', [ReservaController::class, 'store']);
    Route::get('/mis-reservas', [ReservaController::class, 'indexUsuario']);
    Route::patch('/reservas/{id}/pagar', [ReservaController::class, 'pagar']);
    Route::get('/parqueaderos-publico', [ParqueaderoController::class, 'indexPublico']);

});


Route::middleware('auth:sanctum')->group(function () {
    Route::get('/usuarios', [UsuarioController::class, 'index']);
    Route::post('/usuarios', [UsuarioController::class, 'store']);
    Route::put('/usuarios/{id}', [UsuarioController::class, 'update']);
    Route::delete('/usuarios/{id}', [UsuarioController::class, 'destroy']);
});


