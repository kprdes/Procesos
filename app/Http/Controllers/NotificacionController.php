<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\Auth;

class NotificacionController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        return view('notificaciones.index', [
            'notificaciones' => $user->notifications
        ]);
    }

    public function marcarLeida($id)
    {
        $noti = Auth::user()->notifications()->findOrFail($id);
        $noti->markAsRead();

        return back();
    }
}
