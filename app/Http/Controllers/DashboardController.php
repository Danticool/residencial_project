<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class DashboardController extends Controller
{
    /**
     * Show dashboard (only for admin and portero)
     */
    public function index()
    {
        // Bloquear acceso a usuarios normales (role = 'user')
        if (auth()->user() && auth()->user()->isUser()) {
            abort(403, 'Los usuarios residentes no pueden acceder al dashboard. Usa el portal de residentes.');
        }

        return view('dashboard');
    }
}
