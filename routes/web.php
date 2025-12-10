<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\LibroController;
use App\Http\Controllers\UserController;

// Ruta principal
Route::get('/', function () {
    return redirect('login');
});

// Rutas de autenticación (públicas)
Route::middleware('guest')->group(function () {
    Route::get('login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('login', [AuthController::class, 'login']);
    Route::get('register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('register', [AuthController::class, 'register']);
});

// Rutas protegidas (requieren autenticación)
Route::middleware('auth')->group(function () {
    Route::post('logout', [AuthController::class, 'logout'])->name('logout');
    
    // Rutas de libros
    Route::resource('libros', LibroController::class);
    Route::get('libros/{id}/download', [LibroController::class, 'downloadPdf'])->name('libros.download');
    
    // Rutas de perfil (para todos los usuarios)
    Route::get('profile', [UserController::class, 'profile'])->name('users.profile');
    Route::post('profile/update', [UserController::class, 'updateProfile'])->name('users.updateProfile');
    
    // Rutas de usuarios (solo admin)
    Route::middleware('admin')->group(function () {
        Route::resource('users', UserController::class);
    });
});