<?php

namespace App\Http\Controllers;

use App\Models\Torre;
use Illuminate\Http\Request;

class TorreController extends Controller
{
    public function index()
    {
        $torres = Torre::latest()->paginate(10);
        return view('torres.index', compact('torres'));
    }

    public function create()
    {
        return view('torres.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:torres,nombre',
        ]);

        Torre::create($request->all());
        return redirect()->route('torres.index')->with('success', 'Torre registrada correctamente.');
    }

    public function edit(Torre $torre)
    {
        return view('torres.edit', compact('torre'));
    }

    public function update(Request $request, Torre $torre)
    {
        $request->validate([
            'nombre' => 'required|string|max:100|unique:torres,nombre,' . $torre->id,
        ]);

        $torre->update($request->all());
        return redirect()->route('torres.index')->with('success', 'Torre actualizada correctamente.');
    }

    public function destroy(Torre $torre)
    {
        $torre->delete();
        return redirect()->route('torres.index')->with('success', 'Torre eliminada correctamente.');
    }
}
