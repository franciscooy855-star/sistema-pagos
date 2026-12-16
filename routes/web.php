<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\PagoController;
use App\Http\Controllers\PrestamoController;
use App\Http\Controllers\UserController;
use Illuminate\Support\Facades\Route;

// Redirección inicial al login
Route::get('/', fn () => redirect()->route('login'));

// Rutas públicas (solo invitados)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLogin'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');

    // Se bloquea automáticamente desde AuthController cuando User::exists() es true
    Route::get('/register', [AuthController::class, 'showRegister'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
});

// Rutas protegidas (panel AdminLTE)
Route::middleware('auth')->group(function () {
    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    Route::get('/dashboard', function () {
        PrestamoController::actualizarMoras();

        $totalClientes = \App\Models\Cliente::where('estado', true)->count();
        $prestamosActivos = \App\Models\Prestamo::where('estado', 'activo')->count();
        $prestamosEnMora = \App\Models\Prestamo::where('estado', 'en_mora')->count();
        $cobradoHoy = \App\Models\Pago::whereDate('fecha_pago', \Carbon\Carbon::today('America/La_Paz'))
            ->where('tipo_pago', '!=', 'liquidacion_enganche')
            ->sum('monto_pagado');
        $ultimosPrestamos = \App\Models\Prestamo::with('cliente')
            ->latest('fecha_prestamo')
            ->take(5)
            ->get();

        return view('dashboard', compact(
            'totalClientes',
            'prestamosActivos',
            'prestamosEnMora',
            'cobradoHoy',
            'ultimosPrestamos'
        ));
    })->name('dashboard');

    // Usuarios (solo admin)
    Route::get('/usuarios', [UserController::class, 'index'])->name('usuarios.index');
    Route::get('/usuarios/crear', [UserController::class, 'create'])->name('usuarios.create');
    Route::post('/usuarios', [UserController::class, 'store'])->name('usuarios.store');
    Route::get('/usuarios/{usuario}/editar', [UserController::class, 'edit'])->name('usuarios.edit');
    Route::put('/usuarios/{usuario}', [UserController::class, 'update'])->name('usuarios.update');
    Route::patch('/usuarios/{usuario}/estado', [UserController::class, 'toggleEstado'])->name('usuarios.toggle-estado');

    // Clientes (sin eliminar, solo activar/desactivar)
    Route::get('/clientes', [ClienteController::class, 'index'])->name('clientes.index');
    Route::get('/clientes/crear', [ClienteController::class, 'create'])->name('clientes.create');
    Route::post('/clientes', [ClienteController::class, 'store'])->name('clientes.store');
    Route::get('/clientes/{cliente}', [ClienteController::class, 'show'])->name('clientes.show');
    Route::get('/clientes/{cliente}/editar', [ClienteController::class, 'edit'])->name('clientes.edit');
    Route::put('/clientes/{cliente}', [ClienteController::class, 'update'])->name('clientes.update');
    Route::patch('/clientes/{cliente}/estado', [ClienteController::class, 'toggleEstado'])->name('clientes.toggle-estado');

    // Préstamos y enganches
    Route::get('/prestamos', [PrestamoController::class, 'index'])->name('prestamos.index');
    Route::get('/prestamos/crear', [PrestamoController::class, 'create'])->name('prestamos.create');
    Route::post('/prestamos', [PrestamoController::class, 'store'])->name('prestamos.store');
    Route::get('/prestamos/{prestamo}', [PrestamoController::class, 'show'])->name('prestamos.show');

    // Pagos (cuotas, tratos y mora)
    Route::get('/pagos', [PagoController::class, 'index'])->name('pagos.index');
    Route::post('/cuotas/{cuota}/pagar', [PagoController::class, 'pagarCuota'])->name('cuotas.pagar');
    Route::post('/prestamos/{prestamo}/pagar-mora', [PagoController::class, 'pagarMora'])->name('prestamos.pagar-mora');
});