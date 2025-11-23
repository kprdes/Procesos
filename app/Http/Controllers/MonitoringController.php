<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Support\Facades\DB;

class MonitoringController extends Controller
{
    public function index()
    {
        // Tomamos todos los vehículos
        $vehicles = Vehicle::with('assignments.request')->get();

        // Simulación de datos de estado
        foreach ($vehicles as $v) {
            $v->sim_bateria = rand(40, 100); // batería ficticia
            $v->sim_ubicacion = $this->ubicacionSimulada();
            $v->sim_actualizado = now()->format('H:i:s');
        }

        return view('monitor.index', compact('vehicles'));
    }


    // Ubicación simulada aleatoria
    private function ubicacionSimulada()
    {
        $puntos = [
            'Entrada principal',
            'Edificio A',
            'Edificio B',
            'Laboratorios',
            'Cafetería',
            'Biblioteca',
            'Parqueadero Norte',
            'Parqueadero Sur'
        ];

        return $puntos[array_rand($puntos)];
    }
}
        