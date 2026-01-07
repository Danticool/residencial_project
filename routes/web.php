<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\TorreController;
use App\Http\Controllers\ApartamentoController;
use App\Http\Controllers\ResidenteController;
use App\Http\Controllers\VisitanteController;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\RegisterController;
use App\Http\Controllers\ReporteResidenteController;
use App\Http\Controllers\ReporteVisitanteController;

// 🔹 Rutas públicas
Route::get('/', function () {
    return view('landing');
});

// 🔹 Rutas de autenticación
Route::get('/login', [LoginController::class, 'showLoginForm'])->name('login');
Route::post('/login', [LoginController::class, 'login']);
Route::post('/logout', [LoginController::class, 'logout'])->name('logout');

Route::get('/register', [RegisterController::class, 'showRegistrationForm'])->name('register');
Route::post('/register', [RegisterController::class, 'register']);

// 🔹 Rutas protegidas
Route::middleware(['auth', 'check.portero.permissions'])->group(function () {
    // Dashboard - Bloquear acceso a usuarios normales (role = 'user')
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // CRUDs del sistema
    Route::resource('torres', TorreController::class);
    Route::resource('apartamentos', ApartamentoController::class);
    Route::resource('residentes', ResidenteController::class);
    Route::resource('visitantes', VisitanteController::class);
    Route::resource('usuarios', UsuarioController::class);

    // 🔹 Rutas de Reportes
    Route::prefix('reportes')->name('reportes.')->group(function () {
        // Reportes de Residentes
        Route::prefix('residentes')->name('residentes.')->group(function () {
            Route::get('/preview', [ReporteResidenteController::class, 'previewReportePDF'])->name('preview');
            Route::get('/descargar', [ReporteResidenteController::class, 'generarReportePDF'])->name('descargar');
            Route::get('/descargar/{residente}', [ReporteResidenteController::class, 'generarReporteIndividualPDF'])->name('descargar-individual');
        });

        // Reportes de Visitantes
        Route::prefix('visitantes')->name('visitantes.')->group(function () {
            Route::get('/preview', [ReporteVisitanteController::class, 'previewReportePDF'])->name('preview');
            Route::get('/descargar', [ReporteVisitanteController::class, 'generarReportePDF'])->name('descargar');
            Route::get('/descargar/{visitante}', [ReporteVisitanteController::class, 'generarReporteIndividualPDF'])->name('descargar-individual');
            Route::get('/descargar-por-fechas', [ReporteVisitanteController::class, 'generarReportePorFechasPDF'])->name('descargar-fechas');
        });
    });

    // Portal exclusivo para usuarios (residentes)
    Route::get('/portal-residente', [App\Http\Controllers\ResidentPortalController::class, 'index'])->name('resident.portal');
    Route::post('/portal-residente/report', [App\Http\Controllers\ResidentPortalController::class, 'storeReport'])->name('resident.portal.report');
});
