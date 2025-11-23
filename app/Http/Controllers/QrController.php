<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;
use Illuminate\Support\Facades\Storage;
use SimpleSoftwareIO\QrCode\Facades\QrCode;

class QrController extends Controller
{
    public function generate($id)
    {
        $req = RequestModel::findOrFail($id);

        // Seguridad: solo lo genera el owner o admin/operario
        if (!auth()->user()->isAdmin() &&
            !auth()->user()->isOperario() &&
            $req->user_id !== auth()->id()) {
            abort(403);
        }

        // Contenido del QR: ID + PIN de respaldo
        $contenido = json_encode([
            'request_id' => $req->id,
            'pin' => $req->pin_respaldo
        ]);

        // Nombre del archivo
        $filename = "qr/solicitud_" . $req->id . ".png";

        // Generar QR como imagen PNG
        Storage::disk('public')->put(
            $filename,
            QrCode::format('png')->size(300)->generate($contenido)
        );

        // Guardar path en la solicitud
        $req->qr_code_path = $filename;
        $req->save();

        return back()->with('success', 'Código QR generado correctamente.');
    }
}
