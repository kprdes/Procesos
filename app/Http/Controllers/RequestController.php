<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;
use Illuminate\Http\Request;
use App\Services\AsignacionService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;
use App\Models\LogEntry;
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
        LogEntry::create([
            'request_id' => $req->id,
            'evento' => 'Solicitud creada',
            'descripcion' => 'La solicitud fue creada por el usuario.',
            'fecha' => now(),
        ]);
        LogEntry::create([
            'request_id' => $req->id,
            'evento' => 'Solicitud creada',
            'descripcion' => 'Solicitud validada',
            'fecha' => now(),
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

        // Traer los logs de esta solicitud
        $logs = $req->logs()->orderBy('fecha', 'asc')->get();
        return view('requests.show', compact('req', 'logs'));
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
        
        // Intentar asignar vehículo
        $asignado = $asignacionService->asignarVehiculo($req);

        if ($asignado) {
            $mensaje = "Solicitud validada y vehículo asignado.";
        } else {
            // Si no hay vehículo disponible, solo validamos
            $req->estado = 'validado';
            $req->save();
            $mensaje = "Solicitud validada pero no hay vehículo disponible. Intenta asignar más tarde.";
        }

        // Notificar al usuario (puedes ajustar el estado de la notificación según si se asignó vehículo o no)
        $req->user->notify(
            new \App\Notifications\EstadoSolicitudNotification($req, $req->estado)
        );

        return back()->with('success', $mensaje);
    }


    public function exportCsv()
    {
        $requests = \App\Models\Request::where('user_id', Auth::id())->get();

        $filename = 'mis_solicitudes.csv';
        $headers = [
            'Content-Type' => 'text/csv',
            'Content-Disposition' => "attachment; filename=\"$filename\"",
        ];

        $callback = function() use ($requests) {
            $file = fopen('php://output', 'w');

            // Encabezados del CSV
            fputcsv($file, ['ID', 'Origen', 'Destino', 'Peso', 'Dimensiones', 'Tipo', 'Estado', 'Horario', 'PIN']);

            // Filas con los datos de cada solicitud
            foreach ($requests as $r) {
                fputcsv($file, [
                    $r->id,
                    $r->origen,
                    $r->destino,
                    $r->peso,
                    $r->dimensiones,
                    $r->tipo,
                    $r->estado,
                    $r->horario,
                    $r->pin_respaldo,
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function updateStatus(Request $request, $id)
    {
        $req = \App\Models\Request::findOrFail($id);

        // Validar que el usuario sea admin/operario
        if (!auth()->user()->isAdmin() && !auth()->user()->isOperario()) {
            abort(403);
        }

        // Validar el estado recibido
        $request->validate([
            'estado' => 'required|in:pendiente,validado,asignado,fallido,completado'
        ]);

        $req->estado = $request->estado;
        $req->save();

        // Crear log del cambio
        \App\Models\LogEntry::create([
            'request_id' => $req->id,
            'evento' => 'Cambio de estado',
            'descripcion' => "Estado cambiado a: {$req->estado}",
            'fecha' => now(),
        ]);

        return back()->with('success', 'Estado actualizado correctamente.');
    }


}
