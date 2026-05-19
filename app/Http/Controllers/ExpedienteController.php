<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class ExpedienteController extends Controller
{
    public function index()
    {
        return view('modules.expedientes.index');
    }

    public function buscar(Request $request)
    {
        $query = $request->get('q');
        
        if (strlen($query) < 2) {
            return response()->json([]);
        }

        // Buscar por nombre de mascota, nombre de dueño, apellidos de dueño o folio (id de mascota)
        $resultados = \App\Models\Mascota::with('dueno')
            ->where('nombre', 'LIKE', "%{$query}%")
            ->orWhere('id', $query)
            ->orWhereHas('dueno', function ($q) use ($query) {
                $q->where('nombre', 'LIKE', "%{$query}%")
                  ->orWhere('apellidos', 'LIKE', "%{$query}%");
            })
            ->get()
            ->map(function ($mascota) {
                return [
                    'id' => $mascota->id,
                    'nombre' => $mascota->nombre,
                    'dueno_nombre' => $mascota->dueno->nombre,
                    'dueno_apellidos' => $mascota->dueno->apellidos,
                ];
            });

        return response()->json($resultados);
    }
}
