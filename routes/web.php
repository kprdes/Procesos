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

Route::get('/', function () {
    return view('welcome');
});

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');            

Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
    // Usuario: crear y ver solicitudes
    Route::get('/solicitudes', [RequestController::class, 'index'])->name('requests.index');
    Route::get('/solicitudes/crear', [RequestController::class, 'create'])->name('requests.create');
    Route::post('/solicitudes', [RequestController::class, 'store'])->name('requests.store');

    // Ver una solicitud
    Route::get('/solicitudes/{id}', [RequestController::class, 'show'])->name('requests.show');

    // Solo admin/operario
    Route::middleware(['role:admin,operario'])->group(function () {
        Route::get('/admin/solicitudes', [RequestController::class, 'adminList'])->name('requests.admin');
        Route::post('/admin/solicitudes/{id}/validar', [RequestController::class, 'validateRequest'])->name('requests.validate');
    });
    Route::post('/solicitudes/{id}/qr', [QrController::class, 'generate'])
        ->name('requests.qr');

    Route::middleware(['auth', 'role:admin,operario'])->group(function () {
    Route::post('/admin/solicitudes/{id}/asignar', [AssignmentController::class, 'assign'])
        ->name('requests.assign');
    });
    // Vista para confirmar entrega (QR o PIN)
        Route::get('/entrega/{id}', [DeliveryController::class, 'show'])
            ->name('delivery.show');
        
        // Confirmar por QR
        Route::post('/entrega/{id}/qr', [DeliveryController::class, 'confirmByQr'])
            ->name('delivery.qr');
        
        // Confirmar por PIN
        Route::post('/entrega/{id}/pin', [DeliveryController::class, 'confirmByPin'])
            ->name('delivery.pin');
    Route::middleware(['auth', 'role:admin,operario'])->group(function () {
    Route::get('/admin/monitoreo', [MonitoringController::class, 'index'])
                ->name('monitor.index');
        });

    Route::middleware(['auth', 'role:admin,operario'])->group(function () {
        Route::get('/solicitudes/{id}/incidencias', [IncidentController::class, 'index'])
            ->name('incidencias.index');

        Route::get('/solicitudes/{id}/incidencias/crear', [IncidentController::class, 'create'])
            ->name('incidencias.create');

        Route::post('/solicitudes/{id}/incidencias', [IncidentController::class, 'store'])
            ->name('incidencias.store');
    });
    Route::middleware(['auth', 'role:admin'])->group(function () {

    // Lista de vehículos
    Route::get('/admin/vehiculos', [MaintenanceController::class, 'index'])
        ->name('vehiculos.index');

    // Cambiar estado del vehículo
    Route::post('/admin/vehiculos/{id}/estado', [MaintenanceController::class, 'updateEstado'])
        ->name('vehiculos.updateEstado');
});
});

 

require __DIR__.'/auth.php';