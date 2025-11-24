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

    // Mostrar formulario de creación
    public function create()
    {
        return view('vehiculos.create');
    }

    // Guardar vehículo nuevo
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'tipo' => 'required|string',
            'capacidad' => 'required|numeric',
            'bateria' => 'required|numeric|min:0|max:100',
            'estado' => 'required|string'
        ]);

        Vehicle::create([
            'nombre' => $request->nombre,
            'tipo' => $request->tipo,
            'capacidad' => $request->capacidad,
            'bateria' => $request->bateria,
            'estado' => $request->estado,
            'ubicacion' => 'base', // opcional
        ]);

        return redirect()
            ->route('vehiculos.index')
            ->with('success', 'Vehículo creado correctamente.');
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
