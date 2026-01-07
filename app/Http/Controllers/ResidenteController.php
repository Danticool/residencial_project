<?php

namespace App\Http\Controllers;

use App\Models\Residente;
use App\Models\Apartamento;
use Illuminate\Http\Request;

class ResidenteController extends Controller
{
    public function index()
    {
        $residentes = Residente::with('apartamento.torre')->paginate(10);
        return view('residentes.index', compact('residentes'));
    }

    public function create()
    {
        // Portero no puede crear residentes
        if (auth()->user()->isPortero()) {
            abort(403, 'No tienes permiso para crear residentes.');
        }

        $apartamentos = Apartamento::with('torre')->get();
        return view('residentes.create', compact('apartamentos'));
    }

    public function store(Request $request)
    {
        // Portero no puede guardar residentes
        if (auth()->user()->isPortero()) {
            abort(403, 'No tienes permiso para crear residentes.');
        }

        $request->validate([
            'nombre' => 'required|string|max:100',
            'cedula' => 'required|string|max:20|unique:residentes,cedula',
            'celular' => 'nullable|string|max:15',
            'apartamento_id' => 'required|exists:apartamentos,id',
        ]);

        Residente::create($request->all());
        return redirect()->route('residentes.index')->with('success', 'Residente registrado correctamente.');
    }

    public function show(Residente $residente)
    {
        return view('residentes.show', compact('residente'));
    }

    public function edit(Residente $residente)
    {
        // Portero no puede editar residentes
        if (auth()->user()->isPortero()) {
            abort(403, 'No tienes permiso para editar residentes.');
        }

        $apartamentos = Apartamento::with('torre')->get();
        return view('residentes.edit', compact('residente', 'apartamentos'));
    }

    public function update(Request $request, Residente $residente)
    {
        // Portero no puede actualizar residentes
        if (auth()->user()->isPortero()) {
            abort(403, 'No tienes permiso para editar residentes.');
        }

        $request->validate([
            'nombre' => 'required|string|max:100',
            'cedula' => 'required|string|max:20|unique:residentes,cedula,' . $residente->id,
            'celular' => 'nullable|string|max:15',
            'apartamento_id' => 'required|exists:apartamentos,id',
        ]);

        $residente->update($request->all());
        return redirect()->route('residentes.index')->with('success', 'Residente actualizado correctamente.');
    }

    public function destroy(Residente $residente)
    {
        // Portero no puede eliminar residentes
        if (auth()->user()->isPortero()) {
            abort(403, 'No tienes permiso para eliminar residentes.');
        }

        $residente->delete();
        return redirect()->route('residentes.index')->with('success', 'Residente eliminado correctamente.');
    }
}
