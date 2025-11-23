<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class MaintenanceController extends Controller
{
    // Lista de vehículos
    public function index()
    {
        $vehiculos = Vehicle::all();
        return view('vehiculos.index', compact('vehiculos'));
    }

    // Cambiar estado del vehículo
    public function updateEstado($id, Request $request)
    {
        $request->validate([
            'estado' => 'required|string'
        ]);

        $vehicle = Vehicle::findOrFail($id);
        $vehicle->estado = $request->estado;
        $vehicle->save();

        return back()->with('success', 'Estado del vehículo actualizado.');
    }
}
