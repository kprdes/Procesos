<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;
use App\Models\LogEntry; // Asegúrate de usar LogEntry y no Log

class LogController extends Controller
{
    public function index($requestId)
    {
        // Buscar la solicitud
        $req = RequestModel::findOrFail($requestId);

        // Traer todos los logs asociados a esta solicitud, ordenados por fecha
        $logs = $req->logs()->orderBy('fecha', 'asc')->get();

        // Pasar la solicitud y los logs a la vista
        return view('bitacora.index', compact('req', 'logs'));
    }
}
