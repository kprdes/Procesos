<?php
namespace App\Services;

use App\Models\Assignment;
use App\Models\Request;
use App\Models\Vehicle;
use Carbon\Carbon;
use App\Models\LogEntry;

class AsignacionService
{
    public function asignarVehiculo($request)
    {
        // Si la solicitud ya tiene asignación, liberarla
        if ($request->assignment) {
            $vehiculoViejo = $request->assignment->vehicle;
            $vehiculoViejo->estado = 'disponible';
            $vehiculoViejo->save();

            $request->assignment->delete(); // Elimina la asignación anterior

            // Log de liberación
            LogEntry::create([
                'request_id' => $request->id,
                'evento' => 'Liberación de vehículo',
                'descripcion' => "Vehículo {$vehiculoViejo->nombre} liberado para reasignación",
                'fecha' => now(),
            ]);
        }

        // Determinar tipo de vehículo según peso
        $tipoVehiculo = $request->peso < 0.5 ? 'robot' : 'dron';

        // Buscar el primer vehículo disponible del tipo correspondiente
        $vehiculo = Vehicle::where('estado', 'disponible')
                           ->where('tipo', $tipoVehiculo)
                           ->first();

        if (!$vehiculo) {
            // Si no hay vehículos disponibles, solo dejamos la solicitud validada
            $request->estado = 'validado';
            $request->save();

            LogEntry::create([
                'request_id' => $request->id,
                'evento' => 'Intento de asignación fallido',
                'descripcion' => "No hay vehículos {$tipoVehiculo} disponibles",
                'fecha' => now(),
            ]);

            return false;
        }

        // Crear nueva asignación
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

        // Log de asignación
        LogEntry::create([
            'request_id' => $request->id,
            'evento' => 'Solicitud asignada',
            'descripcion' => "Vehículo {$vehiculo->tipo} asignado: {$vehiculo->nombre}",
            'fecha' => now(),
        ]);

        // Notificar al usuario
        $request->user->notify(
            new \App\Notifications\EstadoSolicitudNotification($request, 'asignado')
        );

        return true;
    }
}
