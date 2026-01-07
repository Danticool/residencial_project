<?php

namespace App\Http\Controllers;

use App\Models\Visitante;
use App\Models\Apartamento;
use Illuminate\Http\Request;

class VisitanteController extends Controller
{
    public function index()
    {
        $visitantes = Visitante::with('apartamento.torre')->latest()->paginate(10);
        return view('visitantes.index', compact('visitantes'));
    }

    public function create()
    {
        $apartamentos = Apartamento::with('torre')->get();
        return view('visitantes.create', compact('apartamentos'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100',
            'cedula' => 'required|string|max:20',
            'apartamento_id' => 'required|exists:apartamentos,id',
            'fecha_ingreso' => 'nullable|date',
            'fecha_salida' => 'nullable|date|after_or_equal:fecha_ingreso',
        ]);

        $data = $request->only(['nombre', 'cedula', 'apartamento_id', 'fecha_ingreso', 'fecha_salida']);

        // Si no se proporciona fecha_ingreso, establecerla a ahora (DB también tiene default useCurrent)
        if (empty($data['fecha_ingreso'])) {
            $data['fecha_ingreso'] = now();
        }

        Visitante::create($data);
        return redirect()->route('visitantes.index')->with('success', 'Visitante registrado correctamente.');
    }

    public function show(Visitante $visitante)
    {
        return view('visitantes.show', compact('visitante'));
    }

    public function edit(Visitante $visitante)
    {
        // Portero no puede editar visitantes
        if (auth()->user()->isPortero()) {
            abort(403, 'No tienes permiso para editar visitantes.');
        }

        $apartamentos = Apartamento::with('torre')->get();
        return view('visitantes.edit', compact('visitante', 'apartamentos'));
    }

    public function update(Request $request, Visitante $visitante)
    {
        // Portero no puede actualizar visitantes
        if (auth()->user()->isPortero()) {
            abort(403, 'No tienes permiso para actualizar visitantes.');
        }

        $request->validate([
            'nombre' => 'required|string|max:100',
            'cedula' => 'required|string|max:20',
            'apartamento_id' => 'required|exists:apartamentos,id',
            'fecha_ingreso' => 'nullable|date',
            'fecha_salida' => 'nullable|date|after_or_equal:fecha_ingreso',
        ]);

        $visitante->update($request->all());
        return redirect()->route('visitantes.index')->with('success', 'Visitante actualizado correctamente.');
    }

    public function destroy(Visitante $visitante)
    {
        // Portero no puede eliminar visitantes
        if (auth()->user()->isPortero()) {
            abort(403, 'No tienes permiso para eliminar visitantes.');
        }

        $visitante->delete();
        return redirect()->route('visitantes.index')->with('success', 'Visitante eliminado correctamente.');
    }
}
