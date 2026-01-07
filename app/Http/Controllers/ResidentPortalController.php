<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ResidentPortalController extends Controller
{
    /**
     * Show resident portal (news and reports form)
     */
    public function index()
    {
        // Only allow users with role 'user'
        if (!auth()->user() || !auth()->user()->isUser()) {
            abort(403, 'No tienes permiso para acceder a esta página.');
        }

        // Load reports from storage (simple JSON store)
        $reports = [];
        if (Storage::exists('reports.json')) {
            $content = Storage::get('reports.json');
            $reports = json_decode($content, true) ?: [];
            // reverse chronological
            $reports = array_reverse($reports);
        }

        return view('residentes.portal', compact('reports'));
    }

    /**
     * Store a user report / notification
     */
    public function storeReport(Request $request)
    {
        if (!auth()->user() || !auth()->user()->isUser()) {
            abort(403, 'No tienes permiso para realizar esta acción.');
        }

        $data = $request->validate([
            'title' => 'required|string|max:120',
            'message' => 'required|string|max:2000',
        ]);

        $reports = [];
        if (Storage::exists('reports.json')) {
            $reports = json_decode(Storage::get('reports.json'), true) ?: [];
        }

        $reports[] = [
            'user_id' => auth()->id(),
            'user_name' => auth()->user()->name,
            'title' => $data['title'],
            'message' => $data['message'],
            'created_at' => now()->toDateTimeString(),
        ];

        Storage::put('reports.json', json_encode($reports, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE));

        return redirect()->route('resident.portal')->with('success', 'Tu aviso ha sido enviado.');
    }
}
