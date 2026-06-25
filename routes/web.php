<?php

use App\Http\Controllers\Admin\AnalysisManualController;
use App\Http\Controllers\Admin\DashboardController as AdminDashboard;
use App\Http\Controllers\Admin\OrderAdminController;
use App\Http\Controllers\Admin\ProductAdminController;
use App\Http\Controllers\Admin\ReportController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\AiController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordResetController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\CartController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\OrderController;
use App\Http\Controllers\PrescriptionController;
use App\Http\Controllers\ProductController;
use App\Http\Controllers\VendorController;
use Illuminate\Support\Facades\Route;

// ─── PÁGINA PRINCIPAL ────────────────────────────────────────────────────────
Route::get('/', fn() => view('welcome'))->name('home');

// ─── AUTENTICACIÓN ───────────────────────────────────────────────────────────
Route::middleware('guest')->group(function () {
    Route::get('/registrarse', [RegisterController::class, 'show'])->name('register');
    Route::post('/registrarse', [RegisterController::class, 'store']);

    Route::get('/iniciar-sesion', [LoginController::class, 'show'])->name('login');
    Route::post('/iniciar-sesion', [LoginController::class, 'authenticate']);

    Route::get('/recuperar-contrasena', [PasswordResetController::class, 'show'])->name('password.request');
    Route::post('/recuperar-contrasena', [PasswordResetController::class, 'send'])->name('password.email');
    Route::get('/restablecer-contrasena/{token}', [PasswordResetController::class, 'reset'])->name('password.reset');
    Route::post('/restablecer-contrasena', [PasswordResetController::class, 'update'])->name('password.update');
});

Route::get('/verificar-email/{token}', [RegisterController::class, 'verifyEmail'])->name('verify-email');
Route::get('/verificar-email', [RegisterController::class, 'verificationNotice'])->name('verification.notice');

Route::post('/cerrar-sesion', [LoginController::class, 'logout'])->name('logout')->middleware('auth');

// ─── CATÁLOGO PÚBLICO ────────────────────────────────────────────────────────
Route::get('/productos', [ProductController::class, 'index'])->name('products.index');
Route::get('/productos/{product}', [ProductController::class, 'show'])->name('products.show');
// /api/productos/buscar → movida a routes/api.php (GET /api/productos/buscar)

// ─── ÁREA DE CLIENTE ─────────────────────────────────────────────────────────
Route::middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Carrito

    Route::get('/carrito', [CartController::class, 'show'])->name('cart.show');
    Route::post('/carrito/agregar', [CartController::class, 'add'])->name('cart.add');
    Route::patch('/carrito/{item}/actualizar', [CartController::class, 'update'])->name('cart.update');
    Route::delete('/carrito/{item}', [CartController::class, 'destroy'])->name('cart.remove');
    Route::post('/carrito/limpiar', [CartController::class, 'clear'])->name('cart.clear');
    // /api/carrito/count → movida a routes/api.php (GET /api/carrito/count)

    // Pedidos
    Route::get('/mis-pedidos', [OrderController::class, 'myOrders'])->name('orders.my-orders');
    Route::get('/pedidos/{order}', [OrderController::class, 'show'])->name('orders.show');
    Route::get('/checkout', [OrderController::class, 'checkout'])->name('checkout');
    Route::post('/checkout', [OrderController::class, 'store'])->name('order.store');

    // Pagos (modo demo)
    Route::get('/pago/preferencia/{order}', [OrderController::class, 'createPaymentPreference'])->name('payment.preference');
    Route::get('/pago/demo/{order}', [OrderController::class, 'showDemoPayment'])->name('payment.demo');
    Route::post('/pago/demo/{order}', [OrderController::class, 'processDemoPayment'])->name('payment.demo.process');
    Route::get('/pago/exito', [OrderController::class, 'paymentSuccess'])->name('payment.success');
    Route::get('/pago/fallo', [OrderController::class, 'paymentFailed'])->name('payment.failed');
    Route::get('/pago/pendiente', [OrderController::class, 'paymentPending'])->name('payment.pending');

    // Boleta / Factura
    Route::get('/pedidos/{order}/boleta', [OrderController::class, 'printBoleta'])->name('orders.boleta');

    // Recetas
    Route::get('/recetas', [PrescriptionController::class, 'index'])->name('prescriptions.index');
    Route::get('/recetas/subir', [PrescriptionController::class, 'upload'])->name('prescriptions.upload');
    Route::post('/recetas', [PrescriptionController::class, 'store'])->name('prescriptions.store');
    Route::get('/recetas/{prescription}', [PrescriptionController::class, 'show'])->name('prescriptions.show');

    // Asistente IA (vista)
    Route::get('/asistente-salud', [AiController::class, 'chat'])->name('ai.chat');
    // /api/asistente-salud/mensaje y /historial → movidas a routes/api.php
});

// ─── REPARTIDOR ──────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:repartidor,admin'])->group(function () {
    Route::get('/entregas-del-dia', [DeliveryController::class, 'todayAssignments'])->name('deliveries.today');
    Route::patch('/entregas/{delivery}/marcar-entregado', [DeliveryController::class, 'markDelivered'])->name('deliveries.mark-delivered');
    Route::post('/entregas/{delivery}/foto-confirmacion', [DeliveryController::class, 'uploadConfirmationPhoto'])->name('deliveries.confirm-photo');
    Route::patch('/entregas/{delivery}/calificar', [DeliveryController::class, 'rate'])->name('deliveries.rate');
});

// ─── VENDEDOR ─────────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:vendedor,admin'])->prefix('vendedor')->name('vendor.')->group(function () {
    Route::get('/recetas-pendientes', [VendorController::class, 'pendingPrescriptions'])->name('prescriptions');
    Route::patch('/recetas/{prescription}/validar', [VendorController::class, 'validatePrescription'])->name('validate-prescription');
    Route::get('/entregas-pendientes', [VendorController::class, 'pendingDeliveries'])->name('deliveries');
    Route::post('/entregas/asignar', [VendorController::class, 'assignDelivery'])->name('assign-delivery');
});

// ─── ADMINISTRADOR ────────────────────────────────────────────────────────────
Route::middleware(['auth', 'role:admin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/dashboard', [AdminDashboard::class, 'index'])->name('dashboard');
    Route::get('/reportes', [ReportController::class, 'index'])->name('reports');

    // Productos
    Route::get('/productos', [ProductAdminController::class, 'index'])->name('products.index');
    Route::get('/productos/crear', [ProductAdminController::class, 'create'])->name('products.create');
    Route::post('/productos', [ProductAdminController::class, 'store'])->name('products.store');
    Route::get('/productos/{product}/editar', [ProductAdminController::class, 'edit'])->name('products.edit');
    Route::patch('/productos/{product}', [ProductAdminController::class, 'update'])->name('products.update');
    Route::delete('/productos/{product}', [ProductAdminController::class, 'destroy'])->name('products.destroy');
    Route::post('/productos/{product}/lote', [ProductAdminController::class, 'addLot'])->name('products.lot');

    // Pedidos
    Route::get('/pedidos', [OrderAdminController::class, 'index'])->name('orders.index');
    Route::post('/pedidos/analizar-bulk', [OrderAdminController::class, 'bulkAnalyze'])->name('orders.analyze-bulk');
    Route::get('/pedidos/{order}', [OrderAdminController::class, 'show'])->name('orders.show');
    Route::patch('/pedidos/{order}/estado', [OrderAdminController::class, 'updateStatus'])->name('orders.status');
    Route::post('/pedidos/{order}/asignar-repartidor', [OrderAdminController::class, 'assignDelivery'])->name('orders.assign');
    Route::post('/pedidos/{order}/analizar', [OrderAdminController::class, 'triggerAnalysis'])->name('orders.analyze');
    Route::get('/pedidos/{order}/status-check', [OrderAdminController::class, 'statusCheck'])->name('orders.status-check');

    // Análisis Manual IA
    Route::get('/analisis-manual', [AnalysisManualController::class, 'index'])->name('analysis.index');
    Route::post('/analisis-manual/upload', [AnalysisManualController::class, 'upload'])->name('analysis.upload');
    Route::get('/analisis-manual/{analysis}', [AnalysisManualController::class, 'show'])->name('analysis.show');
    Route::get('/analisis-manual/{analysis}/download', [AnalysisManualController::class, 'download'])->name('analysis.download');

    // Usuarios
    Route::get('/usuarios', [UserAdminController::class, 'index'])->name('users.index');
    Route::get('/usuarios/{user}', [UserAdminController::class, 'show'])->name('users.show');
    Route::patch('/usuarios/{user}', [UserAdminController::class, 'update'])->name('users.update');
    Route::post('/usuarios/{user}/suspender', [UserAdminController::class, 'suspend'])->name('users.suspend');
    Route::post('/usuarios/{user}/reactivar', [UserAdminController::class, 'activate'])->name('users.activate');
    Route::post('/usuarios/invitar', [UserAdminController::class, 'sendInvite'])->name('users.invite');
});

// ─── WEBHOOKS (sin auth) ──────────────────────────────────────────────────────
Route::post('/webhook/mercadopago', [OrderController::class, 'handlePaymentWebhook'])
    ->name('webhook.mercadopago')
    ->withoutMiddleware([\App\Http\Middleware\VerifyCsrfToken::class]);
