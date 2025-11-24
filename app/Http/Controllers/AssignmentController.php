<?php

namespace App\Http\Controllers;

use App\Models\Assignment;
use App\Models\Request as RequestModel;
use App\Models\Vehicle;
use App\Models\LogEntry;
use Illuminate\Support\Facades\DB;

class AssignmentController extends Controller
{
    public function assign($id)
    {
        $req = RequestModel::findOrFail($id);

        // Permitir asignar si está pendiente o validado
        if (!in_array($req->estado, ['pendiente', 'validado'])) {
            return back()->withErrors(['msg' => 'La solicitud debe estar pendiente o validada para asignar un vehículo.']);
        }

        // Seleccionar vehículo según peso
        $vehiculo = $this->seleccionarVehiculo($req);

        if (!$vehiculo) {
            return back()->withErrors(['msg' => 'No hay vehículos disponibles del tipo requerido en este momento.']);
        }

        DB::transaction(function () use ($req, $vehiculo) {

            // Crear asignación
            Assignment::create([
                'request_id' => $req->id,
                'vehicle_id' => $vehiculo->id,
                'fecha_asignacion' => now()
            ]);

            // Cambiar estado del vehículo
            $vehiculo->estado = 'ocupado';
            $vehiculo->save();

            // Cambiar estado de la solicitud
            $req->estado = 'asignado';
            $req->save();

            // Registrar en bitácora
            LogEntry::create([
                'request_id' => $req->id,
                'evento' => 'Asignación',
                'descripcion' => "Vehículo {$vehiculo->tipo} asignado: {$vehiculo->nombre}",
                'fecha' => now()
            ]);
        });

        return back()->with('success', "Vehículo {$vehiculo->nombre} asignado correctamente.");
    }

    // -----------------------------
    // LÓGICA DE SELECCIÓN DE VEHÍCULO
    // -----------------------------
    private function seleccionarVehiculo($req)
    {
        $tipoVehiculo = $req->peso < 0.5 ? 'robot' : 'dron';

        // Buscar el primer vehículo disponible del tipo correcto
        return Vehicle::where('estado', 'disponible')
                      ->where('tipo', $tipoVehiculo)
                      ->first();
    }
}
