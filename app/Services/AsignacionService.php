<?php
namespace App\Services;

use App\Models\Assignment;
use App\Models\Request;
use App\Models\Vehicle;
use Carbon\Carbon;

class AsignacionService
{
    public function asignarVehiculo($request)
    {
        // Buscar el primer vehículo disponible
        $vehiculo = Vehicle::where('estado', 'disponible')->first();

        if (!$vehiculo) {
            return false;
        }

        // Crear asignación
        Assignment::create([
            'request_id' => $request->id,
            'vehicle_id' => $vehiculo->id,
            'fecha_asignacion' => Carbon::now(),
        ]);

        // Cambiar estado del vehículo
        $vehiculo->estado = 'ocupado';
        $vehiculo->save();

        // Marcar solicitud como asignada
        $request->estado = 'asignado';
        $request->save();

        return true;
    }
}
