<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Lugar;

class LugarController extends Controller
{
    public function index()
    {
        $lugares = Lugar::all();
        return view('lugares.index', compact('lugares'));
    }

    public function show($id)
    {
        $lugar = Lugar::find($id);
        if (!$lugar) {
            abort(404, 'Lugar turístico no encontrado');
        }
        return view('lugares.show', compact('lugar'));
    }

    public function contacto(Request $request)
    {
        $request->validate([
            'nombre' => 'required',
            'email' => 'required|email',
            'mensaje' => 'required',
        ]);

        return back()->with('exito', '¡Gracias por contactarnos! Tu mensaje ha sido enviado.');
    }
}
