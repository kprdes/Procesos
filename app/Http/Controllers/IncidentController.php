<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;
use App\Models\Incident;
use App\Models\LogEntry;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class IncidentController extends Controller
{
    // Listado de incidencias por solicitud
    public function index($id)
    {
        $req = RequestModel::with('incidents')->findOrFail($id);

        if (!Auth::user()->isAdmin() && !Auth::user()->isOperario()) {
            abort(403);
        }

        return view('incidencias.index', compact('req'));
    }


    // Formulario para crear incidencia
    public function create($id)
    {
        $req = RequestModel::findOrFail($id);

        if (!Auth::user()->isAdmin() && !Auth::user()->isOperario()) {
            abort(403);
        }

        return view('incidencias.create', compact('req'));
    }


    // Guardar incidencia
    public function store($id, Request $request)
    {
        $req = RequestModel::findOrFail($id);

        $request->validate([
            'categoria' => 'required|string',
            'descripcion' => 'required|string',
            'nivel' => 'required|string'
        ]);

        $inc = Incident::create([
            'request_id' => $req->id,
            'categoria' => $request->categoria,
            'descripcion' => $request->descripcion,
            'nivel' => $request->nivel
        ]);

        // Agregar registro en bitácora también
        LogEntry::create([
            'request_id' => $req->id,
            'evento' => 'Incidencia registrada',
            'descripcion' => $request->categoria . ' - ' . $request->descripcion,
            'fecha' => now()
        ]);

        return redirect()->route('incidencias.index', $req->id)
            ->with('success', 'Incidencia registrada correctamente.');
    }
}
    