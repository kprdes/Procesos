<?php

namespace App\Http\Controllers;

use App\Models\Request as RequestModel;
use Illuminate\Http\Request;
use BaconQrCode\Writer;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use Illuminate\Support\Facades\Storage;

class QrController extends Controller
{
    public function generate($id)
    {
        $req = RequestModel::findOrFail($id);

        // Renderer universal compatible con bacon-qr-code 1.x
        $renderer = new ImageRenderer(
            new RendererStyle(300),
            new SvgImageBackEnd()
        );

        $writer = new Writer($renderer);

        // Información codificada
        $contenido = "Entrega ID: {$req->id} - PIN: {$req->pin_respaldo}";

        // Generate SVG
        $svg = $writer->writeString($contenido);

        // Guardado del archivo
        $path = "qr/qr_{$req->id}.svg";
        Storage::disk('public')->put($path, $svg);

        // Guardar en DB
        $req->qr_code_path = $path;
        $req->save();

        return back()->with('success', 'QR generado correctamente.');
    }
}
