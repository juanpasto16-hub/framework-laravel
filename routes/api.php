<?php

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\LibroApiController;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Rutas públicas para acceder a los libros
*/

// Ruta principal
Route::get('/', function () {
    return response()->json([
        'message' => 'Bienvenido a BiblioWeb API',
        'version' => '1.0',
        'endpoints' => [
            'GET /api/libros' => 'Listar todos los libros',
            'GET /api/libros/{id}' => 'Obtener un libro específico',
            'GET /api/libros/categoria/{categoria}' => 'Buscar libros por categoría',
            'GET /api/libros/autor/{autor}' => 'Buscar libros por autor',
        ]
    ]);
});

// Rutas públicas de libros (sin autenticación)
Route::prefix('libros')->group(function () {
    Route::get('/', [LibroApiController::class, 'index']);
    Route::get('/{id}', [LibroApiController::class, 'show']);
    Route::get('/categoria/{categoria}', [LibroApiController::class, 'porCategoria']);
    Route::get('/autor/{autor}', [LibroApiController::class, 'porAutor']);
});