<?php

namespace App\Http\Controllers;

use App\Models\Bicicleta;
use Illuminate\Http\Request;

class BicicletaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
     public function index() {
        $bicicletas = Bicicleta::all();

        return view('admin.bicicleta', compact('bicicletas'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.created');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
       

        $request->validate([
            'marca' => 'required|string',
            'color' => 'required|string',
            'precio_alquiler' => 'required|numeric',
            'ubicacion' => 'required',
        ]);

        Bicicleta::create([
            'marca' => $request->marca,
            'color' => $request->color,
            'precio_alquiler' => $request->precio_alquiler,
            'ubicacion' => $request->ubicacion
        ]);

        return redirect()->route('bicicletas.index')->with('success', 'La bicicleta se ha registrado correctamente');
    }

    /**
     * Display the specified resource.
     */
    public function show(Bicicleta $bicicleta)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bicicleta $bicicleta)
    {
        return view('admin.edit', compact('bicicleta'));
    }

    public function update(Request $request, Bicicleta $bicicleta)
    {
        $request->validate([
            'marca' => 'required|string',
            'color' => 'required|string',
            'precio_alquiler' => 'required|numeric|between:0,999999.99',
            'ubicacion' => 'required|string',
        ]);

        $bicicleta->update($request->only(['marca', 'color', 'precio_alquiler', 'ubicacion']));

        return redirect()->route('bicicletas.index')->with('success', '¡Bicicleta actualizada correctamente!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bicicleta $bicicleta)
    {
        $bicicleta->delete();

        return redirect()->route('bicicletas.index')->with('success', 'La bicicleta se ha eliminado correctamente');
    }
}
