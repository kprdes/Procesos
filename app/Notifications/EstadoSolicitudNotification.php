<?php

namespace App\Notifications;

use Illuminate\Bus\Queueable;
use Illuminate\Notifications\Notification;

class EstadoSolicitudNotification extends Notification
{
    use Queueable;

    public $request;
    public $nuevoEstado;

    public function __construct($request, $nuevoEstado)
    {
        $this->request = $request;
        $this->nuevoEstado = $nuevoEstado;
    }

    public function via($notifiable)
    {
        return ['database']; // <-- SOLO BASE DE DATOS
    }

    public function toDatabase($notifiable)
    {
        return [
            'request_id' => $this->request->id,
            'nuevo_estado' => $this->nuevoEstado,
            'mensaje' => "La solicitud #{$this->request->id} cambió a estado '{$this->nuevoEstado}'."
        ];
    }
}
