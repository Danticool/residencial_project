<?php

namespace App\Http\Controllers;

use App\Models\Apartamento;
use App\Models\Torre;
use Illuminate\Http\Request;

class ApartamentoController extends Controller
{
    public function index()
    {
        $apartamentos = Apartamento::with('torre')->paginate(10);
        return view('apartamentos.index', compact('apartamentos'));
    }

    public function create()
    {
        $torres = Torre::all();
        return view('apartamentos.create', compact('torres'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'numero' => 'required|string|max:10',
            'torre_id' => 'required|exists:torres,id',
        ]);

        Apartamento::create($request->all());
        return redirect()->route('apartamentos.index')->with('success', 'Apartamento creado correctamente.');
    }

    public function edit(Apartamento $apartamento)
    {
        $torres = Torre::all();
        return view('apartamentos.edit', compact('apartamento', 'torres'));
    }

    public function update(Request $request, Apartamento $apartamento)
    {
        $request->validate([
            'numero' => 'required|string|max:10',
            'torre_id' => 'required|exists:torres,id',
        ]);

        $apartamento->update($request->all());
        return redirect()->route('apartamentos.index')->with('success', 'Apartamento actualizado correctamente.');
    }

    public function destroy(Apartamento $apartamento)
    {
        $apartamento->delete();
        return redirect()->route('apartamentos.index')->with('success', 'Apartamento eliminado correctamente.');
    }
}
