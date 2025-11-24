<?php

use App\Http\Controllers\ProfileController;
use Illuminate\Support\Facades\Route;

use App\Http\Controllers\RequestController;
use App\Http\Controllers\AssignmentController;
use App\Http\Controllers\QrController;
use App\Http\Controllers\MonitoringController;
use App\Http\Controllers\LogController;
use App\Http\Controllers\IncidentController;
use App\Http\Controllers\MaintenanceController;
use App\Http\Controllers\DeliveryController;
use App\Http\Controllers\NotificacionController;


// =============================================
//   PÁGINA INICIAL Y DASHBOARD
// =============================================
Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})
->middleware(['auth', 'verified'])
->name('dashboard');


// =============================================
//   TODAS LAS RUTAS AUTENTICADAS
// =============================================
Route::middleware(['auth'])->group(function () {

    // =============================================
    //   PERFIL
    // =============================================
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');


    // =============================================
    //   SOLICITUDES — CLIENTE
    // =============================================
    Route::get('/solicitudes', [RequestController::class, 'index'])->name('requests.index');
    Route::get('/solicitudes/crear', [RequestController::class, 'create'])->name('requests.create');
    Route::post('/solicitudes', [RequestController::class, 'store'])->name('requests.store');

    // Ver una solicitud
    Route::get('/solicitudes/{id}', [RequestController::class, 'show'])->name('requests.show');


    // =============================================
    //   SOLICITUDES — ADMIN / OPERARIO
    // =============================================
    Route::get('/admin/solicitudes', [RequestController::class, 'adminList'])
        ->name('requests.admin');

    Route::post('/admin/solicitudes/{id}/validar', [RequestController::class, 'validateRequest'])
        ->name('requests.validate');


    // =============================================
    //   QR
    // =============================================
    Route::post('/solicitudes/{id}/qr', [QrController::class, 'generate'])
        ->name('requests.qr');


    // =============================================
    //   ENTREGA (QR y PIN)
    // =============================================
    Route::get('/entrega/{id}', [DeliveryController::class, 'show'])
        ->name('delivery.show');

    Route::post('/entrega/{id}/qr', [DeliveryController::class, 'confirmByQr'])
        ->name('delivery.qr');

    Route::post('/entrega/{id}/pin', [DeliveryController::class, 'confirmByPin'])
        ->name('delivery.pin');


    // =============================================
    //   MONITOREO
    // =============================================
    Route::get('/admin/monitoreo', [MonitoringController::class, 'index'])
        ->name('monitor.index');


    // =============================================
    //   INCIDENCIAS
    // =============================================
    Route::get('/solicitudes/{id}/incidencias', [IncidentController::class, 'index'])
        ->name('incidencias.index');

    Route::get('/solicitudes/{id}/incidencias/crear', [IncidentController::class, 'create'])
        ->name('incidencias.create');

    Route::post('/solicitudes/{id}/incidencias', [IncidentController::class, 'store'])
        ->name('incidencias.store');


    // =============================================
    //   VEHÍCULOS (ADMIN)
    // =============================================
    Route::get('/admin/vehiculos', [MaintenanceController::class, 'index'])
        ->name('vehiculos.index');

    Route::get('/admin/vehiculos/crear', [MaintenanceController::class, 'create'])
        ->name('vehiculos.create');

    Route::post('/admin/vehiculos', [MaintenanceController::class, 'store'])
        ->name('vehiculos.store');

    Route::post('/admin/vehiculos/{id}/estado', [MaintenanceController::class, 'updateEstado'])
        ->name('vehiculos.updateEstado');

    Route::get('/solicitudes/{id}/bitacora', [LogController::class, 'index'])
    ->name('bitacora.index');

    Route::get('/notificaciones', [NotificacionController::class, 'index'])
        ->name('notificaciones.index');

    Route::post('/notificaciones/{id}/leer', [NotificacionController::class, 'marcarLeida'])
        ->name('notificaciones.leer');

    Route::get('/requests/export-csv', [RequestController::class, 'exportCsv'])->name('requests.exportCsv');
    Route::post('/requests/{id}/update-status', [RequestController::class, 'updateStatus'])
        ->name('requests.updateStatus');
});


require __DIR__.'/auth.php';
