<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;
use Illuminate\Support\Facades\Auth;

class LogController extends Controller
{
    public function index($id)
    {
        $req = RequestModel::with('logs')->findOrFail($id);

        // Seguridad: solo admin y operario pueden ver bitácora completa
        if (!Auth::user()->isAdmin() && !Auth::user()->isOperario()) {
            abort(403);
        }

        // Ordenar logs del más antiguo al más reciente
        $logs = $req->logs()->orderBy('fecha')->get();

        return view('bitacora.index', compact('req', 'logs'));
    }
}
    