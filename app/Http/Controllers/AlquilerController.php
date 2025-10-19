<?php

namespace App\Http\Controllers;

use App\Models\alquiler;
use App\Models\Bicicleta;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class AlquilerController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $alquileres = Alquiler::all();
        return view('admin.alquiler.index', compact('alquileres')); 
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bicicletas = Bicicleta::all();
        return view('admin.alquiler.created', compact('bicicletas'));
    }

    /**
     * Store a newly created resource in storage.
     */

    public function start(Request $request) {
        $request->validate([
            'bicicleta_id' => 'required|exists:bicicletas,id'
        ]);

        Alquiler::create([
            'usuario_id' => Auth::user()->id,
            'bicicleta_id' => $request->bicicleta_id,
            'hora_inicio' => now(),
            'estado' => 'en_curso'
        ]);

        Bicicleta::where('id',$request->bicicleta_id)->update([
            'estado' => 0   
        ]);

        return redirect()->route('alquiler.index')->with('message', 'Alquiler realizdo!');
    }

    public function end($id) {
        $alquiler = Alquiler::findOrFail($id);

        $alquiler->hora_fin = now();
        $alquiler->tiempo_total = Carbon::parse($alquiler->hora_inicio)->diffInMinutes($alquiler->hora_fin); 

    }

    public function store(Request $request)
    {
        $request->validate([
            'distancia' => 'required|numeric',
            'tiempo' => 'required|numeric',
            'valor' => 'required|numeric',
            'usuario_id' => 'required|exists:users,id',
            'bicicleta_id'=> 'required|exists:biciletas,id',
        ]);

        Alquiler::create([
            'distancia' => $request->distancia,
            'tiempo' => $request->tiempo,
            'valor' => $request->valor,
            'usuario_id' => Auth::user()->id,
            'bicicleta_id' => $request->bicicleta_id
        ]);
    }

    /**
     * Display the specified resource.
     */
    public function show(alquiler $alquiler)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(alquiler $alquiler)
    {
        //
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, alquiler $alquiler)
    {
        //
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(alquiler $alquiler)
    {
        //
    }
}
