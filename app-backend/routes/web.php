<?php

use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\DataTransferController;
use App\Http\Controllers\Admin\DocumentationController;
use App\Http\Controllers\Admin\ProductKitAdminController;
use App\Http\Controllers\Admin\ProfileController;
use App\Http\Controllers\Admin\SolutionPackageAdminController;
use App\Http\Controllers\Admin\UserAdminController;
use App\Http\Controllers\Auth\ForgotPasswordController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\QuoteLeadController;
use Illuminate\Support\Facades\Route;

// 1. Rutas Públicas (Con Rate Limiting para evitar SPAM de cotizaciones)
Route::get('/', [HomeController::class, 'index'])->name('home');
Route::post('/api/quote-leads', [QuoteLeadController::class, 'store'])
    ->middleware('throttle:15,1')
    ->name('quote-leads.store');

// 2. Autenticación (Login protegido contra ataques de fuerza bruta: máx 5 intentos por minuto)
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login'])
    ->middleware('throttle:5,1')
    ->name('login.post');

// Recuperación de contraseña para el enlace "¿Olvidaste tu contraseña?" del login
Route::get('/forgot-password', [ForgotPasswordController::class, 'show'])->name('password.request');
Route::post('/forgot-password', [ForgotPasswordController::class, 'store'])->name('password.email');
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

// 3. Módulo Administrativo Protegido con Middleware 'auth' y 'no-cache'
// El middleware 'no-cache' impide que al dar clic en 'Atrás' en el navegador se muestren páginas en caché tras cerrar sesión
Route::prefix('admin')->name('admin.')->middleware(['auth', 'no-cache', 'role:admin,empleado'])->group(function () {
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::resource('kits', ProductKitAdminController::class)
        ->middlewareFor(['index', 'show'], 'role:admin,empleado')
        ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'role:admin');

    // Soluciones a tu Medida: CRUD de Paquetes de Instalación y Equipamiento
    Route::resource('paquetes', SolutionPackageAdminController::class)
        ->parameters(['paquetes' => 'paquete'])
        ->except(['show'])
        ->middlewareFor(['index'], 'role:admin,empleado')
        ->middlewareFor(['create', 'store', 'edit', 'update', 'destroy'], 'role:admin');

    // Gestión de Usuarios y Roles (solo Administradores)
    Route::resource('usuarios', UserAdminController::class)
        ->parameters(['usuarios' => 'usuario'])
        ->except(['show'])
        ->middleware('role:admin');

    // Importación y Exportación de Base de Datos (Excel / CSV) - solo Administradores
    Route::prefix('datos')->name('datos.')->middleware('role:admin')->group(function () {
        Route::get('/', [DataTransferController::class, 'index'])->name('index');
        Route::get('/exportar/{dataset}', [DataTransferController::class, 'export'])->name('export');
        Route::get('/plantilla/{dataset}', [DataTransferController::class, 'template'])->name('template');
        Route::post('/importar', [DataTransferController::class, 'import'])->name('import');
    });

    // Perfil y Modificación de Datos de Usuario
    Route::get('/perfil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/perfil', [ProfileController::class, 'update'])->name('profile.update');

    // Documentación del Sistema Integrada en Panel
    Route::get('/documentacion', [DocumentationController::class, 'index'])->name('docs');
});

// Debug temporal: muestra estado de APP_KEY, DB, APP_URL, entorno
Route::get('/debug', function () {
    try {
        \Illuminate\Support\Facades\DB::connection()->getPdo();
        return response()->json([
            'app_key' => config('app.key') ? 'SET' : 'MISSING',
            'app_url' => config('app.url'),
            'db' => 'connected',
            'env' => app()->environment(),
        ]);
    } catch (\Throwable $e) {
        return response()->json([
            'error' => $e->getMessage(),
            'trace' => $e->getTraceAsString(),
        ], 500);
    }
});
