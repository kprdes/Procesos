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

        if ($req->estado !== 'validado') {
            return back()->withErrors(['msg' => 'La solicitud debe estar validada antes de asignar un vehículo.']);
        }

        // Reglas de selección de vehículo
        $vehiculo = $this->seleccionarVehiculo($req);

        if (!$vehiculo) {
            return back()->withErrors(['msg' => 'No hay vehículos disponibles en este momento.']);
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

            // Registro en bitácora
            LogEntry::create([
                'request_id' => $req->id,
                'evento' => 'Asignación',
                'descripcion' => 'Vehículo ' . $vehiculo->nombre . ' asignado automáticamente.',
                'fecha' => now()
            ]);
        });

        return back()->with('success', 'Vehículo asignado correctamente.');
    }


    // -----------------------------
    // LÓGICA DE SELECCIÓN DE VEHÍCULO
    // -----------------------------
    private function seleccionarVehiculo($req)
    {
        // Regla demo: si destino contiene palabra "torre" → zona difícil → dron
        $zonaDificil = str_contains(strtolower($req->destino), 'torre');

        if ($zonaDificil) {
            // Buscar dron disponible
            $dron = Vehicle::where('tipo', 'dron')
                ->where('estado', 'disponible')
                ->first();

            if ($dron) return $dron;
        }

        // Si no, asignar cualquier vehículo disponible con capacidad suficiente
        return Vehicle::where('estado', 'disponible')
            ->where('capacidad', '>=', $req->peso)
            ->orderBy('id')
            ->first();
    }
}
