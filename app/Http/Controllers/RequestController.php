<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;
use Illuminate\Http\Request;
use App\Services\AsignacionService;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    // Listado para el usuario
    public function index()
    {
        $requests = RequestModel::where('user_id', Auth::id())
            ->latest()
            ->get();

        return view('requests.index', compact('requests'));
    }

    // Formulario
    public function create()
    {
        return view('requests.create');
    }

    // Guardar solicitud
    public function store(Request $request)
    {
        $request->validate([
            'origen' => 'required|string',
            'destino' => 'required|string',
            'peso' => 'required|numeric|min:0.1',
            'dimensiones' => 'required|string',
            'tipo' => 'required|string',
            'horario' => 'required|date',
        ]);

        // Validación de peso (regla del SRS)
        if ($request->peso > 1) {
            return back()->withErrors([
                'peso' => 'El paquete excede el límite permitido (1 kg).'
            ]);
        }

        // Validación del horario operativo (8:00 a 20:00)
        $hora = date('H', strtotime($request->horario));
        if ($hora < 8 || $hora > 20) {
            return back()->withErrors([
                'horario' => 'El servicio solo opera entre las 8:00 y las 20:00.'
            ]);
        }

        // Crear PIN de respaldo
        $pin = rand(100000, 999999);

        // Guardar solicitud
        $req = RequestModel::create([
            'user_id'       => Auth::id(),
            'origen'        => $request->origen,
            'destino'       => $request->destino,
            'peso'          => $request->peso,
            'dimensiones'   => $request->dimensiones,
            'tipo'          => $request->tipo,
            'estado'        => 'pendiente',
            'horario'       => $request->horario,
            'pin_respaldo'  => $pin,
        ]);

        return redirect()
            ->route('requests.index')
            ->with('success', 'Solicitud creada exitosamente.');
    }

    // Ver solicitud específica
    public function show($id)
    {
        $req = RequestModel::findOrFail($id);

        // Permitir ver solo si es admin/operario o el dueño
        if (
            !Auth::user()->isAdmin() &&
            !Auth::user()->isOperario() &&
            $req->user_id !== Auth::id()
        ) {
            abort(403);
        }

        return view('requests.show', compact('req'));
    }

    // Vista admin para ver todas las solicitudes
    public function adminList()
    {
        $requests = RequestModel::latest()->get();
        return view('requests.admin', compact('requests'));
    }

    // Validar solicitud y asignar vehículo automáticamente
    public function validateRequest($id, AsignacionService $asignacionService)
    {
        $req = RequestModel::findOrFail($id);

        // Marcar como validada
        $req->estado = 'validado';
        $req->save();

        // Llamar asignación automática
        $asignacionService->asignarVehiculo($req);

        return back()
            ->with('success', 'Solicitud validada y asignación procesada.');
    }

}
