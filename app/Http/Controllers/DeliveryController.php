<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;
use App\Models\Delivery;
use App\Models\LogEntry;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DeliveryController extends Controller
{
    // Vista donde se hace la validación de QR o PIN
    public function show($id)
    {
        $req = RequestModel::findOrFail($id);

        // Solo admin/operario o el usuario dueño
        if (!Auth::user()->isAdmin() &&
            !Auth::user()->isOperario() &&
            $req->user_id !== Auth::id()) {
            abort(403);
        }

        return view('delivery.show', compact('req'));
    }


    // Confirmación por QR (ya recibes el contenido)
    public function confirmByQr($id, Request $request)
    {
        $req = RequestModel::findOrFail($id);

        $request->validate([
            'contenido_qr' => 'required|string'
        ]);

        // QR contiene JSON → request_id + pin
        $json = json_decode($request->contenido_qr, true);

        if (!$json || !isset($json['request_id']) || !isset($json['pin'])) {
            return back()->withErrors(['msg' => 'QR inválido.']);
        }

        // Debe coincidir con la solicitud
        if ($json['request_id'] != $req->id || $json['pin'] != $req->pin_respaldo) {
            return back()->withErrors(['msg' => 'QR no coincide con la solicitud.']);
        }

        return $this->completarEntrega($req, 'qr');
    }


    // Confirmación manual por PIN
    public function confirmByPin($id, Request $request)
    {
        $req = RequestModel::findOrFail($id);

        $request->validate([
            'pin' => 'required|string'
        ]);

        if ($request->pin != $req->pin_respaldo) {
            return back()->withErrors(['msg' => 'PIN incorrecto.']);
        }

        return $this->completarEntrega($req, 'pin');
    }


    // -------------------------------
    // LÓGICA CENTRAL DE ENTREGA
    // -------------------------------
    private function completarEntrega($req, $metodo)
    {
        // Crear registro de entrega
        Delivery::create([
            'request_id' => $req->id,
            'entregado' => true,
            'metodo' => $metodo,
            'timestamp' => now(),
        ]);

        // Cambiar estado de la solicitud
        $req->estado = 'entregado';
        $req->save();

        // Liberar vehículo asignado
        if ($req->assignment) {
            $vehiculo = $req->assignment->vehicle;
            $vehiculo->estado = 'disponible';
            $vehiculo->save();
        }

        // Registrar en bitácora
        LogEntry::create([
            'request_id' => $req->id,
            'evento' => 'Entrega completada',
            'descripcion' => 'Solicitud entregada vía ' . strtoupper($metodo),
            'fecha' => now()
        ]);

        return redirect()->route('requests.show', $req->id)
            ->with('success', 'Entrega confirmada correctamente.');
    }
}
    