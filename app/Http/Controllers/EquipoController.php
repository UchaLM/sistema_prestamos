<?php

namespace App\Http\Controllers;

use App\Models\Equipo;
use App\Models\Aula;
use Illuminate\Http\Request;

class EquipoController extends Controller
{
    public function index()
    {
        $equipos = Equipo::with('aula')->get();
        $aulas = Aula::all();
        return view('equipos.index', compact('equipos', 'aulas'));
    }

    public function store(Request $request)
    {
        $equipo = new Equipo();
        $equipo->nombre = $request->input('nombre');
        $equipo->numero_serie = $request->input('numero_serie');
        $equipo->descripcion = $request->input('descripcion');
        $equipo->aula_id = $request->input('aula_id');

        if ($request->hasFile('imagen')) {
            $path = $request->file('imagen')->store('public/hardware');
            $equipo->imagen_ruta = str_replace('public/', 'storage/', $path);
        }

        $equipo->save();

        return redirect()->route('equipos.index');
    }
}
