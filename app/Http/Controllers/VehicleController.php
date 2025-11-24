<?php

namespace App\Http\Controllers;

use App\Models\Vehicle;
use Illuminate\Http\Request;

class VehicleController extends Controller
{
    // Lista de vehículos
    public function index()
    {
        $vehiculos = Vehicle::all();
        return view('vehiculos.index', compact('vehiculos'));
    }

    // Formulario para crear
    public function create()
    {
        return view('vehiculos.create');
    }

    // Guardar nuevo vehículo
    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string',
            'tipo' => 'required|string',
            'capacidad' => 'required|numeric',
            'estado' => 'required|string',
            'bateria' => 'required|numeric',
        ]);

        Vehicle::create($request->all());

        return redirect()->route('vehiculos.index')
            ->with('success', 'Vehículo creado correctamente.');
    }

    // Cambiar estado
    public function updateEstado(Request $request, $id)
    {
        $vehiculo = Vehicle::findOrFail($id);

        $vehiculo->estado = $request->estado;
        $vehiculo->save();

        return back()->with('success', 'Estado actualizado.');
    }
}
