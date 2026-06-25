<?php

use App\Http\Controllers\AiController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\ProductController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| API Routes
|--------------------------------------------------------------------------
| Estas rutas tienen el middleware "api" aplicado automáticamente
| (stateless, throttle:60,1, sin sesión de cookie).
|
| Rutas públicas: búsqueda de productos (no requieren auth).
| Rutas protegidas: carrito y asistente IA (requieren sanctum/auth:api
| o sesión existente vía auth:sanctum). Por ahora usan "auth" de sesión
| para mantener compatibilidad con el frontend Blade actual.
*/

// ─── PÚBLICO ─────────────────────────────────────────────────────────────────
Route::get('/productos/buscar', [ProductController::class, 'search'])->name('products.search');

// ─── REQUIEREN AUTENTICACIÓN ─────────────────────────────────────────────────
Route::middleware('auth')->group(function () {
    // Carrito
    Route::get('/carrito/count', [CartController::class, 'count'])->name('cart.count');

    // Asistente IA
    Route::post('/asistente-salud/mensaje', [AiController::class, 'sendMessage'])->name('ai.message');
    Route::get('/asistente-salud/historial', [AiController::class, 'history'])->name('ai.history');
});
